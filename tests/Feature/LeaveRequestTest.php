<?php

namespace Tests\Feature;

use App\Models\LeaveRequest;
use App\Models\LeaveType;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LeaveRequestTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RoleSeeder::class);
    }

    public function test_employee_can_view_their_leave_requests(): void
    {
        $employee = User::factory()->create(['department_id' => null]);
        $employee->assignRole('employee');
        $this->actingAs($employee);

        $response = $this->get('/leave-requests');
        $response->assertStatus(200);
    }

    public function test_employee_can_access_create_leave_form(): void
    {
        $employee = User::factory()->create(['department_id' => null]);
        $employee->assignRole('employee');
        $this->actingAs($employee);

        $response = $this->get('/leave-requests/create');
        $response->assertStatus(200);
        $response->assertSee('Leave Type');
    }

    public function test_employee_can_submit_leave_request(): void
    {
        $employee = User::factory()->create(['department_id' => null]);
        $employee->assignRole('employee');
        $this->actingAs($employee);

        $leaveType = LeaveType::first();

        $response = $this->post('/leave-requests', [
            'leave_type_id' => $leaveType->id,
            'from_date' => Carbon::tomorrow()->format('Y-m-d'),
            'to_date' => Carbon::tomorrow()->addDays(2)->format('Y-m-d'),
            'reason' => 'Personal work',
        ]);

        $response->assertRedirect('/leave-requests');
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('leave_requests', [
            'user_id' => $employee->id,
            'leave_type_id' => $leaveType->id,
            'status' => 'pending',
        ]);
    }

    public function test_leave_request_validation_fails_without_type(): void
    {
        $employee = User::factory()->create(['department_id' => null]);
        $employee->assignRole('employee');
        $this->actingAs($employee);

        $response = $this->post('/leave-requests', [
            'from_date' => Carbon::tomorrow()->format('Y-m-d'),
            'to_date' => Carbon::tomorrow()->addDays(2)->format('Y-m-d'),
        ]);

        $response->assertSessionHasErrors('leave_type_id');
    }

    public function test_leave_request_prevents_overlap(): void
    {
        $employee = User::factory()->create(['department_id' => null]);
        $employee->assignRole('employee');
        $this->actingAs($employee);

        $leaveType = LeaveType::first();
        $from = Carbon::tomorrow()->format('Y-m-d');
        $to = Carbon::tomorrow()->addDays(2)->format('Y-m-d');

        LeaveRequest::create([
            'user_id' => $employee->id,
            'leave_type_id' => $leaveType->id,
            'from_date' => $from,
            'to_date' => $to,
            'status' => 'approved',
        ]);

        $response = $this->post('/leave-requests', [
            'leave_type_id' => $leaveType->id,
            'from_date' => $from,
            'to_date' => $to,
            'reason' => 'Overlapping request',
        ]);

        $response->assertSessionHasErrors('error');
    }

    public function test_manager_can_approve_leave_request(): void
    {
        $manager = User::factory()->create(['department_id' => null]);
        $manager->assignRole('manager');

        $employee = User::factory()->create([
            'department_id' => null,
            'manager_id' => $manager->id,
        ]);
        $employee->assignRole('employee');

        $leaveType = LeaveType::first();
        $leaveRequest = LeaveRequest::create([
            'user_id' => $employee->id,
            'leave_type_id' => $leaveType->id,
            'from_date' => Carbon::tomorrow()->format('Y-m-d'),
            'to_date' => Carbon::tomorrow()->addDays(2)->format('Y-m-d'),
            'status' => 'pending',
        ]);

        $this->actingAs($manager);
        $response = $this->post("/leave-requests/{$leaveRequest->id}/approve");

        $response->assertRedirect('/leave-requests');
        $this->assertDatabaseHas('leave_requests', [
            'id' => $leaveRequest->id,
            'status' => 'approved',
            'approved_by' => $manager->id,
        ]);
    }

    public function test_manager_can_reject_leave_request(): void
    {
        $manager = User::factory()->create(['department_id' => null]);
        $manager->assignRole('manager');

        $employee = User::factory()->create([
            'department_id' => null,
            'manager_id' => $manager->id,
        ]);
        $employee->assignRole('employee');

        $leaveType = LeaveType::first();
        $leaveRequest = LeaveRequest::create([
            'user_id' => $employee->id,
            'leave_type_id' => $leaveType->id,
            'from_date' => Carbon::tomorrow()->format('Y-m-d'),
            'to_date' => Carbon::tomorrow()->addDays(2)->format('Y-m-d'),
            'status' => 'pending',
        ]);

        $this->actingAs($manager);
        $response = $this->post("/leave-requests/{$leaveRequest->id}/reject", [
            'reason' => 'Not enough staff',
        ]);

        $response->assertRedirect('/leave-requests');
        $this->assertDatabaseHas('leave_requests', [
            'id' => $leaveRequest->id,
            'status' => 'rejected',
            'rejected_by' => $manager->id,
        ]);
    }

    public function test_employee_can_cancel_own_leave_request(): void
    {
        $employee = User::factory()->create(['department_id' => null]);
        $employee->assignRole('employee');
        $this->actingAs($employee);

        $leaveType = LeaveType::first();
        $leaveRequest = LeaveRequest::create([
            'user_id' => $employee->id,
            'leave_type_id' => $leaveType->id,
            'from_date' => Carbon::tomorrow()->format('Y-m-d'),
            'to_date' => Carbon::tomorrow()->addDays(2)->format('Y-m-d'),
            'status' => 'pending',
        ]);

        $response = $this->post("/leave-requests/{$leaveRequest->id}/cancel");

        $response->assertRedirect('/leave-requests');
        $this->assertDatabaseHas('leave_requests', [
            'id' => $leaveRequest->id,
            'status' => 'cancelled',
        ]);
    }

    public function test_employee_cannot_cancel_others_leave(): void
    {
        $employee1 = User::factory()->create(['department_id' => null]);
        $employee1->assignRole('employee');

        $employee2 = User::factory()->create(['department_id' => null]);
        $employee2->assignRole('employee');

        $leaveType = LeaveType::first();
        $leaveRequest = LeaveRequest::create([
            'user_id' => $employee2->id,
            'leave_type_id' => $leaveType->id,
            'from_date' => Carbon::tomorrow()->format('Y-m-d'),
            'to_date' => Carbon::tomorrow()->addDays(2)->format('Y-m-d'),
            'status' => 'pending',
        ]);

        $this->actingAs($employee1);
        $response = $this->post("/leave-requests/{$leaveRequest->id}/cancel");

        $response->assertStatus(403);
    }

    public function test_guest_cannot_access_leave_requests(): void
    {
        $response = $this->get('/leave-requests');
        $response->assertRedirect('/login');
    }
}
