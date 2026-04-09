<?php

use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\AuthController;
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
    });

    // Admin + client routes
    Route::middleware([RoleMiddleware::class.':admin,client'])->group(function () {
        Route::get('/users/{id}', [UserController::class,'show']);
        Route::put('/users/{id}', [UserController::class,'update']);

    });

});