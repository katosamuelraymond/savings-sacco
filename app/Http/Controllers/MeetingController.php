<?php

namespace App\Http\Controllers;

use App\Models\Meeting;
use App\Models\MeetingAttendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MeetingController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Get upcoming meetings
        $upcomingMeetings = Meeting::where('meeting_date', '>=', now())
            ->orderBy('meeting_date')
            ->get();

        // Get past meetings
        $pastMeetings = Meeting::where('meeting_date', '<', now())
            ->orderBy('meeting_date', 'desc')
            ->get();

        // Get user's attendance
        $userAttendances = MeetingAttendance::where('user_id', $user->id)
            ->with('meeting')
            ->get()
            ->keyBy('meeting_id');

        // Meeting statistics
        $totalMeetings = Meeting::count();
        $meetingsAttended = MeetingAttendance::where('user_id', $user->id)
            ->where('attended', true)
            ->count();
        $attendanceRate = $totalMeetings > 0 ? ($meetingsAttended / $totalMeetings) * 100 : 0;

        return view('meetings', compact(
            'upcomingMeetings',
            'pastMeetings',
            'userAttendances',
            'totalMeetings',
            'meetingsAttended',
            'attendanceRate'
        ));
    }

    public function store(Request $request)
    {
        // Only admins can create meetings
        if (!Auth::user()->isAdmin()) {
            abort(403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'agenda' => 'required|string',
            'meeting_date' => 'required|date|after:now',
            'venue' => 'required|string|max:255',
            'type' => 'required|in:regular,special,annual',
        ]);

        try {
            $meeting = Meeting::create([
                'title' => $validated['title'],
                'agenda' => $validated['agenda'],
                'meeting_date' => $validated['meeting_date'],
                'venue' => $validated['venue'],
                'type' => $validated['type'],
                'created_by' => Auth::id(),
            ]);

            return back()->with('success', 'Meeting scheduled successfully!');

        } catch (\Exception $e) {
            return back()->with('error', 'Failed to schedule meeting: ' . $e->getMessage());
        }
    }

    public function markAttendance(Request $request, Meeting $meeting)
    {
        $validated = $request->validate([
            'attended' => 'required|boolean',
            'apology_reason' => 'nullable|string|max:500',
        ]);

        try {
            $attendance = MeetingAttendance::updateOrCreate(
                [
                    'meeting_id' => $meeting->id,
                    'user_id' => Auth::id(),
                ],
                [
                    'attended' => $validated['attended'],
                    'apology_reason' => $validated['attended'] ? null : $validated['apology_reason'],
                    'time_in' => $validated['attended'] ? now() : null,
                ]
            );

            $status = $validated['attended'] ? 'attended' : 'marked as absent';
            return back()->with('success', "Attendance {$status} successfully!");

        } catch (\Exception $e) {
            return back()->with('error', 'Failed to mark attendance: ' . $e->getMessage());
        }
    }
}