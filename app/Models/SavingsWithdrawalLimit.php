<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SavingsWithdrawalLimit extends Model
{
    use HasFactory;

    protected $fillable = [
        'limit_type',
        'limit_amount',
        'period',
        'user_type',
        'branch_id',
        'status',
        'notes',
    ];

    protected $casts = [
        'limit_amount' => 'decimal:2',
    ];

    const TYPE_DAILY = 'daily';
    const TYPE_WEEKLY = 'weekly';
    const TYPE_MONTHLY = 'monthly';

    const USER_TYPE_ALL = 'all';
    const USER_TYPE_NEW = 'new';
    const USER_TYPE_REGULAR = 'regular';

    const STATUS_ACTIVE = 'active';
    const STATUS_INACTIVE = 'inactive';

    // Relationships
    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }

    public function scopeForUserType($query, $userType)
    {
        return $query->where('user_type', $userType)
                     ->orWhere('user_type', self::USER_TYPE_ALL);
    }

    public function scopeForBranch($query, $branchId)
    {
        return $query->where('branch_id', $branchId)
                     ->orWhereNull('branch_id');
    }
}
