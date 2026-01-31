<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('branches', function (Blueprint $table) {
            $table->id();

            // ========== BRANCH IDENTIFICATION ==========
            $table->string('branch_code')->unique();
            $table->string('name');
            $table->enum('branch_type', ['head_office', 'main_branch', 'regional_branch'])->default('regional_branch');

            // ========== HIERARCHY ==========
            $table->unsignedBigInteger('parent_branch_id')->nullable();

            // ========== LOCATION ==========
            $table->string('region');
            $table->string('district');
            $table->text('physical_address');

            // ========== CONTACT ==========
            $table->string('branch_phone')->nullable();
            $table->string('branch_email')->nullable();

            // ========== BRANCH MANAGEMENT ==========
            $table->foreignId('branch_manager_id')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('secretary_id')->nullable()->constrained('users')->onDelete('set null');

            // ========== OPERATIONAL ==========
            $table->date('opening_date');

            // ========== STATUS ==========
            $table->enum('status', ['active', 'inactive'])->default('active');

            // ========== AUDIT ==========
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');

            $table->timestamps();
            $table->softDeletes();

            // ========== INDEXES ==========
            $table->index(['branch_type', 'status']);
            $table->index('region');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('branches');
    }
};
