<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Movie extends Model
{
    use HasFactory;

    protected $fillable = [
        'movie_name', 'director', 'movie_poster_url', 'genre', 'description', 'created_by'
    ];

    public const STATIC_GENRES = ["All", "Action", "Drama", "Comedy", "Thriller", "Sci-Fi", "Horror", "Animation"];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    public function showtimes()
    {
        return $this->hasMany(ShowTime::class);
    }
}