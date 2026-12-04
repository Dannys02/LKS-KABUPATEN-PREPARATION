<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Rental;
use App\Models\Category;

class DashboardController extends Controller
{
    public function index()
    {
        $categories = Category::count();
        $items = Item::count();
        $rentals = Rental::count();
        $activeRental = Rental::where('status', 'disewa')->count();
        return view('dashboard', compact('categories', 'items', 'rentals', 'activeRental'));
    }
}
