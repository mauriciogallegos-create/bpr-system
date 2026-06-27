<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RolePermissionSeeder::class,
            SettingSeeder::class,
            DocumentTypeSeeder::class,
            EvaluationCriteriaSeeder::class,
            LeaveTypeSeeder::class,
        ]);

        $this->call([
            DepartmentSeeder::class,
            PositionSeeder::class,
            BranchSeeder::class,
            ShiftSeeder::class,
        ]);

        $adminUser = User::firstOrCreate(
            ['email' => 'admin@bpr.com'],
            [
                'username' => 'admin',
                'password' => Hash::make('password'),
                'is_active' => true,
            ]
        );
        if (!$adminUser->hasRole('Super Admin')) {
            $adminUser->assignRole('Super Admin');
        }

        $hrUser = User::firstOrCreate(
            ['email' => 'hr@bpr.com'],
            [
                'username' => 'hrmanager',
                'password' => Hash::make('password'),
                'is_active' => true,
            ]
        );
        if (!$hrUser->hasRole('HR Manager')) {
            $hrUser->assignRole('HR Manager');
        }

        $this->call(EmployeeSeeder::class);

        $this->call([
            AttendanceSeeder::class,
            LeaveSeeder::class,
            VacationSeeder::class,
            TrainingSeeder::class,
            EvaluationSeeder::class,
        ]);
    }
}
