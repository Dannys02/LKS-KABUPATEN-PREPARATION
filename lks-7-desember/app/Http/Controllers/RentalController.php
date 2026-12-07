<?php

namespace App\Http\Controllers;

use App\Models\Rental;
use App\Models\Equipment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Str;

class RentalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $rentals = Rental::when($request->search, function ($query, $search) {
            $query->where('name', 'like', "%{$search}%");
        })->latest()->paginate(10)->withQueryString();

        $equipments = Equipment::latest()->paginate(10);

        return view('equipment', compact('rentals', 'equipments'));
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
            'equipment_id' => 'required|integer|exists:equipments,id',
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|digits_between:10,13',
            'quantity' => 'required|integer|min:1',
            'rental_date' => 'required|date|after_or_equal:today',
            'return_date' => 'required|date|after_or_equal:rental_date',
        ]);

        DB::transaction(function () use ($validated) {
            $equipment = Equipment::where('id', $validated['equipment_id'])
                ->lockForUpdate()->firstOrFail();

            if ($equipment->stock < $validated['quantity']) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'quantity' => 'Stok peralatan ' . $equipment->name . ' tidak mencukupi',
                ]);
            }

            $duration = max(1, (Carbon::parse($validated['rental_date'])->diffInDays(Carbon::parse($validated['return_date']))));
            $subtotal = $equipment->price_per_day * $validated['quantity'] * $duration;
            $randomCode = 'TRX-' . now()->format('Y-m-d') . strtoupper(Str::random(5));

            Rental::create([
                'equipment_id' => $validated['equipment_id'],
                'rental_code' => $randomCode,
                'customer_name' => $validated['customer_name'],
                'customer_phone' => $validated['customer_phone'],
                'quantity' => $validated['quantity'],
                'rental_date' => $validated['rental_date'],
                'return_date' => $validated['return_date'],
                'total_price' => $subtotal,
                'status' => 'disewa',
            ]);

            $equipment->decrement('stock', $validated['quantity']);
        });

        return redirect()->back()->with('success', 'Berhasil tambah transaksi');
    }

    /**
     * Display the specified resource.
     */
    public function show(Rental $rentalShow)
    {
        return  view('rental', compact('rentalShow'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Rental $rentalEdit)
    {
        $rentals = Rental::latest()->paginate(10);
        $equipments = Equipment::latest()->paginate(10);
        return  view('rental', compact('rentalEdit', 'rentals', 'equipments'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Rental $rental)
    {
        if ($rental->status == 'dikembalikan') {
            return back()->with('error', 'status transaksi sudah dikembalikan');
        }

        $validated = $request->validate([
            'equipment_id' => 'required|integer|exists:equipments,id',
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|digits_between:10,13',
            'quantity' => 'required|integer|min:1',
            'rental_date' => 'required|date|after_or_equal:today',
            'return_date' => 'required|date|after_or_equal:rental_date',
        ]);

        DB::transaction(function () use ($validated,  $rental) {
            $equipment = Equipment::where('id', $rental->equipment_id)
                ->lockForUpdate()->firstOrFail();
            $equipment->increment('stock', $rental->quantity);

            if ($equipment->stock < $validated['quantity']) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'quantity' => 'Stok peralatan ' . $equipment->name . ' tidak mencukupi',
                ]);
            }

            $equipment->decrement('stock', $validated['quantity']);
            $duration = max(1, (Carbon::parse($validated['rental_date'])->diffInDays(Carbon::parse($validated['return_date']))));
            $subtotal = $equipment->price_per_day * $validated['quantity'] * $duration;
            $randomCode = 'TRX-' . now()->format('Y-m-d') . strtoupper(Str::random(5));

            Rental::create([
                'equipment_id' => $validated['equipment_id'],
                'rental_code' => $randomCode,
                'customer_name' => $validated['customer_name'],
                'customer_phone' => $validated['customer_phone'],
                'quantity' => $validated['quantity'],
                'rental_date' => $validated['rental_date'],
                'return_date' => $validated['return_date'],
                'total_price' => $subtotal,
                'status' => 'disewa',
            ]);
        });
        return redirect()->back()->with('success', 'Berhasil memperbarui transaksi');
    }

    public function rentalReturn(Rental $rental)
    {
        if ($rental->status == 'dikembalikan') {
            return back()->with('error', 'status transaksi sudah dikembalikan');
        }

        DB::transaction(function () use ($rental) {
            $equipment = Equipment::where('id', $rental->equipment_id)
                ->lockForUpdate()->firstOrFail();
            $equipment->increment('stock', $rental->quantity);

            $rental->update([
                'status' => 'dikembalikan',
            ]);
        });

        return redirect()->back()->with('success', 'Berhasil mengembalikan peralatan');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Rental $rental)
    {
        if ($rental->status == 'dikembalikan') {
            return back()->with('error', 'status transaksi sudah dikembalikan');
        }

        DB::transaction(function () use ($rental) {
            $equipment = Equipment::where('id', $rental->equipment_id)
                ->lockForUpdate()->firstOrFail();
            $equipment->increment('stock', $rental->quantity);
        });

        $rental->delete();

        return redirect()->back()->with('success', 'Berhasil hapus transaksi');
    }
}
