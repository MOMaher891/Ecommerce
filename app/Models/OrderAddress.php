<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderAddress extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'recipient_name',
        'phone_number',
        'governorate',
        'city',
        'street_address',
        'building_number',
        'floor_apartment',
        'notes',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function getFormattedAddressAttribute(): string
    {
        $parts = array_filter([
            $this->street_address,
            $this->building_number ? "Bldg {$this->building_number}" : null,
            $this->floor_apartment ? "Apt {$this->floor_apartment}" : null,
            $this->city,
            $this->governorate,
        ]);

        return implode(', ', $parts);
    }
}
