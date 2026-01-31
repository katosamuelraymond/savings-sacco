<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('savings_interests', function (Blueprint $table) {
            $table->id();
            $table->string('batch_reference')->unique();
            $table->date('calculation_date');
            $table->date('posting_date');
            $table->decimal('interest_rate', 5, 2);
            $table->enum('calculation_period', ['monthly', 'quarterly', 'semi_annual', 'annual']);
            $table->integer('total_members')->default(0);
            $table->decimal('total_interest', 15, 2)->default(0);
            $table->foreignId('posted_by')->constrained('users')->onDelete('cascade');
            $table->enum('status', ['pending', 'posted', 'reversed'])->default('pending');
            $table->text('reversal_reason')->nullable();
            $table->foreignId('reversed_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('reversed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('savings_interests');
    }
};
