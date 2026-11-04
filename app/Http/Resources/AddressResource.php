<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AddressResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'recipient_name' => $this->recipient_name,
            'phone_number' => $this->phone_number,
            'governorate' => $this->governorate,
            'city' => $this->city,
            'street_address' => $this->street_address,
            'building_number' => $this->building_number,
            'floor_apartment' => $this->floor_apartment,
            'notes' => $this->notes,
            'is_default' => (bool) $this->is_default,
            'formatted_address' => $this->formatted_address,
        ];
    }
}
