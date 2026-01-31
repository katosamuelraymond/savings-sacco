<?php

namespace Database\Seeders;

use App\Models\Branch;
use Illuminate\Database\Seeder;

class BranchSeeder extends Seeder
{
    public function run(): void
    {
        $branches = [
            [
                'branch_code' => 'HO001',
                'name' => 'Head Office',
                'branch_type' => 'head_office',
                'parent_branch_id' => null,
                'region' => 'Central',
                'district' => 'Kampala',
                'physical_address' => 'Plot 123, Kampala Road, Kampala',
                'branch_phone' => '0414-123456',
                'branch_email' => 'headoffice@sacco.co.ug',
                'opening_date' => '2020-01-01',
                'status' => 'active',
            ],
            [
                'branch_code' => 'MB001',
                'name' => 'Main Branch',
                'branch_type' => 'main_branch',
                'parent_branch_id' => 1, // Head Office
                'region' => 'Central',
                'district' => 'Kampala',
                'physical_address' => 'Plot 456, Jinja Road, Kampala',
                'branch_phone' => '0414-234567',
                'branch_email' => 'mainbranch@sacco.co.ug',
                'opening_date' => '2020-02-01',
                'status' => 'active',
            ],
            [
                'branch_code' => 'WB001',
                'name' => 'Western Region Branch',
                'branch_type' => 'regional_branch',
                'parent_branch_id' => 2, // Main Branch
                'region' => 'Western',
                'district' => 'Mbarara',
                'physical_address' => 'Plot 789, Mbarara Road, Mbarara',
                'branch_phone' => '0485-345678',
                'branch_email' => 'western@sacco.co.ug',
                'opening_date' => '2020-03-01',
                'status' => 'active',
            ],
            [
                'branch_code' => 'EB001',
                'name' => 'Eastern Region Branch',
                'branch_type' => 'regional_branch',
                'parent_branch_id' => 2, // Main Branch
                'region' => 'Eastern',
                'district' => 'Mbale',
                'physical_address' => 'Plot 101, Mbale Road, Mbale',
                'branch_phone' => '0455-456789',
                'branch_email' => 'eastern@sacco.co.ug',
                'opening_date' => '2020-04-01',
                'status' => 'active',
            ],
        ];

        foreach ($branches as $branch) {
            Branch::create($branch);
        }
    }
}
