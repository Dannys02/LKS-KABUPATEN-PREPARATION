<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rental extends Model
{
    protected $fillable = ['item_id', 'customer_name', 'customer_phone', 'quantity', 'rental_date', 'return_date', 'duration', 'total_price', 'status'];

    public function item() {
        return $this->belongsTo(Item::class);
    }
}
