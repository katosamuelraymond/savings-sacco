<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CashDrawer extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'branch_id',
        'drawer_number',
        'drawer_name',
        'assigned_to',
        'opening_balance',
        'current_balance',
        'status', // 'open', 'closed', 'locked'
        'opened_at',
        'closed_at',
        'opened_by',
        'closed_by',
        'last_reconciled_at',
    ];

    protected $casts = [
        'opening_balance' => 'decimal:2',
        'current_balance' => 'decimal:2',
        'opened_at' => 'datetime',
        'closed_at' => 'datetime',
        'last_reconciled_at' => 'datetime',
    ];

    // Relationships
    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function assignedUser()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function opener()
    {
        return $this->belongsTo(User::class, 'opened_by');
    }

    public function closer()
    {
        return $this->belongsTo(User::class, 'closed_by');
    }

    public function cashMovements()
    {
        return $this->hasMany(CashMovement::class);
    }

    // Scopes
    public function scopeOpen($query)
    {
        return $query->where('status', 'open');
    }

    public function scopeAssignedTo($query, $userId)
    {
        return $query->where('assigned_to', $userId);
    }

    // Helpers
    public function openDrawer($userId, $openingBalance = 0)
    {
        $this->update([
            'status' => 'open',
            'assigned_to' => $userId,
            'opening_balance' => $openingBalance,
            'current_balance' => $openingBalance,
            'opened_at' => now(),
            'opened_by' => $userId,
        ]);
    }

    public function closeDrawer($userId, $closingBalance = null)
    {
        $this->update([
            'status' => 'closed',
            'current_balance' => $closingBalance ?? $this->current_balance,
            'closed_at' => now(),
            'closed_by' => $userId,
        ]);
    }

    // In your CashDrawer model
public function recordMovement($amount, $type, $reference, $description, $treasurerId = null)
{
    $treasurerId = $treasurerId ?? auth()->id();

    $movement = CashMovement::create([
        'cash_drawer_id' => $this->id,
        'treasurer_id' => $treasurerId,
        'transaction_type' => $type,
        'amount' => $amount,
        'balance_before' => $this->current_balance,
        'balance_after' => $type === 'in'
            ? $this->current_balance + $amount
            : $this->current_balance - $amount,
        'reference' => $reference,
        'description' => $description,
        'date' => now(),
    ]);

    // Update drawer balance
    if ($type === 'in') {
        $this->increment('current_balance', $amount);
    } else {
        $this->decrement('current_balance', $amount);
    }

    return $movement;
}

    public function getExpectedBalance()
    {
        $totalIn = $this->cashMovements()->where('movement_type', 'in')->sum('amount');
        $totalOut = $this->cashMovements()->where('movement_type', 'out')->sum('amount');

        return $this->opening_balance + $totalIn - $totalOut;
    }

    public function hasVariance()
    {
        return $this->current_balance != $this->getExpectedBalance();
    }

    public function getVariance()
    {
        return $this->current_balance - $this->getExpectedBalance();
    }
}
