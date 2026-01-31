<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loan_settings', function (Blueprint $table) {
            $table->id();
            $table->integer('grace_period_days')->default(14)->comment('Days before first payment');
            $table->decimal('forced_savings_percentage', 5, 2)->default(5.00)->comment('Percentage of payment that goes to savings');
            $table->decimal('penalty_percentage', 5, 2)->default(5.00)->comment('Late payment penalty percentage');
            $table->decimal('min_savings_buffer', 15, 2)->default(10000)->comment('Minimum savings balance required (UGX)');
            $table->decimal('branch_manager_limit', 15, 2)->default(5000000)->comment('Max loan branch manager can approve (UGX)');
            $table->decimal('head_office_limit', 15, 2)->default(20000000)->comment('Max loan head office can approve (UGX)');
            $table->integer('max_loan_term_months')->default(36)->comment('Maximum loan term in months');
            $table->decimal('processing_fee_percentage', 5, 2)->default(1.00);
            $table->decimal('insurance_fee_percentage', 5, 2)->default(0.50);
            $table->timestamps();
        });

        // Insert default settings
        DB::table('loan_settings')->insert([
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
    }

    public function down(): void
    {
        Schema::dropIfExists('loan_settings');
    }
};
