<?php 

use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\MapController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthApiController::class, 'register']);
Route::post('/login', [AuthApiController::class, 'login']);

Route::get('/map', [MapController::class, 'nearbyHotels']);
