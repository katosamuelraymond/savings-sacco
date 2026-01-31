<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SavingsInterest extends Model
{
    use HasFactory;

    protected $fillable = [
        'batch_reference',
        'calculation_date',
        'posting_date',
        'interest_rate',
        'calculation_period',
        'total_members',
        'total_interest',
        'posted_by',
        'status',
        'reversal_reason',
        'reversed_by',
        'reversed_at',
    ];

    protected $casts = [
        'calculation_date' => 'date',
        'posting_date' => 'date',
        'interest_rate' => 'decimal:2',
        'total_interest' => 'decimal:2',
        'reversed_at' => 'datetime',
    ];

    const STATUS_PENDING = 'pending';
    const STATUS_POSTED = 'posted';
    const STATUS_REVERSED = 'reversed';

    const PERIOD_MONTHLY = 'monthly';
    const PERIOD_QUARTERLY = 'quarterly';
    const PERIOD_SEMI_ANNUAL = 'semi_annual';
    const PERIOD_ANNUAL = 'annual';

    // Relationships
    public function postedBy()
    {
        return $this->belongsTo(User::class, 'posted_by');
    }

    public function reversedBy()
    {
        return $this->belongsTo(User::class, 'reversed_by');
    }

    public function transactions()
    {
        return $this->hasMany(Saving::class, 'interest_batch_id');
    }

    // Scopes
    public function scopePosted($query)
    {
        return $query->where('status', self::STATUS_POSTED);
    }

    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    public function scopeReversed($query)
    {
        return $query->where('status', self::STATUS_REVERSED);
    }

    // Business Logic
    public function isPosted()
    {
        return $this->status === self::STATUS_POSTED;
    }

    public function isReversed()
    {
        return $this->status === self::STATUS_REVERSED;
    }
}
