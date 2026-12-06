<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('rentals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('equipment_id')->constrained('equipments')->restrictOnDelete();
            $table->string('rental_code');
            $table->string('customer_name');
            $table->string('customer_phone');
            $table->integer('quantity');
            $table->date('rental_date');
            $table->date('return_date');
            $table->decimal('total_price', 12, 2);
            $table->string('status');
            $table->timestamps();

            $table->unique('rental_code');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rentals');
    }
};
