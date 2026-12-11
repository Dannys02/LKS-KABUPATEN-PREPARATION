<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use App\Models\Rental;

class Controller
{
    public function dashboard() {
        $categories = Category::count();
        $items = Item::count();
        $rentals = Rental::count();
        $activeRental = Rental::where('status', 'disewa')->count();
        $returnRental = Rental::where('status', 'dikembalikan')->count();
        return view('dashboard', compact('categories', 'items', 'rentals', 'activeRental', 'returnRental'));
    }
}
