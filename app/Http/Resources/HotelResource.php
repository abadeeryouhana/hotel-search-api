<?php
namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class HotelResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'name' => $this->name,
            'location' => $this->location,
            'price' => $this->price,
            'rating' => $this->rating,
            'supplier' => $this->supplier_name,
            'image' => $this->image,
            'check_in' => $this->check_in,
            'check_out' => $this->check_out,
        ];
    }
}
