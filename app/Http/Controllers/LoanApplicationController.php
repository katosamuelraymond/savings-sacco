<?php

namespace App\Http\Controllers;

use App\Models\LoanApplication;
use App\Models\LoanProduct;
use App\Models\User;
use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LoanApplicationController extends Controller
{
    // List user's loan applications
    public function index()
    {
        $applications = LoanApplication::with('loanProduct')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();
            
        return view('loans.applications.index', compact('applications'));
    }
    
    // Show application form
    public function create()
    {
        $loanProducts = LoanProduct::where('is_active', true)->get();
        $members = User::where('status', 'active')
                      ->where('is_approved', true)
                      ->where('id', '!=', Auth::id())
                      ->get();
        
        return view('loans.applications.create', compact('loanProducts', 'members'));
    }
    
    // Store new application
    public function store(Request $request)
    {
        $validated = $request->validate([
            'loan_product_id' => 'required|exists:loan_products,id',
            'requested_amount' => 'required|numeric|min:10000',
            'requested_tenure' => 'required|integer|min:1|max:60',
            'purpose' => 'required|string|max:500',
            'repayment_plan' => 'nullable|string|max:500',
            'guarantors' => 'nullable|array',
            'guarantors.*' => 'exists:users,id',
        ]);
        
        try {
            DB::beginTransaction();
            
            $user = Auth::user();
            $loanProduct = LoanProduct::findOrFail($validated['loan_product_id']);
            
            // Check eligibility
            if (!$this->checkEligibility($user, $loanProduct, $validated['requested_amount'])) {
                return back()->with('error', 'You are not eligible for this loan product. Check minimum requirements.');
            }
            
            // Calculate interest and repayment
            $monthlyRepayment = $this->calculateMonthlyRepayment(
                $validated['requested_amount'],
                $loanProduct->interest_rate,
                $validated['requested_tenure']
            );
            
            $totalRepayment = $monthlyRepayment * $validated['requested_tenure'];
            
            // Create application
            $application = LoanApplication::create([
                'user_id' => $user->id,
                'loan_product_id' => $validated['loan_product_id'],
                'application_number' => 'APP' . time() . rand(100, 999),
                'requested_amount' => $validated['requested_amount'],
                'requested_tenure' => $validated['requested_tenure'],
                'approved_amount' => null,
                'approved_tenure' => null,
                'interest_rate' => $loanProduct->interest_rate,
                'monthly_repayment' => $monthlyRepayment,
                'total_repayment' => $totalRepayment,
                'purpose' => $validated['purpose'],
                'repayment_plan' => $validated['repayment_plan'],
                'guarantors' => $validated['guarantors'] ?? [],
                'status' => 'submitted',
                'submitted_at' => now(),
                'created_by' => $user->id,
                'updated_by' => $user->id,
            ]);
            
            DB::commit();
            
            return redirect()->route('loan.applications.index')
                ->with('success', 'Loan application submitted successfully! Your application number is: ' . $application->application_number);
                
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Failed to submit application: ' . $e->getMessage());
        }
    }
    
    // Show single application
    public function show($id)
    {
        $application = LoanApplication::with(['loanProduct', 'user'])
            ->where('user_id', Auth::id())
            ->findOrFail($id);
            
        return view('loans.applications.show', compact('application'));
    }
    
    private function checkEligibility($user, $loanProduct, $amount)
    {
        // Check amount range
        if ($amount < $loanProduct->minimum_amount || $amount > $loanProduct->maximum_amount) {
            return false;
        }
        
        // Check savings balance
        if ($user->savings_balance < $loanProduct->minimum_savings_balance) {
            return false;
        }
        
        // Check if user has existing active loans
        $activeLoansCount = Loan::where('user_id', $user->id)
            ->whereIn('status', ['active', 'approved'])
            ->count();
            
        if ($activeLoansCount >= 2) { // Maximum 2 active loans
            return false;
        }
        
        return true;
    }
    
    private function calculateMonthlyRepayment($principal, $annualRate, $months)
    {
        $monthlyRate = ($annualRate / 100) / 12;
        
        // Avoid division by zero for 0% interest
        if ($monthlyRate == 0) {
            return $principal / $months;
        }
        
        $factor = pow(1 + $monthlyRate, $months);
        
        return ($principal * $monthlyRate * $factor) / ($factor - 1);
    }
}