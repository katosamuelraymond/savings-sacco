<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoanApprovalLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'loan_id', 'user_id', 'user_role', 'action',
        'notes', 'approval_level', 'metadata'
    ];

    protected $casts = [
        'metadata' => 'array',
    ];

    const ACTION_SUBMITTED = 'submitted';
    const ACTION_REVIEWED = 'reviewed';
    const ACTION_RECOMMENDED = 'recommended';
    const ACTION_APPROVED = 'approved';
    const ACTION_REJECTED = 'rejected';
    const ACTION_DISBURSED = 'disbursed';
    const ACTION_COMPLETED = 'completed';

    const APPROVAL_BRANCH = 'branch';
    const APPROVAL_REGIONAL = 'regional';
    const APPROVAL_HEAD_OFFICE = 'head_office';

    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function logAction($loanId, $userId, $userRole, $action, $notes = null, $approvalLevel = self::APPROVAL_BRANCH, $metadata = [])
    {
        return self::create([
            'loan_id' => $loanId,
            'user_id' => $userId,
            'user_role' => $userRole,
            'action' => $action,
            'notes' => $notes,
            'approval_level' => $approvalLevel,
            'metadata' => $metadata,
        ]);
    }

    public function getActionLabelAttribute()
    {
        return match($this->action) {
            self::ACTION_SUBMITTED => 'Submitted',
            self::ACTION_REVIEWED => 'Reviewed',
            self::ACTION_RECOMMENDED => 'Recommended',
            self::ACTION_APPROVED => 'Approved',
            self::ACTION_REJECTED => 'Rejected',
            self::ACTION_DISBURSED => 'Disbursed',
            self::ACTION_COMPLETED => 'Completed',
            default => ucfirst($this->action),
        };
    }
}
