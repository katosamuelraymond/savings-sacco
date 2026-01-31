<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\LoanInstallment;
use App\Models\Loan;

class UpdateInstallmentStatuses extends Command
{
    protected $signature = 'installments:update-status';
    protected $description = 'Update installment statuses (due, overdue) daily';

    public function handle()
    {
        $this->info('Starting installment status update...');

        // Mark pending installments as due
        $dueCount = LoanInstallment::where('status', LoanInstallment::STATUS_PENDING)
            ->where('due_date', '<=', now())
            ->update(['status' => LoanInstallment::STATUS_DUE]);

        $this->info("Marked {$dueCount} installments as due.");

        // Mark due installments as overdue (after due date)
        $overdueCount = LoanInstallment::where('status', LoanInstallment::STATUS_DUE)
            ->where('due_date', '<', now()->subDay())
            ->update(['status' => LoanInstallment::STATUS_OVERDUE]);

        $this->info("Marked {$overdueCount} installments as overdue.");

        // Update loan overdue days based on installments
        $loans = Loan::where('status', 'active')->get();
        $updatedLoans = 0;

        foreach ($loans as $loan) {
            $overdueInstallment = $loan->installments()
                ->where('status', LoanInstallment::STATUS_OVERDUE)
                ->orderBy('due_date', 'desc')
                ->first();

            if ($overdueInstallment) {
                $daysOverdue = now()->diffInDays($overdueInstallment->due_date);
                if ($loan->days_overdue !== $daysOverdue) {
                    $loan->days_overdue = $daysOverdue;
                    $loan->save();
                    $updatedLoans++;
                }
            } elseif ($loan->days_overdue > 0) {
                $loan->days_overdue = 0;
                $loan->save();
                $updatedLoans++;
            }
        }

        $this->info("Updated {$updatedLoans} loans with new overdue status.");
        $this->info('Installment status update completed successfully!');

        return Command::SUCCESS;
    }
}
