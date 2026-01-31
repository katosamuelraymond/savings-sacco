<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loan_products', function (Blueprint $table) {
            $table->id();

            // Basic Information
            $table->string('name');
            $table->string('code')->unique();
            $table->string('category')->default('general');
            $table->text('description')->nullable();

            // Financial Parameters
            $table->decimal('min_amount', 15, 2)->default(1000);
            $table->decimal('max_amount', 15, 2)->default(1000000);
            $table->decimal('interest_rate', 5, 2);
            $table->enum('interest_type', ['flat', 'reducing'])->default('flat');

            // Term Parameters
            $table->integer('min_term_months')->default(1);
            $table->integer('max_term_months')->default(60);

            // Eligibility Criteria
            $table->integer('min_membership_months')->default(3);
            $table->decimal('savings_requirement_percentage', 5, 2)->default(10);
            $table->boolean('requires_guarantors')->default(true);
            $table->integer('min_guarantors')->default(2);
            $table->integer('max_guarantors')->default(5);

            // Fees & Charges
            $table->decimal('processing_fee_percentage', 5, 2)->default(1);
            $table->decimal('insurance_fee_percentage', 5, 2)->default(0.5);
            $table->decimal('late_payment_penalty_percentage', 5, 2)->default(5);

            // Status & Audit
            $table->enum('status', ['active', 'inactive', 'archived'])->default('active');
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
            $table->softDeletes();

            // Indexes
            $table->index('category');
            $table->index('status');
            $table->index('created_by');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loan_products');
    }
};
