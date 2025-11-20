<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tienda\Producto;

class ProductoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $productos = [
            [
                'nombre' => 'Pala Bullpadel Vertex 03',
                'descripcion' => 'Pala de alto rendimiento con forma de diamante, ideal para jugadores avanzados que buscan potencia máxima.',
                'precio' => 189.95,
                'stock' => 15,
            ],
            [
                'nombre' => 'Pala Adidas Metalbone',
                'descripcion' => 'Pala profesional con tecnología de fibra de carbono, perfecta para un juego agresivo.',
                'precio' => 199.99,
                'stock' => 12,
            ],
            [
                'nombre' => 'Pelotas Head Padel Pro',
                'descripcion' => 'Caja de 3 pelotas oficiales de competición. Durabilidad y consistencia excepcionales.',
                'precio' => 4.99,
                'stock' => 50,
            ],
            [
                'nombre' => 'Paletero Babolat Team',
                'descripcion' => 'Paletero con capacidad para 2 palas, múltiples compartimentos y diseño ergonómico.',
                'precio' => 49.95,
                'stock' => 20,
            ],
            [
                'nombre' => 'Zapatillas Wilson Rush Pro',
                'descripcion' => 'Zapatillas específicas para pádel con suela de espiga y soporte lateral reforzado.',
                'precio' => 89.99,
                'stock' => 25,
            ],
            [
                'nombre' => 'Grip Wilson Pro',
                'descripcion' => 'Pack de 3 grips overgrip con excelente absorción del sudor y gran adherencia.',
                'precio' => 9.99,
                'stock' => 100,
            ],
            [
                'nombre' => 'Pala Nox AT10 Luxury',
                'descripcion' => 'Pala de gama alta con núcleo HR3 y sistema de absorción de vibraciones.',
                'precio' => 249.00,
                'stock' => 8,
            ],
            [
                'nombre' => 'Muñequeras Head',
                'descripcion' => 'Par de muñequeras deportivas transpirables, perfectas para absorber el sudor.',
                'precio' => 12.99,
                'stock' => 40,
            ],
        ];

        foreach ($productos as $producto) {
            Producto::create($producto);
        }
    }
}
