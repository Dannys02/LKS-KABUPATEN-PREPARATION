<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Rental;
use App\Models\Product;
use App\Models\RentalDetail;
use Illuminate\Support\Facades\DB;

class RentalController extends Controller
{
    public function index(Request $request)
    {
        $rentals = Rental::when($request->search, function ($query, $request) {
            $query->where('customer_name', 'like', "%{$request}%");
        })->paginate(10)->withQueryString();

        return view('rental.index', compact('rentals'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'rental_date' => 'required|date',
            'return_date' => 'required|date|after_or_equal:rental_date',
        ]);

        Rental::create([
            'customer_name' => $validated['customer_name'],
            'rental_date' => $validated['rental_date'],
            'return_date' => $validated['return_date'],
            'actual_return_date' => null,
            'total_price' => 0,
            'status' => 'pending',
        ]);

        return redirect()->back()->with('success', 'Berhasil menambahkan rental');
    }

    public function show(Rental $rental)
    {
        $products = Product::latest()->get();;
        return view('rental.show', compact('rental', 'products'));
    }

    public function edit(Rental $rental)
    {
        $rentals = Rental::latest()->get();;
        $products = Product::latest()->get();;
        return view('rental.index', compact('rentals', 'rental', 'products'));
    }

    public function update(Request $request, Rental $rental)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'rental_date' => 'required|date',
            'return_date' => 'required|date|after_or_equal:rental_date',
        ]);

        $rental->update($validated);

        return redirect()->route('rentals.index')->with('success', 'Berhasil mengubah rental');
    }

    public function returnRental(Rental $rental)
    {
        if ($rental->status == 'dikembalikan') {
            return redirect()->back()->with('error', 'Rental sudah dikembalikan');
        }

        DB::transaction(function () use ($rental) {
            // Ambil semua detail produk dalam rental
            $rental->load('rentalDetails');

            foreach ($rental->rentalDetails as $details) {
                // Kembalikan stok sesuai jumlah yang disewa
                Product::where('id', $details->product_id)
                    ->increment('stock', $details->quantity);
            }

            $rental->update([
                'actual_return_date' => now()->toDateString(),
                'status' => 'dikembalikan',
            ]);
        });

        return redirect()->back()->with('success', 'Berhasil mengembalikan rental');
    }

    public function report(Request $request)
    {
        
        $query = Rental::query();
        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->start_date) {
            $query->where('rental_date', '>=', $request->start_date);
        }

        if ($request->end_date) {
            $query->where('rental_date', '<=', $request->end_date);
        }
        
        $totalPendapatan = (clone $query)->where('status', 'dikembalikan')
        ->sum('total_price');

        $rentals = $query->latest()->get();

        return view('rental.report', compact('rentals', 'totalPendapatan'));
    }

    public function receipt(Rental $rental) {
        $rental->load('rentalDetails.product');

        return view('rental.receipt', compact('rental'));
    }

    public function destroy(Rental $rental)
    {
        $rental->delete();

        return redirect()->back()->with('success', 'Berhasil menghapus rental');
    }
}
