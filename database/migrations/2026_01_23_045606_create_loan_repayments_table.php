<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loan_repayments', function (Blueprint $table) {
            $table->id();

            // ========== LOAN REFERENCE ==========
            $table->foreignId('loan_id')->constrained()->onDelete('cascade');
            $table->foreignId('member_id')->constrained('users')->onDelete('cascade');

            // ========== PAYMENT DETAILS ==========
            $table->string('receipt_number')->unique();
            $table->decimal('amount', 15, 2);
            $table->decimal('principal_amount', 15, 2);
            $table->decimal('interest_amount', 15, 2);
            $table->decimal('penalty_amount', 15, 2)->default(0);
            $table->date('payment_date');
            $table->enum('payment_method', ['cash', 'bank_transfer', 'mobile_money', 'cheque']);
            $table->string('reference_number')->nullable();

            // ========== SIMPLIFIED TREASURER RECORDING ==========
            $table->foreignId('recorded_by')->constrained('users')->comment('Treasurer who recorded');
            $table->unsignedBigInteger('branch_id')->nullable();
            $table->enum('recorded_location', ['branch', 'mobile'])->default('branch');

            // ========== INSTALLMENT INFO ==========
            $table->integer('installment_number');
            $table->date('due_date');
            $table->enum('payment_status', ['on_time', 'late', 'early'])->default('on_time');
            $table->integer('days_late')->default(0);

            // ========== BALANCES ==========
            $table->decimal('balance_before', 15, 2);
            $table->decimal('balance_after', 15, 2);

            // ========== STATUS ==========
            $table->enum('status', ['pending', 'verified', 'reversed'])->default('pending');
            $table->foreignId('verified_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('verified_at')->nullable();

            // ========== AUDIT ==========
            $table->text('notes')->nullable();

            $table->timestamps();

            // ========== INDEXES ==========
            $table->foreign('branch_id')->references('id')->on('branches')->onDelete('set null');
            $table->index(['loan_id', 'payment_date']);
            $table->index(['member_id', 'payment_date']);
            $table->index(['recorded_by', 'payment_date']);
            $table->index('receipt_number');
            $table->index('due_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loan_repayments');
    }
};
