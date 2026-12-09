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
        $rentals = Rental::with('item')
            ->when($request->search, function ($query, $search) {
                $query->where('renter_name', 'like', "%{$search}%");
            })
            ->when($request->status, function ($q) use ($request) {
                $q->where('status', $request->status);
            })
            ->latest()->paginate(10)->withQueryString();

        $items = Item::with('category')->latest()->get();
        return view('rental', compact('rentals', 'items'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'item_id' => 'required|integer|exists:items,id',
            'renter_name' => 'required|string|max:255',
            'renter_phone' => 'required|digits_between:10,13',
            'quantity' => 'required|integer|min:1|max:1000',
            'duration_days' => 'required|integer|min:0|max:365',
            'rental_date' => 'required|date|after_or_equal:today',
        ]);

        DB::transaction(function () use ($validated) {
            $item = Item::where('id', $validated['item_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($item->stock < $validated['quantity']) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'quantity' => 'Stok produk tidak mencukupi',
                ]);
            }

            $subtotal = $item->price_per_day * $validated['quantity'] * $validated['duration_days'];
            $randomCode = 'TRX-' . now()->format('Y-m-d') . strtoupper(Str::random(5));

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

        return back()->with('success', 'Berhasil buat transaksi');
    }

    public function report(Request $request)
    {
        $query = Rental::with('item')
            ->when($request->search, function ($query, $search) {
                $query->where('renter_name', 'like', "%{$search}%");
            })
            ->when($request->status, function ($q) use ($request) {
                $q->where('status', $request->status);
            })
            ->when($request->start_date, function ($q) use ($request) {
                $q->where('rental_date', '>=', $request->start_date);
            })
            ->when($request->end_date, function ($q, $date) {
                $q->whereRaw(
                    'DATE_ADD(rental_date, INTERVAL duration_days DAY) <= ?',
                    [$date],
                );
            });

        $subtotal = (clone $query)->sum('total_price');
        $rentals = $query->latest()->paginate(10)->withQueryString();

        return view('laporan', compact('rentals', 'subtotal'));
    }

    /**
     * Display the specified resource.
     */
    public function cetak(Rental $rental)
    {
        return view('cetak', compact('rental'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Rental $rentalEdit)
    {
        if ($rentalEdit->status == 'dikembalikan') {
            return back()->with('error', 'Transaksi sudah berstatus dikembalikan');
        }

        $rentals = Rental::with('item')->latest()->paginate(10);
        $items = Item::with('category')->latest()->get();

        return view('rental', compact('rentalEdit', 'rentals', 'items'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Rental $rental)
    {
        $validated = $request->validate([
            'item_id' => 'required|integer|exists:items,id',
            'renter_name' => 'required|string|max:255',
            'renter_phone' => 'required|digits_between:10,13',
            'quantity' => 'required|integer|min:1|max:1000',
            'duration_days' => 'required|integer|min:0|max:365',
            'rental_date' => 'required|date|after_or_equal:today',
        ]);

        $alreadyReturned = false;

        DB::transaction(function () use ($validated, $rental, &$alreadyReturned) {
            $rentalCek = Rental::whereKey($rental->id)
                ->lockForUpdate()->firstOrFail();
            if ($rentalCek->status == 'dikembalikan') {
                $alreadyReturned = true;
                return;
            }

            $old = Item::where('id', $rentalCek->item_id)
                ->lockForUpdate()->firstOrFail();
            $old->increment('stock', $rentalCek->quantity);

            $item = Item::where('id', $validated['item_id'])
                ->lockForUpdate()
                ->firstOrFail();
            if ($item->stock < $validated['quantity']) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'quantity' => 'Stok produk tidak mencukupi',
                ]);
            }

            $subtotal = $item->price_per_day * $validated['quantity'] * $validated['duration_days'];
            $randomCode = 'TRX-' . now()->format('Y-m-d') . strtoupper(Str::random(5));

            $rental->update([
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

        if ($alreadyReturned) {
            return back()->with('error', 'Transaksi sudah berstatus dikembalikan');
        }

        return redirect()->route('rentals.index')->with('success', 'Berhasil edit transaksi');
    }

    public function rentalReturn(Rental $rental)
    {
        $alreadyReturned = false;

        DB::transaction(function () use ($rental, &$alreadyReturned) {
            $rentalCek = Rental::whereKey($rental->id)
                ->lockForUpdate()->firstOrFail();
            if ($rentalCek->status == 'dikembalikan') {
                $alreadyReturned = true;
                return;
            }

            $old = Item::where('id', $rentalCek->item_id)
                ->lockForUpdate()->firstOrFail();
            $old->increment('stock', $rentalCek->quantity);

            $rentalCek->update([
                'status' => 'dikembalikan'
            ]);
        });

        if ($alreadyReturned) {
            return back()->with('error', 'Transaksi sudah berstatus dikembalikan');
        }

        return back()->with('success', 'Transaksi berhhasil dikembalikan dan stok pulih');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Rental $rental)
    {
        $alreadyReturned = false;

        DB::transaction(function () use ($rental, &$alreadyReturned) {
            $rentalCek = Rental::whereKey($rental->id)
                ->lockForUpdate()->firstOrFail();
            if ($rentalCek->status == 'dikembalikan') {
                $alreadyReturned = true;
                return;
            }

            $old = Item::where('id', $rentalCek->item_id)
                ->lockForUpdate()->firstOrFail();
            $old->increment('stock', $rentalCek->quantity);

            $rentalCek->delete();
        });

        if ($alreadyReturned) {
            return back()->with('error', 'Transaksi sudah berstatus dikembalikan');
        }

        return back()->with('success', 'Berhasil hapus transaksi');
    }
}
