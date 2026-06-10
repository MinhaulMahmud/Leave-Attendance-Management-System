<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RoleSeeder::class);
    }

    public function test_admin_can_view_leave_report(): void
    {
        $admin = User::where('email', 'admin@example.com')->first();
        $this->actingAs($admin);

        $response = $this->get('/reports/leave');
        $response->assertStatus(200);
    }

    public function test_hr_can_view_leave_report(): void
    {
        $hr = User::where('email', 'hr@example.com')->first();
        $this->actingAs($hr);

        $response = $this->get('/reports/leave');
        $response->assertStatus(200);
    }

    public function test_employee_cannot_view_leave_report(): void
    {
        $employee = User::factory()->create(['department_id' => null]);
        $employee->assignRole('employee');
        $this->actingAs($employee);

        $response = $this->get('/reports/leave');
        $response->assertStatus(403);
    }

    public function test_admin_can_view_attendance_report(): void
    {
        $admin = User::where('email', 'admin@example.com')->first();
        $this->actingAs($admin);

        $response = $this->get('/reports/attendance');
        $response->assertStatus(200);
    }

    public function test_manager_can_view_reports(): void
    {
        $manager = User::factory()->create(['department_id' => null]);
        $manager->assignRole('manager');
        $this->actingAs($manager);

        $response = $this->get('/reports/leave');
        $response->assertStatus(200);
    }

    public function test_leave_report_can_filter_by_status(): void
    {
        $admin = User::where('email', 'admin@example.com')->first();
        $this->actingAs($admin);

        $response = $this->get('/reports/leave?status=approved');
        $response->assertStatus(200);
    }

    public function test_attendance_report_can_filter_by_date(): void
    {
        $admin = User::where('email', 'admin@example.com')->first();
        $this->actingAs($admin);

        $response = $this->get('/reports/attendance?from_date=2026-01-01&to_date=2026-12-31');
        $response->assertStatus(200);
    }

    public function test_guest_cannot_access_reports(): void
    {
        $response = $this->get('/reports/leave');
        $response->assertRedirect('/login');
    }
}
