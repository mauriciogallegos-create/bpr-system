<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $modules = [
            'employees',
            'departments',
            'positions',
            'branches',
            'shifts',
            'schedules',
            'attendances',
            'leaves',
            'vacations',
            'trainings',
            'evaluations',
            'reports',
            'settings',
            'users',
            'documents',
        ];

        $actions = ['create', 'view', 'edit', 'delete'];

        $extraPermissions = [
            'leaves.approve',
            'vacations.approve',
            'reports.export',
            'settings.edit',
            'settings.view',
            'users.view',
            'users.create',
            'users.edit',
            'users.delete',
            'documents.view',
            'documents.create',
            'documents.edit',
            'documents.delete',
        ];

        $permissions = [];
        foreach ($modules as $module) {
            foreach ($actions as $action) {
                $permName = "{$module}.{$action}";
                if (!in_array($permName, $extraPermissions)) {
                    $extraPermissions[] = $permName;
                }
            }
        }

        $extraPermissions = array_unique($extraPermissions);

        foreach ($extraPermissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        $allPermissions = Permission::pluck('name')->toArray();

        $superAdmin = Role::firstOrCreate(['name' => 'Super Admin', 'guard_name' => 'web']);
        $superAdmin->syncPermissions($allPermissions);

        $hrManagerPerms = array_filter($allPermissions, fn($p) => !str_starts_with($p, 'users.') && !str_starts_with($p, 'settings.'));
        $hrManager = Role::firstOrCreate(['name' => 'HR Manager', 'guard_name' => 'web']);
        $hrManager->syncPermissions($hrManagerPerms);

        $hrAssistantPerms = array_filter($allPermissions, fn($p) => !str_starts_with($p, 'users.') && !str_starts_with($p, 'settings.') && !str_contains($p, 'delete') && !str_starts_with($p, 'reports.'));
        $hrAssistant = Role::firstOrCreate(['name' => 'HR Assistant', 'guard_name' => 'web']);
        $hrAssistant->syncPermissions($hrAssistantPerms);

        $deptManagerPerms = array_filter($allPermissions, fn($p) =>
            str_starts_with($p, 'employees.view') ||
            str_starts_with($p, 'attendances.') ||
            str_starts_with($p, 'leaves.view') ||
            str_starts_with($p, 'leaves.approve') ||
            str_starts_with($p, 'vacations.view') ||
            str_starts_with($p, 'vacations.approve') ||
            str_starts_with($p, 'evaluations.') ||
            str_starts_with($p, 'reports.') ||
            str_starts_with($p, 'trainings.view')
        );
        $deptManager = Role::firstOrCreate(['name' => 'Department Manager', 'guard_name' => 'web']);
        $deptManager->syncPermissions($deptManagerPerms);

        $employeePerms = array_filter($allPermissions, fn($p) =>
            $p === 'employees.view' ||
            $p === 'attendances.view' ||
            $p === 'leaves.view' ||
            $p === 'vacations.view' ||
            $p === 'trainings.view' ||
            $p === 'evaluations.view'
        );
        $employee = Role::firstOrCreate(['name' => 'Employee', 'guard_name' => 'web']);
        $employee->syncPermissions($employeePerms);
    }
}
