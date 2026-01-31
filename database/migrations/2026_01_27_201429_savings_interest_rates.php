<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('savings_interest_rates', function (Blueprint $table) {
            $table->id();
            $table->string('rate_name');
            $table->decimal('interest_rate', 5, 2);
            $table->decimal('min_balance', 15, 2)->default(0);
            $table->decimal('max_balance', 15, 2)->nullable();
            $table->enum('calculation_method', ['daily', 'monthly', 'quarterly'])->default('monthly');
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->date('effective_date')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('savings_interest_rates');
    }
};
