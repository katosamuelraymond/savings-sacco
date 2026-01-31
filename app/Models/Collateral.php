<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Collateral extends Model
{
    use HasFactory;

    protected $fillable = [
        'loan_id', 'item_name', 'description', 'estimated_value',
        'photo_path', 'serial_number', 'condition', 'status',
        'release_date', 'verified_by', 'verified_at'
    ];

    protected $casts = [
        'estimated_value' => 'decimal:2',
        'release_date' => 'date',
        'verified_at' => 'datetime',
    ];

    const STATUS_PLEDGED = 'pledged';
    const STATUS_RELEASED = 'released';
    const STATUS_FORFEITED = 'forfeited';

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
            self::STATUS_PLEDGED => 'Pledged',
            self::STATUS_RELEASED => 'Released',
            self::STATUS_FORFEITED => 'Forfeited',
            default => ucfirst($this->status),
        };
    }

    public function release()
    {
        $this->update([
            'status' => self::STATUS_RELEASED,
            'release_date' => now(),
        ]);
        return $this;
    }
}
