<?php

namespace Database\Seeders;

use App\Models\Saving;
use App\Models\SavingsBalance;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SavingsSeeder extends Seeder
{
    public function run(): void
    {
        // First, let's get the actual user IDs for John, Mary, and Peter
        $john = User::where('first_name', 'John')->where('last_name', 'Doe')->first();
        $mary = User::where('first_name', 'Mary')->where('last_name', 'Smith')->first();
        $peter = User::where('first_name', 'Peter')->where('last_name', 'Ochieng')->first();

        if (!$john || !$mary || !$peter) {
            $this->command->error('Some users not found. Please run UsersSeeder first.');
            return;
        }

        // Create initial savings transactions for John Doe
        $johnDeposits = [
            [
                'user_id' => $john->id,
                'amount' => 100000,
                'transaction_type' => 'deposit',
                'transaction_date' => '2020-05-05',
                'payment_method' => 'cash',
                'recorded_by' => 5, // Main Branch Treasurer
                'recorded_location' => 'branch',
                'branch_id' => 2,
                'status' => 'verified',
                'verified_by' => 5,
                'verified_at' => '2020-05-05 10:00:00',
            ],
            [
                'user_id' => $john->id,
                'amount' => 50000,
                'transaction_type' => 'deposit',
                'transaction_date' => '2020-06-10',
                'payment_method' => 'cash',
                'recorded_by' => 6, // Mobile Treasurer
                'recorded_location' => 'mobile',
                'branch_id' => 2,
                'status' => 'verified',
                'verified_by' => 6,
                'verified_at' => '2020-06-10 14:30:00',
            ],
            [
                'user_id' => $john->id,
                'amount' => 75000,
                'transaction_type' => 'deposit',
                'transaction_date' => '2020-07-15',
                'payment_method' => 'cash',
                'recorded_by' => 5,
                'recorded_location' => 'branch',
                'branch_id' => 2,
                'status' => 'verified',
                'verified_by' => 5,
                'verified_at' => '2020-07-15 11:15:00',
            ],
        ];

        // Create initial savings transactions for Mary Smith
        $maryDeposits = [
            [
                'user_id' => $mary->id,
                'amount' => 80000,
                'transaction_type' => 'deposit',
                'transaction_date' => '2020-05-12',
                'payment_method' => 'cash',
                'recorded_by' => 5,
                'recorded_location' => 'branch',
                'branch_id' => 2,
                'status' => 'verified',
                'verified_by' => 5,
                'verified_at' => '2020-05-12 09:45:00',
            ],
            [
                'user_id' => $mary->id,
                'amount' => 60000,
                'transaction_type' => 'deposit',
                'transaction_date' => '2020-06-20',
                'payment_method' => 'mobile_money',
                'recorded_by' => 6,
                'recorded_location' => 'mobile',
                'branch_id' => 2,
                'status' => 'verified',
                'verified_by' => 6,
                'verified_at' => '2020-06-20 15:20:00',
            ],
            [
                'user_id' => $mary->id,
                'amount' => 30000,
                'transaction_type' => 'withdrawal',
                'transaction_date' => '2020-07-05',
                'payment_method' => 'cash',
                'recorded_by' => 5,
                'recorded_location' => 'branch',
                'branch_id' => 2,
                'status' => 'approved',
                'verified_by' => 5,
                'verified_at' => '2020-07-05 10:30:00',
                'approved_by' => 3, // Branch Manager
                'approved_at' => '2020-07-05 11:00:00',
                'withdrawal_purpose' => 'medical',
                'requires_approval' => true,
            ],
        ];

        // Create savings for Peter Ochieng (member without phone)
        $peterDeposits = [
            [
                'user_id' => $peter->id,
                'amount' => 40000,
                'transaction_type' => 'deposit',
                'transaction_date' => '2020-06-05',
                'payment_method' => 'cash',
                'recorded_by' => 6,
                'recorded_location' => 'mobile',
                'branch_id' => 2,
                'status' => 'verified',
                'verified_by' => 6,
                'verified_at' => '2020-06-05 16:45:00',
            ],
            [
                'user_id' => $peter->id,
                'amount' => 25000,
                'transaction_type' => 'deposit',
                'transaction_date' => '2020-07-20',
                'payment_method' => 'cash',
                'recorded_by' => 6,
                'recorded_location' => 'mobile',
                'branch_id' => 2,
                'status' => 'verified',
                'verified_by' => 6,
                'verified_at' => '2020-07-20 13:10:00',
            ],
        ];

        // Generate unique reference numbers and combine all transactions
        $allTransactions = array_merge($johnDeposits, $maryDeposits, $peterDeposits);

        foreach ($allTransactions as $index => $transaction) {
            $referenceNumber = 'SAV-' . date('Ymd') . str_pad($index + 1, 4, '0', STR_PAD_LEFT);

            Saving::create(array_merge($transaction, [
                'reference_number' => $referenceNumber,
                'receipt_number' => 'RCT-' . date('Ymd') . str_pad($index + 1, 4, '0', STR_PAD_LEFT),
                'receipt_issued' => true,
                'description' => $transaction['transaction_type'] === 'deposit' ? 'Monthly savings deposit' : 'Emergency withdrawal',
            ]));
        }

        // Update savings balances for ALL users who have savings
        $this->command->info('Updating savings balances...');

        // Get all users who have savings transactions
        $usersWithSavings = Saving::select('user_id')
            ->distinct()
            ->pluck('user_id');

        foreach ($usersWithSavings as $userId) {
            $balance = SavingsBalance::firstOrCreate(
                ['user_id' => $userId],
                [
                    'branch_id' => Saving::where('user_id', $userId)->first()->branch_id,
                    'current_balance' => 0,
                    'available_balance' => 0,
                    'hold_amount' => 0,
                ]
            );

            $balance->updateBalance();

            $this->command->info("Updated balance for user ID: {$userId}");
        }

        // Also update for John, Mary, and Peter specifically to ensure they're updated
        $specificUsers = [$john->id, $mary->id, $peter->id];
        foreach ($specificUsers as $userId) {
            $balance = SavingsBalance::firstOrCreate(
                ['user_id' => $userId],
                [
                    'branch_id' => 2, // Default branch
                    'current_balance' => 0,
                    'available_balance' => 0,
                    'hold_amount' => 0,
                ]
            );

            $balance->updateBalance();

            $this->command->info("Specifically updated balance for user ID: {$userId}");
        }

        // Show summary
        $this->command->info('Savings seeding completed!');
        $this->command->table(
            ['User ID', 'Name', 'Current Balance', 'Available Balance', 'Total Deposits', 'Total Withdrawals'],
            $this->getBalancesSummary($specificUsers)
        );
    }

    private function getBalancesSummary(array $userIds)
    {
        $summary = [];

        foreach ($userIds as $userId) {
            $balance = SavingsBalance::where('user_id', $userId)->first();
            $user = User::find($userId);

            if ($balance && $user) {
                $summary[] = [
                    $userId,
                    $user->first_name . ' ' . $user->last_name,
                    number_format($balance->current_balance, 2),
                    number_format($balance->available_balance, 2),
                    number_format($balance->total_deposits, 2),
                    number_format($balance->total_withdrawals, 2),
                ];
            }
        }

        return $summary;
    }
}
