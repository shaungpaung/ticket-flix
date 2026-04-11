<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TheaterSeat extends Model
{
    //
    protected $fillable = [
        'theater_id',
        'row_label',
        'column_number',
        'seat_name',
        'seat_type',
        'base_price',
        'is_active'
    ];

    public function theater()
    {
        return $this->belongsTo(Theater::class);
    }
}
