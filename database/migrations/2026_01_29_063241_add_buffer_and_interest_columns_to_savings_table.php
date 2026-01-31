<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('savings', function (Blueprint $table) {
            // Add buffer transaction reference
            $table->foreignId('buffer_transaction_id')
                  ->nullable()
                  ->after('reversal_reason')
                  ->constrained('savings_buffer_transactions')
                  ->nullOnDelete();

            // Add interest batch reference
            $table->foreignId('interest_batch_id')
                  ->nullable()
                  ->after('buffer_transaction_id')
                  ->constrained('savings_interests')
                  ->nullOnDelete();

            // Add reversal reference
            $table->foreignId('reversal_of_id')
                  ->nullable()
                  ->after('interest_batch_id')
                  ->constrained('savings')
                  ->nullOnDelete();

            // Add indexes for performance
            $table->index('buffer_transaction_id');
            $table->index('interest_batch_id');
            $table->index('reversal_of_id');
        });
    }

    public function down(): void
    {
        Schema::table('savings', function (Blueprint $table) {
            $table->dropForeign(['buffer_transaction_id']);
            $table->dropForeign(['interest_batch_id']);
            $table->dropForeign(['reversal_of_id']);

            $table->dropColumn([
                'buffer_transaction_id',
                'interest_batch_id',
                'reversal_of_id'
            ]);
        });
    }
};
