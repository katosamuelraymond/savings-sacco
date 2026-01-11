<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Meeting extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'agenda',
        'meeting_date',
        'venue',
        'type',
        'minutes',
        'resolutions',
        'created_by',
    ];

    protected $casts = [
        'meeting_date' => 'datetime',
    ];

    // Relationships
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function attendances()
    {
        return $this->hasMany(MeetingAttendance::class);
    }

    public function attendees()
    {
        return $this->belongsToMany(User::class, 'meeting_attendances')
                    ->withPivot('attended', 'apology_reason', 'time_in')
                    ->withTimestamps();
    }

    // Scopes
    public function scopeUpcoming($query)
    {
        return $query->where('meeting_date', '>', now());
    }

    public function scopePast($query)
    {
        return $query->where('meeting_date', '<=', now());
    }

    // Helpers
    public function getAttendanceCountAttribute()
    {
        return $this->attendances()->where('attended', true)->count();
    }

    public function isUpcoming()
    {
        return $this->meeting_date > now();
    }
}
