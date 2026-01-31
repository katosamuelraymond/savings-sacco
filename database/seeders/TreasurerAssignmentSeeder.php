<?php

namespace Database\Seeders;

use App\Models\TreasurerAssignment;
use Illuminate\Database\Seeder;

class TreasurerAssignmentSeeder extends Seeder
{
    public function run(): void
    {
        $assignments = [
            // Main Branch Treasurer (Office Duty)
            [
                'treasurer_id' => 5, // Main Branch Treasurer
                'branch_id' => 2, // Main Branch
                'assignment_type' => 'office_duty',
                'zone' => null,
                'max_cash_limit' => 5000000,
                'status' => 'active',
                'assignment_start_date' => '2020-03-01',
                'assigned_by' => 1, // Head Office Admin
                'assignment_notes' => 'Primary office treasurer for main branch',
            ],
            // Mobile Treasurer for Main Branch
            [
                'treasurer_id' => 6, // Mobile Collector
                'branch_id' => 2, // Main Branch
                'assignment_type' => 'mobile_collection',
                'zone' => 'Kawempe Division',
                'max_cash_limit' => 1000000,
                'status' => 'active',
                'assignment_start_date' => '2020-03-15',
                'assigned_by' => 3, // Main Branch Manager
                'assignment_notes' => 'Mobile collection for Kawempe area',
            ],
        ];

        foreach ($assignments as $assignment) {
            TreasurerAssignment::create($assignment);
        }
    }
}
