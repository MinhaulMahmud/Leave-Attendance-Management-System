<?php

namespace Tests\Feature;

use App\Models\LeaveType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminLeaveTypeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RoleSeeder::class);
    }

    public function test_admin_can_view_leave_types(): void
    {
        $admin = User::where('email', 'admin@example.com')->first();
        $this->actingAs($admin);

        $response = $this->get('/admin/leave-types');
        $response->assertStatus(200);
    }

    public function test_employee_cannot_view_leave_types(): void
    {
        $employee = User::factory()->create(['department_id' => null]);
        $employee->assignRole('employee');
        $this->actingAs($employee);

        $response = $this->get('/admin/leave-types');
        $response->assertStatus(403);
    }

    public function test_admin_can_create_leave_type(): void
    {
        $admin = User::where('email', 'admin@example.com')->first();
        $this->actingAs($admin);

        $response = $this->post('/admin/leave-types', [
            'name' => 'Test Leave',
            'days_allowed' => 10,
            'is_paid' => 1,
        ]);

        $response->assertRedirect('/admin/leave-types');
        $this->assertDatabaseHas('leave_types', ['name' => 'Test Leave']);
    }

    public function test_admin_can_update_leave_type(): void
    {
        $admin = User::where('email', 'admin@example.com')->first();
        $this->actingAs($admin);

        $leaveType = LeaveType::first();

        $response = $this->put("/admin/leave-types/{$leaveType->id}", [
            'name' => 'Updated Leave',
            'days_allowed' => 20,
            'is_paid' => 1,
        ]);

        $response->assertRedirect('/admin/leave-types');
        $this->assertDatabaseHas('leave_types', ['id' => $leaveType->id, 'name' => 'Updated Leave']);
    }

    public function test_admin_can_delete_leave_type(): void
    {
        $admin = User::where('email', 'admin@example.com')->first();
        $this->actingAs($admin);

        $leaveType = LeaveType::first();

        $response = $this->delete("/admin/leave-types/{$leaveType->id}");

        $response->assertRedirect('/admin/leave-types');
        $this->assertDatabaseMissing('leave_types', ['id' => $leaveType->id]);
    }

    public function test_create_leave_type_requires_name(): void
    {
        $admin = User::where('email', 'admin@example.com')->first();
        $this->actingAs($admin);

        $response = $this->post('/admin/leave-types', [
            'days_allowed' => 10,
        ]);

        $response->assertSessionHasErrors('name');
    }
}
