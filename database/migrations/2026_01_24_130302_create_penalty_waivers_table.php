<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penalty_waivers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('loan_id')->constrained()->onDelete('cascade');
            $table->foreignId('loan_repayment_id')->nullable()->constrained()->onDelete('cascade');
            $table->decimal('original_penalty', 15, 2);
            $table->decimal('waived_amount', 15, 2);
            $table->decimal('remaining_penalty', 15, 2);
            $table->enum('waiver_type', ['full', 'partial', 'reduction'])->default('partial');
            $table->enum('reason', [
                'sickness',
                'funeral',
                'accident',
                'floods',
                'business_loss',
                'family_emergency',
                'other'
            ])->default('other');
            $table->text('reason_details')->nullable();
            $table->foreignId('approved_by')->constrained('users')->onDelete('cascade');
            $table->enum('approval_level', ['branch_manager', 'head_office'])->default('branch_manager');
            $table->text('approval_notes')->nullable();
            $table->timestamps();

            $table->index('loan_id');
            $table->index('approved_by');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penalty_waivers');
    }
};
