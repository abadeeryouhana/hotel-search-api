<?php
namespace App\Http\Controllers;

use App\Http\Requests\HotelSearchRequest;
use App\Http\Resources\HotelResource;
use App\Services\HotelSearchService;
use Illuminate\Http\Request;

class HotelSearchController extends Controller
{
    protected $hotelSearchService;

    public function __construct(HotelSearchService $hotelSearchService)
    {
        $this->hotelSearchService = $hotelSearchService;
    }

    public function search(Request $request)
    {
        $validated = $request->validate([
            'location' => 'required|string',
            'check_in' => 'required|date',
            'check_out' => 'required|date|after:check_in',
            'guests' => 'nullable|integer|min:1',
            'min_price' => 'nullable|numeric|min:0',
            'max_price' => 'nullable|numeric|min:0',
            'sort_by' => 'nullable|in:price,rating',
        ]);

        $hotels = $this->hotelSearchService->searchHotels($validated);

        return response()->json($hotels);
    }
}
