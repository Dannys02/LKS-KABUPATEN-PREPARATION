<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Rental;
use App\Models\Product;
use App\Models\RentalDetail;

class RentalDetailController extends Controller
{
    public function store(Request $request, Rental $rental)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($validated, $rental) {
            $product = Product::where('id', $validated['product_id'])
                ->lockForUpdate()
                ->firstOrFail();

            // validasi stok
            if ($validated['quantity'] < 1 || $product->stock < $validated['quantity']) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'quantity' => 'Jumlah atau stok produk tidak valid: ' . $product->name,
                ]);
            }

            // durasi berdasarkan tanggal mulai dan tanggal dikembalikan
            $duration = max(1, $rental->rental_date->diffInDays($rental->return_date));

            // hitung tsubtotal berdasarkan harga produk dikali kuantitas dan dikali durasi tadi
            $subtotal = $product->price * $validated['quantity'] * $duration;

            RentalDetail::create([
                'rental_id' => $rental->id,
                'product_id' => $product->id,
                'quantity' => $validated['quantity'],
                'price' => $product->price,
                'subtotal' => $subtotal,
            ]);

            $product->decrement('stock', $validated['quantity']);

            $rental->increment('total_price', $subtotal);

            $rental->update([
                'status' => 'disewa',
            ]);
        });

        return redirect()->back()->with('success', 'Produk berhasil ditambahkan');
    }
}
