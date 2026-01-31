<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Saving;
use App\Models\LoanRepayment;
use Carbon\Carbon;
use PDF;

class TransactionController extends Controller
{
    /**
     * Display a listing of transactions
     */
    public function index(Request $request)
    {
        $user = auth()->user();

        // Get savings transactions
        $savingsQuery = $user->savings()
            ->with('verifiedBy')
            ->where('status', 'verified');

        // Get loan repayment transactions
        $repaymentsQuery = LoanRepayment::whereHas('loan', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })->where('status', 'paid')->with('loan');

        // Apply date filters
        if ($request->has('start_date')) {
            $startDate = Carbon::parse($request->start_date);
            $savingsQuery->where('transaction_date', '>=', $startDate);
            $repaymentsQuery->where('payment_date', '>=', $startDate);
        }

        if ($request->has('end_date')) {
            $endDate = Carbon::parse($request->end_date);
            $savingsQuery->where('transaction_date', '<=', $endDate);
            $repaymentsQuery->where('payment_date', '<=', $endDate);
        }

        // Apply type filter
        $type = $request->get('type', 'all');

        // Get transactions
        $savings = $type === 'all' || $type === 'savings' ? $savingsQuery->get() : collect();
        $repayments = $type === 'all' || $type === 'loan' ? $repaymentsQuery->get() : collect();

        // Combine and format transactions
        $transactions = collect();

        // Format savings transactions
        foreach ($savings as $saving) {
            $transactions->push([
                'date' => $saving->transaction_date,
                'transaction_date' => $saving->transaction_date,
                'type' => $saving->transaction_type === 'deposit' ? 'Savings Deposit' : 'Savings Withdrawal',
                'transaction_type' => $saving->transaction_type,
                'description' => $saving->description ?? ($saving->transaction_type === 'deposit' ? 'Savings Contribution' : 'Savings Withdrawal'),
                'amount' => $saving->amount,
                'reference_number' => $saving->reference_number,
                'payment_method' => $saving->payment_method,
                'category' => 'savings',
                'verified_by' => $saving->verifiedBy->name ?? 'System',
                'status' => $saving->status,
                'transaction' => $saving,
            ]);
        }

        // Format loan repayment transactions
        foreach ($repayments as $repayment) {
            $transactions->push([
                'date' => $repayment->payment_date,
                'transaction_date' => $repayment->payment_date,
                'type' => 'Loan Repayment',
                'transaction_type' => 'loan_repayment',
                'description' => 'Loan #' . $repayment->loan->loan_number . ' - Installment #' . $repayment->installment_number,
                'amount' => -$repayment->paid_amount, // Negative for outflow
                'reference_number' => $repayment->loan->loan_number . '-' . $repayment->installment_number,
                'payment_method' => $repayment->payment_method,
                'category' => 'loan',
                'verified_by' => 'System',
                'status' => 'completed',
                'transaction' => $repayment,
            ]);
        }

        // Sort by date
        $transactions = $transactions->sortByDesc('date');

        // Calculate summary
        $summary = [
            'total_deposits' => $savings->where('transaction_type', 'deposit')->sum('amount'),
            'total_withdrawals' => $savings->where('transaction_type', 'withdrawal')->sum('amount'),
            'total_loan_repayments' => $repayments->sum('paid_amount'),
            'net_flow' => ($savings->where('transaction_type', 'deposit')->sum('amount') -
                          $savings->where('transaction_type', 'withdrawal')->sum('amount')) -
                          $repayments->sum('paid_amount'),
        ];

        // Apply pagination manually
        $page = $request->get('page', 1);
        $perPage = 15;
        $paginatedTransactions = $transactions->slice(($page - 1) * $perPage, $perPage)->values();
        $transactions = new \Illuminate\Pagination\LengthAwarePaginator(
            $paginatedTransactions,
            $transactions->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('member.transactions.index', compact(
            'transactions',
            'summary',
            'type'
        ));
    }

    /**
     * Generate transaction statement
     */
    public function statement(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'format' => 'nullable|in:pdf,excel,print',
        ]);

        $startDate = Carbon::parse($request->start_date);
        $endDate = Carbon::parse($request->end_date);
        $format = $request->get('format', 'pdf');

        // Get savings transactions
        $savings = $user->savings()
            ->with('verifiedBy')
            ->where('status', 'verified')
            ->whereBetween('transaction_date', [$startDate, $endDate])
            ->get();

        // Get loan repayments
        $repayments = LoanRepayment::whereHas('loan', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })
        ->where('status', 'paid')
        ->whereBetween('payment_date', [$startDate, $endDate])
        ->with('loan')
        ->get();

        // Combine transactions
        $transactions = collect();
        $openingBalance = 0;
        $runningBalance = $openingBalance;

        // Calculate opening balance (balance before start date)
        $openingDeposits = $user->savings()
            ->where('transaction_type', 'deposit')
            ->where('status', 'verified')
            ->where('transaction_date', '<', $startDate)
            ->sum('amount');

        $openingWithdrawals = $user->savings()
            ->where('transaction_type', 'withdrawal')
            ->where('status', 'verified')
            ->where('transaction_date', '<', $startDate)
            ->sum('amount');

        $openingLoanRepayments = LoanRepayment::whereHas('loan', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })
        ->where('status', 'paid')
        ->where('payment_date', '<', $startDate)
        ->sum('paid_amount');

        $openingBalance = $openingDeposits - $openingWithdrawals;
        $runningBalance = $openingBalance;

        // Process savings transactions
        foreach ($savings as $saving) {
            $amount = $saving->transaction_type === 'deposit' ? $saving->amount : -$saving->amount;
            $runningBalance += $amount;

            $transactions->push([
                'date' => $saving->transaction_date,
                'type' => $saving->transaction_type === 'deposit' ? 'Deposit' : 'Withdrawal',
                'description' => $saving->description ?? ($saving->transaction_type === 'deposit' ? 'Savings Deposit' : 'Savings Withdrawal'),
                'reference' => $saving->reference_number,
                'debit' => $saving->transaction_type === 'withdrawal' ? $saving->amount : 0,
                'credit' => $saving->transaction_type === 'deposit' ? $saving->amount : 0,
                'balance' => $runningBalance,
                'category' => 'Savings',
            ]);
        }

        // Process loan repayment transactions
        foreach ($repayments as $repayment) {
            $runningBalance -= $repayment->paid_amount;

            $transactions->push([
                'date' => $repayment->payment_date,
                'type' => 'Loan Repayment',
                'description' => 'Loan #' . $repayment->loan->loan_number . ' - Installment',
                'reference' => $repayment->loan->loan_number,
                'debit' => $repayment->paid_amount,
                'credit' => 0,
                'balance' => $runningBalance,
                'category' => 'Loan',
            ]);
        }

        // Sort transactions by date
        $transactions = $transactions->sortBy('date');

        // Calculate closing balance
        $closingBalance = $runningBalance;

        // Calculate totals
        $totals = [
            'total_credits' => $transactions->sum('credit'),
            'total_debits' => $transactions->sum('debit'),
            'net_movement' => $transactions->sum('credit') - $transactions->sum('debit'),
        ];

        $data = [
            'user' => $user,
            'transactions' => $transactions,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'opening_balance' => $openingBalance,
            'closing_balance' => $closingBalance,
            'totals' => $totals,
        ];

        if ($format === 'pdf') {
            $pdf = PDF::loadView('member.transactions.statement-pdf', $data);
            return $pdf->download('statement-' . $user->member_number . '-' . now()->format('Ymd') . '.pdf');
        }

        return view('member.transactions.statement', $data);
    }
}
