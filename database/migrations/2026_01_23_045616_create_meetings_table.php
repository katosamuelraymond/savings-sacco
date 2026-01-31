<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('meetings', function (Blueprint $table) {
            $table->id();

            // ========== MEETING INFORMATION ==========
            $table->string('title');
            $table->enum('meeting_type', [
                'annual_general',
                'special_general',
                'board',
                'committee',
                'branch'
            ]);
            $table->text('description')->nullable();
            $table->text('agenda')->nullable();

            // ========== SCHEDULE ==========
            $table->date('meeting_date');
            $table->time('start_time');
            $table->time('end_time')->nullable();
            $table->string('venue');

            // ========== BRANCH SCOPE ==========
            $table->unsignedBigInteger('branch_id')->nullable();
            $table->boolean('is_for_all_branches')->default(false);

            // ========== ATTENDEES ==========
            $table->json('invited_members')->nullable()->comment('Array of member IDs');
            $table->json('required_attendees')->nullable()->comment('Array of required member IDs');
            $table->integer('expected_attendance')->nullable();
            $table->integer('actual_attendance')->nullable();

            // ========== STATUS ==========
            $table->enum('status', ['scheduled', 'ongoing', 'completed', 'cancelled', 'postponed'])->default('scheduled');

            // ========== MINUTES ==========
            $table->text('minutes')->nullable();
            $table->json('resolutions')->nullable()->comment('Decisions made');
            $table->json('action_items')->nullable()->comment('Tasks assigned');

            // ========== DOCUMENTS ==========
            $table->string('agenda_file_path')->nullable();
            $table->string('minutes_file_path')->nullable();
            $table->string('attendance_sheet_path')->nullable();

            // ========== CHAIRPERSON ==========
            $table->foreignId('chairperson_id')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('secretary_id')->nullable()->constrained('users')->onDelete('set null');

            // ========== AUDIT ==========
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');

            $table->timestamps();
            $table->softDeletes();

            // ========== INDEXES ==========
            $table->foreign('branch_id')->references('id')->on('branches')->onDelete('set null');
            $table->index(['meeting_type', 'meeting_date']);
            $table->index(['branch_id', 'meeting_date']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('meetings');
    }
};
