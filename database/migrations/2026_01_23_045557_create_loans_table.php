<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loans', function (Blueprint $table) {
            $table->id();

            // ========== LOAN INFORMATION ==========
            $table->foreignId('member_id')->constrained('users')->onDelete('cascade');
            $table->string('loan_number')->unique();
            $table->enum('loan_type', [
                'emergency',
                'education',
                'business',
                'development',
                'agriculture',
                'personal'
            ]);

            // Add loan_product_id RIGHT AFTER loan_type
            $table->foreignId('loan_product_id')->nullable()
                ->constrained()->onDelete('set null');

            // ========== AMOUNTS ==========
            $table->decimal('principal_amount', 15, 2);
            $table->decimal('interest_rate', 5, 2);
            $table->decimal('total_amount', 15, 2);
            $table->decimal('amount_disbursed', 15, 2)->default(0);
            $table->decimal('amount_paid', 15, 2)->default(0);
            $table->decimal('balance', 15, 2)->default(0);

            // ========== TERMS ==========
            $table->integer('term_months');
            $table->decimal('monthly_installment', 15, 2);
            $table->date('application_date');
            $table->date('approval_date')->nullable();
            $table->date('disbursement_date')->nullable();
            $table->date('first_payment_date')->nullable();
            $table->date('maturity_date')->nullable();

            // ========== APPROVAL PROCESS ==========
            $table->enum('status', [
                'draft',
                'submitted',
                'under_review',
                'pending_head_office', // ADDED THIS
                'approved',
                'rejected',
                'disbursed',
                'active',
                'completed',
                'defaulted'
            ])->default('draft');

            $table->foreignId('reviewed_by')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('approved_by')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('disbursed_by')->nullable()->constrained('users')->onDelete('set null');

            $table->text('review_notes')->nullable();
            $table->text('approval_notes')->nullable();
            $table->text('rejection_reason')->nullable();

            // ========== BRANCH INFORMATION ==========
            $table->unsignedBigInteger('branch_id')->nullable();

            // ========== GUARANTORS ==========
            $table->json('guarantors')->nullable()->comment('Array of member IDs who guaranteed');

            // ========== PAYMENT INFO ==========
            $table->integer('installments_paid')->default(0);
            $table->integer('installments_missed')->default(0);
            $table->date('last_payment_date')->nullable();
            $table->date('next_payment_date')->nullable();

            // ========== PENALTIES ==========
            $table->decimal('penalty_amount', 15, 2)->default(0);
            $table->integer('days_overdue')->default(0);

            // ========== AUDIT ==========
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');

            $table->timestamps();
            $table->softDeletes();

            // ========== INDEXES ==========
            $table->foreign('branch_id')->references('id')->on('branches')->onDelete('set null');
            $table->index(['member_id', 'status']);
            $table->index(['branch_id', 'status']);
            $table->index('loan_number');
            $table->index('application_date');
            $table->index('next_payment_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loans');
    }
};
