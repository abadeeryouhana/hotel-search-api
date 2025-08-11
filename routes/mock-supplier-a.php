<?php
use Illuminate\Support\Facades\Route;

Route::get('/api/hotels', function () {
    return response()->json([
        'hotels' => [
            [
                'property_name' => 'Mock Hotel A',
                'city' => request('city'),
                'total_price' => rand(100, 300),
                'rating' => rand(7, 10),
                'image_url' => 'https://example.com/hotel.jpg',
                'arrival_date' => request('arrival'),
                'departure_date' => request('departure'),
            ]
        ]
    ]);
});
