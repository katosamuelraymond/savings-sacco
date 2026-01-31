<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckUserActive
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        if ($user->status !== 'active') {
            auth()->logout();

            $message = match($user->status) {
                'suspended' => 'Your account has been suspended. Reason: ' . ($user->suspension_reason ?? 'No reason provided'),
                'pending' => 'Your account is pending approval.',
                'inactive' => 'Your account is inactive.',
                default => 'Your account is ' . $user->status,
            };

            return redirect()->route('login')
                ->with('error', $message);
        }

        return $next($request);
    }
}
