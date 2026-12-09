<?php

namespace Tests\Feature;

use App\Models\Room;
use Database\Seeders\RoomSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_displays_seeded_rooms(): void
    {
        $this->seed(RoomSeeder::class);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('RuangTemu');
        $response->assertSee('Braga Boardroom');
    }

    public function test_user_can_create_room_booking(): void
    {
        $this->seed(RoomSeeder::class);
        $room = Room::firstOrFail();

        $response = $this->post('/bookings', [
            'room_id' => $room->id,
            'customer_name' => 'Zachrie Rizki',
            'customer_phone' => '0895422684435',
            'booking_date' => now()->addDay()->toDateString(),
            'start_time' => '10:00',
            'duration_hours' => 2,
            'notes' => 'Meeting proyek web',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('bookings', [
            'room_id' => $room->id,
            'customer_name' => 'Zachrie Rizki',
            'total_price' => $room->hourly_rate * 2,
            'status' => 'confirmed',
        ]);
    }
}
