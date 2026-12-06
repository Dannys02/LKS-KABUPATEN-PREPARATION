<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rental extends Model
{
    protected $fillable = [
        'equipment_id',
        'rental_code',
        'customer_name',
        'customer_phone',
        'quantity',
        'rental_date',
        'return_date',
        'total_price',
        'status'
    ];

    public function equipment() {
        return $this->belongsTo(Equipment::class);
    }

    protected function casts(): array {
        return [
            'rental_date' => 'date',
            'return_date' => 'date',
        ];
    }
}
