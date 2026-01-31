<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CashReconciliation extends Model
{
    use HasFactory;

    protected $fillable = [
        'cash_drawer_id',
        'reconciliation_date',
        'opening_balance',
        'closing_balance',
        'expected_balance',
        'variance',
        'variance_reason',
        'verified_by',
        'verified_at',
        'status', // 'pending', 'verified', 'adjusted'
        'notes',
        'adjustment_entry_id',
    ];

    protected $casts = [
        'reconciliation_date' => 'date',
        'opening_balance' => 'decimal:2',
        'closing_balance' => 'decimal:2',
        'expected_balance' => 'decimal:2',
        'variance' => 'decimal:2',
        'verified_at' => 'datetime',
    ];

    // Relationships
    public function cashDrawer()
    {
        return $this->belongsTo(CashDrawer::class);
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function adjustmentEntry()
    {
        return $this->belongsTo(CashMovement::class, 'adjustment_entry_id');
    }

    public function cashMovements()
    {
        return $this->hasMany(CashMovement::class, 'date', 'reconciliation_date')
            ->where('cash_drawer_id', $this->cash_drawer_id);
    }

    // Scopes
    public function scopeToday($query)
    {
        return $query->whereDate('reconciliation_date', today());
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeVerified($query)
    {
        return $query->where('status', 'verified');
    }

    public function scopeWithVariance($query)
    {
        return $query->where('variance', '!=', 0);
    }

    // Helpers
    public function calculateExpectedBalance()
    {
        $cashIn = $this->cashMovements()->where('movement_type', 'in')->sum('amount');
        $cashOut = $this->cashMovements()->where('movement_type', 'out')->sum('amount');

        return $this->opening_balance + $cashIn - $cashOut;
    }

    public function performReconciliation($closingBalance, $userId)
    {
        $this->update([
            'closing_balance' => $closingBalance,
            'expected_balance' => $this->calculateExpectedBalance(),
            'variance' => $closingBalance - $this->calculateExpectedBalance(),
            'verified_by' => $userId,
            'verified_at' => now(),
            'status' => 'verified',
        ]);

        // Update cash drawer balance
        $this->cashDrawer->update([
            'current_balance' => $closingBalance,
            'last_reconciled_at' => now(),
        ]);

        // If variance exists, create adjustment entry
        if ($this->variance != 0) {
            $this->createAdjustmentEntry();
        }
    }

    private function createAdjustmentEntry()
    {
        $adjustment = CashMovement::create([
            'cash_drawer_id' => $this->cash_drawer_id,
            'amount' => abs($this->variance),
            'movement_type' => $this->variance > 0 ? 'in' : 'out',
            'reference' => 'ADJ-' . $this->id,
            'description' => 'Reconciliation adjustment: ' . $this->variance_reason,
            'date' => $this->reconciliation_date,
            'treasurer_id' => $this->verified_by,
            'notes' => 'Auto-generated from reconciliation #' . $this->id,
            'status' => 'verified',
        ]);

        $this->update(['adjustment_entry_id' => $adjustment->id]);
    }

    public function isBalanced()
    {
        return $this->variance == 0;
    }

    public function getVariancePercentage()
    {
        if ($this->expected_balance == 0) return 0;
        return ($this->variance / $this->expected_balance) * 100;
    }

    public function getTotalCashIn()
    {
        return $this->cashMovements()->where('movement_type', 'in')->sum('amount');
    }

    public function getTotalCashOut()
    {
        return $this->cashMovements()->where('movement_type', 'out')->sum('amount');
    }
}
