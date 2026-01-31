<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loan_installments', function (Blueprint $table) {
            $table->id();

            // ========== LOAN REFERENCE ==========
            $table->foreignId('loan_id')->constrained()->onDelete('cascade');
            $table->integer('installment_number'); // 1, 2, 3...

            // ========== AMOUNT DETAILS ==========
            $table->decimal('principal_due', 15, 2);
            $table->decimal('interest_due', 15, 2);
            $table->decimal('forced_savings_due', 15, 2)->default(0); // 5% of total due
            $table->decimal('total_due', 15, 2); // principal + interest + forced savings

            // ========== PAYMENT DATES ==========
            $table->date('due_date');
            $table->date('paid_date')->nullable();

            // ========== PAYMENT STATUS ==========
            $table->enum('status', [
                'pending',      // Not yet due
                'due',          // Currently due
                'paid',         // Fully paid with cash
                'paid_with_buffer', // Paid using buffer
                'partially_paid',   // Partial payment
                'overdue',      // Past due date
                'buffer_used',  // Buffer used for this installment
                'waived'        // Waived/special case
            ])->default('pending');

            // ========== PAYMENT AMOUNTS ==========
            $table->decimal('amount_paid', 15, 2)->default(0);
            $table->decimal('cash_paid', 15, 2)->default(0); // Actual cash from member
            $table->decimal('forced_savings_applied', 15, 2)->default(0); // From forced savings
            $table->decimal('regular_savings_applied', 15, 2)->default(0); // From regular savings
            $table->decimal('penalty_applied', 15, 2)->default(0);

            // ========== BUFFER TRACKING ==========
            $table->boolean('buffer_used')->default(false);
            $table->enum('buffer_source', ['none', 'forced_only', 'regular_only', 'both'])->default('none');
            $table->decimal('buffer_amount', 15, 2)->default(0);

            // ========== REPAYMENT REFERENCE ==========
            $table->foreignId('repayment_id')->nullable()->constrained('loan_repayments')->onDelete('set null');

            // ========== AUDIT ==========
            $table->text('notes')->nullable();

            $table->timestamps();

            // ========== INDEXES ==========
            $table->index(['loan_id', 'installment_number']);
            $table->index(['loan_id', 'due_date']);
            $table->index(['loan_id', 'status']);
            $table->index('due_date');
            $table->unique(['loan_id', 'installment_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loan_installments');
    }
};
