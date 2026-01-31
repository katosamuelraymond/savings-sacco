<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loan_approval_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('loan_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('user_role')->comment('branch_manager, head_office_manager, etc.');
            $table->enum('action', [
                'submitted',
                'reviewed',
                'recommended',
                'approved',
                'rejected',
                'disbursed',
                'completed'
            ]);
            $table->text('notes')->nullable();
            $table->enum('approval_level', ['branch', 'regional', 'head_office'])->default('branch');
            $table->json('metadata')->nullable()->comment('JSON data of loan state at this point');
            $table->timestamps();

            $table->index('loan_id');
            $table->index('user_id');
            $table->index(['loan_id', 'action']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loan_approval_logs');
    }
};
