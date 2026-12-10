<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('category', 50);                  // Regular, Deluxe, atau VIP
            $table->text('description');
            $table->unsignedInteger('price_per_day');        // harga per hari (Rupiah)
            $table->unsignedInteger('stock')->default(0);    // jumlah kandang tersedia
            $table->string('image')->nullable();             // nama file foto kamar
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
