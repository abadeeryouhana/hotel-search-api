<?php
namespace App\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
class HotelSearchService
{
    protected $supplierIntegration;
    protected $hotelMerger;

    public function __construct(
        SupplierIntegrationService $supplierIntegration,
        HotelMergerService $hotelMerger
    ) {
        $this->supplierIntegration = $supplierIntegration;
        $this->hotelMerger = $hotelMerger;
    }

    public function searchHotels(array $params)
    {
        try {
            $supplierHotels = $this->supplierIntegration->fetchFromAllSuppliers($params);

            // dd($supplierHotels);
            $mergedHotels = $this->hotelMerger->mergeAndFilterHotels(
                $supplierHotels,
                $params
            );

            return $mergedHotels;
        } catch (\Exception $e) {
            Log::error('Hotel search failed: ' . $e->getMessage());
            return [];
        }
    }
}
