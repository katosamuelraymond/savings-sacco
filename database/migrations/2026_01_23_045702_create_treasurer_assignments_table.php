<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('treasurer_assignments', function (Blueprint $table) {
            $table->id();

            // ========== TREASURER ==========
            $table->foreignId('treasurer_id')->constrained('users');

            // ========== ASSIGNMENT DETAILS ==========
            $table->unsignedBigInteger('branch_id')->nullable();
            $table->enum('assignment_type', ['office_duty', 'mobile_collection']);
            $table->string('zone')->nullable()->comment('For mobile treasurers');
            $table->string('village')->nullable()->comment('For mobile treasurers');

            // ========== SCHEDULE ==========
            $table->json('collection_schedule')->nullable()->comment('Days of the week');
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();

            // ========== LIMITS ==========
            $table->decimal('max_cash_limit', 15, 2)->default(0);
            $table->integer('max_transactions_per_day')->default(0);

            // ========== STATUS ==========
            $table->enum('status', ['active', 'on_leave', 'suspended'])->default('active');

            // ========== DATES ==========
            $table->date('assignment_start_date');
            $table->date('assignment_end_date')->nullable();

            // ========== AUDIT ==========
            $table->foreignId('assigned_by')->constrained('users');
            $table->text('assignment_notes')->nullable();

            $table->timestamps();
            $table->softDeletes();

            // ========== CONSTRAINTS ==========
            $table->foreign('branch_id')->references('id')->on('branches')->onDelete('set null');

            // ========== INDEXES ==========
            $table->index(['treasurer_id', 'status']);
            $table->index(['branch_id', 'assignment_type']);
            $table->index(['assignment_type', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('treasurer_assignments');
    }
};
