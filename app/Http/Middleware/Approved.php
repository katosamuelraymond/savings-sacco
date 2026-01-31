<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class Approved
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, $userType = null)
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        // Check if user is approved
        if ($user->status !== 'approved') {
            return redirect()->route('home')
                ->with('error', 'Your account is not approved yet. Current status: ' . $user->status);
        }

        // If specific user type is required
        if ($userType) {
            // Determine user_type from role
            $userTypeFromRole = in_array($user->role, ['admin', 'treasurer', 'secretary']) ? 'staff' : 'member';

            if ($userTypeFromRole !== $userType) {
                abort(403, 'You are not authorized to access this area.');
            }
        }

        return $next($request);
    }
}
