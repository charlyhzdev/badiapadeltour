<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tienda\Producto;
use App\Models\Tienda\Categoria;

class ProductoSeeder extends Seeder
{
    public function run(): void
    {
        // Buscar la categoría 'Ropa' creada por CategoriaSeeder
        $categoria = Categoria::where('slug', 'ropa')->first();

        Producto::updateOrCreate(
            ['nombre' => 'Polo Técnico'],
            [
                'categoria_id' => $categoria?->id,
                'descripcion' => 'Polo técnico transpirable para pádel, tejido ligero de secado rápido.',
                'precio' => 29.99,
                'stock' => 50,
                'imagen' => 'assets/Productos/PoloTecnico.jpg',
                'imagenes' => [
                    'assets/Productos/PoloTecnico.jpg',
                    'assets/Productos/PoloTecnico2.jpg',
                    'assets/Productos/PoloTecnico3.jpg',
                ],
                'destacado' => true,
                'novedad' => true,
                'orden' => 1,
            ]
        );
    }
}
