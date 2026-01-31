<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('guarantors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('loan_id')->constrained()->onDelete('cascade');
            $table->string('full_name');
            $table->string('phone_number');
            $table->string('relationship')->nullable()->comment('Friend, relative, colleague, etc.');
            $table->string('id_number')->nullable();
            $table->string('id_copy_path')->nullable()->comment('Path to ID photocopy');
            $table->string('residence')->nullable()->comment('Address/Location');
            $table->string('occupation')->nullable();
            $table->enum('status', ['pending', 'verified', 'rejected'])->default('pending');
            $table->boolean('contacted')->default(false);
            $table->date('contacted_date')->nullable();
            $table->text('contact_notes')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();

            $table->index('loan_id');
            $table->index('phone_number');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('guarantors');
    }
};
