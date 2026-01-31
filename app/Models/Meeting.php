<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Meeting extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'meeting_type',
        'description',
        'agenda',
        'meeting_date',
        'start_time',
        'end_time',
        'venue',
        'branch_id',
        'is_for_all_branches',
        'invited_members',
        'required_attendees',
        'expected_attendance',
        'actual_attendance',
        'status',
        'minutes',
        'resolutions',
        'action_items',
        'agenda_file_path',
        'minutes_file_path',
        'attendance_sheet_path',
        'chairperson_id',
        'secretary_id',
        'created_by',
    ];

    protected $casts = [
        'meeting_date' => 'date',
        'start_time' => 'datetime:H:i',
        'end_time' => 'datetime:H:i',
        'is_for_all_branches' => 'boolean',
        'invited_members' => 'array',
        'required_attendees' => 'array',
        'resolutions' => 'array',
        'action_items' => 'array',
    ];

    // Relationships
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function chairperson()
    {
        return $this->belongsTo(User::class, 'chairperson_id');
    }

    public function secretary()
    {
        return $this->belongsTo(User::class, 'secretary_id');
    }

    public function attendances()
    {
        return $this->hasMany(MeetingAttendance::class);
    }

    // Scopes
    public function scopeUpcoming($query)
    {
        return $query->where('meeting_date', '>=', now())
            ->where('status', 'scheduled')
            ->orderBy('meeting_date')
            ->orderBy('start_time');
    }

    public function scopePast($query)
    {
        return $query->where('meeting_date', '<', now())
            ->orderBy('meeting_date', 'desc');
    }

    // Helpers
    public function getFormattedDateTimeAttribute()
    {
        return $this->meeting_date->format('F d, Y') . ' at ' . $this->start_time;
    }

    public function isUpcoming()
    {
        return $this->meeting_date >= now() && $this->status === 'scheduled';
    }
}
