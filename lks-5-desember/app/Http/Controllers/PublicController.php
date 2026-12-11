<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;

class PublicController extends Controller
{
    public function welcome() {
        $items = Item::latest()->get();
        return view('welcome', compact('items'));
    }

    public function detail(Item $item) {
        return view('welcome', compact('item'));
    }
}
