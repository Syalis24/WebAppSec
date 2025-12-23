<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SessionTimeout
{
    public function handle(Request $request, Closure $next)
    {
        $timeout = 120; // 2 minutes (testing)

        if (Auth::check()) {

            if (session()->has('lastActivityTime')) {
                $inactiveTime = time() - session('lastActivityTime');

                if ($inactiveTime >= $timeout) {
                    Auth::logout();

                    session()->invalidate();
                    session()->regenerateToken();

                    return redirect('/login')
                        ->with('status', 'Session expired due to inactivity.');
                }
            }

            // ONLY update after check
            session(['lastActivityTime' => time()]);
        }

        return $next($request);
    }
}
