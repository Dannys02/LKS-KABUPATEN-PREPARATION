<?php

namespace App\Http\Controllers;

use App\Models\Rental;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RentalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Rental::with('item')
        ->when($request->search, function ($q, $search) {
            $q->where(function ($sub) use ($search) {
                $sub->where('renter_name', 'like', "%{$search}%")
                ->orWhere('renter_phone', 'like', "%{$search}%");
            });
        })
        ->when($request->status, function($q, $status) {
            $q->where('status', $status);
        })->

        $totalTransaksi = (clone $query)->sum('total_price');
        $jumlahTransaksi = (clone $query)->count();

        $items = Item::latest()->get();

        return view('rental', compact('rentals', 'items'));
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
            'item_id' => 'required|integer|exists:items,id',
            'renter_name' => 'required|string|max:255',
            // HARUS DIPAHAMI
            'renter_phone' => 'required|digits_between:10,13',
            'quantity' => 'required|integer|min:1',
            'duration_days' => 'required|integer|min:1',
            'rental_date' => 'required|date|after_or_equal:today',
        ]);

        DB::transaction(function () use ($validated) {
            $item = Item::lockForUpdate()->find($validated['item_id']);

            if ($item->stock < $validated['quantity']) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'quantity' => 'stok produk ' . $item->name . ' tidak mencukupi',
                ]);
            }

            $subtotal = $item->price_per_day * $validated['quantity'] * $validated['duration_days'];

            $RandomCode = 'TRX-' . now()->format("Y-m-d") . strtoupper(Str::random(5));

            Rental::create([
                'item_id' => $validated['item_id'],
                'rental_code' => $RandomCode,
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

        return redirect()->back()->with('success', 'Berhasil membuat transaksi rental dan stok berkurang');
    }

    public function rentalReturn(rental $rental)
    {
        if ($rental->status == 'dikembalikan') {
            return redirect()->back()->with('error', 'Transaksi rental sudah berstatus dikembalikan');
        }

        DB::transaction(function () use ($rental) {
            $item = Item::where('id', $rental->item_id)
                ->lockForUpdate()
                ->firstOrFail();

            $item->increment('stock', $rental->quantity);

            $rental->update([
                'status' => 'dikembalikan'
            ]);
        });

        return redirect()->back()->with('success', 'Transaksi rental berhasil dikembalikan dan stok bertambah');
    }

    /**
     * Display the specified resource.
     */
    public function show(Rental $rentalShow)
    {
        return view('rentalShow', compact('rentalShow'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Rental $rentalEdit)
    {
        if ($rentalEdit->status == 'dikembalikan') {
            return redirect()->back()->with('error', 'Transaksi tidak bisa di edit karena sudah dikembalikan');
        }

        $rentals = Rental::latest()->get();
        $items = Item::latest()->get();
        return view('rental', compact('rentalEdit', 'items', 'rentals'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Rental $rental)
    {
        if ($rental->status == 'dikembalikan') {
            return redirect()->back()->with('error', 'Transaksi tidak bisa di perbarui karena sudah dikembalikan');
        }

        $validated = $request->validate([
            'item_id' => 'required|integer|exists:items,id',
            'renter_name' => 'required|string|max:255',
            'renter_phone' => 'required|digits_between:10,13',
            'quantity' => 'required|integer|min:1',
            'duration_days' => 'required|integer|min:1',
            'rental_date' => 'required|date|after_or_equal:today',
        ]);

        DB::transaction(function () use ($validated, $rental) {
            // HARUS DIPAHAMI
            $oldItem = Item::lockForUpdate()->find($rental->item_id);
            $oldItem->increment('stock', $rental->quantity); // kembalikan stok lama

            $item = Item::lockForUpdate()->find($validated['item_id']);

            if ($item->stock < $validated['quantity']) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'quantity' => 'stok produk ' . $item->name . ' tidak mencukupi',
                ]);
            }

            $item->decrement('stock', $validated['quantity']);

            $subtotal = $item->price_per_day * $validated['quantity'] * $validated['duration_days'];

            $rental->update([
                'item_id' => $validated['item_id'],
                'renter_name' => $validated['renter_name'],
                'renter_phone' => $validated['renter_phone'],
                'quantity' => $validated['quantity'],
                'duration_days' => $validated['duration_days'],
                'total_price' => $subtotal,
                'rental_date' => $validated['rental_date'],
                'status' => 'disewa',
            ]);
        });

        return redirect()->route('rentals.index')->with('success', 'Rental berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Rental $rental)
    {
         if ($rental->status == 'dikembalikan') {
            return redirect()->back()->with('error', 'Transaksi tidak bisa di hapus karena sudah dikembalikan');
        }

        DB::transaction(function () use ($rental) {
            $item = Item::where('id', $rental->item_id)
                ->lockForUpdate()
                ->firstOrFail();

            $item->increment('stock', $rental->quantity);

            $rental->delete();
        });

        return redirect()->back()->with('success', 'Transaksi rental berhasil dihapus dan stok dikembalikan');
    }
}
