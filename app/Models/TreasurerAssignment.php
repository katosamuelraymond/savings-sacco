<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TreasurerAssignment extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'treasurer_id',
        'branch_id',
        'assignment_type',
        'zone',
        'max_cash_limit',
        'status',
        'assignment_start_date',
        'assignment_end_date',
        'assigned_by',
        'assignment_notes',
    ];

    protected $casts = [
        'max_cash_limit' => 'decimal:2',
        'assignment_start_date' => 'date',
        'assignment_end_date' => 'date',
    ];

    // Constants
    const TYPE_OFFICE_DUTY = 'office_duty';
    const TYPE_MOBILE_COLLECTION = 'mobile_collection';

    const STATUS_ACTIVE = 'active';
    const STATUS_ON_LEAVE = 'on_leave';
    const STATUS_SUSPENDED = 'suspended';

    // Relationships
    public function treasurer()
    {
        return $this->belongsTo(User::class, 'treasurer_id');
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function assignedBy()
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }

    public function scopeOfficeDuty($query)
    {
        return $query->where('assignment_type', self::TYPE_OFFICE_DUTY);
    }

    public function scopeMobileCollection($query)
    {
        return $query->where('assignment_type', self::TYPE_MOBILE_COLLECTION);
    }

    public function scopeForTreasurer($query, $treasurerId)
    {
        return $query->where('treasurer_id', $treasurerId);
    }

    public function scopeForBranch($query, $branchId)
    {
        return $query->where('branch_id', $branchId);
    }

    // Business Logic Methods
    public function isActive()
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    public function isOfficeDuty()
    {
        return $this->assignment_type === self::TYPE_OFFICE_DUTY;
    }

    public function isMobileCollection()
    {
        return $this->assignment_type === self::TYPE_MOBILE_COLLECTION;
    }

    public function canRecordWithdrawal()
    {
        return $this->isOfficeDuty() && $this->isActive();
    }

    public function getTodayCollections()
    {
        if (!$this->isMobileCollection()) {
            return collect();
        }

        return Saving::where('recorded_by', $this->treasurer_id)
            ->whereDate('transaction_date', today())
            ->where('recorded_location', 'mobile')
            ->whereIn('status', ['verified', 'approved'])
            ->get();
    }

    public function getTodayCollectionTotal()
    {
        return $this->getTodayCollections()->sum('amount');
    }

    public function isWithinCashLimit($amount)
    {
        if ($this->max_cash_limit <= 0) {
            return true; // No limit set
        }

        $todayTotal = $this->getTodayCollectionTotal();
        return ($todayTotal + $amount) <= $this->max_cash_limit;
    }

    // Create new assignment
    public static function assignTreasurer($data)
    {
        // Check if treasurer already has active assignment
        $existingAssignment = self::where('treasurer_id', $data['treasurer_id'])
            ->where('status', self::STATUS_ACTIVE)
            ->first();

        if ($existingAssignment) {
            // Deactivate existing assignment
            $existingAssignment->update(['status' => self::STATUS_SUSPENDED]);
        }

        return self::create([
            'treasurer_id' => $data['treasurer_id'],
            'branch_id' => $data['branch_id'],
            'assignment_type' => $data['assignment_type'],
            'zone' => $data['zone'] ?? null,
            'max_cash_limit' => $data['max_cash_limit'] ?? 0,
            'status' => self::STATUS_ACTIVE,
            'assignment_start_date' => $data['assignment_start_date'] ?? now(),
            'assignment_end_date' => $data['assignment_end_date'] ?? null,
            'assigned_by' => auth()->id(),
            'assignment_notes' => $data['assignment_notes'] ?? null,
        ]);
    }

    // End assignment
    public function endAssignment($notes = null)
    {
        $this->update([
            'status' => self::STATUS_SUSPENDED,
            'assignment_end_date' => now(),
            'assignment_notes' => $this->assignment_notes . ( $notes ? "\nEnded: " . $notes : ''),
        ]);
    }

    // Accessors for UI
    public function getStatusBadgeAttribute()
    {
        return match($this->status) {
            self::STATUS_ACTIVE => '<span class="badge bg-success">Active</span>',
            self::STATUS_ON_LEAVE => '<span class="badge bg-warning">On Leave</span>',
            self::STATUS_SUSPENDED => '<span class="badge bg-secondary">Suspended</span>',
            default => '<span class="badge bg-secondary">' . $this->status . '</span>',
        };
    }

    public function getTypeBadgeAttribute()
    {
        return match($this->assignment_type) {
            self::TYPE_OFFICE_DUTY => '<span class="badge bg-primary">Office Duty</span>',
            self::TYPE_MOBILE_COLLECTION => '<span class="badge bg-info">Mobile Collection</span>',
            default => '<span class="badge bg-secondary">' . $this->assignment_type . '</span>',
        };
    }
}
