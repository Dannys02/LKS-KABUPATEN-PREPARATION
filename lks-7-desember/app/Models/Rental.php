<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rental extends Model
{
    protected  $fillable = [
        'rental_code',
        'equipment_id',
        'customer_name',
        'customer_phone',
        'quantity',
        'rental_date',
        'return_date',
        'total_price',
        'status'
    ];
}
