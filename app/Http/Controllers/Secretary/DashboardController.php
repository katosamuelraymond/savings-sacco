<?php

namespace App\Http\Controllers\Secretary;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Show secretary dashboard
     */
    public function index()
    {
        return view('secretary.dashboard.index');
    }
}
