<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User; // Pastikan ini dipanggil
use Illuminate\Support\Facades\Hash; // Pastikan ini dipanggil

class AdminSeeder extends Seeder
{
public function run(): void
{
    $admin = User::firstOrNew(['email' => 'admin@inventaris.com']);
    $admin->name = 'Administrator Utama';
    $admin->password = 'rahasia123'; // otomatis di-hash oleh cast 'hashed' di model User
    $admin->role = 'admin';
    $admin->save();
}
}