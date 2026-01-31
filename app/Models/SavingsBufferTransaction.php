<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SavingsBufferTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'loan_id', 'loan_repayment_id', 'user_id',
        'amount', 'transaction_type', 'status',
        'notes', 'processed_by'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
    ];

    const TRANSACTION_PAYMENT_COVER = 'payment_cover';
    const TRANSACTION_PARTIAL_COVER = 'partial_cover';

    const STATUS_PENDING = 'pending';
    const STATUS_COMPLETED = 'completed';
    const STATUS_REVERSED = 'reversed';

    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }

    public function repayment()
    {
        return $this->belongsTo(LoanRepayment::class, 'loan_repayment_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function processor()
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    public static function createBufferTransaction($loanId, $userId, $amount, $processorId, $type = self::TRANSACTION_PAYMENT_COVER, $notes = null, $repaymentId = null)
    {
        return self::create([
            'loan_id' => $loanId,
            'loan_repayment_id' => $repaymentId,
            'user_id' => $userId,
            'amount' => $amount,
            'transaction_type' => $type,
            'status' => self::STATUS_COMPLETED,
            'notes' => $notes,
            'processed_by' => $processorId,
        ]);
    }

    public function getTransactionTypeLabelAttribute()
    {
        return match($this->transaction_type) {
            self::TRANSACTION_PAYMENT_COVER => 'Full Payment Cover',
            self::TRANSACTION_PARTIAL_COVER => 'Partial Payment Cover',
            default => ucfirst(str_replace('_', ' ', $this->transaction_type)),
        };
    }
}
