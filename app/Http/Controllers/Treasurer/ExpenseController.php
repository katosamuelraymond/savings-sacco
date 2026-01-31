<?php

namespace App\Http\Controllers\Treasurer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\Budget;
use App\Models\BudgetOverrun;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ExpenseController extends Controller
{
    /**
     * Display expenses list
     */
    public function index(Request $request)
    {
        $query = Expense::with(['category', 'payer', 'approver'])
            ->orderBy('expense_date', 'desc');

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->has('date_from')) {
            $query->where('expense_date', '>=', $request->date_from);
        }

        if ($request->has('date_to')) {
            $query->where('expense_date', '<=', $request->date_to);
        }

        if ($request->has('priority')) {
            $query->where('priority', $request->priority);
        }

        $expenses = $query->paginate(50);

        $categories = ExpenseCategory::active()->orderBy('name')->get();
        $statuses = ['draft', 'pending_approval', 'approved', 'rejected', 'paid'];
        $priorities = ['normal', 'urgent', 'emergency'];

        $summary = [
            'total' => Expense::sum('amount'),
            'pending_approval' => Expense::where('status', 'pending_approval')->sum('amount'),
            'approved' => Expense::where('status', 'approved')->sum('amount'),
            'paid' => Expense::where('status', 'paid')->sum('amount'),
        ];

        return view('treasurer.expenses.index', compact('expenses', 'categories', 'statuses', 'priorities', 'summary'));
    }

    /**
     * Show form to create expense
     */
    public function create()
    {
        $categories = ExpenseCategory::active()
            ->where('approval_required', true)
            ->orderBy('name')
            ->get();

        $budgets = Budget::with('category')
            ->where('status', 'approved')
            ->whereYear('fiscal_year', now()->year)
            ->get();

        return view('treasurer.expenses.create', compact('categories', 'budgets'));
    }

    /**
     * Store new expense
     */
    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:expense_categories,id',
            'amount' => 'required|numeric|min:1000',
            'description' => 'required|string|max:500',
            'expense_date' => 'required|date',
            'payment_method' => 'required|in:cash,bank_transfer,mobile_money,cheque',
            'paid_to' => 'required|string|max:255',
            'priority' => 'required|in:normal,urgent,emergency',
            'receipt' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'attachments.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'notes' => 'nullable|string',
        ]);

        DB::beginTransaction();

        try {
            $category = ExpenseCategory::findOrFail($request->category_id);

            // Check if amount exceeds category max
            if ($category->max_amount && $request->amount > $category->max_amount) {
                return back()->with('error', "Amount exceeds maximum allowed for this category (UGX " . number_format($category->max_amount, 0) . ")");
            }

            // Check budget if required
            if ($category->budget_required) {
                $budget = Budget::where('category_id', $category->id)
                    ->whereYear('fiscal_year', now()->year)
                    ->first();

                if ($budget) {
                    $remaining = $budget->amount - $budget->actual_spent;
                    if ($request->amount > $remaining) {
                        return back()->with('error', "Insufficient budget. Remaining: UGX " . number_format($remaining, 0));
                    }
                }
            }

            // Create expense
            $expense = Expense::create([
                'category_id' => $request->category_id,
                'amount' => $request->amount,
                'description' => $request->description,
                'expense_date' => $request->expense_date,
                'payment_method' => $request->payment_method,
                'paid_to' => $request->paid_to,
                'paid_by' => auth()->id(),
                'priority' => $request->priority,
                'fiscal_year' => now()->year,
                'notes' => $request->notes,
                'status' => $category->approval_required ? 'pending_approval' : 'approved',
            ]);

            // Handle receipt upload
            if ($request->hasFile('receipt')) {
                $path = $request->file('receipt')->store("expenses/{$expense->id}/receipts", 'public');
                $expense->receipt_path = $path;
                $expense->save();
            }

            // Handle additional attachments
            if ($request->hasFile('attachments')) {
                foreach ($request->file('attachments') as $file) {
                    $path = $file->store("expenses/{$expense->id}/attachments", 'public');

                    $expense->attachments()->create([
                        'file_path' => $path,
                        'file_name' => $file->getClientOriginalName(),
                        'file_type' => $file->getMimeType(),
                        'file_size' => $file->getSize(),
                        'uploaded_by' => auth()->id(),
                    ]);
                }

                $expense->update(['attachments_count' => $expense->attachments()->count()]);
            }

            DB::commit();

            return redirect()->route('treasurer.expenses.index')
                ->with('success', 'Expense created successfully');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to create expense: ' . $e->getMessage());
        }
    }

    /**
     * Display expense details
     */
    public function show(Expense $expense)
    {
        $expense->load(['category', 'payer', 'approver', 'attachments']);

        return view('treasurer.expenses.show', compact('expense'));
    }

    /**
     * Update expense
     */
    public function update(Expense $expense, Request $request)
    {
        // Only allow updates for draft or pending approval expenses
        if (!in_array($expense->status, ['draft', 'pending_approval'])) {
            return back()->with('error', 'Cannot update expense in current status');
        }

        $request->validate([
            'amount' => 'required|numeric|min:1000',
            'description' => 'required|string|max:500',
            'expense_date' => 'required|date',
            'payment_method' => 'required|in:cash,bank_transfer,mobile_money,cheque',
            'paid_to' => 'required|string|max:255',
            'notes' => 'nullable|string',
        ]);

        $expense->update($request->only([
            'amount', 'description', 'expense_date',
            'payment_method', 'paid_to', 'notes'
        ]));

        return redirect()->route('treasurer.expenses.show', $expense)
            ->with('success', 'Expense updated successfully');
    }

    /**
     * Delete expense
     */
    public function destroy(Expense $expense)
    {
        // Only allow deletion for draft expenses
        if ($expense->status !== 'draft') {
            return back()->with('error', 'Cannot delete expense in current status');
        }

        $expense->delete();

        return redirect()->route('treasurer.expenses.index')
            ->with('success', 'Expense deleted successfully');
    }

    /**
     * Approve expense
     */
    public function approve(Expense $expense, Request $request)
    {
        if ($expense->status !== 'pending_approval') {
            return back()->with('error', 'Expense is not pending approval');
        }

        $request->validate([
            'approval_notes' => 'nullable|string|max:500',
        ]);

        $expense->approve(auth()->id(), $request->approval_notes);

        // Check for budget overrun
        if ($expense->category->budget_required) {
            $budget = Budget::where('category_id', $expense->category_id)
                ->whereYear('fiscal_year', $expense->fiscal_year)
                ->first();

            if ($budget && ($budget->actual_spent + $expense->amount) > $budget->amount) {
                $overrunAmount = ($budget->actual_spent + $expense->amount) - $budget->amount;

                BudgetOverrun::create([
                    'expense_id' => $expense->id,
                    'budget_id' => $budget->id,
                    'overrun_amount' => $overrunAmount,
                    'reason' => 'Budget exceeded',
                    'status' => 'pending',
                ]);
            }
        }

        return back()->with('success', 'Expense approved successfully');
    }

    /**
     * Reject expense
     */
    public function reject(Expense $expense, Request $request)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ]);

        $expense->reject($request->rejection_reason);

        return back()->with('success', 'Expense rejected successfully');
    }

    /**
     * Mark expense as paid
     */
    public function markPaid(Expense $expense, Request $request)
    {
        if ($expense->status !== 'approved') {
            return back()->with('error', 'Only approved expenses can be marked as paid');
        }

        $request->validate([
            'payment_method' => 'required|in:cash,bank_transfer,mobile_money,cheque',
        ]);

        $expense->markAsPaid($request->payment_method, auth()->id());

        return back()->with('success', 'Expense marked as paid successfully');
    }

    /**
     * Download receipt
     */
    public function downloadReceipt(Expense $expense)
    {
        if (!$expense->receipt_path) {
            abort(404);
        }

        return Storage::disk('public')->download($expense->receipt_path);
    }
}
