<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\User;
use App\Models\Astrologer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingApiLogTest extends TestCase
{
    use RefreshDatabase;

    public function test_booking_creation_logs_action()
    {
        $user = User::factory()->create();
        $astrologer = Astrologer::factory()->create();
        $this->actingAs($user, 'sanctum');

        $payload = [
            'name' => 'Test User',
            'phone' => '1234567890',
            'email' => 'test@example.com',
            'consultation_type' => 'chat',
            'astrologer_id' => $astrologer->id,
            'duration' => 30,
            'scheduled_at' => now()->addDay()->toDateTimeString(),
            'birth_date' => '2000-01-01',
            'birth_time' => '10:00',
            'place' => 'Test City',
            'notes' => 'Test notes',
            'payment_method' => 'wallet',
        ];

        $response = $this->postJson('/api/v1/booking', $payload);
        $response->assertStatus(200);
        $booking = Booking::first();
        $this->assertDatabaseHas('booking_logs', [
            'booking_id' => $booking->id,
            'user_id' => $user->id,
            'action' => 'created',
        ]);
    }

    public function test_booking_update_logs_action()
    {
        $user = User::factory()->create();
        $astrologer = Astrologer::factory()->create();
        $booking = Booking::factory()->create([
            'user_id' => $user->id,
            'astrologer_id' => $astrologer->id,
            'scheduled_at' => now()->addDay(),
            'duration' => 30,
        ]);
        $this->actingAs($user, 'sanctum');

        $payload = [
            'meeting_id' => 'meet-123',
            'meeting_started_at' => now()->toDateTimeString(),
            'status' => 'in_progress',
            'astrologer_id' => $astrologer->id,
        ];

        $response = $this->putJson('/api/v1/booking/' . $booking->id, $payload);
        $response->assertStatus(200);
        $this->assertDatabaseHas('booking_logs', [
            'booking_id' => $booking->id,
            'user_id' => $user->id,
            'action' => 'updated',
        ]);
    }
}
