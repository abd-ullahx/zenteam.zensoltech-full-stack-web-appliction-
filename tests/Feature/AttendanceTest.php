<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Attendance;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AttendanceTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create(['role' => 'employee']);
    }

    /** @test */
    public function employee_can_check_in()
    {
        $response = $this->actingAs($this->user)
            ->postJson('/api/attendance/check-in', [
                'latitude' => 33.6844,
                'longitude' => 73.0479,
            ]);

        $response->assertStatus(200)
            ->assertJson(['success' => true])
            ->assertJsonPath('data.check_in_time', fn($time) => !empty($time));

        $this->assertDatabaseHas('attendance', [
            'user_id' => $this->user->id,
            'date' => today()->toDateString(),
        ]);
    }

    /** @test */
    public function employee_cannot_check_in_twice()
    {
        Attendance::create([
            'user_id' => $this->user->id,
            'date' => today(),
            'check_in' => now(),
        ]);

        $response = $this->actingAs($this->user)
            ->postJson('/api/attendance/check-in');

        $response->assertStatus(400)
            ->assertJson(['success' => false])
            ->assertJsonFragment(['message' => 'Already checked in today']);
    }

    /** @test */
    public function employee_can_check_out()
    {
        Attendance::create([
            'user_id' => $this->user->id,
            'date' => today(),
            'check_in' => now()->subHours(8),
        ]);

        $response = $this->actingAs($this->user)
            ->postJson('/api/attendance/check-out');

        $response->assertStatus(200)
            ->assertJson(['success' => true])
            ->assertJsonPath('data.total_hours', fn($hours) => $hours > 0);
    }

    /** @test */
    public function employee_cannot_check_out_without_check_in()
    {
        $response = $this->actingAs($this->user)
            ->postJson('/api/attendance/check-out');

        $response->assertStatus(400)
            ->assertJson(['success' => false]);
    }

    /** @test */
    public function latitude_must_be_valid()
    {
        $response = $this->actingAs($this->user)
            ->postJson('/api/attendance/check-in', [
                'latitude' => 91, // Invalid: > 90
            ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['latitude']);
    }

    /** @test */
    public function longitude_must_be_valid()
    {
        $response = $this->actingAs($this->user)
            ->postJson('/api/attendance/check-in', [
                'longitude' => -181, // Invalid: < -180
            ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['longitude']);
    }

    /** @test */
    public function guest_cannot_access_attendance_endpoints()
    {
        $response = $this->postJson('/api/attendance/check-in');
        $response->assertStatus(401);
    }
}
