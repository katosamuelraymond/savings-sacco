<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();

            // User reference
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');

            // Activity details
            $table->string('type'); // login, profile_update, transaction, loan, system
            $table->string('action'); // descriptive action name
            $table->text('description')->nullable();
            $table->json('data')->nullable(); // JSON data for changes

            // IP and location
            $table->string('ip_address')->nullable();
            $table->string('user_agent')->nullable();
            $table->string('location')->nullable();

            // Reference to related entities - MADE NULLABLE
            $table->unsignedBigInteger('loggable_id')->nullable();
            $table->string('loggable_type')->nullable();
            $table->string('reference_number')->nullable();

            // Timestamps
            $table->timestamps();

            // Indexes
            $table->index(['user_id', 'type']);
            $table->index(['loggable_id', 'loggable_type']);
            $table->index('reference_number');
            $table->index('created_at');

            // Optional: Add composite index for better performance on queries that filter by both
            $table->index(['type', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};
