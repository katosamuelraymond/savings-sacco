<?php

namespace Database\Seeders;

use App\Models\ExpenseCategory;
use Illuminate\Database\Seeder;

class ExpenseCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Salaries & Wages',
                'code' => 'EXP-SAL',
                'description' => 'Staff salaries and wages',
                'gl_account' => '6001',
                'budget_required' => true,
                'approval_required' => true,
                'max_amount' => 5000000,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Office Rent',
                'code' => 'EXP-RNT',
                'description' => 'Office rent and utilities',
                'gl_account' => '6002',
                'budget_required' => true,
                'approval_required' => true,
                'max_amount' => 2000000,
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Utilities',
                'code' => 'EXP-UTL',
                'description' => 'Electricity, water, internet',
                'gl_account' => '6003',
                'budget_required' => true,
                'approval_required' => true,
                'max_amount' => 500000,
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'Office Supplies',
                'code' => 'EXP-SUP',
                'description' => 'Stationery and office supplies',
                'gl_account' => '6004',
                'budget_required' => true,
                'approval_required' => true,
                'max_amount' => 300000,
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'name' => 'Transport & Travel',
                'code' => 'EXP-TRN',
                'description' => 'Transport and travel expenses',
                'gl_account' => '6005',
                'budget_required' => true,
                'approval_required' => true,
                'max_amount' => 1000000,
                'is_active' => true,
                'sort_order' => 5,
            ],
            [
                'name' => 'Meeting Expenses',
                'code' => 'EXP-MTG',
                'description' => 'Meeting and training expenses',
                'gl_account' => '6006',
                'budget_required' => true,
                'approval_required' => true,
                'max_amount' => 800000,
                'is_active' => true,
                'sort_order' => 6,
            ],
            [
                'name' => 'Bank Charges',
                'code' => 'EXP-BNK',
                'description' => 'Bank charges and fees',
                'gl_account' => '6007',
                'budget_required' => false,
                'approval_required' => false,
                'max_amount' => 500000,
                'is_active' => true,
                'sort_order' => 7,
            ],
        ];

        foreach ($categories as $category) {
            ExpenseCategory::create($category);
        }
    }
}
