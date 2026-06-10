<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\LeaveType;
use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        Permission::create(['name' => 'manage users']);
        Permission::create(['name' => 'manage leave-types']);
        Permission::create(['name' => 'manage holidays']);
        Permission::create(['name' => 'approve leave']);
        Permission::create(['name' => 'view reports']);
        Permission::create(['name' => 'manage attendance']);
        Permission::create(['name' => 'manage settings']);

        // Create roles and assign permissions
        $admin = Role::create(['name' => 'admin']);
        $admin->givePermissionTo(Permission::all());

        $hr = Role::create(['name' => 'hr']);
        $hr->givePermissionTo([
            'manage users',
            'manage leave-types',
            'manage holidays',
            'approve leave',
            'view reports',
            'manage attendance',
        ]);

        $manager = Role::create(['name' => 'manager']);
        $manager->givePermissionTo([
            'approve leave',
            'view reports',
        ]);

        $employee = Role::create(['name' => 'employee']);
        // Employee has no special permissions beyond what they can do via their own access

        // Create default departments
        $departments = [
            ['name' => 'Engineering', 'head_id' => null],
            ['name' => 'Human Resources', 'head_id' => null],
            ['name' => 'Marketing', 'head_id' => null],
            ['name' => 'Finance', 'head_id' => null],
            ['name' => 'Operations', 'head_id' => null],
        ];

        foreach ($departments as $dept) {
            Department::create($dept);
        }

        // Create default admin user
        $adminUser = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'department_id' => Department::where('name', 'Operations')->first()->id,
        ]);
        $adminUser->assignRole('admin');

        // Create default HR user
        $hrUser = User::create([
            'name' => 'HR Manager',
            'email' => 'hr@example.com',
            'password' => bcrypt('password'),
            'department_id' => Department::where('name', 'Human Resources')->first()->id,
        ]);
        $hrUser->assignRole('hr');

        // Create default leave types
        $leaveTypes = [
            ['name' => 'Casual Leave', 'days_allowed' => 12, 'is_paid' => true],
            ['name' => 'Sick Leave', 'days_allowed' => 15, 'is_paid' => true],
            ['name' => 'Annual Leave', 'days_allowed' => 20, 'is_paid' => true],
            ['name' => 'Maternity Leave', 'days_allowed' => 90, 'is_paid' => true],
            ['name' => 'Paternity Leave', 'days_allowed' => 10, 'is_paid' => true],
            ['name' => 'Unpaid Leave', 'days_allowed' => 30, 'is_paid' => false],
        ];

        foreach ($leaveTypes as $lt) {
            LeaveType::create($lt);
        }
    }
}
