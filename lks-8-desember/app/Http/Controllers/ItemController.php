<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $items = Item::with('category')
            ->when($request->search, function ($query, $request) {
                $query->where('name', 'like', "%{$request}%");
            })->latest()->paginate(10)->withQueryString();

        $categories = Category::latest()->get();

        return view('item', compact('items', 'categories'));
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
            'price_per_day' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048'
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('item', 'public');
        }

        Item::create([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'description' => $validated['description'],
            'price_per_day' => $validated['price_per_day'],
            'stock' => $validated['stock'],
            'image' => $validated['image'] ?? null,
        ]);

        return redirect()->back()->with('success', 'Berhasil buat item');
    }

    /**
     * Display the specified resource.
     */
    public function show(Item $itemShow)
    {
        return view('item', compact('itemShow'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Item $itemEdit)
    {
        $items = Item::with('category')->latest()->paginate(10);
        $categories = Category::latest()->get();

        return view('item', compact('itemEdit', 'items', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Item $item)
    {
        $validated = $request->validate([
            'category_id' => 'required|integer|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'required',
            'price_per_day' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048'
        ]);

        if ($request->hasFile('image')) {
            if ($item->image) {
                Storage::disk('public')->delete($item->image);
            }

            $validated['image'] = $request->file('image')->store('item', 'public');
        }

        $item->update([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'description' => $validated['description'],
            'price_per_day' => $validated['price_per_day'],
            'stock' => $validated['stock'],
            'image' => $validated['image'] ?? $item->image,
        ]);

        return redirect()->route('items.index')->with('success', 'Berhasil edit item');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Item $item)
    {
        if ($item->rentals()->exists()) {
            return redirect()->back()->with('error', 'Item masih digunakan');
        }

        if ($item->image) {
            Storage::disk('public')->delete($item->image);
        }

        $item->delete();

        return redirect()->back()->with('success', 'Berhasil hapus item');
    }
}
