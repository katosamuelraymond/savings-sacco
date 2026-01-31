<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckUserApproval
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        
        if (!$user) {
            return redirect()->route('login');
        }
        
        // Staff (admin, treasurer, secretary) don't need approval
        if ($user->isStaff()) {
            return $next($request);
        }
        
        // Members need approval
        if (!$user->is_approved) {
            auth()->logout();
            return redirect()->route('login')
                ->with('error', 'Your account is pending admin approval. Please wait for approval.');
        }
        
        return $next($request);
    }
}
