<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TreasurerOnly
{
    public function handle(Request $request, Closure $next, $type = null)
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        // Check if user is a treasurer
        if (!$user->isTreasurer()) {
            abort(403, 'Only treasurers can access this area.');
        }

        // Check specific treasurer type if provided
        if ($type === 'branch' && !$user->isBranchTreasurer()) {
            abort(403, 'Only branch treasurers can access this area.');
        }

        if ($type === 'mobile' && !$user->isMobileTreasurer()) {
            abort(403, 'Only mobile treasurers can access this area.');
        }

        return $next($request);
    }
}
