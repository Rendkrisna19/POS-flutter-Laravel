<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User; // <-- Import model User
use Illuminate\Support\Facades\Hash; // <-- Import Hash untuk enkripsi

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Membuat satu user admin
       // ...
User::create([
    'name' => 'Admin',
    'email' => 'admin@gmail.com',
    'password' => Hash::make('admin123'),
    'role' => 'admin', // <-- Tambahkan role admin
]);

User::create([
    'name' => 'Kasir 1',
    'email' => 'kasir@gmail.com',
    'password' => Hash::make('kasir123'),
    'role' => 'kasir', // <-- Tambahkan role kasir (atau biarkan default)
]);
// ...
    }
}