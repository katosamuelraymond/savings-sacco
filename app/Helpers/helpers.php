<?php

use Illuminate\Support\Facades\Log;

if (!function_exists('getLoanStatusColor')) {
    function getLoanStatusColor($status)
    {
        return match($status) {
            'active' => 'success',
            'approved' => 'info',
            'pending' => 'warning',
            'defaulted' => 'danger',
            'completed' => 'secondary',
            default => 'secondary'
        };
    }
}

if (!function_exists('getLoanStatusIcon')) {
    function getLoanStatusIcon($status)
    {
        return match($status) {
            'active' => 'check-circle',
            'approved' => 'thumbs-up',
            'pending' => 'clock',
            'defaulted' => 'exclamation-triangle',
            'completed' => 'flag-checkered',
            default => 'question-circle'
        };
    }
}

if (!function_exists('getActivityColor')) {
    function getActivityColor($type)
    {
        return match($type) {
            'deposit' => 'success',
            'withdrawal' => 'warning',
            'loan_disbursement' => 'info',
            'repayment' => 'primary',
            'expense' => 'danger',
            default => 'secondary'
        };
    }
}

if (!function_exists('getActivityIcon')) {
    function getActivityIcon($type)
    {
        return match($type) {
            'deposit' => 'plus-circle',
            'withdrawal' => 'minus-circle',
            'loan_disbursement' => 'hand-holding-usd',
            'repayment' => 'credit-card',
            'expense' => 'receipt',
            default => 'exchange-alt'
        };
    }
}

if (!function_exists('calculatePerformanceScore')) {
    function calculatePerformanceScore($branch)
    {
        $score = 0;

        // Based on savings per member
        $members = $branch->members_count ?? 1;
        $savings = $branch->total_savings ?? 0;

        if ($members > 0) {
            $savingsPerMember = $savings / $members;
            $score += min($savingsPerMember / 100000, 50); // Max 50 points for savings
        }

        // Based on having a manager
        if ($branch->manager_id) {
            $score += 20; // 20 points for having a manager
        }

        // Based on branch status
        if ($branch->status === 'active') {
            $score += 30; // 30 points for being active
        }

        return min(round($score), 100);
    }
}

if (!function_exists('getRoleColor')) {
    function getRoleColor($role)
    {
        return match($role) {
            'admin' => 'danger',
            'manager' => 'primary',
            'head-office' => 'success',
            'staff' => 'info',
            'member' => 'secondary',
            default => 'secondary'
        };
    }
}

if (!function_exists('getRoleIcon')) {
    function getRoleIcon($role)
    {
        return match($role) {
            'admin' => 'user-shield',
            'manager' => 'user-tie',
            'head-office' => 'building',
            'staff' => 'user-cog',
            'member' => 'user',
            default => 'user'
        };
    }
}

if (!function_exists('getUserStatusColor')) {
    function getUserStatusColor($status)
    {
        return match($status) {
            'active' => 'success',
            'inactive' => 'secondary',
            'suspended' => 'warning',
            'pending' => 'info',
            default => 'secondary'
        };
    }
}

if (!function_exists('getUserStatusIcon')) {
    function getUserStatusIcon($status)
    {
        return match($status) {
            'active' => 'check-circle',
            'inactive' => 'times-circle',
            'suspended' => 'ban',
            'pending' => 'clock',
            default => 'question-circle'
        };
    }
}


if (!function_exists('getStatusColor')) {
    function getStatusColor($status)
    {
        return match(strtolower($status)) {
            'active' => 'success',
            'inactive' => 'secondary',
            'pending' => 'warning',
            'suspended' => 'danger',
            'approved' => 'info',
            'rejected' => 'dark',
            default => 'secondary'
        };
    }
}

if (!function_exists('getStatusIcon')) {
    function getStatusIcon($status)
    {
        return match(strtolower($status)) {
            'active' => 'check-circle',
            'inactive' => 'times-circle',
            'pending' => 'clock',
            'suspended' => 'ban',
            'approved' => 'thumbs-up',
            'rejected' => 'thumbs-down',
            default => 'question-circle'
        };
    }
}

