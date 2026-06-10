<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AttendanceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RoleSeeder::class);
    }

    public function test_employee_can_view_attendance_records(): void
    {
        $employee = User::factory()->create(['department_id' => null]);
        $employee->assignRole('employee');
        $this->actingAs($employee);

        $response = $this->get('/attendances');
        $response->assertStatus(200);
    }

    public function test_employee_can_check_in(): void
    {
        $employee = User::factory()->create(['department_id' => null]);
        $employee->assignRole('employee');
        $this->actingAs($employee);

        $response = $this->post('/attendances/check-in');

        $response->assertRedirect('/attendances');
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('attendances', [
            'user_id' => $employee->id,
            'date' => Carbon::today()->startOfDay(),
        ]);
    }

    public function test_employee_cannot_check_in_twice(): void
    {
        $employee = User::factory()->create(['department_id' => null]);
        $employee->assignRole('employee');
        $this->actingAs($employee);

        $this->post('/attendances/check-in');

        $response = $this->post('/attendances/check-in');
        $response->assertSessionHasErrors('error');
    }

    public function test_employee_can_check_out_after_check_in(): void
    {
        $employee = User::factory()->create(['department_id' => null]);
        $employee->assignRole('employee');
        $this->actingAs($employee);

        $this->post('/attendances/check-in');

        $response = $this->post('/attendances/check-out');

        $response->assertRedirect('/attendances');
        $this->assertDatabaseMissing('attendances', [
            'user_id' => $employee->id,
            'date' => Carbon::today()->format('Y-m-d'),
            'check_out' => null,
        ]);
    }

    public function test_employee_cannot_check_out_without_check_in(): void
    {
        $employee = User::factory()->create(['department_id' => null]);
        $employee->assignRole('employee');
        $this->actingAs($employee);

        $response = $this->post('/attendances/check-out');
        $response->assertSessionHasErrors('error');
    }

    public function test_hr_can_override_attendance(): void
    {
        $hr = User::where('email', 'hr@example.com')->first();
        $this->actingAs($hr);

        $employee = User::factory()->create(['department_id' => null]);
        $employee->assignRole('employee');

        $attendance = Attendance::create([
            'user_id' => $employee->id,
            'date' => Carbon::today(),
            'status' => 'absent',
        ]);

        $response = $this->post("/attendances/{$attendance->id}/override", [
            'status' => 'present',
            'notes' => 'Manual override',
        ]);

        $response->assertRedirect('/attendances');
        $this->assertDatabaseHas('attendances', [
            'id' => $attendance->id,
            'status' => 'present',
            'notes' => 'Manual override',
        ]);
    }

    public function test_employee_cannot_override_attendance(): void
    {
        $employee = User::factory()->create(['department_id' => null]);
        $employee->assignRole('employee');
        $this->actingAs($employee);

        $attendance = Attendance::create([
            'user_id' => $employee->id,
            'date' => Carbon::today(),
            'status' => 'absent',
        ]);

        $response = $this->post("/attendances/{$attendance->id}/override", [
            'status' => 'present',
        ]);

        $response->assertStatus(403);
    }

    public function test_hr_can_mark_absentees(): void
    {
        $hr = User::where('email', 'hr@example.com')->first();
        $this->actingAs($hr);

        User::factory()->create(['department_id' => null])->assignRole('employee');

        $response = $this->post('/attendances/mark-absentees');

        $response->assertRedirect('/attendances');
    }

    public function test_guest_cannot_access_attendance(): void
    {
        $response = $this->get('/attendances');
        $response->assertRedirect('/login');
    }
}
