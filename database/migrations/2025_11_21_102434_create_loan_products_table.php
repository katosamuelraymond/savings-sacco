<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('loan_products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->unique()->nullable(); // Added missing code field
            $table->text('description');
            
            // Loan Amount Range
            $table->decimal('minimum_amount', 15, 2);
            $table->decimal('maximum_amount', 15, 2);
            
            // Interest Rates
            $table->decimal('interest_rate', 5, 2);
            $table->enum('interest_type', ['flat', 'reducing'])->default('reducing');
            
            // Loan Term
            $table->integer('minimum_tenure'); // in months
            $table->integer('maximum_tenure'); // in months
            
            // Fees and Charges
            $table->decimal('processing_fee_rate', 5, 2)->default(0);
            $table->decimal('insurance_fee_rate', 5, 2)->default(0);
            $table->decimal('penalty_rate', 5, 2)->default(0);
            
            // Eligibility Criteria
            $table->integer('minimum_savings_months')->default(3);
            $table->decimal('minimum_savings_balance', 15, 2)->default(0);
            $table->enum('eligibility_type', ['all', 'specific'])->default('all');
            
            // Requirements
            $table->json('requirements')->nullable();
            $table->text('terms_and_conditions')->nullable();
            
            // Status
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes
            $table->index(['is_active', 'sort_order']);
            $table->index('code');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loan_products');
    }
};