if (!function_exists('logUserActivity')) {
    function logUserActivity($user, $type, $action, $description = null, $data = null, $loggable = null, $reference = null)
    {
        try {
            return $user->createActivityLog($type, $action, $description, $data, $loggable, $reference);
        } catch (\Exception $e) {
            Log::error('Failed to log activity: ' . $e->getMessage());
            return null;
        }
    }
}

if (!function_exists('logUserLogin')) {
    function logUserLogin($user)
    {
        return logUserActivity(
            $user,
            'login',
            'User Login',
            "User logged into the system from IP: " . request()->ip(),
            [
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'browser' => getBrowserFromUserAgent(request()->userAgent())
            ]
        );
    }
}

if (!function_exists('logUserUpdate')) {
    function logUserUpdate($user, $oldData, $newData, $changedBy = null)
    {
        $changes = [];
        foreach ($newData as $key => $value) {
            if (isset($oldData[$key]) && $oldData[$key] != $value) {
                $changes[$key] = [
                    'old' => $oldData[$key],
                    'new' => $value
                ];
            }
        }

        if (empty($changes)) {
            return null;
        }

        $changedByName = $changedBy ? $changedBy->full_name : 'System';

        return logUserActivity(
            $changedBy ?? $user,
            'profile_update',
            'Profile Updated',
            "User profile was updated by {$changedByName}",
            ['changes' => $changes],
            $user
        );
    }
}

if (!function_exists('logUserStatusChange')) {
    function logUserStatusChange($user, $oldStatus, $newStatus, $reason = null, $changedBy = null)
    {
        $changedByName = $changedBy ? $changedBy->full_name : 'System';

        return logUserActivity(
            $changedBy ?? $user,
            'system',
            'Status Changed',
            "User status changed from {$oldStatus} to {$newStatus} by {$changedByName}",
            [
                'old_status' => $oldStatus,
                'new_status' => $newStatus,
                'reason' => $reason
            ],
            $user
        );
    }
}

if (!function_exists('logUserPasswordReset')) {
    function logUserPasswordReset($user, $resetBy = null)
    {
        $resetByName = $resetBy ? $resetBy->full_name : 'System';

        return logUserActivity(
            $resetBy ?? $user,
            'password_reset',
            'Password Reset',
            "Password was reset by {$resetByName}",
            null,
            $user
        );
    }
}

if (!function_exists('logUserCreation')) {
    function logUserCreation($user, $createdBy = null)
    {
        $createdByName = $createdBy ? $createdBy->full_name : 'System';

        return logUserActivity(
            $createdBy ?? $user,
            'system',
            'User Created',
            "User account was created by {$createdByName}",
            [
                'role' => $user->role,
                'status' => $user->status,
                'staff_id' => $user->staff_id,
                'member_number' => $user->member_number
            ],
            $user
        );
    }
}

if (!function_exists('logUserDeletion')) {
    function logUserDeletion($user, $deletedBy)
    {
        return logUserActivity(
            $deletedBy,
            'system',
            'User Deleted',
            "User {$user->full_name} was deleted by {$deletedBy->full_name}",
            [
                'deleted_user_id' => $user->id,
                'deleted_user_name' => $user->full_name,
                'deleted_user_role' => $user->role
            ],
            $user
        );
    }
}

if (!function_exists('getBrowserFromUserAgent')) {
    function getBrowserFromUserAgent($userAgent)
    {
        if (strpos($userAgent, 'Chrome') !== false) return 'Chrome';
        if (strpos($userAgent, 'Firefox') !== false) return 'Firefox';
        if (strpos($userAgent, 'Safari') !== false) return 'Safari';
        if (strpos($userAgent, 'Edge') !== false) return 'Edge';
        if (strpos($userAgent, 'MSIE') !== false || strpos($userAgent, 'Trident') !== false) return 'Internet Explorer';
        return 'Unknown';
    }}
