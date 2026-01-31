<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SystemController extends Controller
{
    public function status()
    {
        return view('admin.system.status');
    }

    public function performance()
    {
        return view('admin.system.performance');
    }

    public function logs()
    {
        return view('admin.system.logs');
    }

    public function monitoring()
    {
        return view('admin.system.monitoring');
    }
}
