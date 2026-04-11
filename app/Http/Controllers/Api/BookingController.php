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

    $ref = 'BK'.time();

    $total = 0;

    foreach($data['seats'] as $seatId){

        $seat = TheaterSeat::where('id',$seatId)
            ->where('is_active',true)
            ->firstOrFail();

        $total += $seat->base_price;
    }

    $booking = Booking::create([
        'user_id'=>$data['user_id'],
        'showtime_id'=>$data['showtime_id'],
        'booking_ref'=>$ref,
        'total_amount'=>$total,
        'status'=>'pending',
        'booked_at'=>now()
    ]);

    foreach($data['seats'] as $seatId){

        $seat = TheaterSeat::find($seatId);

        BookingSeat::create([
            'booking_id'=>$booking->id,
            'seat_id'=>$seatId,
            'price_at_booking'=>$seat->base_price
        ]);
    }
    TheaterSeat::whereIn('id',$data['seats'])
        ->update(['is_active'=>false]);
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

    $booking->update($data);

    // update seats availability
    if ($data['status'] === 'cancelled') {

        foreach ($booking->seats as $seat) {
            $seatModel = TheaterSeat::find($seat->seat_id);
            $seatModel->update([
                'is_active' => true
            ]);
        }

    } else { // pending or confirm

        foreach ($booking->seats as $seat) {
            $seatModel = TheaterSeat::find($seat->seat_id);
            $seatModel->update([
                'is_active' => false
            ]);
        }

    }

    return $booking->load('seats');
}
}
