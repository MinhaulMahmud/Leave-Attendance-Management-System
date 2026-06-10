<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MiddlewareTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RoleSeeder::class);
    }

    public function test_employee_role_exists(): void
    {
        $employee = User::factory()->create(['department_id' => null]);
        $employee->assignRole('employee');
        $this->assertTrue($employee->hasRole('employee'));
    }

    public function test_admin_role_exists(): void
    {
        $admin = User::where('email', 'admin@example.com')->first();
        $this->assertTrue($admin->hasRole('admin'));
    }

    public function test_hr_role_exists(): void
    {
        $hr = User::where('email', 'hr@example.com')->first();
        $this->assertTrue($hr->hasRole('hr'));
    }

    public function test_admin_has_all_permissions(): void
    {
        $admin = User::where('email', 'admin@example.com')->first();
        $this->assertTrue($admin->can('manage users'));
        $this->assertTrue($admin->can('manage leave-types'));
        $this->assertTrue($admin->can('manage holidays'));
        $this->assertTrue($admin->can('approve leave'));
        $this->assertTrue($admin->can('view reports'));
        $this->assertTrue($admin->can('manage attendance'));
        $this->assertTrue($admin->can('manage settings'));
    }

    public function test_employee_cannot_manage_users(): void
    {
        $employee = User::factory()->create(['department_id' => null]);
        $employee->assignRole('employee');
        $this->assertFalse($employee->can('manage users'));
    }

    public function test_role_middleware_blocks_unauthorized(): void
    {
        $employee = User::factory()->create(['department_id' => null]);
        $employee->assignRole('employee');
        $this->actingAs($employee);

        $response = $this->get('/admin/users');
        $response->assertStatus(403);
    }

    public function test_role_middleware_allows_authorized(): void
    {
        $admin = User::where('email', 'admin@example.com')->first();
        $this->actingAs($admin);

        $response = $this->get('/admin/users');
        $response->assertStatus(200);
    }
}
