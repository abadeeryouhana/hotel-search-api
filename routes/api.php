<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HotelSearchController;
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/
Route::get('/hotels/search', [HotelSearchController::class, 'search']);

Route::get('/mock/supplier-a', function () {
    return response()->json([
        'hotels' => [
            [
                'name' => 'Grand Hotel',
                'location' => 'New York, USA',
                'price_per_night' => 200,
                'available_rooms' => 3,
                'rating' => 4.5,
            ]
        ]
    ]);
});

Route::get('/mock/supplier-b', function () {
    return response()->json([
        'hotels' => [
            [
                'name' => 'Grand Hotel b',
                'location' => 'New York, USA',
                'price_per_night' => 100,
                'available_rooms' => 4,
                'rating' => 4,
            ]
        ]
    ]);
});

Route::get('/mock/supplier-c', function () {
    return response()->json([
        'hotels' => [
            [
                'name' => 'Grand Hotel c',
                'location' => 'New York, USA',
                'price_per_night' => 350,
                'available_rooms' => 3,
                'rating' => 4.8,
            ]
        ]
    ]);
});

Route::get('/mock/supplier-d', function () {
    return response()->json([
        'hotels' => [
            [
                'name' => 'Grand Hotel d',
                'location' => 'New York, USA',
                'price_per_night' => 400,
                'available_rooms' => 8,
                'rating' => 4.6,
            ]
        ]
    ]);
});


