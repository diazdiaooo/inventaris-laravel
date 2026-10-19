<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User; // Pastikan ini dipanggil
use Illuminate\Support\Facades\Hash; // Pastikan ini dipanggil

class AdminSeeder extends Seeder
{
    public function run()
    {

        User::create([
            'name'     => 'Administrator Utama',
            'email'    => 'admin@inventaris.com', // Ini email khusus admin
            'password' => Hash::make('rahasia123'), // Ini password khusus admin
            'role'     => 'admin', // Role-nya diset sebagai admin
        ]);
    }
}