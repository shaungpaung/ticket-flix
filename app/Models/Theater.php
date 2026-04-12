<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Theater extends Model
{
    //
    protected $fillable = [
        'name',
        'total_rows',
        'total_columns'
    ];

    public function seats()
    {
        return $this->hasMany(TheaterSeat::class);
    }

    public function activeSeats()
    {
        return $this->hasMany(TheaterSeat::class)
            ->where('is_active', true);
    }

    public function bookedSeats()
    {
        return $this->hasMany(TheaterSeat::class)
            ->where('is_active', false);
    }

}
