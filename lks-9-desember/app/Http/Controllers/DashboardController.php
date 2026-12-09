<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Item;
use App\Models\Rental;

class DashboardController extends Controller
{
    public function dashboard()
    {
        $category = Category::count();
        $item = Item::count();
        $rental = Rental::count();
        $activeRental = Rental::where('status', 'disewa')->count();
        $returnRental = Rental::where('status', 'dikembalikan')->count();

        $items = Item::with('category')->where('stock', '<', 10)->latest()->paginate(10)->withQueryString();
        return view('dashboard', compact('category', 'item', 'rental', 'activeRental', 'returnRental', 'items'));
    }
}
