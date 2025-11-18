<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UsersTableSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Admin Orby',
            'email' => 'admin@orby.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Clientes de prueba
        User::factory()->count(5)->create([
            'role' => 'cliente'
        ]);
    }
}