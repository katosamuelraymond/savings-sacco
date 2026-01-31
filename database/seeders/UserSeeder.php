<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // ============================================
        // 1. HEAD OFFICE STAFF
        // ============================================
        $this->command->info('Creating head office staff...');

        // Head Office Admin (Active)
        User::create([
            'first_name' => 'Head',
            'last_name' => 'Admin',
            'email' => 'admin@sacco.co.ug',
            'phone' => '0701122334',
            'password' => Hash::make('password123'),
            'role' => 'head_office_admin',
            'status' => 'active',
            'branch_id' => 1,
            'has_agreed_to_terms' => true,
            'terms_agreed_at' => now(),
            'email_verified_at' => now(),
        ]);

        // Head Office Manager (Active)
        User::create([
            'first_name' => 'Head',
            'last_name' => 'Manager',
            'email' => 'manager@sacco.co.ug',
            'phone' => '0701222334',
            'password' => Hash::make('password123'),
            'role' => 'head_office_manager',
            'status' => 'active',
            'branch_id' => 1,
            'has_agreed_to_terms' => true,
            'terms_agreed_at' => now(),
            'email_verified_at' => now(),
        ]);

        // ============================================
        // 2. MAIN BRANCH STAFF
        // ============================================
        $this->command->info('Creating main branch staff...');

        // Main Branch Manager (Active)
        User::create([
            'first_name' => 'Main',
            'last_name' => 'Manager',
            'email' => 'mainmanager@sacco.co.ug',
            'phone' => '0701422334',
            'password' => Hash::make('password123'),
            'role' => 'branch_manager',
            'status' => 'active',
            'branch_id' => 2,
            'staff_id' => 'STF001',
            'position' => 'Branch Manager',
            'employment_date' => '2020-02-01',
            'has_agreed_to_terms' => true,
            'terms_agreed_at' => now(),
            'email_verified_at' => now(),
        ]);

        // Main Branch Secretary (Active)
        User::create([
            'first_name' => 'Main',
            'last_name' => 'Secretary',
            'email' => 'mainsecretary@sacco.co.ug',
            'phone' => '0701522334',
            'password' => Hash::make('password123'),
            'role' => 'branch_secretary',
            'status' => 'active',
            'branch_id' => 2,
            'staff_id' => 'STF002',
            'position' => 'Branch Secretary',
            'employment_date' => '2020-02-15',
            'has_agreed_to_terms' => true,
            'terms_agreed_at' => now(),
            'email_verified_at' => now(),
        ]);

        // Main Branch Treasurer (Active)
        User::create([
            'first_name' => 'Main',
            'last_name' => 'Treasurer',
            'email' => 'maintreasurer@sacco.co.ug',
            'phone' => '0701622334',
            'password' => Hash::make('password123'),
            'role' => 'branch_treasurer',
            'status' => 'active',
            'branch_id' => 2,
            'staff_id' => 'STF003',
            'position' => 'Branch Treasurer',
            'employment_date' => '2020-03-01',
            'treasurer_type' => 'office',
            'has_agreed_to_terms' => true,
            'terms_agreed_at' => now(),
            'email_verified_at' => now(),
        ]);

        // Mobile Treasurer for Main Branch (Active)
        User::create([
            'first_name' => 'Mobile',
            'last_name' => 'Collector',
            'email' => 'mobilecollector@sacco.co.ug',
            'phone' => '0701722334',
            'password' => Hash::make('password123'),
            'role' => 'mobile_treasurer',
            'status' => 'active',
            'branch_id' => 2,
            'staff_id' => 'STF004',
            'position' => 'Mobile Collector',
            'employment_date' => '2020-03-15',
            'treasurer_type' => 'mobile',
            'operational_area' => 'Kawempe Division',
            'has_agreed_to_terms' => true,
            'terms_agreed_at' => now(),
            'email_verified_at' => now(),
        ]);

        // ============================================
        // 3. WESTERN BRANCH STAFF
        // ============================================
        $this->command->info('Creating western branch staff...');

        // Western Branch Manager (Active)
        User::create([
            'first_name' => 'Western',
            'last_name' => 'Manager',
            'email' => 'westernmanager@sacco.co.ug',
            'phone' => '0701922334',
            'password' => Hash::make('password123'),
            'role' => 'branch_manager',
            'status' => 'active',
            'branch_id' => 3,
            'staff_id' => 'STF011',
            'position' => 'Branch Manager',
            'employment_date' => '2020-03-01',
            'has_agreed_to_terms' => true,
            'terms_agreed_at' => now(),
            'email_verified_at' => now(),
        ]);

        // Western Branch Treasurer (Active)
        User::create([
            'first_name' => 'Western',
            'last_name' => 'Treasurer',
            'email' => 'westerntreasurer@sacco.co.ug',
            'phone' => '0702022334',
            'password' => Hash::make('password123'),
            'role' => 'branch_treasurer',
            'status' => 'active',
            'branch_id' => 3,
            'staff_id' => 'STF012',
            'position' => 'Branch Treasurer',
            'employment_date' => '2020-03-15',
            'has_agreed_to_terms' => true,
            'terms_agreed_at' => now(),
            'email_verified_at' => now(),
        ]);

        // ============================================
        // 4. EASTERN BRANCH STAFF
        // ============================================
        $this->command->info('Creating eastern branch staff...');

        // Eastern Branch Manager (Active)
        User::create([
            'first_name' => 'Eastern',
            'last_name' => 'Manager',
            'email' => 'easternmanager@sacco.co.ug',
            'phone' => '0702122334',
            'password' => Hash::make('password123'),
            'role' => 'branch_manager',
            'status' => 'active',
            'branch_id' => 4,
            'staff_id' => 'STF021',
            'position' => 'Branch Manager',
            'employment_date' => '2020-04-01',
            'has_agreed_to_terms' => true,
            'terms_agreed_at' => now(),
            'email_verified_at' => now(),
        ]);

        // Eastern Branch Treasurer (Active)
        User::create([
            'first_name' => 'Eastern',
            'last_name' => 'Treasurer',
            'email' => 'easterntreasurer@sacco.co.ug',
            'phone' => '0702222334',
            'password' => Hash::make('password123'),
            'role' => 'branch_treasurer',
            'status' => 'active',
            'branch_id' => 4,
            'staff_id' => 'STF022',
            'position' => 'Branch Treasurer',
            'employment_date' => '2020-04-15',
            'has_agreed_to_terms' => true,
            'terms_agreed_at' => now(),
            'email_verified_at' => now(),
        ]);

        // ============================================
        // 5. MEMBERS WITH DIFFERENT STATUSES
        // ============================================
        $this->command->info('Creating members with different statuses...');

        // ========== ACTIVE MEMBERS ==========
        $activeMembers = [
            // Main Branch Active Members
            [
                'first_name' => 'John',
                'last_name' => 'Doe',
                'email' => 'johndoe@example.com',
                'phone' => '0702322334',
                'password' => Hash::make('password123'),
                'role' => 'member',
                'status' => 'active',
                'branch_id' => 2,
                'registered_at_branch_id' => 2,
                'member_number' => 'MB-2020-0001',
                'date_joined' => '2020-05-01',
                'gender' => 'male',
                'date_of_birth' => '1985-06-15',
                'address' => 'Kampala, Kawempe',
                'id_number' => 'CM12345678',
                'id_type' => 'national_id',
                'occupation' => 'Businessman',
                'employment_status' => 'self-employed',
                'next_of_kin_name' => 'Jane Doe',
                'next_of_kin_relationship' => 'Wife',
                'next_of_kin_contact' => '0702422334',
                'has_agreed_to_terms' => true,
                'terms_agreed_at' => now(),
                'email_verified_at' => now(),
            ],
            [
                'first_name' => 'Mary',
                'last_name' => 'Smith',
                'email' => 'marysmith@example.com',
                'phone' => '0702522334',
                'password' => Hash::make('password123'),
                'role' => 'member',
                'status' => 'active',
                'branch_id' => 2,
                'registered_at_branch_id' => 2,
                'member_number' => 'MB-2020-0002',
                'date_joined' => '2020-05-10',
                'gender' => 'female',
                'date_of_birth' => '1990-03-22',
                'address' => 'Kampala, Nakawa',
                'id_number' => 'CM87654321',
                'id_type' => 'national_id',
                'occupation' => 'Teacher',
                'employment_status' => 'employed',
                'next_of_kin_name' => 'Peter Smith',
                'next_of_kin_relationship' => 'Husband',
                'next_of_kin_contact' => '0702622334',
                'has_agreed_to_terms' => true,
                'terms_agreed_at' => now(),
                'email_verified_at' => now(),
            ],
            [
                'first_name' => 'Sarah',
                'last_name' => 'Johnson',
                'email' => 'sarahjohnson@example.com',
                'phone' => '0702722334',
                'password' => Hash::make('password123'),
                'role' => 'member',
                'status' => 'active',
                'branch_id' => 2,
                'registered_at_branch_id' => 2,
                'member_number' => 'MB-2020-0003',
                'date_joined' => '2020-06-01',
                'gender' => 'female',
                'date_of_birth' => '1988-08-12',
                'address' => 'Kampala, Makindye',
                'id_number' => 'CM23456789',
                'id_type' => 'national_id',
                'occupation' => 'Nurse',
                'employment_status' => 'employed',
                'next_of_kin_name' => 'James Johnson',
                'next_of_kin_relationship' => 'Husband',
                'next_of_kin_contact' => '0702822334',
                'has_agreed_to_terms' => true,
                'terms_agreed_at' => now(),
                'email_verified_at' => now(),
            ],
            [
                'first_name' => 'David',
                'last_name' => 'Kim',
                'email' => 'davidkim@example.com',
                'phone' => '0702922334',
                'password' => Hash::make('password123'),
                'role' => 'member',
                'status' => 'active',
                'branch_id' => 2,
                'registered_at_branch_id' => 2,
                'member_number' => 'MB-2020-0004',
                'date_joined' => '2020-06-15',
                'gender' => 'male',
                'date_of_birth' => '1975-12-03',
                'address' => 'Kampala, Najjera',
                'id_number' => 'CM34567890',
                'id_type' => 'national_id',
                'occupation' => 'Engineer',
                'employment_status' => 'employed',
                'next_of_kin_name' => 'Grace Kim',
                'next_of_kin_relationship' => 'Wife',
                'next_of_kin_contact' => '0703022334',
                'has_agreed_to_terms' => true,
                'terms_agreed_at' => now(),
                'email_verified_at' => now(),
            ],
            [
                'first_name' => 'Linda',
                'last_name' => 'Chen',
                'email' => 'lindachen@example.com',
                'phone' => '0703122334',
                'password' => Hash::make('password123'),
                'role' => 'member',
                'status' => 'active',
                'branch_id' => 2,
                'registered_at_branch_id' => 2,
                'member_number' => 'MB-2020-0005',
                'date_joined' => '2020-07-01',
                'gender' => 'female',
                'date_of_birth' => '1992-04-25',
                'address' => 'Kampala, Bweyogerere',
                'id_number' => 'CM45678901',
                'id_type' => 'national_id',
                'occupation' => 'Accountant',
                'employment_status' => 'employed',
                'next_of_kin_name' => 'Michael Chen',
                'next_of_kin_relationship' => 'Husband',
                'next_of_kin_contact' => '0703222334',
                'has_agreed_to_terms' => true,
                'terms_agreed_at' => now(),
                'email_verified_at' => now(),
            ],
            [
                'first_name' => 'Robert',
                'last_name' => 'Taylor',
                'email' => 'roberttaylor@example.com',
                'phone' => '0703322334',
                'password' => Hash::make('password123'),
                'role' => 'member',
                'status' => 'active',
                'branch_id' => 2,
                'registered_at_branch_id' => 2,
                'member_number' => 'MB-2020-0006',
                'date_joined' => '2020-07-15',
                'gender' => 'male',
                'date_of_birth' => '1980-09-18',
                'address' => 'Kampala, Ntinda',
                'id_number' => 'CM56789012',
                'id_type' => 'national_id',
                'occupation' => 'Farmer',
                'employment_status' => 'self-employed',
                'next_of_kin_name' => 'Susan Taylor',
                'next_of_kin_relationship' => 'Wife',
                'next_of_kin_contact' => '0703422334',
                'has_agreed_to_terms' => true,
                'terms_agreed_at' => now(),
                'email_verified_at' => now(),
            ],
            [
                'first_name' => 'Susan',
                'last_name' => 'Miller',
                'email' => 'susanmiller@example.com',
                'phone' => '0703522334',
                'password' => Hash::make('password123'),
                'role' => 'member',
                'status' => 'active',
                'branch_id' => 2,
                'registered_at_branch_id' => 2,
                'member_number' => 'MB-2020-0007',
                'date_joined' => '2020-08-01',
                'gender' => 'female',
                'date_of_birth' => '1987-11-30',
                'address' => 'Kampala, Bukoto',
                'id_number' => 'CM67890123',
                'id_type' => 'national_id',
                'occupation' => 'Teacher',
                'employment_status' => 'employed',
                'next_of_kin_name' => 'Thomas Miller',
                'next_of_kin_relationship' => 'Husband',
                'next_of_kin_contact' => '0703622334',
                'has_agreed_to_terms' => true,
                'terms_agreed_at' => now(),
                'email_verified_at' => now(),
            ],
            [
                'first_name' => 'Thomas',
                'last_name' => 'Anderson',
                'email' => 'thomasanderson@example.com',
                'phone' => '0703722334',
                'password' => Hash::make('password123'),
                'role' => 'member',
                'status' => 'active',
                'branch_id' => 2,
                'registered_at_branch_id' => 2,
                'member_number' => 'MB-2020-0008',
                'date_joined' => '2020-08-15',
                'gender' => 'male',
                'date_of_birth' => '1972-02-14',
                'address' => 'Kampala, Kireka',
                'id_number' => 'CM78901234',
                'id_type' => 'national_id',
                'occupation' => 'Business Owner',
                'employment_status' => 'self-employed',
                'next_of_kin_name' => 'Patricia Anderson',
                'next_of_kin_relationship' => 'Wife',
                'next_of_kin_contact' => '0703822334',
                'has_agreed_to_terms' => true,
                'terms_agreed_at' => now(),
                'email_verified_at' => now(),
            ],
            [
                'first_name' => 'Patricia',
                'last_name' => 'White',
                'email' => 'patriciawhite@example.com',
                'phone' => '0703922334',
                'password' => Hash::make('password123'),
                'role' => 'member',
                'status' => 'active',
                'branch_id' => 2,
                'registered_at_branch_id' => 2,
                'member_number' => 'MB-2020-0009',
                'date_joined' => '2020-09-01',
                'gender' => 'female',
                'date_of_birth' => '1995-07-22',
                'address' => 'Kampala, Namugongo',
                'id_number' => 'CM89012345',
                'id_type' => 'national_id',
                'occupation' => 'Student',
                'employment_status' => 'student',
                'next_of_kin_name' => 'Richard White',
                'next_of_kin_relationship' => 'Father',
                'next_of_kin_contact' => '0704022334',
                'has_agreed_to_terms' => true,
                'terms_agreed_at' => now(),
                'email_verified_at' => now(),
            ],
            [
                'first_name' => 'Richard',
                'last_name' => 'Clark',
                'email' => 'richardclark@example.com',
                'phone' => '0704122334',
                'password' => Hash::make('password123'),
                'role' => 'member',
                'status' => 'active',
                'branch_id' => 2,
                'registered_at_branch_id' => 2,
                'member_number' => 'MB-2020-0010',
                'date_joined' => '2020-09-15',
                'gender' => 'male',
                'date_of_birth' => '1968-05-08',
                'address' => 'Kampala, Luzira',
                'id_number' => 'CM90123456',
                'id_type' => 'national_id',
                'occupation' => 'Retired',
                'employment_status' => 'retired',
                'next_of_kin_name' => 'Jennifer Clark',
                'next_of_kin_relationship' => 'Daughter',
                'next_of_kin_contact' => '0704222334',
                'has_agreed_to_terms' => true,
                'terms_agreed_at' => now(),
                'email_verified_at' => now(),
            ],
            // Member without email/phone (for testing)
            [
                'first_name' => 'Peter',
                'last_name' => 'Ochieng',
                'email' => null,
                'phone' => null,
                'password' => null,
                'role' => 'member',
                'status' => 'active',
                'branch_id' => 2,
                'registered_at_branch_id' => 2,
                'member_number' => 'MB-2020-0011',
                'date_joined' => '2020-06-01',
                'gender' => 'male',
                'date_of_birth' => '1978-11-30',
                'address' => 'Kampala, Kisenyi',
                'id_number' => 'CM11223344',
                'id_type' => 'national_id',
                'occupation' => 'Farmer',
                'employment_status' => 'self-employed',
                'next_of_kin_name' => 'Sarah Ochieng',
                'next_of_kin_relationship' => 'Wife',
                'next_of_kin_contact' => '0701122334',
                'has_agreed_to_terms' => true,
                'terms_agreed_at' => now(),
            ],
            // Western Branch Active Members
            [
                'first_name' => 'James',
                'last_name' => 'Wilson',
                'email' => 'jameswilson@example.com',
                'phone' => '0704322334',
                'password' => Hash::make('password123'),
                'role' => 'member',
                'status' => 'active',
                'branch_id' => 3,
                'registered_at_branch_id' => 3,
                'member_number' => 'WB-2020-0001',
                'date_joined' => '2020-06-15',
                'gender' => 'male',
                'address' => 'Mbarara, Kakiika',
                'has_agreed_to_terms' => true,
                'terms_agreed_at' => now(),
                'email_verified_at' => now(),
            ],
            [
                'first_name' => 'Grace',
                'last_name' => 'Mwangi',
                'email' => 'gracemwangi@example.com',
                'phone' => '0704422334',
                'password' => Hash::make('password123'),
                'role' => 'member',
                'status' => 'active',
                'branch_id' => 3,
                'registered_at_branch_id' => 3,
                'member_number' => 'WB-2020-0002',
                'date_joined' => '2020-07-01',
                'gender' => 'female',
                'address' => 'Mbarara, Nyamitanga',
                'has_agreed_to_terms' => true,
                'terms_agreed_at' => now(),
                'email_verified_at' => now(),
            ],
            // Eastern Branch Active Members
            [
                'first_name' => 'Jennifer',
                'last_name' => 'Lee',
                'email' => 'jenniferlee@example.com',
                'phone' => '0704522334',
                'password' => Hash::make('password123'),
                'role' => 'member',
                'status' => 'active',
                'branch_id' => 4,
                'registered_at_branch_id' => 4,
                'member_number' => 'EB-2020-0001',
                'date_joined' => '2020-07-01',
                'gender' => 'female',
                'address' => 'Mbale, Industrial Area',
                'has_agreed_to_terms' => true,
                'terms_agreed_at' => now(),
                'email_verified_at' => now(),
            ],
            [
                'first_name' => 'Daniel',
                'last_name' => 'Moore',
                'email' => 'danielmoore@example.com',
                'phone' => '0704622334',
                'password' => Hash::make('password123'),
                'role' => 'member',
                'status' => 'active',
                'branch_id' => 4,
                'registered_at_branch_id' => 4,
                'member_number' => 'EB-2020-0002',
                'date_joined' => '2020-08-01',
                'gender' => 'male',
                'address' => 'Mbale, Nkoma',
                'has_agreed_to_terms' => true,
                'terms_agreed_at' => now(),
                'email_verified_at' => now(),
            ],
        ];

        foreach ($activeMembers as $member) {
            User::create($member);
        }

        // ========== PENDING APPROVAL MEMBERS ==========
        $this->command->info('Creating pending approval members...');

        $pendingMembers = [
            // Main Branch Pending
            [
                'first_name' => 'Pending',
                'last_name' => 'Member1',
                'email' => 'pending1@example.com',
                'phone' => '0704722334',
                'password' => Hash::make('password123'),
                'role' => 'member',
                'status' => 'pending',
                'branch_id' => 2,
                'registered_at_branch_id' => 2,
                'member_number' => 'MB-PEND-0001',
                'date_joined' => now(),
                'gender' => 'male',
                'date_of_birth' => '1990-01-01',
                'address' => 'Kampala',
                'has_agreed_to_terms' => true,
                'terms_agreed_at' => now(),
                'email_verified_at' => now(),
            ],
            [
                'first_name' => 'Pending',
                'last_name' => 'Member2',
                'email' => 'pending2@example.com',
                'phone' => '0704822334',
                'password' => Hash::make('password123'),
                'role' => 'member',
                'status' => 'pending',
                'branch_id' => 2,
                'registered_at_branch_id' => 2,
                'member_number' => 'MB-PEND-0002',
                'date_joined' => now(),
                'gender' => 'female',
                'date_of_birth' => '1992-02-02',
                'address' => 'Kampala',
                'has_agreed_to_terms' => true,
                'terms_agreed_at' => now(),
                'email_verified_at' => now(),
            ],
            // Western Branch Pending
            [
                'first_name' => 'Pending',
                'last_name' => 'Member3',
                'email' => 'pending3@example.com',
                'phone' => '0704922334',
                'password' => Hash::make('password123'),
                'role' => 'member',
                'status' => 'pending',
                'branch_id' => 3,
                'registered_at_branch_id' => 3,
                'member_number' => 'WB-PEND-0001',
                'date_joined' => now(),
                'gender' => 'male',
                'address' => 'Mbarara',
                'has_agreed_to_terms' => true,
                'terms_agreed_at' => now(),
                'email_verified_at' => now(),
            ],
            // Eastern Branch Pending
            [
                'first_name' => 'Pending',
                'last_name' => 'Member4',
                'email' => 'pending4@example.com',
                'phone' => '0705022334',
                'password' => Hash::make('password123'),
                'role' => 'member',
                'status' => 'pending',
                'branch_id' => 4,
                'registered_at_branch_id' => 4,
                'member_number' => 'EB-PEND-0001',
                'date_joined' => now(),
                'gender' => 'female',
                'address' => 'Mbale',
                'has_agreed_to_terms' => true,
                'terms_agreed_at' => now(),
                'email_verified_at' => now(),
            ],
        ];

        foreach ($pendingMembers as $member) {
            User::create($member);
        }

        // ========== SUSPENDED MEMBERS ==========
        $this->command->info('Creating suspended members...');

        $suspendedMembers = [
            [
                'first_name' => 'Suspended',
                'last_name' => 'Member1',
                'email' => 'suspended1@example.com',
                'phone' => '0705122334',
                'password' => Hash::make('password123'),
                'role' => 'member',
                'status' => 'suspended',
                'branch_id' => 2,
                'registered_at_branch_id' => 2,
                'member_number' => 'MB-SUSP-0001',
                'date_joined' => '2020-05-01',
                'gender' => 'male',
                'suspension_reason' => 'Non-compliance with SACCO rules',
                'has_agreed_to_terms' => true,
                'terms_agreed_at' => now(),
                'email_verified_at' => now(),
            ],
            [
                'first_name' => 'Suspended',
                'last_name' => 'Member2',
                'email' => 'suspended2@example.com',
                'phone' => '0705222334',
                'password' => Hash::make('password123'),
                'role' => 'member',
                'status' => 'suspended',
                'branch_id' => 3,
                'registered_at_branch_id' => 3,
                'member_number' => 'WB-SUSP-0001',
                'date_joined' => '2020-06-01',
                'gender' => 'female',
                'suspension_reason' => 'Defaulted on loan payments',
                'has_agreed_to_terms' => true,
                'terms_agreed_at' => now(),
                'email_verified_at' => now(),
            ],
        ];

        foreach ($suspendedMembers as $member) {
            User::create($member);
        }

        // ========== INACTIVE MEMBERS ==========
        $this->command->info('Creating inactive members...');

        $inactiveMembers = [
            [
                'first_name' => 'Inactive',
                'last_name' => 'Member1',
                'email' => 'inactive1@example.com',
                'phone' => '0705322334',
                'password' => Hash::make('password123'),
                'role' => 'member',
                'status' => 'inactive',
                'branch_id' => 2,
                'registered_at_branch_id' => 2,
                'member_number' => 'MB-INAC-0001',
                'date_joined' => '2020-04-01',
                // Removed 'date_left' => '2021-01-01', as it's not in table schema
                'gender' => 'male',
                'has_agreed_to_terms' => true,
                'terms_agreed_at' => now(),
                'email_verified_at' => now(),
            ],
        ];

        foreach ($inactiveMembers as $member) {
            User::create($member);
        }

        $this->command->info('✅ User seeding completed!');
        $this->command->info('==========================================');
        $this->command->info('User Statistics:');
        $this->command->info('- Head Office Staff: 2 users (Admin, Manager)');
        $this->command->info('- Main Branch Staff: 4 users');
        $this->command->info('- Western Branch Staff: 2 users');
        $this->command->info('- Eastern Branch Staff: 2 users');
        $this->command->info('- Active Members: 18 users');
        $this->command->info('- Pending Approval Members: 4 users');
        $this->command->info('- Suspended Members: 2 users');
        $this->command->info('- Inactive Members: 1 user');
        $this->command->info('- Total: 35 users');
        $this->command->info('==========================================');
    }
}
