<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Room;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        $rooms = [
            [
                'name' => 'Braga Boardroom',
                'slug' => 'braga-boardroom',
                'category' => 'Meeting',
                'capacity' => 10,
                'hourly_rate' => 180000,
                'facilities' => 'Smart TV 65", Wi-Fi 300 Mbps, Whiteboard, Kopi & Teh',
                'accent' => 'from-rose-600 to-red-800',
            ],
            [
                'name' => 'Dago Creative Studio',
                'slug' => 'dago-creative-studio',
                'category' => 'Studio',
                'capacity' => 6,
                'hourly_rate' => 220000,
                'facilities' => 'Lighting Kit, Backdrop Polos, AC, Wi-Fi Cepat',
                'accent' => 'from-amber-600 to-orange-800',
            ],
            [
                'name' => 'Riau Private Pod',
                'slug' => 'riau-private-pod',
                'category' => 'Private Pod',
                'capacity' => 2,
                'hourly_rate' => 75000,
                'facilities' => 'Kedap Suara, Monitor 27", Stop Kontak, Wi-Fi',
                'accent' => 'from-slate-700 to-zinc-900',
            ],
            [
                'name' => 'Ciumbuleuit Podcast Room',
                'slug' => 'ciumbuleuit-podcast-room',
                'category' => 'Studio',
                'capacity' => 4,
                'hourly_rate' => 250000,
                'facilities' => '4 Mic Kondensor, Audio Mixer, Acoustic Panel',
                'accent' => 'from-indigo-600 to-slate-900',
            ],
            [
                'name' => 'Lembang Workshop Hall',
                'slug' => 'lembang-workshop-hall',
                'category' => 'Event',
                'capacity' => 30,
                'hourly_rate' => 450000,
                'facilities' => 'Proyektor HD, Sound System, 2 Mic Wireless, Pantry',
                'accent' => 'from-emerald-600 to-teal-800',
            ],
            [
                'name' => 'Pasteur Focus Room',
                'slug' => 'pasteur-focus-room',
                'category' => 'Meeting',
                'capacity' => 6,
                'hourly_rate' => 135000,
                'facilities' => 'HDMI Display, Papan Tulis Kaca, Air Mineral',
                'accent' => 'from-sky-600 to-blue-800',
            ],
        ];

        foreach ($rooms as $roomData) {
            Room::updateOrCreate(['slug' => $roomData['slug']], $roomData);
        }

        if (Booking::count() === 0) {
            $braga = Room::where('slug', 'braga-boardroom')->first();
            $pod = Room::where('slug', 'riau-private-pod')->first();

            if ($braga) {
                Booking::create([
                    'booking_code' => 'RT-250101',
                    'room_id' => $braga->id,
                    'customer_name' => 'Nadia Kusuma',
                    'customer_phone' => '081223344556',
                    'booking_date' => now()->addDay()->toDateString(),
                    'start_time' => '10:00',
                    'duration_hours' => 3,
                    'total_price' => $braga->hourly_rate * 3,
                    'status' => 'confirmed',
                    'notes' => 'Presentasi klien & persiapan HDMI',
                ]);
            }

            if ($pod) {
                Booking::create([
                    'booking_code' => 'RT-250102',
                    'room_id' => $pod->id,
                    'customer_name' => 'Fajar Ramadhan',
                    'customer_phone' => '089511223344',
                    'booking_date' => now()->addDays(2)->toDateString(),
                    'start_time' => '14:00',
                    'duration_hours' => 2,
                    'total_price' => $pod->hourly_rate * 2,
                    'status' => 'confirmed',
                    'notes' => 'Online interview & deep work',
                ]);
            }
        }
    }
}
