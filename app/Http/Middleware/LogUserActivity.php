<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class LogUserActivity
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
        // Log user activity here if needed
        // Example: track page visits, actions, etc.
        
        return $next($request);
    }
}
