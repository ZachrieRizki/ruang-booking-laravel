<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(Request $request): View
    {
        $category = $request->query('category', 'Semua');

        $rooms = Room::query()
            ->when($category !== 'Semua', fn ($query) => $query->where('category', $category))
            ->orderBy('hourly_rate')
            ->get();

        $allRooms = Room::orderBy('name')->get();
        $categories = ['Semua', 'Meeting', 'Studio', 'Private Pod', 'Event'];

        $recentBookings = Booking::with('room')
            ->latest()
            ->take(8)
            ->get();

        $stats = [
            'rooms' => Room::count(),
            'active_bookings' => Booking::where('status', 'confirmed')->count(),
            'revenue' => Booking::where('status', 'confirmed')->sum('total_price'),
        ];

        return view('home', compact(
            'rooms',
            'allRooms',
            'categories',
            'category',
            'recentBookings',
            'stats'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'room_id' => ['required', 'exists:rooms,id'],
            'customer_name' => ['required', 'string', 'max:100'],
            'customer_phone' => ['required', 'string', 'max:25'],
            'booking_date' => ['required', 'date', 'after_or_equal:today'],
            'start_time' => ['required', 'string', 'max:10'],
            'duration_hours' => ['required', 'integer', 'min:1', 'max:12'],
            'notes' => ['nullable', 'string', 'max:300'],
        ]);

        $room = Room::findOrFail($validated['room_id']);
        $totalPrice = $room->hourly_rate * (int) $validated['duration_hours'];

        $booking = Booking::create([
            ...$validated,
            'booking_code' => 'RT-' . strtoupper(Str::random(6)),
            'total_price' => $totalPrice,
            'status' => 'confirmed',
        ]);

        return redirect()
            ->route('home', ['#riwayat'])
            ->with('success', "Reservasi {$booking->booking_code} untuk {$room->name} berhasil dikonfirmasi!");
    }

    public function cancel(Booking $booking): RedirectResponse
    {
        $booking->update(['status' => 'cancelled']);

        return redirect()
            ->route('home', ['#riwayat'])
            ->with('success', "Reservasi {$booking->booking_code} berhasil dibatalkan.");
    }
}
