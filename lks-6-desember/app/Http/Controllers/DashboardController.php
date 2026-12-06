<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Equipment;
use App\Models\Rental;

class DashboardController extends Controller
{
    public function dashboard() {
        $categories = Category::count();
        $equipments = Equipment::count();
        $rentals = Rental::count();
        $activeRental = Rental::where('status', 'disewa')->count();
        $doneRental = Rental::where('status', 'dikembalikan')->count();
        $lowStocks = Equipment::whereColumn('stock', '<=', 'low_stock')->get();
        return view('dashboard', compact('categories', 'equipments', 'rentals', 'activeRental', 'doneRental', 'lowStocks'));
    }
}
