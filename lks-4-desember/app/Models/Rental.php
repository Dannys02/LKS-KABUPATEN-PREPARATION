<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Enums\StatusRental;

class Rental extends Model
{
    protected $fillable = [
        'item_id',
        'rental_code',
        'renter_name',
        'renter_phone',
        'quantity',
        'duration_days',
        'total_price',
        'rental_date',
        'status',
    ];

    public function item() {
        return $this->belongsTo(Item::class);
    }

    protected function casts(): array {
        return [
            'rental_date' => 'date',
            'status' => StatusRental::class,
        ];
    }
}
