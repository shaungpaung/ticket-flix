<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'user_id',
        'showtime_id',
        'booking_ref',
        'total_amount',
        'status',
        'booked_at'
    ];

    public function seats()
    {
        return $this->hasMany(BookingSeat::class);
    }

    public function showtime()
    {
        return $this->belongsTo(ShowTime::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
