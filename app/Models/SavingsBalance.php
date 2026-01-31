<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SavingsBalance extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'branch_id',
        'current_balance',
        'available_balance',
        'total_deposits',
        'total_withdrawals',
        'deposits_at_branch',
        'deposits_via_mobile',
        'withdrawals_at_branch',
        'mtd_deposits',
        'mtd_withdrawals',
        'ytd_deposits',
        'ytd_withdrawals',
        'last_deposit_amount',
        'last_deposit_date',
        'last_deposit_location',
        'last_withdrawal_amount',
        'last_withdrawal_date',
        'last_transaction_date',
        'hold_amount',
        'total_transactions',
        'average_monthly_deposit',
        'accrued_interest',
        'total_interest_earned',
        'last_updated_by',
    ];

    protected $casts = [
        'current_balance' => 'decimal:2',
        'available_balance' => 'decimal:2',
        'total_deposits' => 'decimal:2',
        'total_withdrawals' => 'decimal:2',
        'deposits_at_branch' => 'decimal:2',
        'deposits_via_mobile' => 'decimal:2',
        'withdrawals_at_branch' => 'decimal:2',
        'mtd_deposits' => 'decimal:2',
        'mtd_withdrawals' => 'decimal:2',
        'ytd_deposits' => 'decimal:2',
        'ytd_withdrawals' => 'decimal:2',
        'last_deposit_amount' => 'decimal:2',
        'last_deposit_date' => 'date',
        'last_withdrawal_amount' => 'decimal:2',
        'last_withdrawal_date' => 'date',
        'last_transaction_date' => 'date',
        'hold_amount' => 'decimal:2',
        'average_monthly_deposit' => 'decimal:2',
        'accrued_interest' => 'decimal:2',
        'total_interest_earned' => 'decimal:2',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function lastUpdatedBy()
    {
        return $this->belongsTo(User::class, 'last_updated_by');
    }

    // Complete updateBalance Method
    public function updateBalance()
    {
        $user = $this->user;

        // Get verified and approved transactions
        $savings = $user->savings()
            ->whereIn('status', ['verified', 'approved'])
            ->get();

        // ========== CALCULATE TOTALS ==========
        $this->total_deposits = $savings->where('transaction_type', 'deposit')->sum('amount');
        $this->total_withdrawals = $savings->where('transaction_type', 'withdrawal')->sum('amount');
        $this->current_balance = $this->total_deposits - $this->total_withdrawals;

        // ========== CALCULATE BY LOCATION ==========
        $this->deposits_at_branch = $savings->where('transaction_type', 'deposit')
            ->where('recorded_location', 'branch')->sum('amount');

        $this->deposits_via_mobile = $savings->where('transaction_type', 'deposit')
            ->where('recorded_location', 'mobile')->sum('amount');

        $this->withdrawals_at_branch = $savings->where('transaction_type', 'withdrawal')
            ->where('recorded_location', 'branch')->sum('amount');

        // ========== AVAILABLE BALANCE ==========
        $this->available_balance = max(0, $this->current_balance - $this->hold_amount);

        // ========== LAST TRANSACTION DETAILS ==========
        $lastTransaction = $savings->sortByDesc('transaction_date')->first();
        if ($lastTransaction) {
            $this->last_transaction_date = $lastTransaction->transaction_date;

            if ($lastTransaction->transaction_type === 'deposit') {
                $this->last_deposit_amount = $lastTransaction->amount;
                $this->last_deposit_date = $lastTransaction->transaction_date;
                $this->last_deposit_location = $lastTransaction->recorded_location;
            } else {
                $this->last_withdrawal_amount = $lastTransaction->amount;
                $this->last_withdrawal_date = $lastTransaction->transaction_date;
            }
        }

        // ========== MONTH-TO-DATE (MTD) ==========
        $startOfMonth = now()->startOfMonth();
        $endOfMonth = now()->endOfMonth();

        $this->mtd_deposits = $user->savings()
            ->whereIn('status', ['verified', 'approved'])
            ->where('transaction_type', 'deposit')
            ->whereBetween('transaction_date', [$startOfMonth, $endOfMonth])
            ->sum('amount');

        $this->mtd_withdrawals = $user->savings()
            ->whereIn('status', ['verified', 'approved'])
            ->where('transaction_type', 'withdrawal')
            ->whereBetween('transaction_date', [$startOfMonth, $endOfMonth])
            ->sum('amount');

        // ========== YEAR-TO-DATE (YTD) ==========
        $startOfYear = now()->startOfYear();
        $endOfYear = now()->endOfYear();

        $this->ytd_deposits = $user->savings()
            ->whereIn('status', ['verified', 'approved'])
            ->where('transaction_type', 'deposit')
            ->whereBetween('transaction_date', [$startOfYear, $endOfYear])
            ->sum('amount');

        $this->ytd_withdrawals = $user->savings()
            ->whereIn('status', ['verified', 'approved'])
            ->where('transaction_type', 'withdrawal')
            ->whereBetween('transaction_date', [$startOfYear, $endOfYear])
            ->sum('amount');

        // ========== TOTAL TRANSACTIONS ==========
        $this->total_transactions = $savings->count();

        // ========== AVERAGE MONTHLY DEPOSIT (LAST 6 MONTHS) ==========
        $sixMonthsAgo = now()->subMonths(6);
        $lastSixMonthsDeposits = $user->savings()
            ->whereIn('status', ['verified', 'approved'])
            ->where('transaction_type', 'deposit')
            ->where('transaction_date', '>=', $sixMonthsAgo)
            ->sum('amount');

        $this->average_monthly_deposit = $lastSixMonthsDeposits > 0 ? ($lastSixMonthsDeposits / 6) : 0;

        // ========== UPDATE TIMESTAMP ==========
        $this->last_updated_at = now();
        $this->last_updated_by = auth()->id() ?? null;

        $this->save();

        // ========== ENSURE CONSTRAINTS ==========
        $this->enforceConstraints();
    }

    private function enforceConstraints()
    {
        // Ensure non-negative balances
        if ($this->current_balance < 0) {
            $this->current_balance = 0;
        }

        if ($this->available_balance < 0) {
            $this->available_balance = 0;
        }

        if ($this->hold_amount < 0) {
            $this->hold_amount = 0;
        }

        // Ensure available balance doesn't exceed current balance
        if ($this->available_balance > $this->current_balance) {
            $this->available_balance = $this->current_balance;
        }
    }

    /**
     * Add hold amount (for pending withdrawals)
     */
    public function addHold($amount)
    {
        $this->hold_amount += $amount;
        $this->available_balance = max(0, $this->current_balance - $this->hold_amount);
        $this->save();
    }

    /**
     * Release hold amount (when transaction is verified/rejected)
     */
    public function releaseHold($amount)
    {
        $this->hold_amount = max(0, $this->hold_amount - $amount);
        $this->available_balance = max(0, $this->current_balance - $this->hold_amount);
        $this->save();
    }

    /**
     * Check if user has sufficient available balance
     */
    public function hasSufficientBalance($amount)
    {
        return $this->available_balance >= $amount;
    }

    /**
     * Calculate interest (if applicable)
     */
    public function calculateInterest($interestRate = 5.0)
    {
        // Simple interest calculation
        $interest = ($this->current_balance * $interestRate) / 100;
        $this->accrued_interest += $interest;
        $this->total_interest_earned += $interest;

        // Add interest to balance
        $this->current_balance += $interest;
        $this->available_balance = max(0, $this->current_balance - $this->hold_amount);

        $this->save();

        return $interest;
    }
}
