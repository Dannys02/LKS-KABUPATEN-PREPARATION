<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EquipmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(request $request)
    {
        $equipments = Equipment::when($request->search, function ($query, $request) {
            $query->where('name', 'like', "%{$request}%");
        })->paginate(10)->withQueryString();

        $categories = Category::latest()->get();

        return view('equipment', compact('equipments', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|integer|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'required',
            'price_per_day' => 'required|numeric|min:1',
            'stock' => 'required|integer|min:0',
            'low_stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:png,jpg,jpeg,webp'
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('equipment', 'public');
        }

        Equipment::create([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'description' => $validated['description'],
            'price_per_day' => $validated['price_per_day'],
            'stock' => $validated['stock'],
            'low_stock' => $validated['low_stock'],
            'image' => $validated['image'] ?? null,
        ]);

        return redirect()->back()->with('success', 'Berhasil membuat peralatan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Equipment $equipmentShow)
    {
        return view('equipment', compact('equipmentShow'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Equipment $equipmentEdit)
    {
        $equipments = Equipment::latest()->get();
        $categories = Category::latest()->get();

        return view('equipment', compact('equipmentEdit', 'categories', 'equipments'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Equipment $equipment)
    {
        $validated = $request->validate([
            'category_id' => 'required|integer|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'required',
            'price_per_day' => 'required|numeric|min:1',
            'stock' => 'required|integer|min:0',
            'low_stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:png,jpg,jpeg,webp'
        ]);

        if ($request->hasFile('image')) {
            if ($equipment->image) {
                Storage::disk('public')->delete($equipment->image);
            }

            $validated['image'] = $request->file('image')->store('equipment', 'public');
        }

        $equipment->update([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'description' => $validated['description'],
            'price_per_day' => $validated['price_per_day'],
            'stock' => $validated['stock'],
            'low_stock' => $validated['low_stock'],
            'image' => $validated['image'] ?? $equipment->image,
        ]);

        return redirect()->route('equipments.index')->with('success', 'Berhasil membuat peralatan');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Equipment $equipment)
    {
        if ($equipment->rentals()->exists()) {
            return back()->with('error', 'peralatan masih digunakan oleh rental transaksi');
        }

        if ($equipment->image) {
            Storage::disk('public')->delete($equipment->image);
        }

        $equipment->delete();
        return redirect()->back()->with('success', 'Berhasil menghapus peralatan');
    }
}
