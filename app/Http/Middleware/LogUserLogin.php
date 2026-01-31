<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\ActivityLog;

class LogUserLogin
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        // Log login after successful authentication
        if (auth()->check() && $this->shouldLogLogin($request)) {
            $user = auth()->user();

            ActivityLog::create([
                'user_id' => $user->id,
                'type' => 'login',
                'action' => 'User Login',
                'description' => "User logged into the system from IP: {$request->ip()}",
                'data' => [
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                    'browser' => $this->getBrowserFromUserAgent($request->userAgent())
                ],
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'loggable_id' => $user->id,
                'loggable_type' => \App\Models\User::class
            ]);
        }

        return $response;
    }

    private function shouldLogLogin(Request $request): bool
    {
        // Only log for login routes, not API calls
        return $request->routeIs('login') && $request->method() === 'POST';
    }

    private function getBrowserFromUserAgent($userAgent)
    {
        if (strpos($userAgent, 'Chrome') !== false) return 'Chrome';
        if (strpos($userAgent, 'Firefox') !== false) return 'Firefox';
        if (strpos($userAgent, 'Safari') !== false) return 'Safari';
        if (strpos($userAgent, 'Edge') !== false) return 'Edge';
        if (strpos($userAgent, 'MSIE') !== false || strpos($userAgent, 'Trident') !== false) return 'Internet Explorer';
        return 'Unknown';
    }
}
