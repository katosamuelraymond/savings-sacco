<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Saving;
use App\Models\SavingsBalance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ContributionController extends Controller
{
    // Show contribution form
    public function create()
    {
        // Get all active members
        $members = User::where('status', 'active')
                      ->where('is_approved', true)
                      ->where('user_type', 'member')
                      ->get();
        
        // Get recent contributions
        $recentContributions = Saving::with('user')
            ->where('transaction_type', 'deposit')
            ->latest()
            ->take(10)
            ->get();
        
        return view('contribution', compact('members', 'recentContributions'));
    }

    // Store new contribution
    public function store(Request $request)
    {
        // Validate the request
        $validated = $request->validate([
            'member_id' => 'required|exists:users,id',
            'amount' => 'required|numeric|min:1000',
            'date' => 'required|date',
            'payment_method' => 'required|in:cash,bank_transfer,mobile_money',
            'description' => 'nullable|string|max:500',
        ]);

        try {
            DB::beginTransaction();

            // Get the member
            $member = User::findOrFail($validated['member_id']);

            // Generate unique reference number
            $referenceNumber = 'CONT' . time() . rand(100, 999);

            // Create savings record
            $saving = Saving::create([
                'user_id' => $validated['member_id'],
                'amount' => $validated['amount'],
                'transaction_type' => 'deposit',
                'transaction_date' => $validated['date'],
                'reference_number' => $referenceNumber,
                'description' => $validated['description'] ?? 'Monthly contribution',
                'payment_method' => $validated['payment_method'],
                'received_by' => Auth::id(),
            ]);

            // Update user's savings balance
            $member->increment('savings_balance', $validated['amount']);

            // Update or create savings balance record
            $savingsBalance = SavingsBalance::firstOrNew(['user_id' => $validated['member_id']]);
            $savingsBalance->current_balance += $validated['amount'];
            $savingsBalance->total_deposits += $validated['amount'];
            $savingsBalance->last_transaction_date = $validated['date'];
            $savingsBalance->save();

            DB::commit();

            return redirect()->route('contribution')
                ->with('success', 'Contribution of UGX ' . number_format($validated['amount'], 2) . ' recorded successfully for ' . $member->first_name . ' ' . $member->last_name . '!');

        } catch (\Exception $e) {
            DB::rollBack();
            
            return back()
                ->withInput()
                ->with('error', 'Failed to record contribution. Error: ' . $e->getMessage());
        }
    }
}