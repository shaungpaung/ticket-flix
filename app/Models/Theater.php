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
}
