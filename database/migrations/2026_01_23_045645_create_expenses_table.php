<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->string('expense_number')->unique();
            $table->foreignId('category_id')->constrained('expense_categories')->onDelete('restrict');
            $table->decimal('amount', 15, 2);
            $table->text('description');
            $table->date('expense_date');
            $table->enum('payment_method', ['cash', 'bank_transfer', 'mobile_money', 'cheque']);
            $table->string('paid_to');

            // ========== TREASURER RECORDING ==========
            $table->foreignId('paid_by')->constrained('users')->comment('Treasurer who paid');
            $table->foreignId('recorded_by')->constrained('users')->comment('Treasurer who recorded');
            $table->unsignedBigInteger('branch_id')->nullable();

            // ========== APPROVAL ==========
            $table->foreignId('approved_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('approved_at')->nullable();

            // ========== STATUS ==========
            $table->enum('status', [
                'draft',
                'pending_approval',
                'approved',
                'rejected',
                'paid',
                'cancelled'
            ])->default('draft');

            $table->text('rejection_reason')->nullable();
            $table->enum('priority', ['normal', 'urgent', 'emergency'])->default('normal');

            // ========== BUDGET & FISCAL ==========
            $table->string('budget_code')->nullable();
            $table->year('fiscal_year');

            // ========== DOCUMENTS ==========
            $table->string('receipt_path')->nullable();
            $table->integer('attachments_count')->default(0);

            // ========== NOTES ==========
            $table->text('notes')->nullable();

            $table->timestamps();
            $table->softDeletes();

            // ========== CONSTRAINTS ==========
            $table->foreign('branch_id')->references('id')->on('branches')->onDelete('set null');

            // ========== INDEXES ==========
            $table->index(['category_id', 'expense_date']);
            $table->index(['branch_id', 'status']);
            $table->index(['status', 'expense_date']);
            $table->index('expense_number');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};
