<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tienda\Categoria;
use App\Models\Tienda\Producto;

class TiendaCompleteSeeder extends Seeder
{
    public function run(): void
    {
        // Crear categorías
        $categorias = [
            [
                'nombre' => 'Palas',
                'slug' => 'palas',
                'descripcion' => 'Palas de pádel de las mejores marcas',
                'icono' => 'bi-disc',
                'orden' => 1
            ],
            [
                'nombre' => 'Ropa',
                'slug' => 'ropa',
                'descripcion' => 'Indumentaria técnica para pádel',
                'icono' => 'bi-bag',
                'orden' => 2
            ],
            [
                'nombre' => 'Calzado',
                'slug' => 'calzado',
                'descripcion' => 'Zapatillas específicas para pádel',
                'icono' => 'bi-shop',
                'orden' => 3
            ],
            [
                'nombre' => 'Accesorios',
                'slug' => 'accesorios',
                'descripcion' => 'Complementos y accesorios',
                'icono' => 'bi-handbag',
                'orden' => 4
            ],
            [
                'nombre' => 'Pelotas',
                'slug' => 'pelotas',
                'descripcion' => 'Pelotas oficiales de competición',
                'icono' => 'bi-circle',
                'orden' => 5
            ],
        ];

        foreach ($categorias as $cat) {
            Categoria::create($cat);
        }

        // Obtener IDs de categorías
        $palasId = Categoria::where('slug', 'palas')->first()->id;
        $ropaId = Categoria::where('slug', 'ropa')->first()->id;
        $calzadoId = Categoria::where('slug', 'calzado')->first()->id;
        $accesoriosId = Categoria::where('slug', 'accesorios')->first()->id;
        $pelotasId = Categoria::where('slug', 'pelotas')->first()->id;

        // Productos - PALAS
        $productos = [
            // PALAS PROFESIONALES
            [
                'categoria_id' => $palasId,
                'nombre' => 'Bullpadel Vertex 03 Control',
                'descripcion' => 'Pala de forma diamante con gran potencia. Núcleo MultiEva y marco Carbono 18K. Ideal para jugadores profesionales que buscan máxima potencia en sus remates.',
                'precio' => 189.95,
                'stock' => 15,
                'destacado' => true,
                'novedad' => true,
                'orden' => 1,
                'imagen' => 'https://cdn.padelmania.es/cdn-cgi/image/format=auto,width=800/images/bullpadel-vertex-03-control-24-negro-verde.jpg'
            ],
            [
                'categoria_id' => $palasId,
                'nombre' => 'Adidas Metalbone 3.2',
                'descripcion' => 'Pala oficial de Ale Galán. Forma diamante con tecnología Octagonal Structure. Fibra de carbono Aluminized 2 to 1. Máximo control y potencia.',
                'precio' => 224.95,
                'stock' => 12,
                'destacado' => true,
                'novedad' => true,
                'orden' => 2,
                'imagen' => 'https://cdn.padelmania.es/cdn-cgi/image/format=auto,width=800/images/adidas-metalbone-3-2-negro-blanco.jpg'
            ],
            [
                'categoria_id' => $palasId,
                'nombre' => 'Nox AT10 Luxury Genius',
                'descripcion' => 'Pala de Miguel Lamperti. Núcleo HR3 Core y sistema Smartstrap. Balance alto para jugadores agresivos.',
                'precio' => 249.00,
                'stock' => 8,
                'destacado' => true,
                'orden' => 3,
                'imagen' => 'https://cdn.padelmania.es/cdn-cgi/image/format=auto,width=800/images/nox-at10-luxury-genius-2024-negro-azul.jpg'
            ],
            [
                'categoria_id' => $palasId,
                'nombre' => 'Head Delta Pro',
                'descripcion' => 'Forma híbrida con excelente balance entre control y potencia. Tecnología Auxetic y Smart Bridge.',
                'precio' => 179.95,
                'stock' => 18,
                'destacado' => false,
                'orden' => 4,
                'imagen' => 'https://cdn.padelmania.es/cdn-cgi/image/format=auto,width=800/images/head-delta-pro-2024-negro-azul.jpg'
            ],
            [
                'categoria_id' => $palasId,
                'nombre' => 'Babolat Technical Viper',
                'descripcion' => 'Pala de control con forma lágrima. Carbono 3K y núcleo Black EVA. Perfecta para jugadores técnicos.',
                'precio' => 164.95,
                'stock' => 20,
                'destacado' => false,
                'orden' => 5,
                'imagen' => 'https://cdn.padelmania.es/cdn-cgi/image/format=auto,width=800/images/babolat-technical-viper-2024-negro-amarillo.jpg'
            ],
            [
                'categoria_id' => $palasId,
                'nombre' => 'Wilson Carbon Force Pro',
                'descripcion' => 'Pala redonda de alto control. Ideal para iniciación y jugadores de nivel medio.',
                'precio' => 129.95,
                'stock' => 25,
                'destacado' => false,
                'orden' => 6,
                'imagen' => 'https://cdn.padelmania.es/cdn-cgi/image/format=auto,width=800/images/wilson-carbon-force-pro-negro-rojo.jpg'
            ],
            [
                'categoria_id' => $palasId,
                'nombre' => 'StarVie Metheora Warrior',
                'descripcion' => 'Usada por Virginia Riera. Forma redonda con gran punto dulce. Carbon Fiber y núcleo Soft EVA.',
                'precio' => 199.95,
                'stock' => 10,
                'destacado' => true,
                'orden' => 7,
                'imagen' => 'https://cdn.padelmania.es/cdn-cgi/image/format=auto,width=800/images/starvie-metheora-warrior-2024-azul-rosa.jpg'
            ],
            [
                'categoria_id' => $palasId,
                'nombre' => 'Siux Electra ST3 Pro',
                'descripcion' => 'Pala híbrida de alto rendimiento. Tecnología Titanium y núcleo EVA Black.',
                'precio' => 154.95,
                'stock' => 14,
                'destacado' => false,
                'orden' => 8,
                'imagen' => 'https://cdn.padelmania.es/cdn-cgi/image/format=auto,width=800/images/siux-electra-st3-pro-negro-azul.jpg'
            ],

            // ROPA
            [
                'categoria_id' => $ropaId,
                'nombre' => 'Camiseta Bullpadel Mahou',
                'descripcion' => 'Camiseta técnica de competición. Tejido Drynamic con tecnología de secado rápido. Diseño oficial del circuito profesional.',
                'precio' => 39.95,
                'stock' => 50,
                'destacado' => true,
                'novedad' => true,
                'orden' => 1,
                'imagen' => 'https://cdn.padelmania.es/cdn-cgi/image/format=auto,width=800/images/bullpadel-camiseta-mahou-marino-naranja.jpg'
            ],
            [
                'categoria_id' => $ropaId,
                'nombre' => 'Pantalón Adidas Match',
                'descripcion' => 'Pantalón corto de alto rendimiento. Tecnología Climacool para máxima transpirabilidad.',
                'precio' => 44.95,
                'stock' => 45,
                'destacado' => true,
                'orden' => 2,
                'imagen' => 'https://cdn.padelmania.es/cdn-cgi/image/format=auto,width=800/images/adidas-pantalon-match-negro-blanco.jpg'
            ],
            [
                'categoria_id' => $ropaId,
                'nombre' => 'Polo Nox Pro',
                'descripcion' => 'Polo técnico con protección UV50+. Tejido antibacteriano y antiolores.',
                'precio' => 49.95,
                'stock' => 35,
                'destacado' => false,
                'orden' => 3,
                'imagen' => 'https://cdn.padelmania.es/cdn-cgi/image/format=auto,width=800/images/nox-polo-pro-azul-blanco.jpg'
            ],
            [
                'categoria_id' => $ropaId,
                'nombre' => 'Sudadera Head Training',
                'descripcion' => 'Sudadera técnica para calentamiento. Tejido stretch y bolsillos con cremallera.',
                'precio' => 59.95,
'stock' => 30,
                'destacado' => false,
                'orden' => 4,
                'imagen' => 'https://cdn.padelmania.es/cdn-cgi/image/format=auto,width=800/images/head-sudadera-training-negro-rojo.jpg'
            ],
            [
                'categoria_id' => $ropaId,
                'nombre' => 'Falda Babolat Performance',
                'descripcion' => 'Falda técnica con mallas interiores. Tejido elástico y ligero.',
                'precio' => 42.95,
                'stock' => 28,
                'destacado' => false,
                'orden' => 5,
                'imagen' => 'https://cdn.padelmania.es/cdn-cgi/image/format=auto,width=800/images/babolat-falda-performance-negro-rosa.jpg'
            ],
            [
                'categoria_id' => $ropaId,
                'nombre' => 'Chaqueta Wilson Windbreaker',
                'descripcion' => 'Chaqueta cortavientos ultraligera. Plegable y con capucha integrada.',
                'precio' => 69.95,
                'stock' => 22,
                'destacado' => false,
                'orden' => 6,
                'imagen' => 'https://cdn.padelmania.es/cdn-cgi/image/format=auto,width=800/images/wilson-chaqueta-windbreaker-negro-verde.jpg'
            ],

            // CALZADO
            [
                'categoria_id' => $calzadoId,
                'nombre' => 'Asics Gel-Padel Pro 5',
                'descripcion' => 'Zapatillas profesionales con tecnología Gel. Suela de espiga para máximo agarre en pista.',
                'precio' => 119.95,
                'stock' => 30,
                'destacado' => true,
                'novedad' => true,
                'orden' => 1,
                'imagen' => 'https://cdn.padelmania.es/cdn-cgi/image/format=auto,width=800/images/asics-gel-padel-pro-5-azul-amarillo.jpg'
            ],
            [
                'categoria_id' => $calzadoId,
                'nombre' => 'Adidas CourtJam Control',
                'descripcion' => 'Zapatillas con tecnología Bounce y Adiwear. Estabilidad y durabilidad extrema.',
                'precio' => 99.95,
                'stock' => 35,
                'destacado' => true,
                'orden' => 2,
                'imagen' => 'https://cdn.padelmania.es/cdn-cgi/image/format=auto,width=800/images/adidas-courtjam-control-negro-azul.jpg'
            ],
            [
                'categoria_id' => $calzadoId,
                'nombre' => 'K-Swiss Hypercourt Express',
                'descripcion' => 'Ligereza y confort. Sistema CMEVA para amortiguación superior.',
                'precio' => 89.95,
                'stock' => 40,
                'destacado' => false,
                'orden' => 3,
                'imagen' => 'https://cdn.padelmania.es/cdn-cgi/image/format=auto,width=800/images/kswiss-hypercourt-express-blanco-azul.jpg'
            ],
            [
                'categoria_id' => $calzadoId,
                'nombre' => 'Babolat Jet Mach 3',
                'descripcion' => 'Las zapatillas más ligeras del mercado. Tecnología Michelin para máxima tracción.',
                'precio' => 134.95,
                'stock' => 25,
                'destacado' => true,
                'orden' => 4,
                'imagen' => 'https://cdn.padelmania.es/cdn-cgi/image/format=auto,width=800/images/babolat-jet-mach-3-negro-amarillo.jpg'
            ],
            [
                'categoria_id' => $calzadoId,
                'nombre' => 'Joma Master 1000',
                'descripcion' => 'Relación calidad-precio excepcional. Suela de clay adaptada a césped artificial.',
                'precio' => 74.95,
                'stock' => 45,
                'destacado' => false,
                'orden' => 5,
                'imagen' => 'https://cdn.padelmania.es/cdn-cgi/image/format=auto,width=800/images/joma-master-1000-negro-blanco.jpg'
            ],

            // ACCESORIOS
            [
                'categoria_id' => $accesoriosId,
                'nombre' => 'Paletero Bullpadel Fun',
                'descripcion' => 'Paletero con capacidad para 3 palas. Bolsillo térmico y compartimento para calzado.',
                'precio' => 54.95,
                'stock' => 20,
                'destacado' => true,
                'orden' => 1,
                'imagen' => 'https://cdn.padelmania.es/cdn-cgi/image/format=auto,width=800/images/bullpadel-paletero-fun-negro-azul.jpg'
            ],
            [
                'categoria_id' => $accesoriosId,
                'nombre' => 'Mochila Adidas Control',
                'descripcion' => 'Mochila ergonómica con espacio para 2 palas. Múltiples compartimentos.',
                'precio' => 49.95,
                'stock' => 25,
                'destacado' => false,
                'orden' => 2,
                'imagen' => 'https://cdn.padelmania.es/cdn-cgi/image/format=auto,width=800/images/adidas-mochila-control-negro-blanco.jpg'
            ],
            [
                'categoria_id' => $accesoriosId,
                'nombre' => 'Overgrips Wilson Pro',
                'descripcion' => 'Pack de 12 overgrips premium. Máxima absorción y adherencia.',
                'precio' => 14.95,
                'stock' => 100,
                'destacado' => true,
                'orden' => 3,
                'imagen' => 'https://cdn.padelmania.es/cdn-cgi/image/format=auto,width=800/images/wilson-overgrips-pro-blanco.jpg'
            ],
            [
                'categoria_id' => $accesoriosId,
                'nombre' => 'Muñequeras Head Doble',
                'descripcion' => 'Par de muñequeras absorbentes. Tejido de alta calidad.',
                'precio' => 12.99,
                'stock' => 60,
                'destacado' => false,
                'orden' => 4,
                'imagen' => 'https://cdn.padelmania.es/cdn-cgi/image/format=auto,width=800/images/head-munequeras-doble-blanco.jpg'
            ],
            [
                'categoria_id' => $accesoriosId,
                'nombre' => 'Protector Bullpadel Custom',
                'descripcion' => 'Protector personalizable para pala. Máxima protección del marco.',
                'precio' => 6.95,
                'stock' => 80,
                'destacado' => false,
                'orden' => 5,
                'imagen' => 'https://cdn.padelmania.es/cdn-cgi/image/format=auto,width=800/images/bullpadel-protector-custom-negro.jpg'
            ],
            [
                'categoria_id' => $accesoriosId,
                'nombre' => 'Botella Térmica Nox',
                'descripcion' => 'Botella de acero inoxidable 750ml. Mantiene temperatura 12 horas.',
                'precio' => 24.95,
                'stock' => 40,
                'destacado' => false,
                'orden' => 6,
                'imagen' => 'https://cdn.padelmania.es/cdn-cgi/image/format=auto,width=800/images/nox-botella-termica-negro-azul.jpg'
            ],
            [
                'categoria_id' => $accesoriosId,
                'nombre' => 'Toalla Microfibra Babolat',
                'descripcion' => 'Toalla ultracompacta de secado rápido. 80x40cm.',
                'precio' => 16.95,
                'stock' => 50,
                'destacado' => false,
                'orden' => 7,
                'imagen' => 'https://cdn.padelmania.es/cdn-cgi/image/format=auto,width=800/images/babolat-toalla-microfibra-azul.jpg'
            ],
            [
                'categoria_id' => $accesoriosId,
                'nombre' => 'Gafas de Sol Oakley Sport',
                'descripcion' => 'Gafas polarizadas con protección UV400. Diseño deportivo.',
                'precio' => 89.95,
                'stock' => 15,
                'destacado' => true,
                'orden' => 8,
                'imagen' => 'https://cdn.padelmania.es/cdn-cgi/image/format=auto,width=800/images/oakley-gafas-sport-negro.jpg'
            ],

            // PELOTAS
            [
                'categoria_id' => $pelotasId,
                'nombre' => 'Head Padel Pro',
                'descripcion' => 'Tubo de 3 pelotas oficiales WPT. Durabilidad superior y bote perfecto.',
                'precio' => 5.95,
                'stock' => 150,
                'destacado' => true,
                'novedad' => false,
                'orden' => 1,
                'imagen' => 'https://cdn.padelmania.es/cdn-cgi/image/format=auto,width=800/images/head-pelotas-padel-pro.jpg'
            ],
            [
                'categoria_id' => $pelotasId,
                'nombre' => 'Bullpadel Premium Pro',
                'descripcion' => 'Pelotas oficiales circuito World Padel Tour. Pack 3 unidades.',
                'precio' => 6.95,
                'stock' => 120,
                'destacado' => true,
                'orden' => 2,
                'imagen' => 'https://cdn.padelmania.es/cdn-cgi/image/format=auto,width=800/images/bullpadel-pelotas-premium-pro.jpg'
            ],
            [
                'categoria_id' => $pelotasId,
                'nombre' => 'Wilson Tour Premier',
                'descripcion' => 'Bote controlado y gran duración. Perfectas para entrenamiento.',
                'precio' => 4.95,
                'stock' => 200,
                'destacado' => false,
                'orden' => 3,
                'imagen' => 'https://cdn.padelmania.es/cdn-cgi/image/format=auto,width=800/images/wilson-pelotas-tour-premier.jpg'
            ],
            [
                'categoria_id' => $pelotasId,
                'nombre' => 'Dunlop Pro Padel',
                'descripcion' => 'Pelotas de iniciación y entrenamiento. Excelente relación calidad-precio.',
                'precio' => 3.95,
                'stock' => 250,
                'destacado' => false,
                'orden' => 4,
                'imagen' => 'https://cdn.padelmania.es/cdn-cgi/image/format=auto,width=800/images/dunlop-pelotas-pro-padel.jpg'
            ],
            [
                'categoria_id' => $pelotasId,
                'nombre' => 'Babolat Padel Tour',
                'descripcion' => 'Pack de 4 tubos (12 pelotas). Ahorro para clubes y jugadores frecuentes.',
                'precio' => 19.95,
                'stock' => 80,
                'destacado' => true,
                'orden' => 5,
                'imagen' => 'https://cdn.padelmania.es/cdn-cgi/image/format=auto,width=800/images/babolat-pelotas-padel-tour-pack.jpg'
            ],
        ];

        foreach ($productos as $producto) {
            Producto::create($producto);
        }
    }
}
