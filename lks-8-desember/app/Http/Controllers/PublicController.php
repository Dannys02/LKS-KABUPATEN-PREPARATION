<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\Category;

class PublicController extends Controller
{
    public function welcome(Request $request)
    {
        $items = Item::with('category')
            ->when($request->search, function ($query, $request) {
                $query->where('name', 'like', "%{$request}%");
            })->latest()->paginate(10)->withQueryString();

        $categories = Category::latest()->get();
        return view('welcome', compact('items', 'categories'));
    }

    public function detail(Item $item)
    {
        return view('welcome', compact('item'));
    }
}
