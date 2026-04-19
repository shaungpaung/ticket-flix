<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingSeat;
use App\Models\TheaterSeat;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    //
    public function store(Request $request)
{
    $data = $request->validate([
        'user_id' => 'required|exists:users,id',
        'showtime_id' => 'required|exists:show_times,id',
        'seats' => 'required|array'
    ]);

    // ✅ check booked seats (IMPORTANT)
    $alreadyBooked = BookingSeat::whereIn('seat_id', $data['seats'])
        ->whereHas('booking', function ($q) use ($data) {
            $q->where('showtime_id', $data['showtime_id'])
              ->where('status', '!=', 'cancelled');
        })
        ->pluck('seat_id')
        ->toArray();

    if (!empty($alreadyBooked)) {
        return response()->json([
            'message' => 'Seats already booked',
            'seats' => $alreadyBooked
        ], 422);
    }

    // ✅ calculate total
    $total = TheaterSeat::whereIn('id', $data['seats'])
        ->sum('base_price');

    $booking = Booking::create([
        'user_id' => $data['user_id'],
        'showtime_id' => $data['showtime_id'],
        'booking_ref' => 'BK' . time(),
        'total_amount' => $total,
        'status' => 'pending',
        'booked_at' => now()
    ]);

    // ✅ insert booking seats
    foreach ($data['seats'] as $seatId) {
        $seat = TheaterSeat::find($seatId);

        BookingSeat::create([
            'booking_id' => $booking->id,
            'seat_id' => $seatId,
            'price_at_booking' => $seat->base_price
        ]);
    }

    return response()->json($booking->load('seats'));
}
public function index()
{
    return Booking::with('seats','showtime')->get();
}

public function show($id)
{
    return Booking::with('seats','showtime')->findOrFail($id);
}

public function update(Request $request, $id)
{
    $booking = Booking::with('seats')->findOrFail($id);

    $data = $request->validate([
        'status' => 'required|in:pending,confirm,cancelled'
    ]);

    // ✅ just update status
    $booking->update($data);

    return response()->json($booking->load('seats'));
}
}
