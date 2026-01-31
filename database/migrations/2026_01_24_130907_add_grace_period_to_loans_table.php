<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            // Add grace period columns
            $table->integer('grace_period_days')->default(14)->after('disbursement_date');
            $table->date('grace_period_end_date')->nullable()->after('grace_period_days');

            // Add forced savings tracking
            $table->decimal('total_forced_savings', 15, 2)->default(0)->after('balance')
                  ->comment('Total savings accumulated from loan payments');

            // Add approval workflow tracking
            $table->enum('approval_level_needed', ['branch', 'head_office'])->default('branch')
                  ->after('status');
            $table->foreignId('branch_manager_id')->nullable()->constrained('users')
                  ->onDelete('set null')->after('approved_by');
        });
    }

    public function down(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            // FIRST: Drop the foreign key constraint
            $table->dropForeign(['branch_manager_id']);

            // THEN: Drop the columns
            $table->dropColumn([
                'grace_period_days',
                'grace_period_end_date',
                'total_forced_savings',
                'approval_level_needed',
                'branch_manager_id'
            ]);
        });
    }
};
