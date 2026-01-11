<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SavingsBalance extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'current_balance',
        'total_deposits',
        'total_withdrawals',
        'last_transaction_date',
    ];

    protected $casts = [
        'current_balance' => 'decimal:2',
        'total_deposits' => 'decimal:2',
        'total_withdrawals' => 'decimal:2',
        'last_transaction_date' => 'date',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Helpers
    public function updateBalance()
    {
        $savings = $this->user->savings;
        
        $this->total_deposits = $savings->where('transaction_type', 'deposit')->sum('amount');
        $this->total_withdrawals = $savings->where('transaction_type', 'withdrawal')->sum('amount');
        $this->current_balance = $this->total_deposits - $this->total_withdrawals;
        $this->last_transaction_date = $savings->max('transaction_date');
        
        $this->save();
    }
}