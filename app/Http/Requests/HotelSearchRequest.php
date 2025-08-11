<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class HotelSearchRequest extends FormRequest
{
    public function rules()
    {
        return [
            'location' => 'required|string|min:2',
            'check_in' => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
            'guests' => 'sometimes|integer|min:1',
            'min_price' => 'sometimes|numeric|min:0',
            'max_price' => 'sometimes|numeric|min:0|gt:min_price',
            'sort_by' => 'sometimes|in:price,rating',
        ];
    }

    public function messages()
    {
        return [
            'check_in.after_or_equal' => 'Check-in date must be today or in the future',
            'check_out.after' => 'Check-out date must be after check-in date',
            'max_price.gt' => 'Maximum price must be greater than minimum price',
        ];
    }
}
