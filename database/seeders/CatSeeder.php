<?php

namespace Database\Seeders;

use App\Models\Cat;
use App\Models\User;
use Illuminate\Database\Seeder;

class CatSeeder extends Seeder
{
    public function run(): void
    {
        $rani = User::where('email', 'rani@email.com')->first();

        Cat::create([
            'user_id' => $rani->id,
            'name'    => 'Mochi',
            'breed'   => 'Persia',
            'age'     => 2,
            'notes'   => 'Alergi ikan',
        ]);

        Cat::create([
            'user_id' => $rani->id,
            'name'    => 'Luna',
            'breed'   => 'Domestik',
            'age'     => 1,
        ]);
    }
}
