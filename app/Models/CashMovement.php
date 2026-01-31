<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CashMovement extends Model
{
    use HasFactory;

    protected $fillable = [
        'transaction_id',
        'transaction_type',
        'amount',
        'date',
        'reference',
        'description',
        'movement_type', // 'in', 'out', 'transfer'
        'cash_drawer_id',
        'treasurer_id',
        'witness_id',
        'verified_by',
        'verified_at',
        'notes',
        'status', // 'pending', 'verified', 'adjusted'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'date' => 'date',
        'verified_at' => 'datetime',
    ];

    // Relationships
    public function transaction()
    {
        return $this->morphTo();
    }

    public function cashDrawer()
    {
        return $this->belongsTo(CashDrawer::class);
    }

    public function treasurer()
    {
        return $this->belongsTo(User::class, 'treasurer_id');
    }

    public function witness()
    {
        return $this->belongsTo(User::class, 'witness_id');
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    // Scopes
    public function scopeCashIn($query)
    {
        return $query->where('movement_type', 'in');
    }

    public function scopeCashOut($query)
    {
        return $query->where('movement_type', 'out');
    }

    public function scopeToday($query)
    {
        return $query->whereDate('date', today());
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeVerified($query)
    {
        return $query->where('status', 'verified');
    }

    // Helpers
    public function isCashIn()
    {
        return $this->movement_type === 'in';
    }

    public function isCashOut()
    {
        return $this->movement_type === 'out';
    }

    public function isPending()
    {
        return $this->status === 'pending';
    }

    public function markAsVerified($verifiedBy)
    {
        $this->update([
            'status' => 'verified',
            'verified_by' => $verifiedBy,
            'verified_at' => now(),
        ]);
    }
}
