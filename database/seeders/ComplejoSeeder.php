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
                'nombre' => 'Badia Del Vallés',
                'descripcion' => 'Centro de pádel de primer nivel con pistas de última generación',
                'direccion' => 'Av. de la Generalitat, 08214 Badia del Vallès, Barcelona',
                'activo' => true,
            ],
            [
                'nombre' => 'Sabadell',
                'descripcion' => 'Instalaciones modernas con servicios complementarios',
                'direccion' => 'Carrer de la Indústria, 08205 Sabadell, Barcelona',
                'activo' => true,
            ],
            [
                'nombre' => 'Cerdanyola Del Vallés',
                'descripcion' => 'Exclusivo club de pádel con atención personalizada',
                'direccion' => 'Av. de la Generalitat, 08290 Cerdanyola del Vallès, Barcelona',
                'activo' => true,
            ],
        ];

        foreach ($complejos as $complejo) {
            Complejo::create($complejo);
        }

        // Crear pistas para cada complejo
        $pistas = [
            // Pistas de Badia Del Vallés
            [
                'complejo_id' => 1,
                'nombre' => 'Pista 1 - Exterior',
                'tipo' => 'outdoor',
                'es_dobles' => true,
                'precio_hora' => 40.00,
                'disponible' => true,
            ],
            [
                'complejo_id' => 1,
                'nombre' => 'Pista 2 - Interior',
                'tipo' => 'indoor',
                'es_dobles' => true,
                'precio_hora' => 45.00,
                'disponible' => true,
            ],
            [
                'complejo_id' => 1,
                'nombre' => 'Pista 3 - Exterior',
                'tipo' => 'outdoor',
                'es_dobles' => true,
                'precio_hora' => 43.00,
                'disponible' => true,
            ],
            [
                'complejo_id' => 1,
                'nombre' => 'Pista 4 - Interior',
                'tipo' => 'indoor',
                'es_dobles' => true,
                'precio_hora' => 46.00,
                'disponible' => true,
            ],
            [
                'complejo_id' => 1,
                'nombre' => 'Pista 5 - Exterior',
                'tipo' => 'outdoor',
                'es_dobles' => true,
                'precio_hora' => 40.00,
                'disponible' => true,
            ],
            [
                'complejo_id' => 1,
                'nombre' => 'Pista 6 - Interior',
                'tipo' => 'indoor',
                'es_dobles' => true,
                'precio_hora' => 48.00,
                'disponible' => true,
            ],
            // Pistas de Sabadell
            [
                'complejo_id' => 2,
                'nombre' => 'Pista 1 - Exterior',
                'tipo' => 'outdoor',
                'es_dobles' => true,
                'precio_hora' => 38.00,
                'disponible' => true,
            ],
            [
                'complejo_id' => 2,
                'nombre' => 'Pista 2 - Interior',
                'tipo' => 'indoor',
                'es_dobles' => true,
                'precio_hora' => 42.00,
                'disponible' => true,
            ],
            [
                'complejo_id' => 2,
                'nombre' => 'Pista 3 - Exterior',
                'tipo' => 'outdoor',
                'es_dobles' => true,
                'precio_hora' => 38.00,
                'disponible' => true,
            ],
            [
                'complejo_id' => 2,
                'nombre' => 'Pista 4 - Interior',
                'tipo' => 'indoor',
                'es_dobles' => true,
                'precio_hora' => 44.00,
                'disponible' => true,
            ],
            // Pistas de Cerdanyola Del Vallés
            [
                'complejo_id' => 3,
                'nombre' => 'Pista 1 - Interior',
                'tipo' => 'indoor',
                'es_dobles' => true,
                'precio_hora' => 50.00,
                'disponible' => true,
            ],
            [
                'complejo_id' => 3,
                'nombre' => 'Pista 2 - Exterior',
                'tipo' => 'outdoor',
                'es_dobles' => true,
                'precio_hora' => 45.00,
                'disponible' => true,
            ],
            [
                'complejo_id' => 3,
                'nombre' => 'Pista 3 - Interior',
                'tipo' => 'indoor',
                'es_dobles' => true,
                'precio_hora' => 52.00,
                'disponible' => true,
            ],
            [
                'complejo_id' => 3,
                'nombre' => 'Pista 4 - Exterior',
                'tipo' => 'outdoor',
                'es_dobles' => true,
                'precio_hora' => 47.00,
                'disponible' => true,
            ],
        ];

        foreach ($pistas as $pista) {
            Pista::create($pista);
        }
    }
}
