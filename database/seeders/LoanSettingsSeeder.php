<?php

namespace Database\Seeders;

use App\Models\LoanSetting;
use Illuminate\Database\Seeder;

class LoanSettingsSeeder extends Seeder
{
    public function run(): void
    {
        // Check if settings already exist
        if (LoanSetting::count() === 0) {
            LoanSetting::create([
                'grace_period_days' => 14,
                'forced_savings_percentage' => 5.00,
                'penalty_percentage' => 5.00,
                'min_savings_buffer' => 10000,
                'branch_manager_limit' => 5000000,
                'head_office_limit' => 20000000,
                'max_loan_term_months' => 36,
                'processing_fee_percentage' => 1.00,
                'insurance_fee_percentage' => 0.50,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $this->command->info('✅ Loan settings seeded successfully!');
        } else {
            $this->command->info('⚠️ Loan settings already exist, skipping...');
        }
    }
}
