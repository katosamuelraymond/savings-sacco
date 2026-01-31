<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('savings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('category_id')->nullable()->constrained('transaction_categories')->onDelete('set null');
            $table->decimal('amount', 15, 2);
            $table->enum('transaction_type', ['deposit', 'withdrawal']);
            $table->date('transaction_date');
            $table->string('reference_number')->unique();
            $table->text('description')->nullable();
            $table->enum('payment_method', ['cash', 'bank_transfer', 'mobile_money', 'cheque']);

            // ========== SIMPLIFIED TREASURER RECORDING ==========
            $table->foreignId('recorded_by')->constrained('users')->comment('Treasurer who recorded this');
            $table->enum('recorded_location', ['branch', 'mobile'])->default('branch');
            // REMOVED: collection_point, gps_coordinates

            // ========== BRANCH INFO ==========
            $table->unsignedBigInteger('branch_id')->nullable();

            // ========== VERIFICATION & APPROVAL ==========
            $table->foreignId('verified_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('verified_at')->nullable();
            $table->boolean('requires_approval')->default(false);
            $table->foreignId('approved_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('approved_at')->nullable();
            $table->text('approval_notes')->nullable();

            // ========== STATUS ==========
            $table->enum('status', ['pending', 'verified', 'approved', 'rejected', 'reversed'])->default('pending');
            $table->text('rejection_reason')->nullable();

            // ========== RECEIPT INFO ==========
            $table->string('receipt_number')->nullable()->unique();
            $table->boolean('receipt_issued')->default(false);

            // ========== FOR WITHDRAWALS ONLY ==========
            $table->enum('withdrawal_purpose', [
                'emergency', 'education', 'medical', 'business', 'personal', 'other'
            ])->nullable();

            // ========== AUDIT ==========
            $table->foreignId('reversed_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('reversed_at')->nullable();
            $table->text('reversal_reason')->nullable();

            $table->timestamps();
            $table->softDeletes();

            // ========== INDEXES ==========
            $table->foreign('branch_id')->references('id')->on('branches')->onDelete('set null');
            $table->index(['user_id', 'transaction_date']);
            $table->index(['status', 'transaction_date']);
            $table->index(['transaction_type', 'status']);
            $table->index(['recorded_by', 'transaction_date']);
            $table->index(['branch_id', 'recorded_location']);
            $table->index('reference_number');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('savings');
    }
};
