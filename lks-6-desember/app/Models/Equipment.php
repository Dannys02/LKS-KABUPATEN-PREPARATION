<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Equipment extends Model
{
    protected $table = 'equipments';
    protected $fillable = ['category_id', 'name', 'description', 'price_per_day', 'stock', 'low_stock', 'image'];

    public function category() {
        return $this->belongsTo(Category::class);
    }

    public function rentals() {
        return $this->hasMany(Rental::class);
    }
}
