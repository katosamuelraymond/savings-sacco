<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // First add the columns
            $table->unsignedBigInteger('branch_id')->nullable()->after('remember_token');
            $table->unsignedBigInteger('registered_at_branch_id')->nullable()->after('branch_id');

            // Then add foreign keys (AFTER branches table exists)
            $table->foreign('branch_id')->references('id')->on('branches')->onDelete('set null');
            $table->foreign('registered_at_branch_id')->references('id')->on('branches')->onDelete('set null');

            // Add index
            $table->index(['branch_id', 'role']);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['branch_id']);
            $table->dropForeign(['registered_at_branch_id']);
            $table->dropColumn(['branch_id', 'registered_at_branch_id']);
        });
    }
};
