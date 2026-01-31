<?php

namespace Database\Seeders;

use App\Models\Meeting;
use Illuminate\Database\Seeder;

class MeetingSeeder extends Seeder
{
    public function run(): void
    {
        $meetings = [
            [
                'title' => 'Annual General Meeting 2023',
                'meeting_type' => 'annual_general', // Changed from 'type'
                'description' => 'Annual General Meeting to review the year 2022 and plan for 2023',
                'agenda' => "1. Opening prayer\n2. Reading of previous minutes\n3. Chairman's report\n4. Treasurer's report\n5. Election of new committee\n6. Any other business\n7. Closing prayer",
                'meeting_date' => '2023-03-15', // Changed from 'date'
                'start_time' => '10:00:00',
                'end_time' => '13:00:00',
                'venue' => 'Main Branch Conference Hall', // Changed from 'location'
                'branch_id' => 2,
                'is_for_all_branches' => true,
                'invited_members' => [7, 8, 9, 10, 11], // Keep as array - migration is JSON
                'required_attendees' => [3, 4, 5], // Keep as array - migration is JSON
                'expected_attendance' => 50,
                'actual_attendance' => 45,
                'status' => 'completed',
                'minutes' => 'The meeting was successful. All reports were presented and approved. New committee elected.',
                'resolutions' => ['Approve annual report', 'Increase share capital', 'Approve budget for 2023'], // Keep as array
                'action_items' => ['Treasurer to implement new interest rates', 'Secretary to update member register'], // Keep as array
                'chairperson_id' => 3, // Branch Manager
                'secretary_id' => 4, // Branch Secretary
                'created_by' => 3,
            ],
            [
                'title' => 'Monthly Members Meeting - June 2023',
                'meeting_type' => 'branch', // Changed from 'type'
                'description' => 'Regular monthly meeting for members',
                'agenda' => "1. Opening\n2. Savings mobilization\n3. Loan applications review\n4. Member issues\n5. Closing",
                'meeting_date' => '2023-06-30', // Changed from 'date'
                'start_time' => '14:00:00',
                'end_time' => '16:00:00',
                'venue' => 'Main Branch Meeting Room', // Changed from 'location'
                'branch_id' => 2,
                'is_for_all_branches' => false,
                'invited_members' => [7, 8, 9], // Keep as array
                'expected_attendance' => 30,
                'status' => 'scheduled',
                'chairperson_id' => 3,
                'secretary_id' => 4,
                'created_by' => 3,
            ],
        ];

        foreach ($meetings as $meeting) {
            Meeting::create($meeting);
        }
    }
}
