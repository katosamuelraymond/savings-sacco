<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('collaterals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('loan_id')->constrained()->onDelete('cascade');
            $table->string('item_name');
            $table->text('description')->nullable();
            $table->decimal('estimated_value', 15, 2)->nullable();
            $table->string('photo_path')->nullable();
            $table->string('serial_number')->nullable();
            $table->string('condition')->nullable();
            $table->enum('status', ['pledged', 'released', 'forfeited'])->default('pledged');
            $table->date('release_date')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();

            $table->index('loan_id');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('collaterals');
    }
};
