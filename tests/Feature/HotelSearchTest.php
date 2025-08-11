<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class HotelSearchTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function test_hotel_search_returns_valid_results()
    {
        $response = $this->getJson('/api/hotels/search?location=New+York&check_in=2023-01-01&check_out=2023-01-05');

        $response->assertStatus(200)
            ->assertJsonStructure([[
                'name',
                'location',
                'price_per_night',
                'available_rooms',
                'rating',
                'source'
            ]]);
    }
}
