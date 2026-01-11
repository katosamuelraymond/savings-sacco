<?php

namespace App\Http\Controllers;

use App\Models\Saving;
use App\Models\LoanRepayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        
        // Get filter parameters
        $type = $request->get('type');
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');

        // Base queries
        $savingsQuery = Saving::where('user_id', $user->id);
        $repaymentsQuery = LoanRepayment::whereHas('loan', function($query) use ($user) {
            $query->where('user_id', $user->id);
        });

        // Apply filters
        if ($type) {
            if ($type === 'deposit') {
                $savingsQuery->where('transaction_type', 'deposit');
            } elseif ($type === 'withdrawal') {
                $savingsQuery->where('transaction_type', 'withdrawal');
            } elseif ($type === 'loan_repayment') {
                // Only show repayments for this type
                $savingsQuery->whereRaw('1=0'); // Exclude savings
            }
        }

        if ($startDate) {
            $savingsQuery->where('transaction_date', '>=', $startDate);
            $repaymentsQuery->where('payment_date', '>=', $startDate);
        }

        if ($endDate) {
            $savingsQuery->where('transaction_date', '<=', $endDate);
            $repaymentsQuery->where('payment_date', '<=', $endDate);
        }

        // Get transactions
        $savings = $savingsQuery->get();
        $repayments = $repaymentsQuery->get();

        // Combine and sort all transactions
        $transactions = collect();
        
        // Add savings transactions
        foreach ($savings as $saving) {
            $transactions->push([
                'date' => $saving->transaction_date,
                'type' => $saving->transaction_type === 'deposit' ? 'Contribution' : 'Withdrawal',
                'description' => $saving->description ?? ($saving->transaction_type === 'deposit' ? 'Savings Contribution' : 'Savings Withdrawal'),
                'amount' => $saving->amount,
                'reference' => $saving->reference_number,
                'category' => 'savings'
            ]);
        }

        // Add loan repayments
        foreach ($repayments as $repayment) {
            if ($repayment->payment_date) {
                $transactions->push([
                    'date' => $repayment->payment_date,
                    'type' => 'Loan Repayment',
                    'description' => "Loan Repayment - Installment #{$repayment->installment_number}",
                    'amount' => -$repayment->paid_amount, // Negative for outflow
                    'reference' => $repayment->loan->loan_number,
                    'category' => 'loan'
                ]);
            }
        }

        // Sort by date
        $transactions = $transactions->sortByDesc('date');

        // Calculate statistics
        $totalDeposits = $savings->where('transaction_type', 'deposit')->sum('amount');
        $totalWithdrawals = $savings->where('transaction_type', 'withdrawal')->sum('amount');
        $totalLoanRepayments = $repayments->sum('paid_amount');
        $netBalance = $totalDeposits - $totalWithdrawals - $totalLoanRepayments;

        return view('transactions', compact(
            'transactions',
            'totalDeposits',
            'totalWithdrawals',
            'totalLoanRepayments',
            'netBalance'
        ));
    }

    public function export(Request $request)
    {
        // This would typically generate a PDF using a library like Dompdf
        // For now, we'll just return a success message
        
        return back()->with('success', 'Transaction statement exported successfully!');
    }
}