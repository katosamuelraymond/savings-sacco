<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Add occupation column
            if (!Schema::hasColumn('users', 'occupation')) {
                $table->string('occupation')->nullable()->after('id_type');
            }

            // Add employment_status column
            if (!Schema::hasColumn('users', 'employment_status')) {
                $table->enum('employment_status', [
                    'employed',
                    'self-employed',
                    'unemployed',
                    'student',
                    'retired'
                ])->nullable()->after('occupation');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['occupation', 'employment_status']);
        });
    }
};
