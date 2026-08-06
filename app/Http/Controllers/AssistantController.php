<?php

namespace App\Http\Controllers;

use App\Models\ChatUsage;
use App\Models\ActiveSession;
use Illuminate\Http\Request;

class AssistantController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        // 1. Admin bypasses queue
        if ($user->isAdmin()) {
            $usageCount = ChatUsage::where('user_id', $user->id)
                ->where('usage_date', today())
                ->value('count') ?? 0;
            $waiting = false;
            $queuePosition = 0;
            return view('assistant', compact('usageCount', 'waiting', 'queuePosition'));
        }

        // 2. Clean stale sessions (older than 60s)
        ActiveSession::where('last_heartbeat', '<', now()->subSeconds(60))->delete();

        // 3. Promote waiting sessions to active if slots are free
        $limit = (int) env('MAX_CONCURRENT_USERS', 10);
        $activeCount = ActiveSession::where('status', 'active')->count();

        if ($activeCount < $limit) {
            $needed = $limit - $activeCount;
            $toPromote = ActiveSession::where('status', 'waiting')
                ->orderBy('created_at')
                ->take($needed)
                ->get();

            foreach ($toPromote as $s) {
                $s->update(['status' => 'active']);
            }
        }

        // 4. Find or create session for the user
        $session = ActiveSession::firstOrCreate(
            ['user_id' => $user->id],
            [
                'status' => 'waiting',
                'last_heartbeat' => now()
            ]
        );

        if ($session->wasRecentlyCreated) {
            // Check if can be promoted immediately
            $activeCount = ActiveSession::where('status', 'active')->count();
            if ($activeCount < $limit) {
                $session->update(['status' => 'active']);
            }
        } else {
            $session->update(['last_heartbeat' => now()]);
        }

        // 5. Determine waiting state and position
        if ($session->status === 'active') {
            $waiting = false;
            $queuePosition = 0;
        } else {
            $waiting = true;
            $queuePosition = ActiveSession::where('status', 'waiting')
                ->where('created_at', '<', $session->created_at)
                ->count() + 1;
        }

        $usageCount = ChatUsage::where('user_id', $user->id)
            ->where('usage_date', today())
            ->value('count') ?? 0;

        return view('assistant', compact('usageCount', 'waiting', 'queuePosition'));
    }
}