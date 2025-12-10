<?php

namespace Database\Seeders;

use App\Models\Complejo;
use App\Models\Pista;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ComplejoSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crear complejos de ejemplo
        $complejos = [
            [
                'nombre' => 'Badia Padel Center',
                'descripcion' => 'Centro de pádel de primer nivel con pistas de última generación',
                'direccion' => 'Calle Principal 123, Madrid',
                'activo' => true,
            ],
            [
                'nombre' => 'Padel Elite',
                'descripcion' => 'Instalaciones modernas con servicios complementarios',
                'direccion' => 'Avenida del Deporte 45, Barcelona',
                'activo' => true,
            ],
            [
                'nombre' => 'Club Pádel Premium',
                'descripcion' => 'Exclusivo club de pádel con atención personalizada',
                'direccion' => 'Plaza Mayor 10, Valencia',
                'activo' => true,
            ],
        ];

        foreach ($complejos as $complejo) {
            Complejo::create($complejo);
        }

        // Crear pistas para cada complejo
        $pistas = [
            // Pistas de Badia Padel Center
            [
                'complejo_id' => 1,
                'nombre' => 'Pista 1 - Interior',
                'tipo' => 'indoor',
                'es_dobles' => true,
                'precio_hora' => 40,
                'disponible' => true,
            ],
            [
                'complejo_id' => 1,
                'nombre' => 'Pista 2 - Exterior',
                'tipo' => 'outdoor',
                'es_dobles' => true,
                'precio_hora' => 35,
                'disponible' => true,
            ],
            [
                'complejo_id' => 1,
                'nombre' => 'Pista 3 - Interior Premium',
                'tipo' => 'indoor',
                'es_dobles' => true,
                'precio_hora' => 50,
                'disponible' => true,
            ],
            // Pistas de Padel Elite
            [
                'complejo_id' => 2,
                'nombre' => 'Pista A - Exterior',
                'tipo' => 'outdoor',
                'es_dobles' => true,
                'precio_hora' => 38,
                'disponible' => true,
            ],
            [
                'complejo_id' => 2,
                'nombre' => 'Pista B - Interior',
                'tipo' => 'indoor',
                'es_dobles' => true,
                'precio_hora' => 45,
                'disponible' => true,
            ],
            // Pistas de Club Pádel Premium
            [
                'complejo_id' => 3,
                'nombre' => 'Pista Premium 1',
                'tipo' => 'indoor',
                'es_dobles' => true,
                'precio_hora' => 60,
                'disponible' => true,
            ],
            [
                'complejo_id' => 3,
                'nombre' => 'Pista Premium 2',
                'tipo' => 'indoor',
                'es_dobles' => true,
                'precio_hora' => 60,
                'disponible' => false,
            ],
        ];

        foreach ($pistas as $pista) {
            Pista::create($pista);
        }
    }
}
