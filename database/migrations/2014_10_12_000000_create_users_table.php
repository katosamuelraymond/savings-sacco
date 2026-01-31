<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();

            // ========== BASIC INFORMATION ==========
            $table->string('first_name');
            $table->string('last_name');
            $table->string('middle_name')->nullable();
            $table->enum('gender', ['female', 'male'])->nullable();
            $table->date('date_of_birth')->nullable();

            // ========== CONTACT INFORMATION ==========
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->text('address')->nullable();

            // ========== AUTHENTICATION ==========
            $table->string('password')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->rememberToken();

            // ========== ROLE ==========
            $table->enum('role', [
                // Technical
                'system_admin',

                // Head Office
                'head_office_admin',
                'head_office_manager',

                // Branch
                'branch_manager',
                'branch_secretary',
                'branch_treasurer',
                'mobile_treasurer',

                // Member
                'member'
            ])->default('member');

            // ========== MEMBER INFORMATION ==========
            $table->string('member_number')->nullable()->unique();
            $table->date('date_joined')->nullable();

            // ========== STAFF INFORMATION ==========
            $table->string('staff_id')->nullable()->unique();
            $table->string('position')->nullable();
            $table->date('employment_date')->nullable();
            $table->enum('treasurer_type', ['office', 'mobile'])->nullable();
            $table->string('operational_area')->nullable();

            // ========== STATUS ==========
            $table->enum('status', ['pending', 'active','rejected', 'suspended', 'inactive'])->default('pending');
            $table->text('suspension_reason')->nullable();

            $table->foreignId('approved_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('approved_at')->nullable();
            $table->text('approval_notes')->nullable();

            // ========== DOCUMENTS ==========
            $table->string('national_id_path')->nullable();
            $table->string('profile_picture')->nullable();

            // ========== NEXT OF KIN ==========
            $table->string('next_of_kin_name')->nullable();
            $table->string('next_of_kin_relationship')->nullable();
            $table->string('next_of_kin_contact')->nullable();

            // ========== IDENTIFICATION ==========
            $table->string('id_number')->nullable();
            $table->enum('id_type', ['national_id', 'passport'])->nullable();

            // ========== TERMS ==========
            $table->boolean('has_agreed_to_terms')->default(false);
            $table->timestamp('terms_agreed_at')->nullable();

            // ========== AUDIT ==========
            $table->timestamp('last_login_at')->nullable();
            $table->ipAddress('last_login_ip')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');

            $table->timestamps();
            $table->softDeletes();

            // ========== INDEXES ==========
            $table->index(['role', 'status']);
            $table->index('member_number');
            $table->index(['last_name', 'first_name']);
            $table->index('date_joined');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
