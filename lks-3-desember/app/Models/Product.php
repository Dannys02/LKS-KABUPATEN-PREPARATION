<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['name', 'description', 'price', 'stock', 'image'];

    public function rentalDetails()
    {
        return $this->hasMany(RentalDetail::class);
    }
}
