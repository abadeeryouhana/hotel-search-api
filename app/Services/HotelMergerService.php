<?php
namespace App\Services;

use App\DTO\HotelDto;
use Illuminate\Support\Collection;

class HotelMergerService
{
    public function mergeAndFilterHotels(array $supplierHotels, array $params): array
    {
        $normalizedHotels = $this->normalizeHotels($supplierHotels);
        $mergedHotels = $this->deduplicateHotels($normalizedHotels);

        return $this->applyFilters($mergedHotels, $params)->values()->toArray();
    }

    protected function normalizeHotels(array $supplierHotels): Collection
    {
        $normalized = collect();

        foreach ($supplierHotels as $supplier => $hotels) {
            foreach ($hotels as $hotel) {
                $normalized->push($this->createHotelDto($supplier, $hotel));
            }
        }

        return $normalized;
    }

    protected function createHotelDto(string $supplier, array $hotel): HotelDto
    {
        return new HotelDto(
            name: $hotel['name'],
            location: $hotel['location'],
            pricePerNight: $hotel['price_per_night'],
            availableRooms: $hotel['available_rooms'],
            rating: $hotel['rating'],
            source: $supplier
        );
    }

    protected function deduplicateHotels(Collection $hotels): Collection
    {
        return $hotels->groupBy(fn(HotelDto $hotel) => $this->getHotelKey($hotel))
            ->map(function (Collection $group) {
                return $group->sortBy('pricePerNight')->first();
            });
    }

    protected function getHotelKey(HotelDto $hotel): string
    {
        return md5(strtolower($hotel->name . $hotel->location));
    }

    protected function applyFilters(Collection $hotels, array $params): Collection
    {
        return $hotels->filter(function (HotelDto $hotel) use ($params) {
            $passes = true;

            if (isset($params['min_price'])) {
                $passes = $passes && $hotel->pricePerNight >= $params['min_price'];
            }

            if (isset($params['max_price'])) {
                $passes = $passes && $hotel->pricePerNight <= $params['max_price'];
            }

            return $passes;
        })->when(isset($params['sort_by']), function ($collection) use ($params) {
            return $collection->sortBy($params['sort_by']);
        });
    }
}
