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
        $item = Item::find($request->item_id);
        $maxStock = $item ? $item->stock : 0;

        $validated = $request->validate([
            'item_id' => 'required|integer|exists:items,id',
            'renter_name' => 'required|string|max:255',
            'renter_phone' => 'required|digits_between:10,13',
            'quantity' => 'required|integer|min:1|max:' . $maxStock,
            'duration_days' => 'required:integer|min:1|max:365',
            'rental_date' => 'required|date|after_or_equal:today'
        ]);

        DB::transaction(function () use ($validated) {
            $item = Item::where('id', $validated['item_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($item->stock < $validated['quantity']) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'quantity' => 'Stok tidak cukup'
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

        return redirect()->back()->with('success', 'Berhasil buat transaksi rental');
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
                $q->whereDate('rental_date', '>=', $request->start_date);
            })
            // HARUS DIPAHAMI
            ->when($request->end_date, function ($q, $endDate) {
                $q->whereRaw(
                    'DATE_ADD(rental_date, INTERVAL duration_days DAY) <= ?',
                    [$endDate]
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
            return redirect()->back()->with('error', 'Rental telah berstatus dikembalikan');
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
            return redirect()->back()->with('error', 'Rental telah berstatus dikembalikan');
        }

        $validated = $request->validate([
            'item_id' => 'required|integer|exists:items,id',
            'renter_name' => 'required|string|max:255',
            'renter_phone' => 'required|digits_between:10,13',
            'quantity' => 'required|integer|min:1',
            'duration_days' => 'required|integer|min:1|max:365',
            'rental_date' => 'required|date|after_or_equal:today'
        ]);

        $alreadyReturned = false;

        DB::transaction(function () use ($validated, $rental, &$alreadyReturned) {
            $rentalCek = Rental::whereKey($rental->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($rentalCek->status == 'dikembalikan') {
                $alreadyReturned = true;
                return;
            }

            $old = Item::where('id', $rentalCek->item_id)
                ->lockForUpdate()
                ->firstOrFail();
            $old->increment('stock', $rentalCek->quantity);

            $item = Item::where('id', $validated['item_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($item->stock < $validated['quantity']) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'quantity' => 'Stok tidak cukup'
                ]);
            }

            $subtotal = $item->price_per_day * $validated['quantity'] * $validated['duration_days'];

            $rentalCek->update([
                'item_id' => $validated['item_id'],
                'renter_name' => $validated['renter_name'],
                'renter_phone' => $validated['renter_phone'],
                'quantity' => $validated['quantity'],
                'duration_days' => $validated['duration_days'],
                'total_price' => $subtotal,
                'rental_date' => $validated['rental_date'],
            ]);

            $item->decrement('stock', $validated['quantity']);
        });

        if ($alreadyReturned) {
            return back()->with('error', 'Rental sudah dikembalikan');
        }

        return redirect()->route('rentals.index')->with('success', 'Berhasil buat transaksi rental');
    }

    public function rentalReturn(Rental $rental)
    {
        if ($rental->status == 'dikembalikan') {
            return redirect()->back()->with('error', 'Rental telah berstatus dikembalikan');
        }

        $alreadyReturned = false;

        DB::transaction(function () use ($rental, &$alreadyReturned) {
            $rentalCek = Rental::whereKey($rental->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($rentalCek->status == 'dikembalikan') {
                $alreadyReturned = true;
                return;
            }

            $item = Item::where('id', $rentalCek->item_id)
                ->lockForUpdate()
                ->firstOrFail();
            $item->increment('stock', $rentalCek->quantity);

            $rentalCek->update([
                'status' => 'dikembalikan'
            ]);
        });

        if ($alreadyReturned) {
            return back()->with('error', 'Rental sudah dikembalikan');
        }

        return redirect()->back()->with('success', 'Rental berhasil dikembalikan');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Rental $rental)
    {
        if ($rental->status == 'dikembalikan') {
            return redirect()->back()->with('error', 'Rental telah berstatus dikembalikan');
        }

        DB::transaction(function () use ($rental) {
            $rentalCek = Rental::whereKey($rental->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($rentalCek->status == 'dikembalikan') {
                $alreadyReturned = true;
                return;
            }

            $item = Item::where('id', $rentalCek->item_id)
                ->lockForUpdate()
                ->firstOrFail();
            $item->increment('stock', $rentalCek->quantity);

            $rentalCek->delete();
        });

        return redirect()->back()->with('success', 'Berhasil hapus transaksi rental');
    }
}
