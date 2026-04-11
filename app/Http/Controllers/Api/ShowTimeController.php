<?php

namespace App\Http\Controllers\Api;

use App\Models\ShowTime;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;

class ShowTimeController extends Controller
{

    // LIST
    public function index(): JsonResponse
    {
        $shows = ShowTime::with(['movie','theater'])->get();

        return response()->json($shows);
    }


    // CREATE
    public function sync(Request $request): JsonResponse
    {
        $data = $request->validate([
            'movie_id' => 'required|exists:movies,id',
            'theater_id' => 'required|exists:theaters,id',
            'showtimes' => 'required|array',
            'showtimes.*.id' => 'required|integer',
            'showtimes.*.show_datetime' => 'required|date'
        ]);

        $movieId = $data['movie_id'];
        $theaterId = $data['theater_id'];

        $incomingIds = [];

        foreach ($data['showtimes'] as $show) {

            // overlap check
            $exists = ShowTime::where('theater_id',$theaterId)
                ->where('show_datetime',$show['show_datetime'])
                ->when($show['id'] > 0,function($q) use ($show){
                    $q->where('id','!=',$show['id']);
                })
                ->exists();

            if($exists){
                return response()->json([
                    'error'=>'Showtime overlap detected'
                ],422);
            }

            // CREATE
            if($show['id'] == 0){

                $new = ShowTime::create([
                    'movie_id'=>$movieId,
                    'theater_id'=>$theaterId,
                    'show_datetime'=>$show['show_datetime'],
                    'status'=>'scheduled'
                ]);

                $incomingIds[] = $new->id;

            }else{

                // UPDATE
                $existing = ShowTime::findOrFail($show['id']);

                $existing->update([
                    'show_datetime'=>$show['show_datetime']
                ]);

                $incomingIds[] = $existing->id;
            }
        }

        // DELETE removed showtimes
        ShowTime::where('movie_id',$movieId)
            ->where('theater_id',$theaterId)
            ->whereNotIn('id',$incomingIds)
            ->delete();

        return response()->json([
            'status'=>'success',
            'data'=>ShowTime::where('movie_id',$movieId)
                ->where('theater_id',$theaterId)
                ->get()
        ]);
    }


    // SHOW
    public function show($id): JsonResponse
    {
        $show = ShowTime::with(['movie','theater'])->findOrFail($id);

        return response()->json($show);
    }


    // UPDATE
    public function update(Request $request, $id): JsonResponse
    {
        $show = ShowTime::findOrFail($id);

        $data = $request->validate([
            'movie_id' => 'sometimes|exists:movies,id',
            'theater_id' => 'sometimes|exists:theaters,id',
            'show_datetime' => 'sometimes|date',
            'status' => 'sometimes|in:scheduled,cancelled,completed'
        ]);

        $show->update($data);

        return response()->json($show);
    }


    // DELETE
    public function destroy($id): JsonResponse
    {
        $show = ShowTime::findOrFail($id);

        $show->delete();

        return response()->json([
            'message' => 'ShowTime deleted'
        ]);
    }

}
