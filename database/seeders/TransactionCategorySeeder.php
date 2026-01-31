<?php

namespace Database\Seeders;

use App\Models\TransactionCategory;
use Illuminate\Database\Seeder;

class TransactionCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            // Savings Deposits
            [
                'name' => 'Regular Savings Deposit',
                'code' => 'SAV-DEP-001',
                'description' => 'Regular monthly savings deposit',
                'type' => 'income',
                'sub_type' => 'savings_deposit',
                'gl_code' => '1001',
                'requires_approval' => false,
                'allow_member_use' => true,
                'allow_staff_use' => true,
                'allow_mobile_treasurer' => true,
                'allow_at_branch' => true,
                'allow_mobile_collection' => true,
                'is_global' => true,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Special Savings Deposit',
                'code' => 'SAV-DEP-002',
                'description' => 'Special/extra savings deposit',
                'type' => 'income',
                'sub_type' => 'savings_deposit',
                'gl_code' => '1002',
                'requires_approval' => false,
                'allow_member_use' => true,
                'allow_staff_use' => true,
                'allow_mobile_treasurer' => true,
                'allow_at_branch' => true,
                'allow_mobile_collection' => true,
                'is_global' => true,
                'is_active' => true,
                'sort_order' => 2,
            ],

            // Savings Withdrawals
            [
                'name' => 'Emergency Withdrawal',
                'code' => 'SAV-WDL-001',
                'description' => 'Emergency savings withdrawal',
                'type' => 'expense',
                'sub_type' => 'savings_withdrawal',
                'gl_code' => '2001',
                'requires_approval' => true,
                'min_amount' => 50000,
                'max_amount' => 1000000,
                'allow_member_use' => true,
                'allow_staff_use' => true,
                'allow_mobile_treasurer' => false, // Mobile treasurers CANNOT process withdrawals
                'allow_at_branch' => true,
                'allow_mobile_collection' => false,
                'is_global' => true,
                'is_active' => true,
                'sort_order' => 10,
            ],
            [
                'name' => 'Regular Withdrawal',
                'code' => 'SAV-WDL-002',
                'description' => 'Regular savings withdrawal',
                'type' => 'expense',
                'sub_type' => 'savings_withdrawal',
                'gl_code' => '2002',
                'requires_approval' => true,
                'min_amount' => 10000,
                'max_amount' => 500000,
                'allow_member_use' => true,
                'allow_staff_use' => true,
                'allow_mobile_treasurer' => false,
                'allow_at_branch' => true,
                'allow_mobile_collection' => false,
                'is_global' => true,
                'is_active' => true,
                'sort_order' => 11,
            ],

            // Loan Repayments
            [
                'name' => 'Loan Principal Repayment',
                'code' => 'LOAN-REP-001',
                'description' => 'Loan principal repayment',
                'type' => 'income',
                'sub_type' => 'loan_repayment',
                'gl_code' => '3001',
                'requires_approval' => false,
                'allow_member_use' => true,
                'allow_staff_use' => true,
                'allow_mobile_treasurer' => true, // Mobile treasurers CAN collect loan repayments
                'allow_at_branch' => true,
                'allow_mobile_collection' => true,
                'is_global' => true,
                'is_active' => true,
                'sort_order' => 20,
            ],
            [
                'name' => 'Loan Interest Payment',
                'code' => 'LOAN-REP-002',
                'description' => 'Loan interest payment',
                'type' => 'income',
                'sub_type' => 'loan_interest',
                'gl_code' => '3002',
                'requires_approval' => false,
                'allow_member_use' => true,
                'allow_staff_use' => true,
                'allow_mobile_treasurer' => true,
                'allow_at_branch' => true,
                'allow_mobile_collection' => true,
                'is_global' => true,
                'is_active' => true,
                'sort_order' => 21,
            ],

            // Loan Disbursements
            [
                'name' => 'Loan Disbursement',
                'code' => 'LOAN-DIS-001',
                'description' => 'Loan amount disbursed to member',
                'type' => 'expense',
                'sub_type' => 'loan_disbursement',
                'gl_code' => '4001',
                'requires_approval' => true,
                'allow_member_use' => false,
                'allow_staff_use' => true,
                'allow_mobile_treasurer' => false,
                'allow_at_branch' => true,
                'allow_mobile_collection' => false,
                'is_global' => true,
                'is_active' => true,
                'sort_order' => 30,
            ],

            // Membership Fees
            [
                'name' => 'Registration Fee',
                'code' => 'FEE-REG-001',
                'description' => 'New member registration fee',
                'type' => 'income',
                'sub_type' => 'registration_fee',
                'gl_code' => '5001',
                'requires_approval' => false,
                'min_amount' => 10000,
                'max_amount' => 10000,
                'allow_member_use' => true,
                'allow_staff_use' => true,
                'allow_mobile_treasurer' => true,
                'allow_at_branch' => true,
                'allow_mobile_collection' => true,
                'is_global' => true,
                'is_active' => true,
                'sort_order' => 40,
            ],
            [
                'name' => 'Annual Membership Fee',
                'code' => 'FEE-MEM-001',
                'description' => 'Annual membership subscription',
                'type' => 'income',
                'sub_type' => 'membership_fee',
                'gl_code' => '5002',
                'requires_approval' => false,
                'min_amount' => 5000,
                'max_amount' => 5000,
                'allow_member_use' => true,
                'allow_staff_use' => true,
                'allow_mobile_treasurer' => true,
                'allow_at_branch' => true,
                'allow_mobile_collection' => true,
                'is_global' => true,
                'is_active' => true,
                'sort_order' => 41,
            ],
        ];

        foreach ($categories as $category) {
            TransactionCategory::create($category);
        }
    }
}
