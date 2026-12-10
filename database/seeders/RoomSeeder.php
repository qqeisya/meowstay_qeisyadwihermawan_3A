<?php

namespace Database\Seeders;

use App\Models\Room;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        Room::create([
            'name'          => 'Kamar Regular',
            'category'      => 'Regular',
            'description'   => 'Kandang bersih, makan dua kali sehari.',
            'price_per_day' => 50000,
            'stock'         => 8,
        ]);

        Room::create([
            'name'          => 'Kamar Deluxe',
            'category'      => 'Deluxe',
            'description'   => 'Ruang lebih luas dengan tempat bermain.',
            'price_per_day' => 90000,
            'stock'         => 4,
        ]);

        Room::create([
            'name'          => 'Kamar VIP',
            'category'      => 'VIP',
            'description'   => 'Kamar privat dengan AC dan kamera pantau.',
            'price_per_day' => 150000,
            'stock'         => 2,
        ]);
    }
}
