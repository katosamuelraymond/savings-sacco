<?php

namespace App\Http\Controllers\HeadOffice;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $transactions = Transaction::with(['user', 'branch'])->latest()->paginate(20);
        return view('head-office.transactions.index', compact('transactions'));
    }

    public function deposits(Request $request)
    {
        $transactions = Transaction::where('type', 'deposit')->latest()->paginate(20);
        return view('head-office.transactions.deposits', compact('transactions'));
    }

    public function withdrawals(Request $request)
    {
        $transactions = Transaction::where('type', 'withdrawal')->latest()->paginate(20);
        return view('head-office.transactions.withdrawals', compact('transactions'));
    }

    public function show(Transaction $transaction)
    {
        return view('head-office.transactions.show', compact('transaction'));
    }

    public function verify(Request $request, Transaction $transaction)
    {
        // Implementation
    }

    public function reverse(Request $request, Transaction $transaction)
    {
        // Implementation
    }

    public function export($type)
    {
        // Implementation
    }
}
