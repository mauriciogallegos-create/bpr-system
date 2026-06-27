<?php

namespace Database\Seeders;

use App\Models\LeaveType;
use Illuminate\Database\Seeder;

class LeaveTypeSeeder extends Seeder
{
    public function run(): void
    {
        $leaveTypes = [
            [
                'code' => 'ANNUAL',
                'name' => 'Annual Leave',
                'description' => 'Regular annual vacation leave for employees',
                'is_paid' => true,
                'max_days_per_year' => 30,
                'requires_approval' => true,
                'is_active' => true,
            ],
            [
                'code' => 'SICK',
                'name' => 'Sick Leave',
                'description' => 'Leave for medical reasons and health issues',
                'is_paid' => true,
                'max_days_per_year' => 15,
                'requires_approval' => true,
                'is_active' => true,
            ],
            [
                'code' => 'MATERNITY',
                'name' => 'Maternity Leave',
                'description' => 'Leave for new mothers',
                'is_paid' => true,
                'max_days_per_year' => 98,
                'requires_approval' => true,
                'is_active' => true,
            ],
            [
                'code' => 'PATERNITY',
                'name' => 'Paternity Leave',
                'description' => 'Leave for new fathers',
                'is_paid' => true,
                'max_days_per_year' => 10,
                'requires_approval' => true,
                'is_active' => true,
            ],
            [
                'code' => 'PERSONAL',
                'name' => 'Personal Leave',
                'description' => 'Unpaid leave for personal matters',
                'is_paid' => false,
                'max_days_per_year' => 10,
                'requires_approval' => true,
                'is_active' => true,
            ],
            [
                'code' => 'BEREAVE',
                'name' => 'Bereavement Leave',
                'description' => 'Leave due to death of a family member',
                'is_paid' => true,
                'max_days_per_year' => 5,
                'requires_approval' => true,
                'is_active' => true,
            ],
        ];

        foreach ($leaveTypes as $lt) {
            LeaveType::firstOrCreate(['code' => $lt['code']], $lt);
        }
    }
}
