<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\RoomApiController;
use App\Http\Controllers\Api\FacilityApiController;
use App\Http\Controllers\Api\BookingApiController;

Route::post('/login', [AuthApiController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthApiController::class, 'logout']);

    Route::apiResource('rooms', RoomApiController::class)
        ->only(['index', 'show'])
        ->names('api.rooms');
    Route::get('/facilities', [FacilityApiController::class, 'index']);

    Route::get('/bookings', [BookingApiController::class, 'index']);
    Route::post('/bookings', [BookingApiController::class, 'store']);

    Route::middleware('admin')->patch('/bookings/{booking}/status', [BookingApiController::class, 'updateStatus']);
});