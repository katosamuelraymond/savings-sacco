<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('expense_categories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->string('name');
            $table->string('code')->unique();
            $table->text('description')->nullable();
            $table->string('gl_account')->nullable();

            // ========== BRANCH SCOPE ==========
            $table->unsignedBigInteger('branch_id')->nullable();
            $table->boolean('is_global')->default(true);

            // ========== RESTRICTIONS ==========
            $table->boolean('budget_required')->default(true);
            $table->boolean('approval_required')->default(true);
            $table->decimal('max_amount', 15, 2)->nullable();

            // ========== STATUS ==========
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);

            $table->timestamps();
            $table->softDeletes();

            // ========== CONSTRAINTS ==========
            $table->foreign('parent_id')->references('id')->on('expense_categories')->onDelete('set null');
            $table->foreign('branch_id')->references('id')->on('branches')->onDelete('cascade');

            // ========== INDEXES ==========
            $table->index(['branch_id', 'is_active']);
            $table->index(['parent_id', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expense_categories');
    }
};
