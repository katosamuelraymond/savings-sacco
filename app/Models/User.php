<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'member_number',
        'first_name',
        'last_name',
        'gender',
        'date_of_birth',
        'email',
        'phone',
        'address',
        'job_type',
        'employment_status',
        'password',
        'next_of_kin_name',
        'next_of_kin_relationship',
        'next_of_kin_contact',
        'next_of_kin_address',
        'national_id_path',
        'profile_picture_path',
        'user_type',
        'membership_type',
        'date_joined',
        'membership_expiry_date',
        'status',
        'is_approved',
        'has_agreed_to_terms',
        'share_balance',
        'savings_balance',
        'loan_balance',
        'approved_by',
        'approved_at',
        'approval_notes',
        'suspension_reason',
        'last_login_at',
        'last_login_ip',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'date_joined' => 'date',
        'membership_expiry_date' => 'date',
        'email_verified_at' => 'datetime',
        'approved_at' => 'datetime',
        'last_login_at' => 'datetime',
        'is_approved' => 'boolean',
        'has_agreed_to_terms' => 'boolean',
        'share_balance' => 'decimal:2',
        'savings_balance' => 'decimal:2',
        'loan_balance' => 'decimal:2',
    ];

    // Relationships
    public function savings()
    {
        return $this->hasMany(Saving::class);
    }

    public function loans()
    {
        return $this->hasMany(Loan::class);
    }

    public function savingsBalance()
    {
        return $this->hasOne(SavingsBalance::class);
    }

    public function meetingAttendances()
    {
        return $this->hasMany(MeetingAttendance::class);
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('is_approved', true);
    }

    public function scopeAdmins($query)
    {
        return $query->where('user_type', 'admin');
    }

    public function scopeMembers($query)
    {
        return $query->where('user_type', 'member');
    }

    public function scopeTreasurers($query)
    {
        return $query->where('user_type', 'treasurer');
    }

    // Helpers
    public function getFullNameAttribute()
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    public function getAgeAttribute()
    {
        return $this->date_of_birth ? $this->date_of_birth->age : null;
    }

    public function isAdmin()
    {
        return in_array($this->user_type, ['admin', 'treasurer', 'secretary']);
    }

    public function isTreasurer()
    {
        return $this->user_type === 'treasurer';
    }

    public function isActive()
    {
        return $this->status === 'active' && $this->is_approved;
    }

    public function canApplyForLoan()
    {
        return $this->isActive() && 
               $this->savings_balance > 0 && 
               $this->loan_balance <= $this->savings_balance * 3; // Example rule
    }

    public function recordLogin($ipAddress)
    {
        $this->update([
            'last_login_at' => now(),
            'last_login_ip' => $ipAddress,
        ]);
    }

    public function approve($approvedBy, $notes = null)
    {
        $this->update([
            'is_approved' => true,
            'status' => 'active',
            'approved_by' => $approvedBy,
            'approved_at' => now(),
            'approval_notes' => $notes,
        ]);
    }

    public function suspend($reason)
    {
        $this->update([
            'status' => 'suspended',
            'suspension_reason' => $reason,
        ]);
    }

    public function activate()
    {
        $this->update([
            'status' => 'active',
            'suspension_reason' => null,
        ]);
    }
    
}