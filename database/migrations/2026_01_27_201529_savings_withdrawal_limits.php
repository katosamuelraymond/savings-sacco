<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('savings_withdrawal_limits', function (Blueprint $table) {
            $table->id();
            $table->enum('limit_type', ['daily', 'weekly', 'monthly']);
            $table->decimal('limit_amount', 15, 2);
            $table->enum('period', ['per_transaction', 'per_day', 'per_week', 'per_month']);
            $table->enum('user_type', ['all', 'new', 'regular'])->default('all');
            $table->foreignId('branch_id')->nullable()->constrained()->onDelete('cascade');
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // Insert default limits
        DB::table('savings_withdrawal_limits')->insert([
            [
                'limit_type' => 'daily',
                'limit_amount' => 50000,
                'period' => 'per_day',
                'user_type' => 'all',
                'branch_id' => null,
                'status' => 'active',
                'notes' => 'Default daily withdrawal limit',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'limit_type' => 'monthly',
                'limit_amount' => 200000,
                'period' => 'per_month',
                'user_type' => 'all',
                'branch_id' => null,
                'status' => 'active',
                'notes' => 'Default monthly withdrawal limit',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('savings_withdrawal_limits');
    }
};
