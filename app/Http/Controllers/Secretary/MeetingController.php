<?php

namespace App\Http\Controllers\Secretary;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MeetingController extends Controller
{
    /**
     * Display meetings
     */
    public function index()
    {
        return view('secretary.meetings.index');
    }
}
