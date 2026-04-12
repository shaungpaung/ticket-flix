<?php

use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\MovieController;
use App\Http\Controllers\Api\TheaterController;
use App\Http\Controllers\Api\ShowTimeController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

Route::middleware('auth:sanctum')->group(function () {

    // Admin-only routes
    Route::middleware([RoleMiddleware::class.':admin'])->group(function () {
        Route::post('/users', [UserController::class,'store']);
        Route::delete('/users/{id}', [UserController::class,'destroy']);
        Route::get('/users', [UserController::class,'index']);
        Route::post('/movies', [MovieController::class, 'store']);
        Route::put('/movies/{id}', [MovieController::class, 'update']);
        Route::delete('/movies/{id}', [MovieController::class, 'destroy']);
        Route::post('/theaters', [TheaterController::class, 'store']);
        Route::put('/theaters/{id}', [TheaterController::class, 'update']);
        Route::delete('/theaters/{id}', [TheaterController::class, 'destroy']);
        Route::post('/showtimes/create_update', [ShowTimeController::class, 'sync']);
        
    });

    // Admin + client routes
    Route::middleware([RoleMiddleware::class.':admin,client'])->group(function () {
        Route::get('/users/{id}', [UserController::class,'show']);
        Route::put('/users/{id}', [UserController::class,'update']);
        Route::get('/movies', [MovieController::class, 'index']);
        Route::get('/movies/{id}', [MovieController::class, 'show']);
        Route::get('/theaters', [TheaterController::class, 'index']);
        Route::get('/theaters/{id}', [TheaterController::class, 'show']);
        Route::get('/showtimes', [ShowTimeController::class, 'index']);
        Route::get('/showtimes/{id}', [ShowTimeController::class, 'show']);
        Route::get('/bookings', [BookingController::class, 'index']);
        Route::get('/bookings/{id}', [BookingController::class, 'show']);
        Route::post('/bookings', [BookingController::class, 'store']);
        Route::put('/bookings/{id}', [BookingController::class, 'update']);
    });

});