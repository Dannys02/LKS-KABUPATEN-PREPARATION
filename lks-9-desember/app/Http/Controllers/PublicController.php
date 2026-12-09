<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;

class PublicController extends Controller
{
    public function welcome(Request $request)
    {
        $items = Item::with('category')
            ->when($request->search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%");
            })->latest()->paginate(10)->withQueryString();

        return view('welcome', compact('items'));
    }
}
