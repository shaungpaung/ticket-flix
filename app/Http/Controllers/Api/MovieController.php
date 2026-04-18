<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Validation\Rule;
use App\Models\Movie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class MovieController extends Controller
{   
    public function index()
    {
        return Movie::with('creator')->with('showtimes')->get();
    }

   public function show($id)
{
    $movie = Movie::with([
        'creator',
        'showtimes.theater' => function ($q) {
                $q->withCount([
                    'seats as total_seats'
                ]);
            },
        'showtimes.theater.seats',
        'showtimes.bookings.seats',
        'showtimes.bookings.user',
        'showtimes.bookings.seats.seat'
    ])->findOrFail($id);

    $movieArr = $movie->toArray();

    foreach ($movieArr['showtimes'] as &$showtime) {

        $bookedSeatIds = collect($showtime['bookings'])
            ->flatMap(fn($b) => $b['seats'])
            ->pluck('seat_id')
            ->toArray();

        $bookedCount = 0;

        foreach ($showtime['theater']['seats'] as &$seat) {

            $isBooked = in_array($seat['id'], $bookedSeatIds);

            $seat['is_booked'] = $isBooked;

            if ($isBooked) {
                $bookedCount++;
            }
        }

        $total = $showtime['theater']['total_seats'];

        $showtime['theater']['booked_seats'] = $bookedCount;
        $showtime['theater']['unbooked_seats'] = $total - $bookedCount;
    }

    return response()->json($movieArr);
}

    public function store(Request $request)
    {
        $data = $request->validate([
            'movie_name' => 'required|string|max:255',
            'director'   => 'required|string|max:255',
            'genre'      => ['sometimes', Rule::in(Movie::STATIC_GENRES)],
            'description'=> 'nullable|string',
            'movie_poster_url'     => 'required|string|max:2048',
        ]);


        $data['created_by'] = Auth::id(); // set logged-in user
        $movie = Movie::create($data);

        return response()->json($movie, 201);
    }

    public function update(Request $request, $id)
{
    $movie = Movie::findOrFail($id);

    // Only creator or admin can update
    if ($movie->created_by != Auth::id() && Auth::user()->role != 'admin') {
        return response()->json(['error' => 'Unauthorized'], 403);
    }

    $data = $request->validate([
        'movie_name' => 'sometimes|string|max:255',
        'director' => 'sometimes|string|max:255',
        'movie_poster_url' => 'sometimes|url|max:2048', // accept URL only
        'genre' => ['sometimes', Rule::in(Movie::STATIC_GENRES)],
        'description' => 'sometimes|string',
    ]);

    $movie->fill($data);
    $movie->save();

    return response()->json([
        'message' => 'Movie updated successfully',
        'movie' => $movie,
    ]);
}

    public function destroy($id)
    {
        $movie = Movie::findOrFail($id);

        if ($movie->created_by != Auth::id() && Auth::user()->role != 'admin') {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $movie->delete();

        return response()->json(['message' => 'Movie deleted']);
    }
}
