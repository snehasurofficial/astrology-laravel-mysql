<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\User;
use App\Models\Astrologer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RescheduleBookingApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_reschedule_own_booking()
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
            'booking_id' => $booking->id,
            'date' => now()->addDays(2)->toDateString(),
            'slot_id' => 'generated_1_' . now()->addDays(2)->setTime(10,0)->timestamp,
        ];

        $response = $this->postJson('/api/v1/booking/reschedule', $payload);
        $response->assertStatus(200)
            ->assertJson(['status' => true]);
        $booking->refresh();
        $this->assertEquals('rescheduled', $booking->status);
    }
}
