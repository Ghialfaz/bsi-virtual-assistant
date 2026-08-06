<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\ActiveSession;

class LoginController extends Controller
{
    public function show()
    {
        if (Auth::check()) {
            $user = Auth::user();
            $session = ActiveSession::where('user_id', $user->id)->first();
            
            if ($session && $session->status === 'waiting') {
                $waiting = true;
                $queuePosition = ActiveSession::where('status', 'waiting')
                    ->where('created_at', '<', $session->created_at)
                    ->count() + 1;
                return view('auth.login', compact('waiting', 'queuePosition'));
            }
            
            return $this->redirectByRole();
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (! Auth::attempt($credentials)) {
            return back()->withErrors([
                'email' => 'Email atau password salah.',
            ])->onlyInput('email');
        }

        $request->session()->regenerate();

        return $this->redirectByRole();
    }

    protected function redirectByRole()
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            return redirect()->intended(route('admin.dashboard'));
        }

        // Clean stale sessions (older than 60s)
        ActiveSession::where('last_heartbeat', '<', now()->subSeconds(60))->delete();

        // Check if user already has an active/waiting session
        $session = ActiveSession::where('user_id', $user->id)->first();

        if (!$session) {
            $limit = (int) config('services.queue.max_concurrent_users', 10);
            $activeCount = ActiveSession::where('status', 'active')->count();

            if ($activeCount < $limit) {
                ActiveSession::create([
                    'user_id' => $user->id,
                    'status' => 'active',
                    'last_heartbeat' => now()
                ]);
                return redirect()->intended(route('assistant'));
            } else {
                ActiveSession::create([
                    'user_id' => $user->id,
                    'status' => 'waiting',
                    'last_heartbeat' => now()
                ]);
                return redirect()->route('login');
            }
        }

        if ($session->status === 'active') {
            return redirect()->intended(route('assistant'));
        }

        return redirect()->route('login');
    }
}