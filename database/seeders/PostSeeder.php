<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Post::create([
            'title' => 'Bienvenido a Orby',
            'slug' => 'bienvenido-a-orby',
            'excerpt' => 'Te contamos cómo funciona la plataforma y cómo podés conectar con prestadores de confianza.',
            'content' => 'Contenido completo del artículo de bienvenida...',
            'category' => 'General',
            'user_id' => 1, // admin o algún usuario existente
        ]);

        \App\Models\Post::create([
            'title' => 'Nuevos servicios disponibles',
            'slug' => 'nuevos-servicios-disponibles',
            'excerpt' => 'Ahora podés encontrar proveedores de electricidad, plomería y más.',
            'content' => 'Contenido completo de la noticia...',
            'category' => 'Servicios',
            'user_id' => 1,
        ]);
    }

}
