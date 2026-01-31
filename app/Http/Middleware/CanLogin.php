<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CanLogin
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        // Check user status
        switch ($user->status) {
            case 'active':
                // Check if user has login credentials
                if (!$user->canLogin()) {
                    Auth::logout();
                    return redirect()->route('login')
                        ->with('error', 'Your account does not have login access. Please contact your branch.');
                }
                return $next($request);

            case 'pending':
                Auth::logout();
                return redirect()->route('login')
                    ->with('error', 'Your account is pending approval. Please wait for administrator approval.');

            case 'suspended':
                Auth::logout();
                return redirect()->route('login')
                    ->with('error', 'Your account has been suspended. Reason: ' .
                        ($user->suspension_reason ?? 'Contact administrator for details.'));

            case 'inactive':
                Auth::logout();
                return redirect()->route('login')
                    ->with('error', 'Your account is inactive. Please contact administrator.');

            default:
                Auth::logout();
                return redirect()->route('login')
                    ->with('error', 'Your account status is invalid. Please contact administrator.');
        }
    }
}
