<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;
use Illuminate\Support\Str;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {

        // Servicios base para el admin (id = 1)
        $services = [
            [
                'name' => 'Limpieza de hogar',
                'description' => 'Servicio completo de limpieza y orden para casas y departamentos.',
                'price' => 15000,
                'category' => 'Hogar',
            ],
            [
                'name' => 'Plomería básica',
                'description' => 'Reparación de pérdidas, caños, griferías y sanitarios.',
                'price' => 25000,
                'category' => 'Reparaciones',
            ],
            [
                'name' => 'Electricista',
                'description' => 'Instalación, reparación y mantenimiento de sistemas eléctricos.',
                'price' => 32000,
                'category' => 'Reparaciones',
            ],
        ];

        foreach ($services as $service) {
            Service::updateOrCreate(
                ['slug' => Str::slug($service['name'])], // evita duplicados
                [
                    'name' => $service['name'],
                    'description' => $service['description'],
                    'price' => $service['price'],
                    'image' => null,
                    'category' => $service['category'],
                    'user_id' => 1, // admin/prestador
                ]
            );
        }
    }
}