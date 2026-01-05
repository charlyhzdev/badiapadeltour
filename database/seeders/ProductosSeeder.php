<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tienda\Producto;
use App\Models\Tienda\Categoria;

class ProductosSeeder extends Seeder
{
    public function run(): void
    {
        // Asegurar que existen las categorías
        $palas = Categoria::firstOrCreate(['nombre' => 'Palas'], [
            'slug' => 'palas',
            'descripcion' => 'Palas profesionales de pádel',
            'icono' => '🏸',
            'orden' => 1
        ]);

        $ropa = Categoria::firstOrCreate(['nombre' => 'Ropa'], [
            'slug' => 'ropa',
            'descripcion' => 'Ropa deportiva para pádel',
            'icono' => '👕',
            'orden' => 2
        ]);

        $accesorios = Categoria::firstOrCreate(['nombre' => 'Accesorios'], [
            'slug' => 'accesorios',
            'descripcion' => 'Accesorios para jugadores de pádel',
            'icono' => '🎒',
            'orden' => 3
        ]);

        // Productos de Palas
        $productPalas = [
            [
                'nombre' => 'Pala Bullpadel Vertex 03 CTR',
                'descripcion' => 'Pala de alto rendimiento con forma de diamante y balance alto. Ideal para jugadores avanzados que buscan máxima potencia.',
                'precio' => 289.95,
                'stock' => 15,
                'imagen' => 'https://images.unsplash.com/photo-1626224583764-f87db24ac4ea?w=600&h=600&fit=crop',
                'destacado' => true,
                'novedad' => false,
            ],
            [
                'nombre' => 'Pala Adidas Metalbone 3.3',
                'descripcion' => 'Diseñada por Ale Galán. Pala con marco de carbono aluminizado que proporciona un toque único y gran potencia.',
                'precio' => 349.95,
                'stock' => 8,
                'imagen' => 'https://images.unsplash.com/photo-1554068865-24cecd4e34b8?w=600&h=600&fit=crop',
                'destacado' => true,
                'novedad' => true,
            ],
            [
                'nombre' => 'Pala Head Delta Elite',
                'descripcion' => 'Pala de control con forma lágrima. Perfect para jugadores intermedios que buscan equilibrio entre potencia y control.',
                'precio' => 179.95,
                'stock' => 22,
                'imagen' => 'https://images.unsplash.com/photo-1622547748225-3fc4abd2cca0?w=600&h=600&fit=crop',
                'destacado' => false,
                'novedad' => false,
            ],
            [
                'nombre' => 'Pala Nox ML10 Pro Cup',
                'descripcion' => 'La pala de Miguel Lamperti. Forma diamante con tecnología Multilayered Black para máxima potencia.',
                'precio' => 329.95,
                'stock' => 12,
                'imagen' => 'https://images.unsplash.com/photo-1617883861744-5a2d8d6f9e2e?w=600&h=600&fit=crop',
                'destacado' => true,
                'novedad' => false,
            ],
            [
                'nombre' => 'Pala Babolat Viper Carbon',
                'descripcion' => 'Pala híbrida con tecnología Black EVA para excelente absorción de vibraciones y control.',
                'precio' => 199.95,
                'stock' => 18,
                'imagen' => 'https://images.unsplash.com/photo-1612872087720-bb876e2e67d1?w=600&h=600&fit=crop',
                'destacado' => false,
                'novedad' => true,
            ],
            [
                'nombre' => 'Pala Dunlop Blitz Elite',
                'descripcion' => 'Pala de iniciación con forma redonda. Máximo control y punto dulce amplio para jugadores principiantes.',
                'precio' => 89.95,
                'stock' => 30,
                'imagen' => 'https://images.unsplash.com/photo-1554068865-24cecd4e34b8?w=600&h=600&fit=crop&sat=-50',
                'destacado' => false,
                'novedad' => false,
            ],
        ];

        // Productos de Ropa
        $productsRopa = [
            [
                'nombre' => 'Camiseta BPT Pro Series',
                'descripcion' => 'Camiseta técnica oficial BPT en color negro con logo electric lime. Tejido transpirable Dry-Fit de alto rendimiento. Perfecta para entrenamientos intensos y partidos oficiales.',
                'precio' => 39.95,
                'stock' => 50,
                'imagen' => '/assets/productos/CamisetaNegra.jfif',
                'imagenes' => [
                    '/assets/productos/CamisetaNegra.jfif',
                    '/assets/productos/CamisetaNegra2.jfif',
                    '/assets/productos/CamisetaNegra3.jfif'
                ],
                'destacado' => true,
                'novedad' => true,
            ],
            [
                'nombre' => 'Pantalón Corto Elite Performance',
                'descripcion' => 'Pantalón corto con tecnología anti-roces y bolsillos laterales. Material elástico de secado rápido.',
                'precio' => 44.95,
                'stock' => 45,
                'imagen' => 'https://images.unsplash.com/photo-1591195853828-11db59a44f6b?w=600&h=600&fit=crop',
                'destacado' => false,
                'novedad' => false,
            ],
            [
                'nombre' => 'Sudadera BPT Electric',
                'descripcion' => 'Sudadera con capucha en color negro con detalles en electric lime. Perfecta para el calentamiento.',
                'precio' => 69.95,
                'stock' => 25,
                'imagen' => 'https://images.unsplash.com/photo-1556821840-3a63f95609a7?w=600&h=600&fit=crop',
                'destacado' => true,
                'novedad' => true,
            ],
            [
                'nombre' => 'Falda Deportiva Pro',
                'descripcion' => 'Falda deportiva con mallas integradas y bolsillos para pelotas. Diseño ergonómico y transpirable.',
                'precio' => 49.95,
                'stock' => 20,
                'imagen' => 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?w=600&h=600&fit=crop',
                'destacado' => false,
                'novedad' => false,
            ],
            [
                'nombre' => 'Polo Técnico BPT Tour',
                'descripcion' => 'Polo oficial del circuito BPT. Tejido anti-UV con protección solar SPF 50+.',
                'precio' => 54.95,
                'stock' => 35,
                'imagen' => 'https://images.unsplash.com/photo-1586790170083-2f9ceadc732d?w=600&h=600&fit=crop',
                'destacado' => true,
                'novedad' => false,
            ],
            [
                'nombre' => 'Chaqueta Cortavientos',
                'descripcion' => 'Chaqueta ligera e impermeable. Ideal para entrenar en días de viento o lluvia ligera.',
                'precio' => 89.95,
                'stock' => 15,
                'imagen' => 'https://images.unsplash.com/photo-1551488831-00ddcb6c6bd3?w=600&h=600&fit=crop',
                'destacado' => false,
                'novedad' => false,
            ],
        ];

        // Productos de Accesorios
        $productsAccesorios = [
            [
                'nombre' => 'Mochila BPT Pro Backpack',
                'descripcion' => 'Mochila espaciosa con compartimento para palas, zapatillas y ropa. Material resistente al agua.',
                'precio' => 79.95,
                'stock' => 20,
                'imagen' => 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=600&h=600&fit=crop',
                'destacado' => true,
                'novedad' => true,
            ],
            [
                'nombre' => 'Paletero Premium 3 Palas',
                'descripcion' => 'Paletero térmico con capacidad para 3 palas y múltiples compartimentos. Protege tus palas del frío y el calor.',
                'precio' => 119.95,
                'stock' => 12,
                'imagen' => 'https://images.unsplash.com/photo-1622260614927-1c017c2be3ed?w=600&h=600&fit=crop',
                'destacado' => true,
                'novedad' => false,
            ],
            [
                'nombre' => 'Pelotas Wilson Championship',
                'descripcion' => 'Bote de 3 pelotas profesionales aprobadas por la FIP. Máxima durabilidad y bote perfecto.',
                'precio' => 4.95,
                'stock' => 100,
                'imagen' => 'https://images.unsplash.com/photo-1595435934249-5df7ed86e1c0?w=600&h=600&fit=crop',
                'destacado' => false,
                'novedad' => false,
            ],
            [
                'nombre' => 'Overgrip BPT Electric Pack 12',
                'descripcion' => 'Pack de 12 overgrips en color electric lime. Tacto suave y alta absorción del sudor.',
                'precio' => 14.95,
                'stock' => 60,
                'imagen' => 'https://images.unsplash.com/photo-1587280501635-68a0e82cd5ff?w=600&h=600&fit=crop',
                'destacado' => true,
                'novedad' => true,
            ],
            [
                'nombre' => 'Muñequeras Absorbentes Pro',
                'descripcion' => 'Par de muñequeras de algodón elástico. Máxima absorción y comodidad durante el juego.',
                'precio' => 9.95,
                'stock' => 45,
                'imagen' => 'https://images.unsplash.com/photo-1576871337622-98d48d1cf531?w=600&h=600&fit=crop',
                'destacado' => false,
                'novedad' => false,
            ],
            [
                'nombre' => 'Protector de Pala Premium',
                'descripcion' => 'Protector adhesivo para el marco de la pala. Prolonga la vida útil de tu pala.',
                'precio' => 12.95,
                'stock' => 55,
                'imagen' => 'https://images.unsplash.com/photo-1600185365483-26d7a4cc7519?w=600&h=600&fit=crop',
                'destacado' => false,
                'novedad' => false,
            ],
            [
                'nombre' => 'Zapatillas K-Swiss Aero Court',
                'descripcion' => 'Zapatillas específicas para pádel con suela de espiga. Excelente agarre y amortiguación.',
                'precio' => 139.95,
                'stock' => 25,
                'imagen' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=600&h=600&fit=crop',
                'destacado' => true,
                'novedad' => true,
            ],
            [
                'nombre' => 'Gorra BPT Electric',
                'descripcion' => 'Gorra oficial BPT con visera curva. Protección solar y diseño en negro con logo electric lime.',
                'precio' => 24.95,
                'stock' => 40,
                'imagen' => 'https://images.unsplash.com/photo-1588850561407-ed78c282e89b?w=600&h=600&fit=crop',
                'destacado' => false,
                'novedad' => false,
            ],
        ];

        // Insertar productos de Palas
        foreach ($productPalas as $productoData) {
            Producto::create(array_merge($productoData, ['categoria_id' => $palas->id]));
        }

        // Insertar productos de Ropa
        foreach ($productsRopa as $productoData) {
            Producto::create(array_merge($productoData, ['categoria_id' => $ropa->id]));
        }

        // Insertar productos de Accesorios
        foreach ($productsAccesorios as $productoData) {
            Producto::create(array_merge($productoData, ['categoria_id' => $accesorios->id]));
        }

        $this->command->info('✅ Se han creado ' . (count($productPalas) + count($productsRopa) + count($productsAccesorios)) . ' productos de ejemplo');
    }
}
