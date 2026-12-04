<?php

namespace App\Http\Controllers;

use App\Models\Rental;
use App\Models\Item;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class RentalController extends Controller
{
    public function index(Request $request)
    {
        $rentals = Rental::when($request->search, function ($query, $request) {
            $query->where(function ($q) use ($request) {
                $q->where('renter_name', 'like', "%{$request}%")
                    ->orWhere('renter_phone', 'like', "%{$request}%")
                    ->orWhere('rental_code', 'like', "%{$request}%");
            });

        })->latest()->paginate(10)->withQueryString();

        $items = Item::latest()->get();

        return view('rental', compact('rentals', 'items'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'item_id' => 'required|integer|exists:items,id',
            'renter_name' => 'required|string|max:255',
            'renter_phone' => 'required|string|max:20',
            'quantity' => 'required|integer|min:1',
            'duration_days' => 'required|integer|min:1',
            'rental_date' => 'required|date|after_or_equal:today',
        ]);

        DB::transaction(function () use ($validated) {
            $item = Item::where('id', $validated['item_id'])
                ->lockForUpdate()->firstOrFail();

            if ($item->stock < $validated['quantity']) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'quantity' => 'Stok produk ' . $item->name . ' tidak mencukupi',
                ]);
            }

            $randomCode = 'TRX-' . now()->format('Y-m-d') . '-' . strtoupper(Str::random(5));

            $subtotal = $item->price_per_day * $validated['quantity'] * $validated['duration_days'];

            Rental::create([
                'item_id' => $validated['item_id'],
                'rental_code' => $randomCode,
                'renter_name' => $validated['renter_name'],
                'renter_phone' => $validated['renter_phone'],
                'quantity' => $validated['quantity'],
                'duration_days' => $validated['duration_days'],
                'total_price' => $subtotal,
                'rental_date' => $validated['rental_date'],
                'status' => 'disewa',
            ]);

            $item->decrement('stock', $validated['quantity']);
        });

        return redirect()->back()->with('success', 'Berhasil menambahkan transaksi rental');
    }

    public function rentalReturn(Rental $rental, Item $item)
    {
        if ($rental->status !== 'disewa') {
            return back()->with('error', 'transaksi sudah dikembalikan');
        }

        DB::transaction(function () use ($rental) {
            $item = Item::where('id', $rental->item_id)
                ->lockForUpdate()
                ->firstOrFail();

            $item->increment('stock', $rental->quantity);

            $rental->update([
                'status' => 'dikembalikan',
            ]);
        });

        return redirect()->back()->with('success', 'Berhasil mengembalikan stok dan memperbarui status');
    }

    /**
     * Display the specified resource.
     */
    public function show(Rental $rental)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Rental $rental)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Rental $rental)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Rental $rental)
    {
        //
    }
}
