<?php

namespace App\Http\Controllers\Treasurer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Loan;
use App\Models\LoanRepayment;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class RepaymentController extends Controller
{
    /**
     * Display all repayments
     */
    public function index(Request $request)
    {
        $query = LoanRepayment::with(['loan' => function($q) {
            $q->with('user');
        }])
        ->orderBy('due_date');

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('date_from')) {
            $query->where('due_date', '>=', $request->date_from);
        }

        if ($request->has('date_to')) {
            $query->where('due_date', '<=', $request->date_to);
        }

        if ($request->has('loan_number')) {
            $query->whereHas('loan', function($q) use ($request) {
                $q->where('loan_number', 'like', "%{$request->loan_number}%");
            });
        }

        $repayments = $query->paginate(50);

        $summary = [
            'total_due' => LoanRepayment::where('status', 'pending')->sum('due_amount'),
            'total_overdue' => LoanRepayment::where('status', 'pending')
                ->where('due_date', '<', now())
                ->sum('due_amount'),
            'collected_today' => LoanRepayment::where('status', 'paid')
                ->whereDate('payment_date', today())
                ->sum('paid_amount'),
        ];

        return view('treasurer.repayments.index', compact('repayments', 'summary'));
    }

    /**
     * Show form to record repayment
     */
    public function create(Request $request)
    {
        $loanId = $request->get('loan_id');
        $loan = null;
        $repayments = collect();

        if ($loanId) {
            $loan = Loan::with(['user', 'repayments'])->find($loanId);
            if ($loan) {
                $repayments = $loan->repayments()->where('status', 'pending')->get();
            }
        }

        $loans = Loan::with('user')
            ->where('status', 'active')
            ->orderBy('loan_number')
            ->get();

        return view('treasurer.repayments.record', compact('loan', 'repayments', 'loans'));
    }

    /**
     * Store repayment
     */
    public function store(Request $request)
    {
        $request->validate([
            'loan_id' => 'required|exists:loans,id',
            'payment_date' => 'required|date',
            'payment_method' => 'required|in:cash,bank_transfer,mobile_money',
            'received_by' => 'required|string|max:255',
            'notes' => 'nullable|string',
            'repayments' => 'required|array',
            'repayments.*.id' => 'required|exists:loan_repayments,id',
            'repayments.*.amount' => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();

        try {
            $loan = Loan::findOrFail($request->loan_id);
            $totalPaid = 0;

            foreach ($request->repayments as $repaymentData) {
                $repayment = LoanRepayment::find($repaymentData['id']);

                if ($repayment && $repayment->loan_id == $loan->id) {
                    $repayment->markAsPaid(
                        $repaymentData['amount'],
                        $request->payment_method,
                        $request->received_by,
                        $request->payment_date
                    );

                    $totalPaid += $repaymentData['amount'];

                    if ($repaymentData['amount'] > 0) {
                        $repayment->notes = $request->notes;
                        $repayment->save();
                    }
                }
            }

            // Check if loan is fully paid
            $remainingBalance = $loan->remaining_balance;
            if ($remainingBalance <= 0) {
                $loan->update(['status' => 'completed']);
            }

            DB::commit();

            return redirect()->route('treasurer.repayments.index')
                ->with('success', "Repayment of UGX " . number_format($totalPaid, 0) . " recorded successfully");

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to record repayment: ' . $e->getMessage());
        }
    }

    /**
     * Display overdue repayments
     */
    public function overdue(Request $request)
    {
        $query = LoanRepayment::with(['loan' => function($q) {
            $q->with('user');
        }])
        ->where('status', 'pending')
        ->where('due_date', '<', now())
        ->orderBy('due_date');

        if ($request->has('days')) {
            $days = (int) $request->days;
            $query->where('due_date', '<=', now()->subDays($days));
        }

        $overdueRepayments = $query->paginate(50);

        $overdueSummary = [
            '1_30_days' => $this->getOverdueAmountByDays(1, 30),
            '31_60_days' => $this->getOverdueAmountByDays(31, 60),
            '61_plus_days' => $this->getOverdueAmountByDays(61),
        ];

        return view('treasurer.repayments.overdue', compact('overdueRepayments', 'overdueSummary'));
    }

    /**
     * Display repayment schedule
     */
    public function schedule(Request $request)
    {
        $date = $request->get('date', today()->toDateString());

        $scheduledRepayments = LoanRepayment::with(['loan' => function($q) {
            $q->with('user');
        }])
        ->where('status', 'pending')
        ->whereDate('due_date', $date)
        ->orderBy('due_date')
        ->get();

        $upcomingRepayments = LoanRepayment::with(['loan' => function($q) {
            $q->with('user');
        }])
        ->where('status', 'pending')
        ->whereBetween('due_date', [now(), now()->addDays(7)])
        ->orderBy('due_date')
        ->get()
        ->groupBy(function($repayment) {
            return $repayment->due_date->format('Y-m-d');
        });

        return view('treasurer.repayments.schedule', compact('scheduledRepayments', 'upcomingRepayments', 'date'));
    }

    /**
     * Mark repayment as paid
     */
    public function markPaid(LoanRepayment $repayment, Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0',
            'payment_method' => 'required|in:cash,bank_transfer,mobile_money',
            'payment_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $repayment->markAsPaid(
            $request->amount,
            $request->payment_method,
            auth()->user()->name,
            $request->payment_date
        );

        $repayment->notes = $request->notes;
        $repayment->save();

        return redirect()->route('treasurer.repayments.index')
            ->with('success', 'Repayment marked as paid');
    }

    /**
     * Record partial payment
     */
    public function partialPayment(LoanRepayment $repayment, Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0|max:' . $repayment->due_amount,
            'payment_method' => 'required|in:cash,bank_transfer,mobile_money',
            'notes' => 'nullable|string',
        ]);

        $repayment->markAsPaid(
            $request->amount,
            $request->payment_method,
            auth()->user()->name
        );

        $repayment->notes = $request->notes;
        $repayment->save();

        return redirect()->route('treasurer.repayments.index')
            ->with('success', 'Partial payment recorded');
    }

    /**
     * Send bulk reminders
     */
    public function sendBulkReminders(Request $request)
    {
        $request->validate([
            'repayment_ids' => 'required|array',
            'repayment_ids.*' => 'exists:loan_repayments,id',
            'message' => 'required|string|max:500',
        ]);

        $count = 0;
        foreach ($request->repayment_ids as $repaymentId) {
            $repayment = LoanRepayment::with(['loan.user'])->find($repaymentId);

            if ($repayment && $repayment->loan->user->phone) {
                // Send SMS logic here
                $count++;
            }
        }

        return back()->with('success', "SMS reminders sent to {$count} borrowers");
    }

    /**
     * Reschedule loan repayments
     */
    public function reschedule(Loan $loan, Request $request)
    {
        $request->validate([
            'new_due_date' => 'required|date|after:today',
            'reason' => 'required|string|max:500',
            'additional_interest' => 'nullable|numeric|min:0',
        ]);

        DB::beginTransaction();

        try {
            // Update due dates for pending repayments
            $daysDiff = Carbon::parse($request->new_due_date)->diffInDays($loan->due_date);

            $loan->repayments()
                ->where('status', 'pending')
                ->update([
                    'due_date' => DB::raw("DATE_ADD(due_date, INTERVAL {$daysDiff} DAY)"),
                    'notes' => DB::raw("CONCAT('Rescheduled: ', '{$request->reason}')"),
                ]);

            // Update loan due date
            $loan->update([
                'due_date' => $request->new_due_date,
            ]);

            DB::commit();

            return back()->with('success', 'Loan rescheduled successfully');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to reschedule loan: ' . $e->getMessage());
        }
    }

    /**
     * Display repayment statistics
     */
    public function statistics()
    {
        $stats = [
            'monthly_collection' => LoanRepayment::where('status', 'paid')
                ->whereMonth('payment_date', now()->month)
                ->whereYear('payment_date', now()->year)
                ->sum('paid_amount'),
            'annual_collection' => LoanRepayment::where('status', 'paid')
                ->whereYear('payment_date', now()->year)
                ->sum('paid_amount'),
            'collection_rate' => $this->calculateCollectionRate(),
            'average_repayment' => LoanRepayment::where('status', 'paid')
                ->whereYear('payment_date', now()->year)
                ->avg('paid_amount'),
        ];

        return view('treasurer.repayments.statistics', compact('stats'));
    }

    /**
     * Export repayments
     */
    public function export(Request $request)
    {
        // Export logic (CSV, Excel, PDF)
        return back()->with('success', 'Export functionality to be implemented');
    }

    /**
     * Helper: Get overdue amount by days range
     */
    private function getOverdueAmountByDays($daysFrom = 1, $daysTo = null)
    {
        $query = LoanRepayment::where('status', 'pending')
            ->where('due_date', '<', now()->subDays($daysFrom - 1));

        if ($daysTo) {
            $query->where('due_date', '>=', now()->subDays($daysTo));
        }

        return $query->sum('due_amount');
    }

    /**
     * Helper: Calculate collection rate
     */
    private function calculateCollectionRate()
    {
        $totalDue = LoanRepayment::where('status', 'pending')->sum('due_amount');
        $totalPaid = LoanRepayment::where('status', 'paid')
            ->whereMonth('payment_date', now()->month)
            ->sum('paid_amount');

        if ($totalDue + $totalPaid == 0) return 0;

        return ($totalPaid / ($totalDue + $totalPaid)) * 100;
    }
}
