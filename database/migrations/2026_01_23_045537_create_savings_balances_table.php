<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('savings_balances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->unsignedBigInteger('branch_id')->nullable();

            // ========== BALANCES ==========
            $table->decimal('current_balance', 15, 2)->default(0);
            $table->decimal('available_balance', 15, 2)->default(0);
            $table->decimal('hold_amount', 15, 2)->default(0);

            // ========== TOTALS ==========
            $table->decimal('total_deposits', 15, 2)->default(0);
            $table->decimal('total_withdrawals', 15, 2)->default(0);
            $table->decimal('deposits_at_branch', 15, 2)->default(0);
            $table->decimal('deposits_via_mobile', 15, 2)->default(0);
            $table->decimal('withdrawals_at_branch', 15, 2)->default(0);

            // ========== TIME PERIOD TOTALS ==========
            $table->decimal('mtd_deposits', 15, 2)->default(0);
            $table->decimal('mtd_withdrawals', 15, 2)->default(0);
            $table->decimal('ytd_deposits', 15, 2)->default(0);
            $table->decimal('ytd_withdrawals', 15, 2)->default(0);

            // ========== LAST TRANSACTIONS ==========
            $table->decimal('last_deposit_amount', 15, 2)->nullable();
            $table->date('last_deposit_date')->nullable();
            $table->enum('last_deposit_location', ['branch', 'mobile'])->nullable();
            $table->decimal('last_withdrawal_amount', 15, 2)->nullable();
            $table->date('last_withdrawal_date')->nullable();
            $table->date('last_transaction_date')->nullable();

            // ========== STATISTICS ==========
            $table->integer('total_transactions')->default(0);
            $table->decimal('average_monthly_deposit', 15, 2)->default(0);

            // ========== AUDIT ==========
            $table->timestamp('last_updated_at')->useCurrent();
            $table->foreignId('last_updated_by')->nullable()->constrained('users')->onDelete('set null');

            $table->timestamps();

            // ========== CONSTRAINTS ==========
            $table->foreign('branch_id')->references('id')->on('branches')->onDelete('set null');
            $table->unique(['user_id', 'branch_id']);
            $table->index(['user_id', 'last_transaction_date']);
            $table->index(['branch_id', 'current_balance']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('savings_balances');
    }
};
