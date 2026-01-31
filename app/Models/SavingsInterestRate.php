<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SavingsInterestRate extends Model
{
    use HasFactory;

    protected $fillable = [
        'rate_name',
        'interest_rate',
        'min_balance',
        'max_balance',
        'calculation_method',
        'status',
        'effective_date',
        'notes',
    ];

    protected $casts = [
        'interest_rate' => 'decimal:2',
        'min_balance' => 'decimal:2',
        'max_balance' => 'decimal:2',
        'effective_date' => 'date',
    ];

    const STATUS_ACTIVE = 'active';
    const STATUS_INACTIVE = 'inactive';

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }

    public function scopeForBalance($query, $balance)
    {
        return $query->where('min_balance', '<=', $balance)
                     ->where(function($q) use ($balance) {
                         $q->where('max_balance', '>=', $balance)
                           ->orWhereNull('max_balance');
                     });
    }
}
