<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PenaltyWaiver extends Model
{
    use HasFactory;

    protected $fillable = [
        'loan_id', 'loan_repayment_id', 'original_penalty',
        'waived_amount', 'remaining_penalty', 'waiver_type',
        'reason', 'reason_details', 'approved_by',
        'approval_level', 'approval_notes'
    ];

    protected $casts = [
        'original_penalty' => 'decimal:2',
        'waived_amount' => 'decimal:2',
        'remaining_penalty' => 'decimal:2',
    ];

    const WAIVER_FULL = 'full';
    const WAIVER_PARTIAL = 'partial';
    const WAIVER_REDUCTION = 'reduction';

    const REASON_SICKNESS = 'sickness';
    const REASON_FUNERAL = 'funeral';
    const REASON_ACCIDENT = 'accident';
    const REASON_FLOODS = 'floods';
    const REASON_BUSINESS_LOSS = 'business_loss';
    const REASON_FAMILY_EMERGENCY = 'family_emergency';
    const REASON_OTHER = 'other';

    const APPROVAL_BRANCH = 'branch';
    const APPROVAL_HEAD_OFFICE = 'head_office';

    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }

    public function repayment()
    {
        return $this->belongsTo(LoanRepayment::class, 'loan_repayment_id');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function getWaiverTypeLabelAttribute()
    {
        return match($this->waiver_type) {
            self::WAIVER_FULL => 'Full Waiver',
            self::WAIVER_PARTIAL => 'Partial Waiver',
            self::WAIVER_REDUCTION => 'Reduction',
            default => ucfirst($this->waiver_type),
        };
    }

    public function getReasonLabelAttribute()
    {
        return match($this->reason) {
            self::REASON_SICKNESS => 'Sickness',
            self::REASON_FUNERAL => 'Funeral',
            self::REASON_ACCIDENT => 'Accident',
            self::REASON_FLOODS => 'Floods',
            self::REASON_BUSINESS_LOSS => 'Business Loss',
            self::REASON_FAMILY_EMERGENCY => 'Family Emergency',
            self::REASON_OTHER => 'Other',
            default => ucfirst($this->reason),
        };
    }

    public static function createWaiver($loanId, $data, $approverId)
    {
        return self::create([
            'loan_id' => $loanId,
            'loan_repayment_id' => $data['loan_repayment_id'] ?? null,
            'original_penalty' => $data['original_penalty'],
            'waived_amount' => $data['waived_amount'],
            'remaining_penalty' => $data['original_penalty'] - $data['waived_amount'],
            'waiver_type' => $data['waived_amount'] == $data['original_penalty'] ? self::WAIVER_FULL : self::WAIVER_PARTIAL,
            'reason' => $data['reason'],
            'reason_details' => $data['reason_details'],
            'approved_by' => $approverId,
            'approval_level' => $data['approval_level'] ?? self::APPROVAL_BRANCH,
            'approval_notes' => $data['approval_notes'],
        ]);
    }
}
