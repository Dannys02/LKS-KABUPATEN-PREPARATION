<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Item;
use App\Models\Rental;

class DashboardController extends Controller
{
    public function dashboard() {
        $category = Category::count();
        $item = Item::count();
        $rental = Rental::count();
        $activeRental = Rental::where('status', 'disewa')->count();
        $returnRental = Rental::where('status', 'dikembalikan')->count();

        $lowStock = Item::where('stock', '<', 5)->get();
        return view('dashboard', compact('category', 'item', 'rental', 'activeRental', 'returnRental', 'lowStock'));
    }
}
