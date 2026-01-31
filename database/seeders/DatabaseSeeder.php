<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            BranchSeeder::class,
            UserSeeder::class,
            TransactionCategorySeeder::class,
            ExpenseCategorySeeder::class,
            TreasurerAssignmentSeeder::class,
            SavingsSeeder::class,
            LoanSettingsSeeder::class,
            LoanProductsSeeder::class,
            CompleteLoanSeeder::class,
            MeetingSeeder::class,
        ]);
    }
}
