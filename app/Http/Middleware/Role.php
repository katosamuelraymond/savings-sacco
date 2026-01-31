<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class Role
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        // Check if user has any of the required roles
        if (!in_array($user->role, $roles)) {
            $roleLabels = array_map(function($role) {
                return match($role) {
                    'head_office_admin' => 'Head Office Admin',
                    'head_office_manager' => 'Head Office Manager',
                    'branch_manager' => 'Branch Manager',
                    'branch_secretary' => 'Branch Secretary',
                    'branch_treasurer' => 'Branch Treasurer',
                    'mobile_treasurer' => 'Mobile Treasurer',
                    'member' => 'Member',
                    default => ucfirst(str_replace('_', ' ', $role)),
                };
            }, $roles);

            // Log unauthorized access attempt
            Log::warning('Unauthorized access attempt', [
                'user_id' => $user->id,
                'user_role' => $user->role,
                'required_roles' => $roles,
                'path' => $request->path(),
                'ip' => $request->ip()
            ]);

            abort(403, 'Unauthorized access. You need to be a ' . implode(' or ', $roleLabels) . '. Your role: ' . $user->role_label);
        }

        return $next($request);
    }
}
