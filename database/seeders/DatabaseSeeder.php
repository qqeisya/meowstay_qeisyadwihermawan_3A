<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        //user harus ada sebelum kucing
        $this->call([
            UserSeeder::class,
            RoomSeeder::class,
            ServiceSeeder::class,
            CatSeeder::class,
        ]);
    }
}
