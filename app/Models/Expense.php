<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class Expense extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'expense_number',
        'category_id',
        'amount',
        'description',
        'expense_date',
        'payment_method',
        'paid_to',
        'paid_by',
        'approved_by',
        'approved_at',
        'status',
        'rejection_reason',
        'priority', // 'normal', 'urgent', 'emergency'
        'budget_code',
        'fiscal_year',
        'receipt_path',
        'attachments_count',
        'notes',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'expense_date' => 'date',
        'approved_at' => 'datetime',
        'attachments_count' => 'integer',
    ];

    // Status constants
    const STATUS_DRAFT = 'draft';
    const STATUS_PENDING_APPROVAL = 'pending_approval';
    const STATUS_APPROVED = 'approved';
    const STATUS_REJECTED = 'rejected';
    const STATUS_PAID = 'paid';
    const STATUS_CANCELLED = 'cancelled';

    // Priority constants
    const PRIORITY_NORMAL = 'normal';
    const PRIORITY_URGENT = 'urgent';
    const PRIORITY_EMERGENCY = 'emergency';

    // Relationships
    public function category()
    {
        return $this->belongsTo(ExpenseCategory::class, 'category_id');
    }

    public function payer()
    {
        return $this->belongsTo(User::class, 'paid_by');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function attachments()
    {
        return $this->hasMany(ExpenseAttachment::class);
    }

    public function cashMovement()
    {
        return $this->morphOne(CashMovement::class, 'transaction');
    }

    // Scopes
    public function scopePendingApproval($query)
    {
        return $query->where('status', self::STATUS_PENDING_APPROVAL);
    }

    public function scopeApproved($query)
    {
        return $query->where('status', self::STATUS_APPROVED);
    }

    public function scopePaid($query)
    {
        return $query->where('status', self::STATUS_PAID);
    }

    public function scopeThisMonth($query)
    {
        return $query->whereMonth('expense_date', now()->month)
            ->whereYear('expense_date', now()->year);
    }

    public function scopeByCategory($query, $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }

    public function scopeUrgent($query)
    {
        return $query->where('priority', self::PRIORITY_URGENT);
    }

    public function scopeEmergency($query)
    {
        return $query->where('priority', self::PRIORITY_EMERGENCY);
    }

    public function scopeOverBudget($query)
    {
        return $query->whereHas('category.budget', function($q) {
            $q->whereColumn('expenses.amount', '>', 'budgets.remaining_amount');
        });
    }

    // Helpers
    public function submitForApproval()
    {
        $this->update([
            'status' => self::STATUS_PENDING_APPROVAL,
            'expense_number' => $this->generateExpenseNumber(),
        ]);
    }

    public function approve($approvedBy)
    {
        DB::transaction(function () use ($approvedBy) {
            $this->update([
                'status' => self::STATUS_APPROVED,
                'approved_by' => $approvedBy,
                'approved_at' => now(),
            ]);

            // Check if within budget
            $this->checkBudget();
        });
    }

    public function reject($reason)
    {
        $this->update([
            'status' => self::STATUS_REJECTED,
            'rejection_reason' => $reason,
        ]);
    }

    public function markAsPaid($paymentMethod, $paidBy)
    {
        DB::transaction(function () use ($paymentMethod, $paidBy) {
            $this->update([
                'status' => self::STATUS_PAID,
                'payment_method' => $paymentMethod,
                'paid_by' => $paidBy,
            ]);

            // Record cash movement if paid by cash
            if ($paymentMethod === 'cash') {
                $this->recordCashMovement();
            }

            // Update budget spent
            $this->updateBudgetSpent();
        });
    }

    private function generateExpenseNumber()
    {
        $year = now()->format('Y');
        $month = now()->format('m');
        $sequence = Expense::whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->count() + 1;

        return "EXP-{$year}{$month}-" . str_pad($sequence, 4, '0', STR_PAD_LEFT);
    }

    private function checkBudget()
    {
        if (!$this->category || !$this->category->budget) return;

        $budget = $this->category->budget;
        $remaining = $budget->amount - $budget->actual_spent;

        if ($this->amount > $remaining) {
            // Log budget overrun
            BudgetOverrun::create([
                'expense_id' => $this->id,
                'budget_id' => $budget->id,
                'overrun_amount' => $this->amount - $remaining,
                'status' => 'pending',
            ]);
        }
    }

    private function recordCashMovement()
    {
        CashMovement::create([
            'transaction_id' => $this->id,
            'transaction_type' => self::class,
            'amount' => $this->amount,
            'movement_type' => 'out',
            'reference' => $this->expense_number,
            'description' => 'Expense payment: ' . $this->description,
            'date' => $this->expense_date,
            'treasurer_id' => $this->paid_by,
            'notes' => 'Expense payment',
            'status' => 'verified',
        ]);
    }

    private function updateBudgetSpent()
    {
        if ($this->category && $this->category->budget) {
            $this->category->budget->increment('actual_spent', $this->amount);
        }
    }

    public function isPendingApproval()
    {
        return $this->status === self::STATUS_PENDING_APPROVAL;
    }

    public function isApproved()
    {
        return $this->status === self::STATUS_APPROVED;
    }

    public function isPaid()
    {
        return $this->status === self::STATUS_PAID;
    }

    public function isRejected()
    {
        return $this->status === self::STATUS_REJECTED;
    }

    public function isUrgent()
    {
        return $this->priority === self::PRIORITY_URGENT;
    }

    public function isEmergency()
    {
        return $this->priority === self::PRIORITY_EMERGENCY;
    }

    public function getStatusBadge()
    {
        return match($this->status) {
            self::STATUS_DRAFT => '<span class="badge bg-secondary">Draft</span>',
            self::STATUS_PENDING_APPROVAL => '<span class="badge bg-warning">Pending Approval</span>',
            self::STATUS_APPROVED => '<span class="badge bg-info">Approved</span>',
            self::STATUS_PAID => '<span class="badge bg-success">Paid</span>',
            self::STATUS_REJECTED => '<span class="badge bg-danger">Rejected</span>',
            self::STATUS_CANCELLED => '<span class="badge bg-dark">Cancelled</span>',
            default => '<span class="badge bg-secondary">' . $this->status . '</span>',
        };
    }

    public function getPriorityBadge()
    {
        return match($this->priority) {
            self::PRIORITY_NORMAL => '<span class="badge bg-success">Normal</span>',
            self::PRIORITY_URGENT => '<span class="badge bg-warning">Urgent</span>',
            self::PRIORITY_EMERGENCY => '<span class="badge bg-danger">Emergency</span>',
            default => '<span class="badge bg-secondary">' . $this->priority . '</span>',
        };
    }
}
