<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guarantor extends Model
{
    use HasFactory;

    protected $fillable = [
        'loan_id', 'full_name', 'phone_number', 'relationship',
        'id_number', 'id_copy_path', 'residence', 'occupation',
        'status', 'contacted', 'contacted_date', 'contact_notes',
        'verified_by', 'verified_at'
    ];

    protected $casts = [
        'contacted' => 'boolean',
        'contacted_date' => 'date',
        'verified_at' => 'datetime',
    ];

    const STATUS_PENDING = 'pending';
    const STATUS_VERIFIED = 'verified';
    const STATUS_REJECTED = 'rejected';

    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function getStatusLabelAttribute()
    {
        return match($this->status) {
            self::STATUS_PENDING => 'Pending',
            self::STATUS_VERIFIED => 'Verified',
            self::STATUS_REJECTED => 'Rejected',
            default => ucfirst($this->status),
        };
    }

    public function markAsContacted($notes = null)
    {
        $this->update([
            'contacted' => true,
            'contacted_date' => now(),
            'contact_notes' => $notes,
        ]);
        return $this;
    }
}
