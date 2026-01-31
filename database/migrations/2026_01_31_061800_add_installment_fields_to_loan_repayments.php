<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('loan_repayments', function (Blueprint $table) {
            // Add forced_savings_amount to track forced savings portion
            $table->decimal('forced_savings_amount', 15, 2)->default(0)->after('penalty_amount');

            // Add installment reference
            $table->foreignId('installment_id')->nullable()->after('loan_id')
                  ->constrained('loan_installments')->nullOnDelete();

            // Add indexes
            $table->index('installment_id');
            $table->index('forced_savings_amount');
        });
    }

    public function down(): void
    {
        Schema::table('loan_repayments', function (Blueprint $table) {
            $table->dropForeign(['installment_id']);
            $table->dropColumn(['forced_savings_amount', 'installment_id']);
        });
    }
};
