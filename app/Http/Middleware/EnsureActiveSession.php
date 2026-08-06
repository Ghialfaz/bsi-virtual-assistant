<?php

namespace App\Http\Middleware;

use App\Models\ActiveSession;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureActiveSession
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && !$user->isAdmin()) {
            $session = ActiveSession::where('user_id', $user->id)->first();
            
            if (!$session || $session->status !== 'active') {
                return response()->json([
                    'error' => 'queue_waiting',
                    'message' => 'Anda harus menunggu antrian terlebih dahulu sebelum dapat mengakses obrolan.'
                ], 403);
            }
            
            // Update heartbeat on activity
            $session->update(['last_heartbeat' => now()]);
        }

        return $next($request);
    }
}
