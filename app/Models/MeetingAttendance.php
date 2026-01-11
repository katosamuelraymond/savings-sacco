<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MeetingAttendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'meeting_id',
        'user_id',
        'attended',
        'apology_reason',
        'time_in',
    ];

    protected $casts = [
        'attended' => 'boolean',
        'time_in' => 'datetime',
    ];

    // Relationships
    public function meeting()
    {
        return $this->belongsTo(Meeting::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Helpers
    public function markAttendance($attended = true, $apologyReason = null, $timeIn = null)
    {
        $this->attended = $attended;
        $this->apology_reason = $apologyReason;
        $this->time_in = $timeIn ?? ($attended ? now() : null);
        $this->save();
    }
}