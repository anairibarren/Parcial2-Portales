<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;
use App\Models\User;

class ServicesTableSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::where('role', 'admin')->first();

        Service::create([
            'name' => 'Servicio de limpieza',
            'description' => 'Servicio profesional de limpieza del hogar.',
            'price' => 1500,
            'image' => null,
            'user_id' => $user->id,
        ]);

        Service::create([
            'name' => 'Reparación eléctrica',
            'description' => 'Arreglo de instalaciones eléctricas en domicilio.',
            'price' => 2500,
            'image' => null,
            'user_id' => $user->id,
        ]);
    }
}