<?php

namespace App\Http\Controllers;

use App\Models\ChatUsage;
use App\Models\Conversation;
use App\Models\Message;
use App\Services\GeminiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ChatController extends Controller
{
    public function __construct(private GeminiService $gemini) {}

    public function send(Request $request)
    {
        try {

            $request->validate([
                'message' => ['required', 'string', 'max:500'],
                'conversation_id' => ['nullable', 'integer', 'exists:conversations,id'],
            ]);

            $user = $request->user();
            $isAdmin = $user->isAdmin();

            $usage = ChatUsage::firstOrCreate(
                [
                    'user_id' => $user->id,
                    'usage_date' => today(),
                ],
                [
                    'count' => 0,
                ]
            );

            // Admin tidak memiliki batas chat
            if (!$isAdmin && $usage->count >= 5) {
                return response()->json([
                    'error' => 'limit_reached',
                    'message' => 'Batas pesan harian tercapai.',
                ], 429);
            }

            $conversation = $request->conversation_id
                ? Conversation::where('id', $request->conversation_id)
                    ->where('user_id', $user->id)
                    ->firstOrFail()
                : Conversation::create([
                    'user_id' => $user->id,
                    'title' => mb_substr($request->message, 0, 50),
                ]);

            // History
            $history = $conversation->messages()
                ->orderBy('id')
                ->take(4)
                ->get()
                ->map(function ($m) {
                    return [
                        'sender' => $m->sender,
                        'content' => $m->content,
                    ];
                })
                ->toArray();

            // Simpan user
            Message::create([
                'conversation_id' => $conversation->id,
                'sender' => 'user',
                'content' => $request->message,
            ]);

            // Gemini
            $reply = $this->gemini->chat(
                $request->message,
                $history
            );

            // Simpan jawaban
            Message::create([
                'conversation_id' => $conversation->id,
                'sender' => 'assistant',
                'content' => $reply,
            ]);

            if (!$isAdmin) {
                $usage->increment('count');
            }

            return response()->json([
                'reply' => $reply,
                'conversation_id' => $conversation->id,
                'usage_remaining' => $isAdmin
                    ? null
                    : max(0, 5 - ($usage->count + 1)),
            ]);

        } catch (\Throwable $e) {

            Log::error('CHAT ERROR');
            Log::error($e->getMessage());
            Log::error($e->getTraceAsString());

            return response()->json([
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}