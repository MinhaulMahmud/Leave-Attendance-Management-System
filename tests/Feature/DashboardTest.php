<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RoleSeeder::class);
    }

    public function test_admin_can_access_dashboard(): void
    {
        $admin = User::where('email', 'admin@example.com')->first();
        $this->actingAs($admin);

        $response = $this->get('/home');
        $response->assertStatus(200);
        $response->assertSee('Total Users');
    }

    public function test_hr_can_access_dashboard(): void
    {
        $hr = User::where('email', 'hr@example.com')->first();
        $this->actingAs($hr);

        $response = $this->get('/home');
        $response->assertStatus(200);
        $response->assertSee('Total Users');
    }

    public function test_employee_can_access_dashboard(): void
    {
        $employee = User::factory()->create([
            'department_id' => null,
            'manager_id' => null,
        ]);
        $employee->assignRole('employee');

        $this->actingAs($employee);
        $response = $this->get('/home');
        $response->assertStatus(200);
        $response->assertSee('My Leaves');
    }

    public function test_guest_cannot_access_dashboard(): void
    {
        $response = $this->get('/home');
        $response->assertRedirect('/login');
    }

    public function test_dashboard_shows_quick_actions(): void
    {
        $admin = User::where('email', 'admin@example.com')->first();
        $this->actingAs($admin);

        $response = $this->get('/home');
        $response->assertStatus(200);
        $response->assertSee('Apply for Leave');
        $response->assertSee('Check In');
    }
}
