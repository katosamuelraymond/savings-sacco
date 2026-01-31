<?php

namespace Database\Seeders;

use App\Models\Loan;
use App\Models\LoanProduct;
use App\Models\Guarantor;
use App\Models\Collateral;
use App\Models\PenaltyWaiver;
use App\Models\LoanRepayment;
use App\Models\SavingsBufferTransaction;
use App\Models\LoanApprovalLog;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CompleteLoanSeeder extends Seeder
{
    public function run(): void
    {
        // Start transaction
        DB::beginTransaction();

        try {
            $now = now();

            // ============================================
            // 1. DRAFT LOANS (Not yet submitted)
            // ============================================
            $this->command->info('Creating draft loans...');

            $draftLoan1 = Loan::create([
                'member_id' => 8, // Mary Smith
                'loan_type' => 'emergency',
                'principal_amount' => 100000,
                'interest_rate' => 12.5,
                'term_months' => 6,
                'status' => 'draft',
                'branch_id' => 2, // Main Branch
                 'application_date' => now()->addDays(30),
                'created_by' => 8, // Mary Smith
                'loan_product_id' => LoanProduct::where('category', 'emergency')->first()->id,
                'approval_level_needed' => 'branch',
            ]);
            $draftLoan1->calculateLoanDetails();
            $draftLoan1->save();

            $draftLoan2 = Loan::create([
                'member_id' => 9, // Peter Ochieng
                'loan_type' => 'personal',
                'principal_amount' => 150000,
                'interest_rate' => 13.0,
                'term_months' => 8,
                'status' => 'draft',
                'branch_id' => 3, // Western Region Branch
                 'application_date' => now()->addDays(20),
                'created_by' => 9, // Peter Ochieng
                'loan_product_id' => LoanProduct::where('category', 'personal')->first()->id,
                'approval_level_needed' => 'branch',
            ]);
            $draftLoan2->calculateLoanDetails();
            $draftLoan2->save();

            // ============================================
            // 2. SUBMITTED LOANS (Awaiting initial review)
            // ============================================
            $this->command->info('Creating submitted loans...');

            $submittedLoan1 = Loan::create([
                'member_id' => 10, // Sarah Johnson
                'loan_type' => 'business',
                'principal_amount' => 500000,
                'interest_rate' => 15.0,
                'term_months' => 12,
                'status' => 'submitted',
                'branch_id' => 2,
                'application_date' => $now->subDays(2),
                'created_by' => 10, // Sarah Johnson
                'loan_product_id' => LoanProduct::where('category', 'business')->first()->id,
                'approval_level_needed' => 'branch',
            ]);
            $submittedLoan1->calculateLoanDetails();
            $submittedLoan1->save();

            // Add guarantors for submitted loan
            Guarantor::create([
                'loan_id' => $submittedLoan1->id,
                'full_name' => 'John Doe',
                'phone_number' => '0700123456',
                'relationship' => 'Friend',
                'id_number' => 'CM12345678',
                'residence' => 'Kampala',
                'occupation' => 'Businessman',
                'status' => 'pending',
                'contacted' => false,
            ]);

            // ============================================
            // 3. UNDER REVIEW LOANS (Being reviewed by branch)
            // ============================================
            $this->command->info('Creating under review loans...');

            $underReviewLoan1 = Loan::create([
                'member_id' => 11, // James Wilson
                'loan_type' => 'education',
                'principal_amount' => 300000,
                'interest_rate' => 10.0,
                'term_months' => 10,
                'status' => 'under_review',
                'branch_id' => 4, // Eastern Region Branch
                'application_date' => $now->subDays(5),
                'review_notes' => 'Verifying student admission documents',
                'reviewed_by' => 3, // Branch Manager
                'created_by' => 11, // James Wilson
                'loan_product_id' => LoanProduct::where('category', 'education')->first()->id,
                'approval_level_needed' => 'branch',
            ]);
            $underReviewLoan1->calculateLoanDetails();
            $underReviewLoan1->save();

            // Add collateral for under review loan
            Collateral::create([
                'loan_id' => $underReviewLoan1->id,
                'item_name' => 'Land Title',
                'description' => 'Land title deed for Plot 123, Kampala',
                'estimated_value' => 1000000,
                'serial_number' => 'LT-2024-001',
                'condition' => 'Excellent',
                'status' => 'pledged',
            ]);

            // ============================================
            // 4. PENDING HEAD OFFICE APPROVAL
            // (Above branch manager limit)
            // ============================================
            $this->command->info('Creating pending head office loans...');

            $pendingHeadOfficeLoan = Loan::create([
                'member_id' => 12, // Grace Mwangi
                'loan_type' => 'development',
                'principal_amount' => 8000000, // Above 5M limit
                'interest_rate' => 12.0,
                'term_months' => 24,
                'status' => 'pending_head_office',
                'branch_id' => 2,
                'application_date' => $now->subDays(10),
                'review_notes' => 'Recommended by branch manager, requires head office approval due to amount',
                'reviewed_by' => 3, // Branch Manager
                'created_by' => 12, // Grace Mwangi
                'loan_product_id' => LoanProduct::where('category', 'development')->first()->id,
                'approval_level_needed' => 'head_office',
                'branch_manager_id' => 3, // Branch Manager
            ]);
            $pendingHeadOfficeLoan->calculateLoanDetails();
            $pendingHeadOfficeLoan->save();

            // Add multiple guarantors
            Guarantor::create([
                'loan_id' => $pendingHeadOfficeLoan->id,
                'full_name' => 'Michael Brown',
                'phone_number' => '0700234567',
                'relationship' => 'Business Partner',
                'id_number' => 'CM87654321',
                'residence' => 'Mbarara',
                'occupation' => 'Farmer',
                'status' => 'verified',
                'contacted' => true,
                'contacted_date' => $now->subDays(3),
                'contact_notes' => 'Agreed to guarantee the loan',
                'verified_by' => 3,
                'verified_at' => $now->subDays(2),
            ]);

            // Add collateral for head office loan
            Collateral::create([
                'loan_id' => $pendingHeadOfficeLoan->id,
                'item_name' => 'Commercial Building',
                'description' => 'Commercial building in Mbarara town',
                'estimated_value' => 15000000,
                'serial_number' => 'CB-2024-001',
                'condition' => 'Excellent',
                'status' => 'pledged',
            ]);

            // ============================================
            // 5. APPROVED LOANS (Not yet disbursed)
            // ============================================
            $this->command->info('Creating approved loans...');

            $approvedLoan1 = Loan::create([
                'member_id' => 13, // David Kim
                'loan_type' => 'agriculture',
                'principal_amount' => 1500000,
                'interest_rate' => 12.0,
                'term_months' => 18,
                'status' => 'approved',
                'branch_id' => 3,
                'application_date' => $now->subDays(15),
                'approval_date' => $now->subDays(5),
                'approval_notes' => 'Farm expansion project looks viable',
                'approved_by' => 3, // Branch Manager
                'created_by' => 13, // David Kim
                'loan_product_id' => LoanProduct::where('category', 'agriculture')->first()->id,
                'approval_level_needed' => 'branch',
            ]);
            $approvedLoan1->calculateLoanDetails();
            $approvedLoan1->save();

            // Add guarantors for agriculture loan
            Guarantor::create([
                'loan_id' => $approvedLoan1->id,
                'full_name' => 'Robert Wilson',
                'phone_number' => '0700334567',
                'relationship' => 'Family Friend',
                'id_number' => 'CM33445566',
                'residence' => 'Mbarara',
                'occupation' => 'Agricultural Officer',
                'status' => 'verified',
                'contacted' => true,
                'contacted_date' => $now->subDays(4),
                'contact_notes' => 'Supports farm expansion project',
                'verified_by' => 3,
                'verified_at' => $now->subDays(3),
            ]);

            $approvedLoan2 = Loan::create([
                'member_id' => 14, // Linda Chen
                'loan_type' => 'business',
                'principal_amount' => 3000000,
                'interest_rate' => 15.0,
                'term_months' => 24,
                'status' => 'approved',
                'branch_id' => 2,
                'application_date' => $now->subDays(20),
                'approval_date' => $now->subDays(8),
                'approval_notes' => 'Head office approved - business shows good growth potential',
                'approved_by' => 1, // Head Office Admin
                'created_by' => 14, // Linda Chen
                'loan_product_id' => LoanProduct::where('category', 'business')->first()->id,
                'approval_level_needed' => 'head_office',
            ]);
            $approvedLoan2->calculateLoanDetails();
            $approvedLoan2->save();

            // Add collateral for head office approved loan
            Collateral::create([
                'loan_id' => $approvedLoan2->id,
                'item_name' => 'Business Equipment',
                'description' => 'Industrial machinery and equipment',
                'estimated_value' => 5000000,
                'serial_number' => 'EQ-2024-001',
                'condition' => 'Good',
                'status' => 'pledged',
            ]);

            // ============================================
            // 6. DISBURSED LOANS (Recently disbursed)
            // ============================================
            $this->command->info('Creating disbursed loans...');

            $disbursedLoan = Loan::create([
                'member_id' => 15, // Robert Taylor
                'loan_type' => 'emergency',
                'principal_amount' => 250000,
                'interest_rate' => 12.5,
                'term_months' => 6,
                'status' => 'disbursed',
                'branch_id' => 4,
                'application_date' => $now->subDays(25),
                'approval_date' => $now->subDays(15),
                'disbursement_date' => $now->subDays(3),
                'disbursed_by' => 5, // Branch Treasurer
                'created_by' => 15, // Robert Taylor
                'loan_product_id' => LoanProduct::where('category', 'emergency')->first()->id,
                'grace_period_days' => 14,
                'grace_period_end_date' => $now->addDays(11),
                'first_payment_date' => $now->addDays(15),
                'next_payment_date' => $now->addDays(15),
                'amount_disbursed' => 250000,
            ]);
            $disbursedLoan->calculateLoanDetails();
            $disbursedLoan->save();

            // Add guarantor for disbursed loan
            Guarantor::create([
                'loan_id' => $disbursedLoan->id,
                'full_name' => 'Susan Miller',
                'phone_number' => '0703522334',
                'relationship' => 'Sister',
                'id_number' => 'CM67890123',
                'residence' => 'Mbale',
                'occupation' => 'Teacher',
                'status' => 'verified',
                'contacted' => true,
                'contacted_date' => $now->subDays(10),
                'contact_notes' => 'Family emergency support',
                'verified_by' => 5,
                'verified_at' => $now->subDays(9),
            ]);

            // ============================================
            // 7. ACTIVE LOANS (With different scenarios)
            // ============================================
            $this->command->info('Creating active loans...');

            // Active loan 1: On-time payments
            $activeLoan1 = Loan::create([
                'member_id' => 16, // Susan Miller
                'loan_type' => 'personal',
                'principal_amount' => 500000,
                'interest_rate' => 13.0,
                'term_months' => 12,
                'status' => 'active',
                'branch_id' => 2,
                'application_date' => $now->subMonths(4),
                'approval_date' => $now->subMonths(3)->addDays(15),
                'disbursement_date' => $now->subMonths(3),
                'first_payment_date' => $now->subMonths(2),
                'next_payment_date' => $now->addDays(5), // Due in 5 days
                'maturity_date' => $now->addMonths(8),
                'disbursed_by' => 5,
                'created_by' => 16, // Susan Miller
                'loan_product_id' => LoanProduct::where('category', 'personal')->first()->id,
                'amount_disbursed' => 500000,
                'amount_paid' => 250000,
                'balance' => 250000,
                'installments_paid' => 6,
                'installments_missed' => 0,
                'last_payment_date' => $now->subDays(25),
                'grace_period_days' => 14,
                'total_forced_savings' => 12500,
            ]);
            $activeLoan1->calculateLoanDetails();
            $activeLoan1->save();

            // Add guarantors for active loan 1
            Guarantor::create([
                'loan_id' => $activeLoan1->id,
                'full_name' => 'Thomas Anderson',
                'phone_number' => '0703722334',
                'relationship' => 'Husband',
                'id_number' => 'CM78901234',
                'residence' => 'Kampala, Kireka',
                'occupation' => 'Business Owner',
                'status' => 'verified',
                'contacted' => true,
                'contacted_date' => $now->subMonths(4)->addDays(2),
                'contact_notes' => 'Spouse guarantee',
                'verified_by' => 3,
                'verified_at' => $now->subMonths(4)->addDays(3),
            ]);

            // Active loan 2: Slightly overdue (7 days)
            $activeLoan2 = Loan::create([
                'member_id' => 17, // Thomas Anderson
                'loan_type' => 'business',
                'principal_amount' => 800000,
                'interest_rate' => 15.0,
                'term_months' => 18,
                'status' => 'active',
                'branch_id' => 3,
                'application_date' => $now->subMonths(6),
                'approval_date' => $now->subMonths(5)->addDays(10),
                'disbursement_date' => $now->subMonths(5),
                'first_payment_date' => $now->subMonths(4),
                'next_payment_date' => $now->subDays(7), // 7 days overdue
                'maturity_date' => $now->addMonths(12),
                'disbursed_by' => 5,
                'created_by' => 17, // Thomas Anderson
                'loan_product_id' => LoanProduct::where('category', 'business')->first()->id,
                'amount_disbursed' => 800000,
                'amount_paid' => 320000,
                'balance' => 480000,
                'installments_paid' => 4,
                'installments_missed' => 0,
                'last_payment_date' => $now->subDays(35),
                'days_overdue' => 7,
                'penalty_amount' => 4000,
                'grace_period_days' => 14,
                'total_forced_savings' => 16000,
            ]);
            $activeLoan2->calculateLoanDetails();
            $activeLoan2->save();

            // Add collateral for active loan 2
            Collateral::create([
                'loan_id' => $activeLoan2->id,
                'item_name' => 'Shop Inventory',
                'description' => 'Retail shop goods and inventory',
                'estimated_value' => 1200000,
                'serial_number' => 'INV-2023-001',
                'condition' => 'Good',
                'status' => 'pledged',
            ]);

            // ============================================
            // 8. LOANS WITH PENALTY WAIVERS
            // ============================================
            $this->command->info('Creating loans with penalty waivers...');

            $waiverLoan = Loan::create([
                'member_id' => 18, // Patricia White
                'loan_type' => 'education',
                'principal_amount' => 400000,
                'interest_rate' => 10.0,
                'term_months' => 12,
                'status' => 'active',
                'branch_id' => 4,
                'application_date' => $now->subMonths(3),
                'approval_date' => $now->subMonths(2)->addDays(5),
                'disbursement_date' => $now->subMonths(2),
                'first_payment_date' => $now->subMonths(1),
                'next_payment_date' => $now->addDays(10),
                'maturity_date' => $now->addMonths(9),
                'disbursed_by' => 5,
                'created_by' => 18, // Patricia White
                'loan_product_id' => LoanProduct::where('category', 'education')->first()->id,
                'amount_disbursed' => 400000,
                'amount_paid' => 200000,
                'balance' => 200000,
                'installments_paid' => 3,
                'installments_missed' => 0,
                'last_payment_date' => $now->subDays(20),
                'days_overdue' => 15,
                'penalty_amount' => 8000,
                'grace_period_days' => 14,
                'total_forced_savings' => 10000,
            ]);
            $waiverLoan->calculateLoanDetails();
            $waiverLoan->save();

            // Add guarantor for waiver loan
            Guarantor::create([
                'loan_id' => $waiverLoan->id,
                'full_name' => 'Richard White',
                'phone_number' => '0704022334',
                'relationship' => 'Father',
                'id_number' => 'CM89012345',
                'residence' => 'Kampala, Namugongo',
                'occupation' => 'Retired',
                'status' => 'verified',
                'contacted' => true,
                'contacted_date' => $now->subMonths(3)->addDays(2),
                'contact_notes' => 'Father supporting daughter\'s education',
                'verified_by' => 3,
                'verified_at' => $now->subMonths(3)->addDays(3),
            ]);

            // Create penalty waiver
            $penaltyWaiver = PenaltyWaiver::create([
                'loan_id' => $waiverLoan->id,
                'original_penalty' => 8000,
                'waived_amount' => 4000,
                'remaining_penalty' => 4000,
                'waiver_type' => 'partial',
                'reason' => 'sickness',
                'reason_details' => 'Member was hospitalized for 2 weeks',
                'approved_by' => 3, // Branch Manager
                'approval_level' => 'branch_manager',
                'approval_notes' => 'Medical documents verified',
            ]);

            // ============================================
            // 9. DEFAULTED LOANS
            // ============================================
            $this->command->info('Creating defaulted loans...');

            $defaultedLoan = Loan::create([
                'member_id' => 19, // Richard Clark
                'loan_type' => 'business',
                'principal_amount' => 600000,
                'interest_rate' => 15.0,
                'term_months' => 12,
                'status' => 'defaulted',
                'branch_id' => 2,
                'application_date' => $now->subMonths(12),
                'approval_date' => $now->subMonths(11)->addDays(5),
                'disbursement_date' => $now->subMonths(11),
                'first_payment_date' => $now->subMonths(10),
                'next_payment_date' => $now->subMonths(4),
                'maturity_date' => $now->subMonths(1),
                'disbursed_by' => 5,
                'created_by' => 19, // Richard Clark
                'loan_product_id' => LoanProduct::where('category', 'business')->first()->id,
                'amount_disbursed' => 600000,
                'amount_paid' => 180000,
                'balance' => 420000,
                'installments_paid' => 3,
                'installments_missed' => 6,
                'last_payment_date' => $now->subMonths(6),
                'days_overdue' => 120,
                'penalty_amount' => 50000,
                'grace_period_days' => 14,
                'total_forced_savings' => 9000,
            ]);
            $defaultedLoan->calculateLoanDetails();
            $defaultedLoan->save();

            // Add guarantor for defaulted loan
            Guarantor::create([
                'loan_id' => $defaultedLoan->id,
                'full_name' => 'Jennifer Clark',
                'phone_number' => '0704222334',
                'relationship' => 'Daughter',
                'id_number' => 'CM90123456',
                'residence' => 'Kampala, Luzira',
                'occupation' => 'Accountant',
                'status' => 'verified',
                'contacted' => true,
                'contacted_date' => $now->subMonths(12)->addDays(3),
                'contact_notes' => 'Attempting to contact for payment follow-up',
                'verified_by' => 3,
                'verified_at' => $now->subMonths(12)->addDays(4),
            ]);

            // Add collateral for defaulted loan
            Collateral::create([
                'loan_id' => $defaultedLoan->id,
                'item_name' => 'Motorcycle',
                'description' => 'Yamaha 150cc motorcycle',
                'estimated_value' => 3000000,
                'serial_number' => 'YMH-2023-001',
                'condition' => 'Good',
                'status' => 'pledged',
            ]);

            // ============================================
            // 10. COMPLETED LOANS
            // ============================================
            $this->command->info('Creating completed loans...');

            $completedLoan = Loan::create([
                'member_id' => 20, // Jennifer Lee
                'loan_type' => 'emergency',
                'principal_amount' => 200000,
                'interest_rate' => 12.5,
                'term_months' => 6,
                'status' => 'completed',
                'branch_id' => 3,
                'application_date' => $now->subMonths(8),
                'approval_date' => $now->subMonths(7)->addDays(3),
                'disbursement_date' => $now->subMonths(7),
                'first_payment_date' => $now->subMonths(6),
                'next_payment_date' => null,
                'maturity_date' => $now->subMonths(1),
                'disbursed_by' => 5,
                'created_by' => 20, // Jennifer Lee
                'loan_product_id' => LoanProduct::where('category', 'emergency')->first()->id,
                'amount_disbursed' => 200000,
                'amount_paid' => 225000, // Principal + interest
                'balance' => 0,
                'installments_paid' => 6,
                'installments_missed' => 0,
                'last_payment_date' => $now->subMonths(1),
                'grace_period_days' => 14,
                'total_forced_savings' => 5625,
            ]);
            $completedLoan->calculateLoanDetails();
            $completedLoan->save();

            // Add guarantor for completed loan
            Guarantor::create([
                'loan_id' => $completedLoan->id,
                'full_name' => 'Daniel Moore',
                'phone_number' => '0704622334',
                'relationship' => 'Friend',
                'id_number' => 'EB-2020-0002',
                'residence' => 'Mbale, Nkoma',
                'occupation' => 'Engineer',
                'status' => 'verified',
                'contacted' => true,
                'contacted_date' => $now->subMonths(8)->addDays(2),
                'contact_notes' => 'Guarantor for emergency loan',
                'verified_by' => 3,
                'verified_at' => $now->subMonths(8)->addDays(3),
            ]);

            // ============================================
            // 11. REJECTED LOANS
            // ============================================
            $this->command->info('Creating rejected loans...');

            $rejectedLoan1 = Loan::create([
                'member_id' => 21, // Daniel Moore
                'loan_type' => 'personal',
                'principal_amount' => 300000,
                'interest_rate' => 13.0,
                'term_months' => 8,
                'status' => 'rejected',
                'branch_id' => 2,
                'application_date' => $now->subDays(30),
                'reviewed_by' => 3, // Branch Manager
                'rejection_reason' => 'Insufficient savings balance',
                'created_by' => 21, // Daniel Moore
                'loan_product_id' => LoanProduct::where('category', 'personal')->first()->id,
            ]);
            $rejectedLoan1->calculateLoanDetails();
            $rejectedLoan1->save();

            $rejectedLoan2 = Loan::create([
                'member_id' => 22, // Nancy Young
                'loan_type' => 'development',
                'principal_amount' => 12000000, // Above head office limit
                'interest_rate' => 12.0,
                'term_months' => 36,
                'status' => 'rejected',
                'branch_id' => 4,
                'application_date' => $now->subDays(25),
                'reviewed_by' => 1, // Head Office
                'rejection_reason' => 'Amount exceeds maximum limit for new members',
                'created_by' => 22, // Nancy Young
                'loan_product_id' => LoanProduct::where('category', 'development')->first()->id,
                'approval_level_needed' => 'head_office',
            ]);
            $rejectedLoan2->calculateLoanDetails();
            $rejectedLoan2->save();

            // ============================================
            // 12. CREATE SAMPLE REPAYMENTS FOR ACTIVE LOANS
            // ============================================
            $this->command->info('Creating sample repayments...');

            // Create repayments for active loan 1 (on-time)
            $repayments = [];
            for ($i = 1; $i <= 6; $i++) {
                $paymentDate = $now->subMonths(2 + (6 - $i));
                $repayment = LoanRepayment::create([
                    'loan_id' => $activeLoan1->id,
                    'member_id' => $activeLoan1->member_id,
                    'receipt_number' => 'RCT-' . $paymentDate->format('Ymd') . '-' . str_pad($i, 3, '0', STR_PAD_LEFT),
                    'amount' => 41666.67, // Monthly installment
                    'principal_amount' => 35000,
                    'interest_amount' => 6666.67,
                    'penalty_amount' => 0,
                    'payment_date' => $paymentDate,
                    'payment_method' => 'cash',
                    'recorded_by' => 5, // Branch Treasurer
                    'branch_id' => $activeLoan1->branch_id,
                    'recorded_location' => 'branch',
                    'installment_number' => $i,
                    'due_date' => $paymentDate,
                    'payment_status' => 'on_time',
                    'days_late' => 0,
                    'balance_before' => 500000 - (($i - 1) * 35000),
                    'balance_after' => 500000 - ($i * 35000),
                    'status' => 'verified',
                    'verified_by' => 5,
                    'verified_at' => $paymentDate,
                    'notes' => 'Payment collected at branch counter',
                ]);
                $repayments[] = $repayment;

                // Create savings buffer transaction for each repayment
                SavingsBufferTransaction::create([
                    'loan_id' => $activeLoan1->id,
                    'loan_repayment_id' => $repayment->id,
                    'user_id' => $activeLoan1->member_id,
                    'amount' => 2083.33, // 5% of monthly installment
                    'transaction_type' => 'payment_cover',
                    'status' => 'completed',
                    'notes' => 'Forced savings from installment #' . $i,
                    'processed_by' => 5,
                ]);
            }

            // Create repayments for active loan 2 (some late payments)
            for ($i = 1; $i <= 4; $i++) {
                $isLate = $i == 3; // Make 3rd payment late
                $daysLate = $isLate ? 7 : 0;
                $paymentDate = $now->subMonths(4 + (4 - $i))->addDays($daysLate);
                $penaltyAmount = $isLate ? 2000 : 0;

                $repayment = LoanRepayment::create([
                    'loan_id' => $activeLoan2->id,
                    'member_id' => $activeLoan2->member_id,
                    'receipt_number' => 'RCT-BUS-' . $paymentDate->format('Ymd') . '-' . str_pad($i, 3, '0', STR_PAD_LEFT),
                    'amount' => 53333.33 + $penaltyAmount, // Installment + penalty if late
                    'principal_amount' => 40000,
                    'interest_amount' => 9333.33,
                    'penalty_amount' => $penaltyAmount,
                    'payment_date' => $paymentDate,
                    'payment_method' => $i % 2 == 0 ? 'bank_transfer' : 'cash',
                    'reference_number' => $i % 2 == 0 ? 'BT' . $paymentDate->format('Ymd') . $i : null,
                    'recorded_by' => $i % 2 == 0 ? 5 : 6, // Alternate between branch and mobile treasurer
                    'branch_id' => $activeLoan2->branch_id,
                    'recorded_location' => $i % 2 == 0 ? 'branch' : 'mobile',
                    'installment_number' => $i,
                    'due_date' => $paymentDate->copy()->subDays($daysLate),
                    'payment_status' => $isLate ? 'late' : 'on_time',
                    'days_late' => $daysLate,
                    'balance_before' => 800000 - (($i - 1) * 40000),
                    'balance_after' => 800000 - ($i * 40000),
                    'status' => 'verified',
                    'verified_by' => $i % 2 == 0 ? 5 : 6,
                    'verified_at' => $paymentDate,
                    'notes' => $isLate ? 'Late payment with penalty' : ($i % 2 == 0 ? 'Bank transfer payment' : 'Mobile collection'),
                ]);

                // Create savings buffer transaction
                SavingsBufferTransaction::create([
                    'loan_id' => $activeLoan2->id,
                    'loan_repayment_id' => $repayment->id,
                    'user_id' => $activeLoan2->member_id,
                    'amount' => 2666.67, // 5% of monthly installment
                    'transaction_type' => 'payment_cover',
                    'status' => 'completed',
                    'notes' => 'Forced savings from business loan installment #' . $i,
                    'processed_by' => $i % 2 == 0 ? 5 : 6,
                ]);
            }

            // Create repayments for waiver loan (some with penalties)
            for ($i = 1; $i <= 3; $i++) {
                $hasPenalty = $i == 3; // 3rd payment had penalty that was waived
                $penaltyAmount = $hasPenalty ? 2000 : 0;
                $paymentDate = $now->subMonths(1 + (3 - $i))->addDays($hasPenalty ? 15 : 0);

                LoanRepayment::create([
                    'loan_id' => $waiverLoan->id,
                    'member_id' => $waiverLoan->member_id,
                    'receipt_number' => 'RCT-EDU-' . $paymentDate->format('Ymd') . '-' . str_pad($i, 3, '0', STR_PAD_LEFT),
                    'amount' => 36666.67 + $penaltyAmount,
                    'principal_amount' => 33333.33,
                    'interest_amount' => 3333.34,
                    'penalty_amount' => $penaltyAmount,
                    'payment_date' => $paymentDate,
                    'payment_method' => 'cash',
                    'recorded_by' => 5,
                    'branch_id' => $waiverLoan->branch_id,
                    'recorded_location' => 'branch',
                    'installment_number' => $i,
                    'due_date' => $paymentDate->copy()->subDays($hasPenalty ? 15 : 0),
                    'payment_status' => $hasPenalty ? 'late' : 'on_time',
                    'days_late' => $hasPenalty ? 15 : 0,
                    'balance_before' => 400000 - (($i - 1) * 33333.33),
                    'balance_after' => 400000 - ($i * 33333.33),
                    'status' => 'verified',
                    'verified_by' => 5,
                    'verified_at' => $paymentDate,
                    'notes' => $hasPenalty ? 'Late payment due to hospitalization' : 'Education loan payment',
                ]);
            }

            // Create repayments for completed loan
            for ($i = 1; $i <= 6; $i++) {
                LoanRepayment::create([
                    'loan_id' => $completedLoan->id,
                    'member_id' => $completedLoan->member_id,
                    'receipt_number' => 'RCT-COMP-' . $now->subMonths(6 + (6 - $i))->format('Ymd') . '-' . str_pad($i, 3, '0', STR_PAD_LEFT),
                    'amount' => 37500,
                    'principal_amount' => 33333.33,
                    'interest_amount' => 4166.67,
                    'penalty_amount' => 0,
                    'payment_date' => $now->subMonths(6 + (6 - $i)),
                    'payment_method' => 'cash',
                    'recorded_by' => 5,
                    'branch_id' => $completedLoan->branch_id,
                    'recorded_location' => 'branch',
                    'installment_number' => $i,
                    'due_date' => $now->subMonths(6 + (6 - $i)),
                    'payment_status' => 'on_time',
                    'days_late' => 0,
                    'balance_before' => 200000 - (($i - 1) * 33333.33),
                    'balance_after' => 200000 - ($i * 33333.33),
                    'status' => 'verified',
                    'verified_by' => 5,
                    'verified_at' => $now->subMonths(6 + (6 - $i)),
                    'notes' => 'Completed loan payment #' . $i,
                ]);
            }

            // Create repayments for defaulted loan (only 3 payments)
            for ($i = 1; $i <= 3; $i++) {
                LoanRepayment::create([
                    'loan_id' => $defaultedLoan->id,
                    'member_id' => $defaultedLoan->member_id,
                    'receipt_number' => 'RCT-DEF-' . $now->subMonths(10 + (3 - $i))->format('Ymd') . '-' . str_pad($i, 3, '0', STR_PAD_LEFT),
                    'amount' => 60000,
                    'principal_amount' => 50000,
                    'interest_amount' => 10000,
                    'penalty_amount' => 0,
                    'payment_date' => $now->subMonths(10 + (3 - $i)),
                    'payment_method' => 'cash',
                    'recorded_by' => 5,
                    'branch_id' => $defaultedLoan->branch_id,
                    'recorded_location' => 'branch',
                    'installment_number' => $i,
                    'due_date' => $now->subMonths(10 + (3 - $i)),
                    'payment_status' => 'on_time',
                    'days_late' => 0,
                    'balance_before' => 600000 - (($i - 1) * 50000),
                    'balance_after' => 600000 - ($i * 50000),
                    'status' => 'verified',
                    'verified_by' => 5,
                    'verified_at' => $now->subMonths(10 + (3 - $i)),
                    'notes' => 'Defaulted loan - last successful payment #' . $i,
                ]);
            }

            // ============================================
            // 13. CREATE APPROVAL LOGS
            // ============================================
            $this->command->info('Creating approval logs...');

            // Log for head office pending loan
            LoanApprovalLog::logAction(
                $pendingHeadOfficeLoan->id,
                3, // Branch Manager
                'branch_manager',
                'recommended',
                'Recommended for head office approval',
                'branch'
            );

            // Log for approved head office loan
            LoanApprovalLog::logAction(
                $approvedLoan2->id,
                1, // Head Office Admin
                'head_office_admin',
                'approved',
                'Business shows good growth potential',
                'head_office',
                ['approved_amount' => 3000000]
            );

            // Log for rejected loan
            LoanApprovalLog::logAction(
                $rejectedLoan2->id,
                1, // Head Office Admin
                'head_office_admin',
                'rejected',
                'Amount exceeds maximum limit for new members',
                'head_office'
            );

            DB::commit();

            $this->command->info('✅ Complete loan data seeded successfully!');
            $this->command->info('==========================================');
            $this->command->info('Loan Statistics:');
            $this->command->info('- Draft: 2 loans');
            $this->command->info('- Submitted: 1 loan');
            $this->command->info('- Under Review: 1 loan');
            $this->command->info('- Pending Head Office: 1 loan');
            $this->command->info('- Approved (not disbursed): 2 loans');
            $this->command->info('- Disbursed: 1 loan');
            $this->command->info('- Active: 3 loans (2 normal, 1 with penalty waiver)');
            $this->command->info('- Defaulted: 1 loan');
            $this->command->info('- Completed: 1 loan');
            $this->command->info('- Rejected: 2 loans');
            $this->command->info('- Total: 15 loans');
            $this->command->info('==========================================');
            $this->command->info('Related Records:');
            $this->command->info('- Total Guarantors: ' . Guarantor::count());
            $this->command->info('- Total Collaterals: ' . Collateral::count());
            $this->command->info('- Total Repayments: ' . LoanRepayment::count());
            $this->command->info('- Total Penalty Waivers: ' . PenaltyWaiver::count());
            $this->command->info('- Total Savings Buffer Transactions: ' . SavingsBufferTransaction::count());
            $this->command->info('==========================================');

        } catch (\Exception $e) {
            DB::rollBack();
            $this->command->error('Error seeding loan data: ' . $e->getMessage());
            throw $e;
        }
    }
}
