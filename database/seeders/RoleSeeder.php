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
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        Permission::create(['name' => 'manage users']);
        Permission::create(['name' => 'manage leave-types']);
        Permission::create(['name' => 'manage holidays']);
        Permission::create(['name' => 'approve leave']);
        Permission::create(['name' => 'view reports']);
        Permission::create(['name' => 'manage attendance']);
        Permission::create(['name' => 'manage settings']);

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

        $departments = [
            ['name' => 'Engineering'],
            ['name' => 'Human Resources'],
            ['name' => 'Marketing'],
            ['name' => 'Finance'],
            ['name' => 'Operations'],
        ];

        foreach ($departments as $dept) {
            Department::create($dept);
        }

        $adminUser = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'department_id' => Department::where('name', 'Operations')->first()->id,
        ]);
        $adminUser->assignRole('admin');

        $hrUser = User::create([
            'name' => 'HR Manager',
            'email' => 'hr@example.com',
            'password' => bcrypt('password'),
            'department_id' => Department::where('name', 'Human Resources')->first()->id,
        ]);
        $hrUser->assignRole('hr');

        $managerUser = User::create([
            'name' => 'John Manager',
            'email' => 'manager@example.com',
            'password' => bcrypt('password'),
            'department_id' => Department::where('name', 'Engineering')->first()->id,
        ]);
        $managerUser->assignRole('manager');

        $employeeNames = [
            ['name' => 'Alice Johnson', 'dept' => 'Engineering'],
            ['name' => 'Bob Smith', 'dept' => 'Engineering'],
            ['name' => 'Carol Williams', 'dept' => 'Marketing'],
            ['name' => 'David Brown', 'dept' => 'Marketing'],
            ['name' => 'Eve Davis', 'dept' => 'Finance'],
            ['name' => 'Frank Miller', 'dept' => 'Finance'],
            ['name' => 'Grace Wilson', 'dept' => 'Human Resources'],
            ['name' => 'Henry Moore', 'dept' => 'Operations'],
            ['name' => 'Ivy Taylor', 'dept' => 'Engineering'],
            ['name' => 'Jack Anderson', 'dept' => 'Marketing'],
        ];

        foreach ($employeeNames as $i => $emp) {
            $user = User::create([
                'name' => $emp['name'],
                'email' => strtolower(str_replace(' ', '.', $emp['name'])) . '@example.com',
                'password' => bcrypt('password'),
                'department_id' => Department::where('name', $emp['dept'])->first()->id,
                'manager_id' => $managerUser->id,
            ]);
            $user->assignRole('employee');
        }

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
