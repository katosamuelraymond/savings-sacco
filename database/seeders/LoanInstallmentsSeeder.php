<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Loan;
use Carbon\Carbon;

class LoanInstallmentsSeeder extends Seeder
{
    public function run()
    {
        $this->command->info('Generating installments for existing loans...');

        $loans = Loan::where('status', 'active')->get();
        $count = 0;

        foreach ($loans as $loan) {
            // Only generate if no installments exist
            if (!$loan->installments()->exists()) {
                try {
                    $loan->generateInstallmentSchedule();
                    $count++;
                    $this->command->info("Generated installments for loan: {$loan->loan_number}");
                } catch (\Exception $e) {
                    $this->command->error("Failed for loan {$loan->loan_number}: " . $e->getMessage());
                }
            }
        }

        $this->command->info("Completed! Generated installments for {$count} loans.");
    }
}
