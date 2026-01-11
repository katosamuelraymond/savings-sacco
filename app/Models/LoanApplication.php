<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LoanApplication extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'loan_product_id',
        'application_number',
        'requested_amount',
        'requested_tenure',
        'approved_amount',
        'approved_tenure',
        'interest_rate',
        'monthly_repayment',
        'total_repayment',
        'purpose',
        'repayment_plan',
        'collateral_description',
        'guarantors',
        'status',
        'reviewed_by',
        'approved_by',
        'submitted_at',
        'reviewed_at',
        'approved_at',
        'disbursed_at',
        'applicant_notes',
        'reviewer_notes',
        'approval_notes',
        'rejection_reason',
        'application_form_path',
        'supporting_documents_path',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'guarantors' => 'array',
        'requested_amount' => 'decimal:2',
        'approved_amount' => 'decimal:2',
        'interest_rate' => 'decimal:2',
        'monthly_repayment' => 'decimal:2',
        'total_repayment' => 'decimal:2',
        'submitted_at' => 'datetime',
        'reviewed_at' => 'datetime',
        'approved_at' => 'datetime',
        'disbursed_at' => 'datetime',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function loanProduct()
    {
        return $this->belongsTo(LoanProduct::class);
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'submitted');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    // Helpers
    public function isPending()
    {
        return $this->status === 'submitted';
    }

    public function isApproved()
    {
        return $this->status === 'approved';
    }

    public function isRejected()
    {
        return $this->status === 'rejected';
    }

    // public function getStatusBadgeClass()
    // {
    //     return match($this->status) {
    //         'approved' => 'success',
    //         'rejected' => 'danger',
    //         'submitted' => 'warning',
    //         'under_review' => 'info',
    //         'disbursed' => 'primary',
    //         default => 'secondary'
    //     };
    // }
}