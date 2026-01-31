<?php

namespace Database\Seeders;

use App\Models\Loan;
use App\Models\LoanRepayment;
use App\Models\SavingsBufferTransaction;
use App\Models\PenaltyWaiver;
use App\Models\Collateral;
use App\Models\Guarantor;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LoanSeeder extends Seeder
{
    public function run(): void
    {
        DB::beginTransaction();

        try {
            // John Doe gets a business loan
            $businessLoan = Loan::create([
                'member_id' => 7, // John Doe
                'loan_type' => 'business',
                'principal_amount' => 500000,
                'interest_rate' => 12.0, // 12% per annum
                'term_months' => 12,
                'status' => 'active',
                'branch_id' => 2,
                'application_date' => '2020-08-01',
                'approval_date' => '2020-08-10',
                'disbursement_date' => '2020-08-15',
                'first_payment_date' => '2020-09-15',
                'next_payment_date' => '2020-10-15', // Next payment after first one
                'maturity_date' => '2021-08-15',
                'approved_by' => 3, // Branch Manager
                'disbursed_by' => 5, // Branch Treasurer
                'created_by' => 7, // John Doe
                'amount_disbursed' => 500000,
                'balance' => 455000, // After first payment
                'amount_paid' => 45000,
                'installments_paid' => 1,
                'grace_period_days' => 14,
                'grace_period_end_date' => '2020-08-29',
                'total_forced_savings' => 2250, // 5% of monthly installment
            ]);

            // Calculate loan details
            $businessLoan->calculateLoanDetails();
            $businessLoan->save();

            // Add guarantors for business loan
            Guarantor::create([
                'loan_id' => $businessLoan->id,
                'full_name' => 'Mary Smith',
                'phone_number' => '0702522334',
                'relationship' => 'Colleague',
                'id_number' => 'CM87654321',
                'residence' => 'Kampala, Nakawa',
                'occupation' => 'Teacher',
                'status' => 'verified',
                'contacted' => true,
                'contacted_date' => '2020-08-05',
                'contact_notes' => 'Agreed to guarantee the loan',
                'verified_by' => 3,
                'verified_at' => '2020-08-06',
            ]);

            Guarantor::create([
                'loan_id' => $businessLoan->id,
                'full_name' => 'Peter Ochieng',
                'phone_number' => '0701122334',
                'relationship' => 'Friend',
                'id_number' => 'CM11223344',
                'residence' => 'Kampala, Kisenyi',
                'occupation' => 'Farmer',
                'status' => 'verified',
                'contacted' => true,
                'contacted_date' => '2020-08-06',
                'contact_notes' => 'Confirmed willingness to guarantee',
                'verified_by' => 3,
                'verified_at' => '2020-08-07',
            ]);

            // Add collateral for business loan
            Collateral::create([
                'loan_id' => $businessLoan->id,
                'item_name' => 'Land Title Deed',
                'description' => 'Title deed for Plot 123 in Kawempe',
                'estimated_value' => 2000000,
                'serial_number' => 'TITLE-2020-001',
                'condition' => 'excellent',
                'status' => 'pledged',
            ]);

            // Record first payment (collected by mobile treasurer)
            $businessRepayment1 = LoanRepayment::create([
                'loan_id' => $businessLoan->id,
                'member_id' => 7,
                'receipt_number' => 'LR-' . Carbon::parse('2020-09-15')->format('YmdHis') . '001',
                'amount' => 46000,
                'principal_amount' => 41500,
                'interest_amount' => 4500,
                'penalty_amount' => 0,
                'payment_date' => '2020-09-15',
                'payment_method' => 'cash',
                'recorded_by' => 6, // Mobile Treasurer
                'branch_id' => 2,
                'recorded_location' => 'mobile',
                'installment_number' => 1,
                'due_date' => '2020-09-15',
                'payment_status' => 'on_time',
                'days_late' => 0,
                'balance_before' => 500000,
                'balance_after' => 458500,
                'status' => 'verified',
                'verified_by' => 6,
                'verified_at' => '2020-09-15 14:30:00',
                'notes' => 'First installment collected during mobile collection',
            ]);

            // Create savings buffer transaction for business loan
            SavingsBufferTransaction::create([
                'loan_id' => $businessLoan->id,
                'loan_repayment_id' => $businessRepayment1->id,
                'user_id' => 7,
                'amount' => 2250, // 5% of monthly installment
                'transaction_type' => 'payment_cover',
                'status' => 'completed',
                'notes' => 'Forced savings deduction from first payment',
                'processed_by' => 6,
            ]);

            // Record second payment (late payment with penalty)
            $businessRepayment2 = LoanRepayment::create([
                'loan_id' => $businessLoan->id,
                'member_id' => 7,
                'receipt_number' => 'LR-' . Carbon::parse('2020-10-25')->format('YmdHis') . '002',
                'amount' => 47500, // Includes penalty
                'principal_amount' => 41500,
                'interest_amount' => 4500,
                'penalty_amount' => 1500,
                'payment_date' => '2020-10-25',
                'payment_method' => 'cash',
                'recorded_by' => 5, // Branch Treasurer
                'branch_id' => 2,
                'recorded_location' => 'branch',
                'installment_number' => 2,
                'due_date' => '2020-10-15',
                'payment_status' => 'late',
                'days_late' => 10,
                'balance_before' => 458500,
                'balance_after' => 417000,
                'status' => 'verified',
                'verified_by' => 5,
                'verified_at' => '2020-10-25 10:15:00',
                'notes' => 'Late payment with penalty, collected at branch',
            ]);

            // Create penalty waiver for business loan
            PenaltyWaiver::create([
                'loan_id' => $businessLoan->id,
                'loan_repayment_id' => $businessRepayment2->id,
                'original_penalty' => 1500,
                'waived_amount' => 750,
                'remaining_penalty' => 750,
                'waiver_type' => 'partial',
                'reason' => 'sickness',
                'reason_details' => 'Member had malaria during payment period',
                'approved_by' => 3, // Branch Manager
                'approval_level' => 'branch',
                'approval_notes' => 'Medical certificate verified, partial waiver approved',
            ]);

            // Mary Smith gets an education loan
            $educationLoan = Loan::create([
                'member_id' => 8, // Mary Smith
                'loan_type' => 'education',
                'principal_amount' => 300000,
                'interest_rate' => 10.0, // 10% per annum (lower for education)
                'term_months' => 6,
                'status' => 'active',
                'branch_id' => 2,
                'application_date' => '2020-09-01',
                'approval_date' => '2020-09-05',
                'disbursement_date' => '2020-09-10',
                'first_payment_date' => '2020-10-10',
                'next_payment_date' => '2020-11-10',
                'maturity_date' => '2021-03-10',
                'approved_by' => 3,
                'disbursed_by' => 5,
                'created_by' => 8,
                'amount_disbursed' => 300000,
                'balance' => 247500, // After first payment
                'amount_paid' => 52500,
                'installments_paid' => 1,
                'grace_period_days' => 14,
                'grace_period_end_date' => '2020-09-24',
                'total_forced_savings' => 2625,
            ]);

            $educationLoan->calculateLoanDetails();
            $educationLoan->save();

            // Add guarantor for education loan
            Guarantor::create([
                'loan_id' => $educationLoan->id,
                'full_name' => 'John Doe',
                'phone_number' => '0702322334',
                'relationship' => 'Friend',
                'id_number' => 'CM12345678',
                'residence' => 'Kampala, Kawempe',
                'occupation' => 'Businessman',
                'status' => 'verified',
                'contacted' => true,
                'contacted_date' => '2020-09-03',
                'contact_notes' => 'Confirmed as guarantor for education loan',
                'verified_by' => 3,
                'verified_at' => '2020-09-04',
            ]);

            // Add collateral for education loan
            Collateral::create([
                'loan_id' => $educationLoan->id,
                'item_name' => 'Laptop',
                'description' => 'Dell Inspiron laptop for student use',
                'estimated_value' => 500000,
                'serial_number' => 'DELL-2020-001',
                'condition' => 'good',
                'status' => 'pledged',
            ]);

            // Record payment (collected at branch)
            $educationRepayment1 = LoanRepayment::create([
                'loan_id' => $educationLoan->id,
                'member_id' => 8,
                'receipt_number' => 'LR-' . Carbon::parse('2020-10-10')->format('YmdHis') . '003',
                'amount' => 52500,
                'principal_amount' => 50000,
                'interest_amount' => 2500,
                'penalty_amount' => 0,
                'payment_date' => '2020-10-10',
                'payment_method' => 'cash',
                'recorded_by' => 5, // Branch Treasurer
                'branch_id' => 2,
                'recorded_location' => 'branch',
                'installment_number' => 1,
                'due_date' => '2020-10-10',
                'payment_status' => 'on_time',
                'days_late' => 0,
                'balance_before' => 300000,
                'balance_after' => 250000,
                'status' => 'verified',
                'verified_by' => 5,
                'verified_at' => '2020-10-10 11:45:00',
                'notes' => 'Payment made at branch counter',
            ]);

            // Create savings buffer transaction for education loan
            SavingsBufferTransaction::create([
                'loan_id' => $educationLoan->id,
                'loan_repayment_id' => $educationRepayment1->id,
                'user_id' => 8,
                'amount' => 2625, // 5% of monthly installment
                'transaction_type' => 'payment_cover',
                'status' => 'completed',
                'notes' => 'Forced savings from education loan payment',
                'processed_by' => 5,
            ]);

            // Record early payment for education loan (second installment)
            $educationRepayment2 = LoanRepayment::create([
                'loan_id' => $educationLoan->id,
                'member_id' => 8,
                'receipt_number' => 'LR-' . Carbon::parse('2020-10-25')->format('YmdHis') . '004',
                'amount' => 52500,
                'principal_amount' => 50000,
                'interest_amount' => 2500,
                'penalty_amount' => 0,
                'payment_date' => '2020-10-25',
                'payment_method' => 'bank_transfer',
                'reference_number' => 'BANK20201025001',
                'recorded_by' => 5,
                'branch_id' => 2,
                'recorded_location' => 'branch',
                'installment_number' => 2,
                'due_date' => '2020-11-10',
                'payment_status' => 'early',
                'days_late' => -16,
                'balance_before' => 250000,
                'balance_after' => 200000,
                'status' => 'verified',
                'verified_by' => 5,
                'verified_at' => '2020-10-25 09:30:00',
                'notes' => 'Early payment via bank transfer',
            ]);

            DB::commit();

            $this->command->info('✅ Loan data seeded successfully!');
            $this->command->info('==========================================');
            $this->command->info('Loan Statistics:');
            $this->command->info('- Total Loans: 2');
            $this->command->info('- Total Repayments: 4');
            $this->command->info('- Total Guarantors: 3');
            $this->command->info('- Total Collaterals: 2');
            $this->command->info('- Penalty Waivers: 1');
            $this->command->info('- Savings Buffer Transactions: 2');
            $this->command->info('==========================================');

        } catch (\Exception $e) {
            DB::rollBack();
            $this->command->error('Error seeding loan data: ' . $e->getMessage());
            throw $e;
        }
    }
}
