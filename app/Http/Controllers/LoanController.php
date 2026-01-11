<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\LoanProduct;
use App\Models\LoanRepayment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LoanController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Loan statistics
        $activeLoansCount = Loan::where('user_id', $user->id)
            ->where('status', 'active')
            ->count();
            
        $pendingLoansCount = Loan::where('user_id', $user->id)
            ->where('status', 'pending')
            ->count();
            
        $totalLoanBalance = Loan::where('user_id', $user->id)
            ->whereIn('status', ['active', 'approved'])
            ->sum('principal_amount');
            
        $availableLimit = max(0, ($user->savings_balance * 3) - $totalLoanBalance);

        // Loan data
        $loanProducts = LoanProduct::where('is_active', true)->get();
        $userLoans = Loan::with('loanProduct')
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('loans', compact(
            'activeLoansCount',
            'pendingLoansCount',
            'totalLoanBalance',
            'availableLimit',
            'loanProducts',
            'userLoans'
        ));
    }

    public function apply(Request $request)
    {
        $validated = $request->validate([
            'loan_product_id' => 'required|exists:loan_products,id',
            'principal_amount' => 'required|numeric|min:100000',
            'tenure_months' => 'required|integer|min:6|max:36',
            'purpose' => 'required|string|max:500',
        ]);

        try {
            DB::beginTransaction();

            $user = Auth::user();
            $loanProduct = LoanProduct::findOrFail($validated['loan_product_id']);

            // Check eligibility
            if ($user->savings_balance < ($validated['principal_amount'] / 3)) {
                return back()->with('error', 'Insufficient savings balance. You need at least 1/3 of the loan amount in savings.');
            }

            if ($validated['principal_amount'] < $loanProduct->minimum_amount || 
                $validated['principal_amount'] > $loanProduct->maximum_amount) {
                return back()->with('error', "Loan amount must be between UGX " . number_format($loanProduct->minimum_amount) . " and UGX " . number_format($loanProduct->maximum_amount));
            }

            if ($validated['tenure_months'] < $loanProduct->minimum_tenure || 
                $validated['tenure_months'] > $loanProduct->maximum_tenure) {
                return back()->with('error', "Loan tenure must be between {$loanProduct->minimum_tenure} and {$loanProduct->maximum_tenure} months");
            }

            // Calculate loan details
            $monthlyRate = ($loanProduct->interest_rate / 100) / 12;
            $factor = pow(1 + $monthlyRate, $validated['tenure_months']);
            $monthlyRepayment = ($validated['principal_amount'] * $monthlyRate * $factor) / ($factor - 1);
            $totalRepayment = $monthlyRepayment * $validated['tenure_months'];

            // Create loan
            $loan = Loan::create([
                'user_id' => $user->id,
                'loan_product_id' => $validated['loan_product_id'],
                'loan_number' => 'LN' . time() . rand(100, 999),
                'principal_amount' => $validated['principal_amount'],
                'interest_rate' => $loanProduct->interest_rate,
                'tenure_months' => $validated['tenure_months'],
                'monthly_repayment' => $monthlyRepayment,
                'total_repayment' => $totalRepayment,
                'disbursement_date' => null,
                'due_date' => now()->addMonths($validated['tenure_months']),
                'status' => 'pending',
                'purpose' => $validated['purpose'],
            ]);

            DB::commit();

            return redirect()->route('loans')
                ->with('success', 'Loan application submitted successfully! Your application is under review.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to submit loan application: ' . $e->getMessage());
        }
    }

    public function show(Loan $loan)
    {
        if ($loan->user_id !== Auth::id()) {
            abort(403);
        }

        $repayments = $loan->repayments()->orderBy('installment_number')->get();
        
        return view('loan-details', compact('loan', 'repayments'));
    }

    public function repay(Request $request, Loan $loan)
    {
        if ($loan->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'amount' => 'required|numeric|min:1000',
            'payment_method' => 'required|in:cash,bank_transfer,mobile_money',
        ]);

        try {
            DB::beginTransaction();

            // Find the next due repayment
            $nextRepayment = $loan->repayments()
                ->where('status', 'pending')
                ->orderBy('due_date')
                ->first();

            if (!$nextRepayment) {
                return back()->with('error', 'No pending repayments found.');
            }

            // Process payment
            $nextRepayment->update([
                'paid_amount' => $validated['amount'],
                'payment_date' => now(),
                'payment_method' => $validated['payment_method'],
                'status' => $validated['amount'] >= $nextRepayment->due_amount ? 'paid' : 'partial',
            ]);

            // Update loan status if all repayments are paid
            $pendingRepayments = $loan->repayments()->where('status', 'pending')->count();
            if ($pendingRepayments === 0) {
                $loan->update(['status' => 'completed']);
            }

            DB::commit();

            return back()->with('success', 'Loan repayment processed successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to process repayment: ' . $e->getMessage());
        }
    }
}