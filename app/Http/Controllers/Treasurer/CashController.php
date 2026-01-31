<?php

namespace App\Http\Controllers\Treasurer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CashDrawer;
use App\Models\CashReconciliation;
use App\Models\CashMovement;
use App\Models\Saving;
use App\Models\Expense;
use Carbon\Carbon;

class CashController extends Controller
{
    /**
     * Display cash reconciliation form
     */
    public function reconcile(Request $request)
    {
        $date = $request->get('date', today()->toDateString());
        $drawerId = $request->get('drawer_id');

        $cashDrawers = CashDrawer::with(['assignedUser'])
            ->where('status', 'open')
            ->get();

        $selectedDrawer = $drawerId
            ? CashDrawer::find($drawerId)
            : ($cashDrawers->first() ?? null);

        if ($selectedDrawer) {
            $cashTransactions = Saving::where('payment_method', 'cash')
                ->whereDate('transaction_date', $date)
                ->where(function($query) use ($selectedDrawer) {
                    $query->whereHas('user', function($q) use ($selectedDrawer) {
                        $q->where('branch_id', $selectedDrawer->branch_id);
                    })->orWhere('source', 'branch');
                })
                ->where('status', 'verified')
                ->get();

            $cashExpenses = Expense::where('payment_method', 'cash')
                ->whereDate('expense_date', $date)
                ->where('status', 'paid')
                ->get();

            $cashIn = $cashTransactions->where('transaction_type', 'deposit')->sum('amount')
                + $cashExpenses->where('type', 'refund')->sum('amount');

            $cashOut = $cashTransactions->where('transaction_type', 'withdrawal')->sum('amount')
                + $cashExpenses->where('type', '!=', 'refund')->sum('amount');
        }

        return view('treasurer.cash.reconcile', compact(
            'cashDrawers', 'selectedDrawer', 'date',
            'cashTransactions', 'cashExpenses', 'cashIn', 'cashOut'
        ));
    }

    /**
     * Perform cash reconciliation
     */
    public function performReconciliation(Request $request)
    {
        $request->validate([
            'cash_drawer_id' => 'required|exists:cash_drawers,id',
            'reconciliation_date' => 'required|date',
            'opening_balance' => 'required|numeric|min:0',
            'closing_balance' => 'required|numeric|min:0',
            'variance_reason' => 'nullable|string|max:500',
            'notes' => 'nullable|string',
        ]);

        $drawer = CashDrawer::findOrFail($request->cash_drawer_id);

        $reconciliation = CashReconciliation::create([
            'cash_drawer_id' => $drawer->id,
            'reconciliation_date' => $request->reconciliation_date,
            'opening_balance' => $request->opening_balance,
            'closing_balance' => $request->closing_balance,
            'expected_balance' => $this->calculateExpectedBalance($drawer->id, $request->reconciliation_date, $request->opening_balance),
            'variance' => $request->closing_balance - $this->calculateExpectedBalance($drawer->id, $request->reconciliation_date, $request->opening_balance),
            'variance_reason' => $request->variance_reason,
            'verified_by' => auth()->id(),
            'verified_at' => now(),
            'status' => 'pending',
            'notes' => $request->notes,
        ]);

        // Update drawer balance
        $drawer->update([
            'current_balance' => $request->closing_balance,
            'last_reconciled_at' => now(),
        ]);

        return redirect()->route('treasurer.cash.reconcile')
            ->with('success', 'Reconciliation submitted successfully');
    }

    /**
     * Display cash drawer status
     */
    public function drawer()
    {
        $drawers = CashDrawer::with(['assignedUser', 'branch'])
            ->orderBy('status')
            ->get();

        $myDrawer = CashDrawer::where('assigned_to', auth()->id())
            ->where('status', 'open')
            ->first();

        return view('treasurer.cash.drawer', compact('drawers', 'myDrawer'));
    }

    /**
     * Display cash movements
     */
    public function movements(Request $request)
    {
        $query = CashMovement::with(['treasurer', 'witness', 'verifier'])
            ->orderBy('date', 'desc')
            ->orderBy('created_at', 'desc');

        if ($request->has('date_from')) {
            $query->where('date', '>=', $request->date_from);
        }

        if ($request->has('date_to')) {
            $query->where('date', '<=', $request->date_to);
        }

        if ($request->has('type')) {
            $query->where('movement_type', $request->type);
        }

        $movements = $query->paginate(50);

        return view('treasurer.cash.movements', compact('movements'));
    }

    /**
     * Cash summary report
     */
    public function summary(Request $request)
    {
        $date = $request->get('date', today()->toDateString());

        $summary = [
            'cash_in' => Saving::whereDate('transaction_date', $date)
                ->where('payment_method', 'cash')
                ->where('transaction_type', 'deposit')
                ->where('status', 'verified')
                ->sum('amount'),
            'cash_out' => Saving::whereDate('transaction_date', $date)
                ->where('payment_method', 'cash')
                ->where('transaction_type', 'withdrawal')
                ->where('status', 'verified')
                ->sum('amount'),
            'expenses_cash' => Expense::whereDate('expense_date', $date)
                ->where('payment_method', 'cash')
                ->where('status', 'paid')
                ->sum('amount'),
        ];

        return view('treasurer.cash.summary', compact('summary', 'date'));
    }

    /**
     * Bank deposit form
     */
    public function bankDeposit(Request $request)
    {
        $date = $request->get('date', today()->toDateString());

        $cashToDeposit = Saving::whereDate('transaction_date', $date)
            ->where('payment_method', 'cash')
            ->where('transaction_type', 'deposit')
            ->where('status', 'verified')
            ->sum('amount');

        return view('treasurer.cash.bank-deposit', compact('cashToDeposit', 'date'));
    }

    /**
     * Process bank deposit
     */
    public function processBankDeposit(Request $request)
    {
        $request->validate([
            'deposit_date' => 'required|date',
            'amount' => 'required|numeric|min:1000',
            'bank_name' => 'required|string|max:255',
            'account_number' => 'required|string|max:50',
            'reference_number' => 'required|string|max:100',
            'deposited_by' => 'required|string|max:255',
            'witness' => 'required|string|max:255',
        ]);

        // Record cash movement out for bank deposit
        CashMovement::create([
            'amount' => $request->amount,
            'movement_type' => 'out',
            'reference' => $request->reference_number,
            'description' => "Bank deposit to {$request->bank_name}",
            'date' => $request->deposit_date,
            'treasurer_id' => auth()->id(),
            'witness_id' => auth()->id(), // In real system, get witness user id
            'status' => 'verified',
            'verified_by' => auth()->id(),
            'verified_at' => now(),
        ]);

        return redirect()->route('treasurer.cash.bank.deposit')
            ->with('success', 'Bank deposit recorded successfully');
    }

    /**
     * Calculate expected balance
     */
    private function calculateExpectedBalance($drawerId, $date, $openingBalance)
    {
        $cashIn = CashMovement::where('cash_drawer_id', $drawerId)
            ->where('movement_type', 'in')
            ->whereDate('date', $date)
            ->sum('amount');

        $cashOut = CashMovement::where('cash_drawer_id', $drawerId)
            ->where('movement_type', 'out')
            ->whereDate('date', $date)
            ->sum('amount');

        return $openingBalance + $cashIn - $cashOut;
    }
}
