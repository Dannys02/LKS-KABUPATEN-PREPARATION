<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $categories = Category::when($request->search, function ($query, $request) {
            $query->where('name', 'like', "%{$request}%");
        })->latest()->paginate(10)->withQueryString();

        return view('category', compact('categories'));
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
            'name' => 'required|string|max:255',
            'description' => 'nullable',
        ]);

        Category::create([
            'name' => $validated['name'],
            'description' => $validated['description'],
        ]);

        return redirect()->back()->with('success', 'Berhasil buat kategori');
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $categoryShow)
    {
        return view('category', compact('categoryShow'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $categoryEdit)
    {
        $categories = Category::latest()->paginate(10);
        return view('category', compact('categoryEdit', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable',
        ]);

        $category->update([
            'name' => $validated['name'],
            'description' => $validated['description'],
        ]);

        return redirect()->route('categories.index')->with('success', 'Berhasil edit kategori');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        if ($category->items()->exists()) {
            return redirect()->back()->with('error', 'Kategori masih digunakan');
        }

        $category->delete();

        return redirect()->back()->with('success', 'Berhasil hapus kategori');
    }
}
