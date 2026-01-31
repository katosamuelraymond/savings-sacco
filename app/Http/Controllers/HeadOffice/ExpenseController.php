<?php

namespace App\Http\Controllers\HeadOffice;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function index()
    {
        $expenses = Expense::latest()->paginate(20);
        return view('head-office.expenses.index', compact('expenses'));
    }

    public function create()
    {
        return view('head-office.expenses.create');
    }

    public function store(Request $request)
    {
        // Implementation
    }

    // Add other methods: edit, update, show, destroy, approve, reject, markPaid, categories, export
}
