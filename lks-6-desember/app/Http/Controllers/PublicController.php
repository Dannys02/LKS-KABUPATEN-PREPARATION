<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Equipment;

class PublicController extends Controller
{
    public function welcome(request $request)
    {
        $equipments = Equipment::with('category')->when($request->search, function ($query, $request) {
            $query->where('name', 'like', "%{$request}%");
        })->paginate(10)->withQueryString();

        return view('welcome', compact('equipments'));
    }

    public function show(Equipment $equipment)
    {
        return view('welcome', compact('equipment'));
    }
}
