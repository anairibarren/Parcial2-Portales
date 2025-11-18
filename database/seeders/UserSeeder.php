<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Administradores (vos y Jazmin)
        $admins = [
            ['name' => 'Ana', 'email' => 'ana@admin.com'],
            ['name' => 'Jazmin', 'email' => 'jaz@admin.com'],
        ];

        foreach ($admins as $admin) {
            User::firstOrCreate(
                ['email' => $admin['email']],
                [
                    'name' => $admin['name'],
                    'password' => Hash::make('password'),
                    'role' => 'admin',
                ]
            );
        }

        // Clientes (el resto)
        $clientes = ['olivia', 'maria', 'camila', 'sofia', 'martina'];

        foreach ($clientes as $cliente) {
            User::firstOrCreate(
                ['email' => strtolower($cliente).'@cliente.com'],
                [
                    'name' => ucfirst($cliente),
                    'password' => Hash::make('password'),
                    'role' => 'cliente',
                ]
            );
        }
    }
}
