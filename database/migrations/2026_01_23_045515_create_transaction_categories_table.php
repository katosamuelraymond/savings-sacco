<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaction_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->unique();
            $table->text('description')->nullable();

            // ========== BRANCH SCOPE ==========
            $table->unsignedBigInteger('branch_id')->nullable();
            $table->boolean('is_global')->default(true);

            // ========== CATEGORY TYPE ==========
            $table->enum('type', ['income', 'expense', 'transfer', 'adjustment']);
            $table->enum('sub_type', [
                'savings_deposit',
                'savings_withdrawal',
                'share_purchase',
                'share_refund',
                'loan_disbursement',
                'loan_repayment',
                'loan_interest',
                'loan_penalty',
                'membership_fee',
                'registration_fee',
                'other_income',
                'other_expense'
            ]);

            // ========== ACCOUNTING ==========
            $table->string('gl_code')->nullable();

            // ========== RESTRICTIONS ==========
            $table->boolean('requires_approval')->default(false);
            $table->decimal('min_amount', 15, 2)->nullable();
            $table->decimal('max_amount', 15, 2)->nullable();
            $table->boolean('allow_member_use')->default(true);
            $table->boolean('allow_staff_use')->default(true);
            $table->boolean('allow_mobile_treasurer')->default(true);
            $table->boolean('allow_at_branch')->default(true);
            $table->boolean('allow_mobile_collection')->default(false);

            // ========== STATUS ==========
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->boolean('is_system_category')->default(false);

            // ========== AUDIT ==========
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onDelete('set null');

            $table->timestamps();
            $table->softDeletes();

            // ========== INDEXES ==========
            $table->foreign('branch_id')->references('id')->on('branches')->onDelete('cascade');
            $table->index(['branch_id', 'is_active']);
            $table->index(['type', 'sub_type']);
            $table->index(['is_global', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaction_categories');
    }
};
