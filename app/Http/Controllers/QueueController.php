<?php

namespace App\Http\Controllers;

use App\Models\ActiveSession;
use Illuminate\Http\Request;

class QueueController extends Controller
{
    public function status(Request $request)
    {
        $user = auth()->user();
        if (!$user) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        // Clean stale sessions (older than 60s)
        ActiveSession::where('last_heartbeat', '<', now()->subSeconds(60))->delete();

        // Promote waiting users to active if slots are available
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

        // Find or update session for the user
        $session = ActiveSession::firstOrCreate(
            ['user_id' => $user->id],
            [
                'status' => 'waiting',
                'last_heartbeat' => now()
            ]
        );

        if ($session->wasRecentlyCreated) {
            // Check if can be active right away
            $activeCount = ActiveSession::where('status', 'active')->count();
            if ($activeCount < $limit) {
                $session->update(['status' => 'active']);
            }
        } else {
            $session->update(['last_heartbeat' => now()]);
        }

        if ($session->status === 'active') {
            return response()->json([
                'status' => 'active',
                'position' => 0,
                'limit' => $limit,
                'active_count' => ActiveSession::where('status', 'active')->count(),
            ]);
        }

        $position = ActiveSession::where('status', 'waiting')
            ->where('created_at', '<', $session->created_at)
            ->count() + 1;

        return response()->json([
            'status' => 'waiting',
            'position' => $position,
            'limit' => $limit,
            'active_count' => ActiveSession::where('status', 'active')->count(),
        ]);
    }

    public function heartbeat(Request $request)
    {
        $user = auth()->user();
        if ($user) {
            ActiveSession::where('user_id', $user->id)->update([
                'last_heartbeat' => now()
            ]);
        }
        return response()->json(['status' => 'ok']);
    }

    public function leave(Request $request)
    {
        $user = auth()->user();
        if ($user) {
            ActiveSession::where('user_id', $user->id)->delete();
        }
        return response()->json(['status' => 'ok']);
    }
}
