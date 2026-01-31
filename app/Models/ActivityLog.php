<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class ActivityLog extends Model
{
    protected $fillable = [
        'user_id',
        'type',
        'action',
        'description',
        'data',
        'ip_address',
        'user_agent',
        'location',
        'loggable_id',
        'loggable_type',
        'reference_number',
        'created_at'
    ];

    protected $casts = [
        'data' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    protected $appends = ['icon', 'color', 'time_ago', 'formatted_time', 'formatted_date'];

    /**
     * Get the user who performed the activity
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the related model
     */
    public function loggable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Get activity icon
     */
    public function getIconAttribute(): string
    {
        return match($this->type) {
            'login' => 'sign-in-alt',
            'profile_update' => 'user-edit',
            'transaction' => 'exchange-alt',
            'deposit' => 'plus-circle',
            'withdrawal' => 'minus-circle',
            'loan_application' => 'hand-holding-usd',
            'loan_approval' => 'check-circle',
            'loan_disbursement' => 'money-check-alt',
            'loan_repayment' => 'credit-card',
            'password_reset' => 'key',
            'user_approval' => 'user-check',
            'user_suspension' => 'ban',
            'system' => 'cog',
            default => 'history'
        };
    }

    /**
     * Get activity color
     */
    public function getColorAttribute(): string
    {
        return match($this->type) {
            'login', 'user_approval', 'loan_approval' => 'success',
            'profile_update', 'system' => 'info',
            'transaction', 'deposit', 'withdrawal' => 'primary',
            'loan_application', 'loan_disbursement' => 'warning',
            'loan_repayment' => 'success',
            'user_suspension' => 'danger',
            'password_reset' => 'dark',
            default => 'secondary'
        };
    }

    /**
     * Get time ago
     */
    public function getTimeAgoAttribute(): string
    {
        return $this->created_at->diffForHumans();
    }

    /**
     * Get formatted time
     */
    public function getFormattedTimeAttribute(): string
    {
        return $this->created_at->format('h:i A');
    }

    /**
     * Get formatted date
     */
    public function getFormattedDateAttribute(): string
    {
        if ($this->created_at->isToday()) {
            return 'Today';
        } elseif ($this->created_at->isYesterday()) {
            return 'Yesterday';
        } else {
            return $this->created_at->format('M d, Y');
        }
    }

    /**
     * Scope for filtering by type
     */
    public function scopeOfType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope for user activities
     */
    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope for loggable
     */
    public function scopeForLoggable($query, $loggableId, $loggableType)
    {
        return $query->where('loggable_id', $loggableId)
                    ->where('loggable_type', $loggableType);
    }

    /**
     * Get activity types for dropdown
     */
    public static function getActivityTypes(): array
    {
        return [
            'login' => 'Login',
            'profile_update' => 'Profile Update',
            'transaction' => 'Transaction',
            'deposit' => 'Deposit',
            'withdrawal' => 'Withdrawal',
            'loan_application' => 'Loan Application',
            'loan_approval' => 'Loan Approval',
            'loan_disbursement' => 'Loan Disbursement',
            'loan_repayment' => 'Loan Repayment',
            'password_reset' => 'Password Reset',
            'user_approval' => 'User Approval',
            'user_suspension' => 'User Suspension',
            'system' => 'System Action'
        ];
    }
}
