<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('forced_savings', function (Blueprint $table) {
            $table->id();

            // ========== LOAN & INSTALLMENT REFERENCE ==========
            $table->foreignId('loan_id')->constrained()->onDelete('cascade');
            $table->foreignId('installment_id')->nullable()->constrained('loan_installments')->onDelete('set null');
            $table->foreignId('member_id')->constrained('users')->onDelete('cascade');

            // ========== AMOUNT DETAILS ==========
            $table->decimal('amount', 15, 2); // The forced savings amount
            $table->decimal('buffer_used', 15, 2)->default(0); // How much used for buffer
            $table->decimal('buffer_available', 15, 2)->storedAs('amount - buffer_used'); // Available for buffer

            // ========== STATUS & DATES ==========
            $table->enum('status', [
                'active',       // Available for buffer
                'used',         // Fully used for buffer
                'locked',       // Temporarily unavailable
                'released',     // Released after loan completion
                'transferred'   // Transferred to regular savings
            ])->default('active');

            $table->date('locked_until')->nullable(); // Can't use until this date
            $table->date('created_date'); // When this forced savings was created

            // ========== SOURCE TRACKING ==========
            $table->foreignId('source_repayment_id')->nullable()->constrained('loan_repayments')->onDelete('set null');
            $table->string('source_type')->default('loan_repayment'); // loan_repayment, adjustment, etc.

            // ========== BUFFER TRANSACTIONS ==========
            $table->json('buffer_transactions')->nullable(); // Array of buffer transactions using this forced savings

            $table->timestamps();

            // ========== INDEXES ==========
            $table->index(['loan_id', 'status']);
            $table->index(['member_id', 'status']);
            $table->index(['installment_id', 'status']);
            $table->index('buffer_available');
            $table->index('created_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('forced_savings');
    }
};
