<?php

namespace App\Http\Controllers\HeadOffice;

use App\Http\Controllers\Controller;
use App\Models\Meeting;
use Illuminate\Http\Request;

class MeetingController extends Controller
{
    public function index()
    {
        $meetings = Meeting::latest()->paginate(20);
        return view('head-office.meetings.index', compact('meetings'));
    }

    public function create()
    {
        return view('head-office.meetings.create');
    }

    public function store(Request $request)
    {
        // Implementation
    }

    // Add other methods: edit, update, show, destroy, attendance, minutes, export
}
