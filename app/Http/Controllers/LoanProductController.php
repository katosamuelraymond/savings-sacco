<?php

namespace App\Http\Controllers;

use App\Models\LoanProduct;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LoanProductController extends Controller
{
    // List all loan products
    public function index()
    {
        $loanProducts = LoanProduct::latest()->get();
        return view('loans.products.index', compact('loanProducts'));
    }
    
    // Show create form
    public function create()
    {
        return view('loans.products.create');
    }
    
    // Store new loan product
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:loan_products,name',
            'description' => 'required|string',
            'interest_rate' => 'required|numeric|min:0|max:100',
            'interest_type' => 'required|in:flat,reducing',
            'minimum_amount' => 'required|numeric|min:0',
            'maximum_amount' => 'required|numeric|min:0|gt:minimum_amount',
            'minimum_tenure' => 'required|integer|min:1',
            'maximum_tenure' => 'required|integer|min:1|gte:minimum_tenure',
            'processing_fee_rate' => 'required|numeric|min:0|max:100',
            'insurance_fee_rate' => 'nullable|numeric|min:0|max:100',
            'penalty_rate' => 'required|numeric|min:0|max:100',
            'minimum_savings_balance' => 'required|numeric|min:0',
            'minimum_savings_months' => 'required|integer|min:0',
            'eligibility_type' => 'required|in:all,specific',
            'terms_and_conditions' => 'nullable|string',
            'sort_order' => 'nullable|integer',
            'is_active' => 'boolean',
        ]);

        try {
            DB::beginTransaction();

            // Generate unique code
            $code = 'LP' . strtoupper(substr(str_replace(' ', '', $validated['name']), 0, 3)) . rand(100, 999);

            $loanProduct = LoanProduct::create([
                'name' => $validated['name'],
                'code' => $code,
                'description' => $validated['description'],
                'interest_rate' => $validated['interest_rate'],
                'interest_type' => $validated['interest_type'],
                'minimum_amount' => $validated['minimum_amount'],
                'maximum_amount' => $validated['maximum_amount'],
                'minimum_tenure' => $validated['minimum_tenure'],
                'maximum_tenure' => $validated['maximum_tenure'],
                'processing_fee_rate' => $validated['processing_fee_rate'],
                'insurance_fee_rate' => $validated['insurance_fee_rate'] ?? 0,
                'penalty_rate' => $validated['penalty_rate'],
                'minimum_savings_balance' => $validated['minimum_savings_balance'],
                'minimum_savings_months' => $validated['minimum_savings_months'],
                'eligibility_type' => $validated['eligibility_type'],
                'terms_and_conditions' => $validated['terms_and_conditions'] ?? null,
                'sort_order' => $validated['sort_order'] ?? 0,
                'is_active' => $validated['is_active'] ?? true,
            ]);

            DB::commit();

            return redirect()->route('loan.products.index')
                ->with('success', 'Loan product created successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Failed to create loan product: ' . $e->getMessage());
        }
    }

    // Show edit form
    public function edit(LoanProduct $loanProduct)
    {
        return view('loans.products.edit', compact('loanProduct'));
    }

    // Update loan product
    public function update(Request $request, LoanProduct $loanProduct)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:loan_products,name,' . $loanProduct->id,
            'description' => 'required|string',
            'interest_rate' => 'required|numeric|min:0|max:100',
            'interest_type' => 'required|in:flat,reducing',
            'minimum_amount' => 'required|numeric|min:0',
            'maximum_amount' => 'required|numeric|min:0|gt:minimum_amount',
            'minimum_tenure' => 'required|integer|min:1',
            'maximum_tenure' => 'required|integer|min:1|gte:minimum_tenure',
            'processing_fee_rate' => 'required|numeric|min:0|max:100',
            'insurance_fee_rate' => 'nullable|numeric|min:0|max:100',
            'penalty_rate' => 'required|numeric|min:0|max:100',
            'minimum_savings_balance' => 'required|numeric|min:0',
            'minimum_savings_months' => 'required|integer|min:0',
            'eligibility_type' => 'required|in:all,specific',
            'terms_and_conditions' => 'nullable|string',
            'sort_order' => 'nullable|integer',
            'is_active' => 'boolean',
        ]);

        try {
            DB::beginTransaction();

            $loanProduct->update($validated);

            DB::commit();

            return redirect()->route('loan.products.index')
                ->with('success', 'Loan product updated successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Failed to update loan product: ' . $e->getMessage());
        }
    }

    // Delete loan product
    public function destroy(LoanProduct $loanProduct)
    {
        try {
            DB::beginTransaction();

            // Check if product has associated loans
            if ($loanProduct->loans()->exists() || $loanProduct->loanApplications()->exists()) {
                return back()->with('error', 'Cannot delete loan product that has associated loans or applications.');
            }

            $loanProduct->delete();

            DB::commit();

            return redirect()->route('loan.products.index')
                ->with('success', 'Loan product deleted successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to delete loan product: ' . $e->getMessage());
        }
    }
}