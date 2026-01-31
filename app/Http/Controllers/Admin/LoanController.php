<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    /**
     * Display all loans
     */
    public function index()
    {
        return view('admin.loans.index');
    }

    /**
     * Display pending loan applications
     */
    public function pendingApplications()
    {
        return view('admin.loans.pending');
    }

    /**
     * Display approved loans
     */
    public function approved()
    {
        return view('admin.loans.approved');
    }
}
