<?php

use App\Http\Controllers\Api\SportConnectApiController;
use Illuminate\Support\Facades\Route;

Route::get('/health', fn () => response()->json([
    'service' => 'SportConnect API',
    'status' => 'online',
    'sports' => ['Futsal', 'Badminton', 'Volleyball'],
]));

Route::post('/login', [SportConnectApiController::class, 'login']);
Route::get('/courts', [SportConnectApiController::class, 'courts']);
Route::get('/coaches', [SportConnectApiController::class, 'coaches']);
Route::get('/sessions', [SportConnectApiController::class, 'sessions']);
Route::get('/sessions/{sportsSession}', [SportConnectApiController::class, 'showSession']);
Route::post('/sessions/{sportsSession}/book', [SportConnectApiController::class, 'bookSession']);
Route::get('/tournaments', [SportConnectApiController::class, 'tournaments']);
Route::get('/courts/{court}/nearby-medical', [SportConnectApiController::class, 'nearbyMedical']);