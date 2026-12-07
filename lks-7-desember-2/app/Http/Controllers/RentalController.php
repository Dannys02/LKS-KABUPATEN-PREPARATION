<?php

namespace App\Http\Controllers;

use App\Models\Rental;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class RentalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $rentals = Rental::with('item')
            ->when($request->search,  function ($query, $search) {
                $query->where('customer_name', 'like', "%{$search}%");
            })
            ->when($request->status, function ($q) use ($request) {
                $q->where('status', $request->status);
            })->latest()->paginate(10)->withQueryString();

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
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|digits_between:10,13',
            'quantity' => 'required|integer|min:1',
            'rental_date' => 'required|date|after_or_equal:today',
            'return_date' => 'required|date|after_or_equal:rental_date',
        ]);

        DB::transaction(function () use ($validated) {
            $item = Item::where('id', $validated['item_id'])->lockForUpdate()
                ->firstOrFail();

            if ($item->stock < $validated['quantity']) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'quantity' => 'Stok item tidak cukup',
                ]);
            }

            $duration = max(1, Carbon::parse($validated['rental_date'])->diffInDays(Carbon::parse($validated['return_date'])));

            $subtotal = $item->price_per_day * $validated['quantity'] * $duration;

            Rental::create([
                'item_id' => $validated['item_id'],
                'customer_name' => $validated['customer_name'],
                'customer_phone' => $validated['customer_phone'],
                'quantity' => $validated['quantity'],
                'rental_date' => $validated['rental_date'],
                'return_date' => $validated['return_date'],
                'duration' => $duration,
                'total_price' => $subtotal,
                'status' => 'disewa',
            ]);

            $item->decrement('stock', $validated['quantity']);
        });

        return redirect()->back()->with('success', 'Berhasil tambah transaksi');
    }

    /**
     * Display the specified resource.
     */
    public function cetak(Rental $rentalCetak)
    {
        return view('cetak', compact('rentalCetak'));
    }

    public function report(Request $request)
    {
        $query = Rental::with('item')
            // SEARCH NAMA
            ->when($request->search,  function ($query, $search) {
                $query->where('customer_name', 'like', "%{$search}%");
            })
            // FILTER STATUS
            ->when($request->status, function ($q) use ($request) {
                $q->where('status', $request->status);
            })
            // FILTER TANGGAL
            ->when($request->start_date, function ($q) use ($request) {
                $q->whereDate('rental_date', '>=', $request->start_date);
            })
            ->when($request->end_date, function ($q) use ($request) {
                $q->whereDate('rental_date', '<=', $request->end_date);
            });

        $subtotal = (clone $query)->sum('total_price');
        $rentals = $query->latest()->get();
        return view('laporan', compact('rentals', 'subtotal'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Rental $rentalEdit)
    {
        // HARUS DIPAHAMI
        if ($rentalEdit->status == 'dikembalikan') {
            throw new \Exception('Transaksi sudah dikembalikan');
        }

        $rentals = Rental::with('item')->latest()->paginate(10);
        $items = Item::latest()->get();

        return view('rental', compact('rentalEdit', 'rentals', 'items'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Rental $rental)
    {
        if ($rental->status == 'dikembalikan') {
            return back()->with('error', 'Transaksi sudah dikembalikan');
        }

        $validated = $request->validate([
            'item_id' => 'required|integer|exists:items,id',
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|digits_between:10,13',
            'quantity' => 'required|integer|min:1',
            'rental_date' => 'required|date|after_or_equal:today',
            'return_date' => 'required|date|after_or_equal:rental_date',
        ]);

        DB::transaction(function () use ($validated, $rental) {
            // HARUS DIPAHAMI
            $rental = Rental::whereKey($rental->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($rental->status == 'dikembalikan') {
                throw new \Exception('Transaksi sudah dikembalikan');
            }

            $old = Item::where('id', $rental->item_id)->lockForUpdate()
                ->firstOrFail();
            $old->increment('stock', $rental->quantity);

            $item = Item::where('id', $validated['item_id'])->lockForUpdate()
                ->firstOrFail();

            if ($item->stock < $validated['quantity']) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'quantity' => 'Stok item tidak cukup',
                ]);
            }

            $item->decrement('stock', $validated['quantity']);

            $duration = max(1, Carbon::parse($validated['rental_date'])->diffInDays(Carbon::parse($validated['return_date'])));

            $subtotal = $item->price_per_day * $validated['quantity'] * $duration;

            $rental->update([
                'item_id' => $validated['item_id'],
                'customer_name' => $validated['customer_name'],
                'customer_phone' => $validated['customer_phone'],
                'quantity' => $validated['quantity'],
                'rental_date' => $validated['rental_date'],
                'return_date' => $validated['return_date'],
                'duration' => $duration,
                'total_price' => $subtotal,
                'status' => 'disewa',
            ]);
        });

        return redirect()->route('rentals.index')->with('success', 'Berhasil perbarui transaksi');
    }

    public function rentalReturn(Rental $rental)
    {
        DB::transaction(function () use ($rental) {
            // HARUS DIPAHAMI
            $rental = Rental::whereKey($rental->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($rental->status == 'dikembalikan') {
                throw new \Exception('Transaksi sudah dikembalikan');
            }

            $item = Item::whereKey($rental->item_id)
                ->lockForUpdate()
                ->firstOrFail();

            $item->increment('stock', $rental->quantity);

            $rental->update([
                'status' => 'dikembalikan'
            ]);
        });

        return redirect()->back()->with('success', 'Berhasil mengembalikan stok');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Rental $rental)
    {
        if ($rental->status == 'dikembalikan') {
            return back()->with('error', 'Transaksi sudah dikembalikan');
        }

        DB::transaction(function () use ($rental) {
            $rental = Rental::whereKey($rental->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($rental->status == 'dikembalikan') {
                throw new \Exception('Transaksi sudah dikembalikan');
            }

            $item = Item::whereKey($rental->item_id)
                ->lockForUpdate()
                ->firstOrFail();

            $item->increment('stock', $rental->quantity);

            $rental->delete();
        });

        return redirect()->back()->with('success', 'Berhasil hapus transaksi');
    }
}
