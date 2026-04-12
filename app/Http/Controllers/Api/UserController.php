<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        return User::all();
    }

    public function show($id)
    {
        return User::findOrFail($id)->with(['bookings', 'bookings.showtime', 'bookings.showtime.theater', 'bookings.showtime.movie', 'bookings.seats', 'bookings.seats.seat'])->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email'=> 'required|email|unique:users,email',
            'password'=> 'required|string|min:6',
            'role'=> ['required', Rule::in(['admin','client'])]
        ]);

        $data['password'] = Hash::make($data['password']);

        $user = User::create($data);

        return response()->json($user, 201);
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        // Only admin can update role
        $data = $request->validate([
            'name' => 'sometimes|string|max:255',
            'email'=> 'sometimes|email|unique:users,email,' . $id,
            'password'=> 'sometimes|string|min:6',
            'role'=> $request->user()->role === 'admin'
                ? ['sometimes', Rule::in(['admin','client'])]
                : [] // client cannot update role
        ]);

        if(isset($data['password'])){
            $data['password'] = Hash::make($data['password']);
        }

        // Remove role if client tried to pass it
        if($request->user()->role !== 'admin' && isset($data['role'])){
            unset($data['role']);
        }

        $user->update($data);

        return response()->json($user);
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return response()->json(['message'=>'User deleted']);
    }
}
