<?php
namespace App\DTO;

class HotelDto
{
    public function __construct(
        public string $name,
        public string $location,
        public float $pricePerNight,
        public int $availableRooms,
        public float $rating,
        public string $source
    ) {}
}
