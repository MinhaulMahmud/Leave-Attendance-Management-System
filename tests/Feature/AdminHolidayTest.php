<?php

namespace Tests\Feature;

use App\Models\Holiday;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminHolidayTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RoleSeeder::class);
    }

    public function test_admin_can_view_holidays(): void
    {
        $admin = User::where('email', 'admin@example.com')->first();
        $this->actingAs($admin);

        $response = $this->get('/admin/holidays');
        $response->assertStatus(200);
    }

    public function test_hr_can_view_holidays(): void
    {
        $hr = User::where('email', 'hr@example.com')->first();
        $this->actingAs($hr);

        $response = $this->get('/admin/holidays');
        $response->assertStatus(200);
    }

    public function test_employee_cannot_view_holidays(): void
    {
        $employee = User::factory()->create(['department_id' => null]);
        $employee->assignRole('employee');
        $this->actingAs($employee);

        $response = $this->get('/admin/holidays');
        $response->assertStatus(403);
    }

    public function test_admin_can_create_holiday(): void
    {
        $admin = User::where('email', 'admin@example.com')->first();
        $this->actingAs($admin);

        $response = $this->post('/admin/holidays', [
            'name' => 'New Year',
            'date' => '2026-01-01',
            'is_recurring' => 1,
        ]);

        $response->assertRedirect('/admin/holidays');
        $this->assertDatabaseHas('holidays', ['name' => 'New Year']);
    }

    public function test_admin_can_update_holiday(): void
    {
        $admin = User::where('email', 'admin@example.com')->first();
        $this->actingAs($admin);

        $holiday = Holiday::create([
            'name' => 'Christmas',
            'date' => '2026-12-25',
        ]);

        $response = $this->put("/admin/holidays/{$holiday->id}", [
            'name' => 'Christmas Day',
            'date' => '2026-12-25',
            'is_recurring' => 1,
        ]);

        $response->assertRedirect('/admin/holidays');
        $this->assertDatabaseHas('holidays', ['id' => $holiday->id, 'name' => 'Christmas Day']);
    }

    public function test_admin_can_delete_holiday(): void
    {
        $admin = User::where('email', 'admin@example.com')->first();
        $this->actingAs($admin);

        $holiday = Holiday::create([
            'name' => 'Test Holiday',
            'date' => '2026-06-15',
        ]);

        $response = $this->delete("/admin/holidays/{$holiday->id}");

        $response->assertRedirect('/admin/holidays');
        $this->assertDatabaseMissing('holidays', ['id' => $holiday->id]);
    }

    public function test_create_holiday_requires_name_and_date(): void
    {
        $admin = User::where('email', 'admin@example.com')->first();
        $this->actingAs($admin);

        $response = $this->post('/admin/holidays', []);
        $response->assertSessionHasErrors(['name', 'date']);
    }
}
