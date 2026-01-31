<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('savings_settings', function (Blueprint $table) {
            $table->id();
            $table->enum('interest_calculation_method', ['daily', 'monthly', 'quarterly'])->default('monthly');
            $table->decimal('default_interest_rate', 5, 2)->default(5.00);
            $table->decimal('minimum_opening_balance', 15, 2)->default(1000);
            $table->decimal('maximum_daily_withdrawal', 15, 2)->default(50000);
            $table->decimal('maximum_monthly_withdrawal', 15, 2)->default(200000);
            $table->decimal('withdrawal_approval_threshold', 15, 2)->default(50000);
            $table->decimal('buffer_transfer_limit', 5, 2)->default(30)->comment('Max % of savings that can be used for buffer');
            $table->integer('interest_posting_day')->default(31)->comment('Day of month to post interest');
            $table->integer('interest_calculation_day')->default(30)->comment('Day of month to calculate interest');
            $table->boolean('auto_buffer_enabled')->default(false);
            $table->decimal('auto_buffer_percentage', 5, 2)->default(10)->comment('% of loan payment to auto-cover');
            $table->decimal('low_balance_alert', 15, 2)->default(1000);
            $table->integer('inactivity_period_days')->default(90)->comment('Days before account is considered inactive');
            $table->timestamps();
        });

        // Insert default settings
        DB::table('savings_settings')->insert([
            [
                'interest_calculation_method' => 'monthly',
                'default_interest_rate' => 5.00,
                'minimum_opening_balance' => 1000,
                'maximum_daily_withdrawal' => 50000,
                'maximum_monthly_withdrawal' => 200000,
                'withdrawal_approval_threshold' => 50000,
                'buffer_transfer_limit' => 30,
                'interest_posting_day' => 31,
                'interest_calculation_day' => 30,
                'auto_buffer_enabled' => false,
                'auto_buffer_percentage' => 10,
                'low_balance_alert' => 1000,
                'inactivity_period_days' => 90,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('savings_settings');
    }
};
