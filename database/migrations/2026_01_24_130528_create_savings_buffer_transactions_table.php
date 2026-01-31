<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('savings_buffer_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('loan_id')->constrained()->onDelete('cascade');
            $table->foreignId('loan_repayment_id')->nullable()->constrained()->onDelete('cascade');

            // SIMPLER: Reference user_id directly instead of savings_balance_id
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            $table->decimal('amount', 15, 2);
            $table->enum('transaction_type', ['payment_cover', 'partial_cover']);
            $table->enum('status', ['pending', 'completed', 'reversed'])->default('completed');
            $table->text('notes')->nullable();
            $table->foreignId('processed_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();

            $table->index('loan_id');
            $table->index('user_id');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('savings_buffer_transactions');
    }
};
