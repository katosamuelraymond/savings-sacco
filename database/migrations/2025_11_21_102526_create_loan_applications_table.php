<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLoanApplicationsTable extends Migration
{
    public function up()
    {
        Schema::create('loan_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('loan_product_id')->constrained()->onDelete('cascade');
            $table->string('application_number')->unique();
            $table->decimal('requested_amount', 15, 2);
            $table->integer('requested_tenure');
            $table->decimal('approved_amount', 15, 2)->nullable();
            $table->integer('approved_tenure')->nullable();
            $table->decimal('interest_rate', 5, 2);
            $table->decimal('monthly_repayment', 15, 2);
            $table->decimal('total_repayment', 15, 2);
            $table->text('purpose');
            $table->text('repayment_plan')->nullable();
            $table->text('collateral_description')->nullable();
            $table->json('guarantors')->nullable();
            $table->enum('status', ['submitted', 'under_review', 'approved', 'rejected', 'disbursed'])->default('submitted');
            $table->foreignId('reviewed_by')->nullable()->constrained('users');
            $table->foreignId('approved_by')->nullable()->constrained('users');
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('disbursed_at')->nullable();
            $table->text('applicant_notes')->nullable();
            $table->text('reviewer_notes')->nullable();
            $table->text('approval_notes')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->string('application_form_path')->nullable();
            $table->string('supporting_documents_path')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->foreignId('updated_by')->constrained('users');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('loan_applications');
    }
}