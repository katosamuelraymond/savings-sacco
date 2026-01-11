<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            
            // Member Identification
            $table->string('member_number')->unique();
            
            // Personal Information
            $table->string('first_name');
            $table->string('last_name');
            $table->enum('gender', ['Female', 'Male', 'Other'])->nullable();
            $table->date('date_of_birth')->nullable();
            
            // Contact Information
            $table->string('email')->unique();
            $table->string('phone')->unique();
            $table->text('address')->nullable();
            
            // Employment Information
            $table->string('job_type')->nullable();
            $table->string('employment_status')->nullable()->comment('e.g., Employed, Self-employed, Student, Unemployed');
            
            // Authentication & Security
            $table->string('password');
            $table->timestamp('email_verified_at')->nullable();
            $table->rememberToken();
            
            // Next of Kin Information
            $table->string('next_of_kin_name')->nullable();
            $table->string('next_of_kin_relationship')->nullable()->comment('e.g., Spouse, Parent, Sibling');
            $table->string('next_of_kin_contact')->nullable();
            $table->text('next_of_kin_address')->nullable();
            
            // Document Storage
            $table->string('national_id_path')->nullable()->comment('Path to uploaded national ID document');
            $table->string('profile_picture_path')->nullable();
            
            // Membership Information
            $table->enum('user_type', ['member', 'admin', 'treasurer', 'secretary'])->default('member');
            $table->enum('membership_type', ['regular', 'associate', 'honorary'])->default('regular');
            $table->date('date_joined');
            $table->date('membership_expiry_date')->nullable();
            
            // Status & Flags
            $table->enum('status', ['active', 'inactive', 'suspended', 'pending'])->default('pending');
            $table->boolean('is_approved')->default(false)->comment('Admin approval status');
            $table->boolean('has_agreed_to_terms')->default(false);
            
            // Financial Information (for quick access)
            $table->decimal('share_balance', 15, 2)->default(0);
            $table->decimal('savings_balance', 15, 2)->default(0);
            $table->decimal('loan_balance', 15, 2)->default(0);
            
            // Audit & Meta Information
            $table->foreignId('approved_by')->nullable()->constrained('users');
            $table->timestamp('approved_at')->nullable();
            $table->text('approval_notes')->nullable();
            $table->text('suspension_reason')->nullable();
            $table->timestamp('last_login_at')->nullable();
            $table->ipAddress('last_login_ip')->nullable();
            
            // Timestamps
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes for better performance
            $table->index(['status', 'is_approved']);
            $table->index(['user_type', 'status']);
            $table->index('date_joined');
            $table->index(['last_name', 'first_name']);
            $table->index('membership_expiry_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};