<?php

namespace App\Http\Controllers\Api;

use App\Models\Theater;
use App\Models\TheaterSeat;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;


class TheaterController extends Controller
{

    // LIST THEATERS
    public function index(): JsonResponse
    {
        $theaters = Theater::with('seats')->get();

        return response()->json([
            'status' => 'success',
            'data' => $theaters
        ]);
    }


    // CREATE THEATER + SEATS
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => 'required|string',
            'total_rows' => 'required|integer',
            'total_columns' => 'required|integer'
        ]);

        $theater = Theater::create($data);

        $rows = range('A', chr(64 + $data['total_rows']));
        $totalRows = count($rows);

        foreach ($rows as $index => $row) {

            // determine seat type
            if ($index == $totalRows - 1) {
                $type = 'premium';
                $price = 35000;
            } elseif ($index >= $totalRows - 3) {
                $type = 'vip';
                $price = 20000;
            } else {
                $type = 'standard';
                $price = 10000;
            }

            for ($i = 1; $i <= $data['total_columns']; $i++) {

                TheaterSeat::create([
                    'theater_id' => $theater->id,
                    'row_label' => $row,
                    'column_number' => $i,
                    'seat_name' => $row.$i,
                    'seat_type' => $type,
                    'base_price' => $price
                ]);
            }

        }

        return response()->json([
            'status' => 'success',
            'data' => $theater->load('seats')
        ]);
    }


    // SHOW ONE THEATER
    public function show($id): JsonResponse
    {
        $theater = Theater::with('seats')->findOrFail($id);

        return response()->json([
            'status' => 'success',
            'data' => $theater
        ]);
    }


    // UPDATE THEATER
    public function update(Request $request, $id): JsonResponse
    {
        $theater = Theater::findOrFail($id);

        $data = $request->validate([
            'name' => 'sometimes|string',
            'total_rows' => 'sometimes|integer',
            'total_columns' => 'sometimes|integer'
        ]);

        $theater->update($data);

        if (isset($data['total_rows']) || isset($data['total_columns'])) {

            $rowsCount = $data['total_rows'] ?? $theater->total_rows;
            $colsCount = $data['total_columns'] ?? $theater->total_columns;

            // delete old seats
            TheaterSeat::where('theater_id', $theater->id)->delete();

            $rows = range('A', chr(64 + $rowsCount));
            $totalRows = count($rows);

            foreach ($rows as $index => $row) {

                if ($index == $totalRows - 1) {
                    $type = 'premium';
                    $price = 35000;
                } elseif ($index >= $totalRows - 3) {
                    $type = 'vip';
                    $price = 20000;
                } else {
                    $type = 'standard';
                    $price = 10000;
                }

                for ($i = 1; $i <= $colsCount; $i++) {

                    TheaterSeat::create([
                        'theater_id' => $theater->id,
                        'row_label' => $row,
                        'column_number' => $i,
                        'seat_name' => $row.$i,
                        'seat_type' => $type,
                        'base_price' => $price
                    ]);
                }
            }
        }

        return response()->json([
            'status' => 'success',
            'data' => $theater->load('seats')
        ]);
    }


    // DELETE THEATER
    public function destroy($id): JsonResponse
    {
        $theater = Theater::findOrFail($id);

        $theater->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Theater deleted'
        ]);
    }
}