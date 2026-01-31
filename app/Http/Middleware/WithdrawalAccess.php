<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WithdrawalAccess
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        // Only branch treasurers can process withdrawals
        if (!$user->canRecordWithdrawal()) {
            abort(403, 'Only branch treasurers can process withdrawals. Mobile treasurers can only record deposits.');
        }

        return $next($request);
    }
}
