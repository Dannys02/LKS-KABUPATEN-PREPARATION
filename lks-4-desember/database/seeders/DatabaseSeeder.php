<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Item;
use App\Models\Rental;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        // Ambil item pertama yang ada, atau buat baru jika tabel items masih kosong
        $item = Item::first() ?? Item::create([
            'name' => 'Kamera DSLR Canon EOS',
            'price_per_day' => 150000,
            'stock' => 5,
        ]);

        $quantity = 1;
        $durationDays = 3;
        $rentalDate = now()->subDays(5)->toDateString(); // Pinjam 5 hari lalu, durasi 3 hari -> telat 2 hari

        Rental::create([
            'item_id' => $item->id,
            'rental_code' => 'TRX-' . now()->subDays(5)->format('Y-m-d') . '-' . strtoupper(Str::random(5)),
            'renter_name' => 'Budi Santoso',
            'renter_phone' => '081234567890',
            'quantity' => $quantity,
            'duration_days' => $durationDays,
            'total_price' => $item->price_per_day * $quantity * $durationDays,
            'rental_date' => $rentalDate,
            'status' => 'disewa',
        ]);
    }
}
