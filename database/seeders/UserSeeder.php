<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Akun admin (admin tidak bisa mendaftar dari website)
        User::create([
            'name'     => 'Admin MeowStay',
            'email'    => 'admin@meowstay.test',
            'password' => 'password',     // otomatis di-hash oleh cast 'hashed' pada Model User
            'role'     => 'admin',
        ]);

        // Akun pengunjung contoh
        User::create([
            'name'     => 'Rani Putri',
            'email'    => 'rani@email.com',
            'password' => 'password',
            'role'     => 'user',
            'phone'    => '0812-0000-0000',
            'address'  => 'Purwakarta',
        ]);
    }
}
