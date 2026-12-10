<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $daftarLayanan = [
            'Grooming'     => 40000,
            'Vaksin'       => 75000,
            'Antar-jemput' => 30000,
        ];

        foreach ($daftarLayanan as $nama => $harga) {
            Service::create(['name' => $nama, 'price' => $harga]);
        }
    }
}
