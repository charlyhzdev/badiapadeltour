<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tienda Profesional - Badia Padel Tour</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root {
            --primary-color: #000bff;
            --primary-hover: #0008cc;
        }
        .hero-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 80px 0 60px;
            position: relative;
            overflow: hidden;
        }
        .category-card {
            transition: all 0.3s ease;
            cursor: pointer;
            border: 2px solid transparent;
        }
        .category-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 24px rgba(0,0,0,0.15);
            border-color: var(--primary-color);
        }
        .product-card {
            transition: all 0.3s ease;
            height: 100%;
        }
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0,0,0,0.2);
        }
        .product-badge {
            position: absolute;
            top: 10px;
            left: 10px;
            z-index: 10;
        }
        .pro-player-card {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            color: white;
            border-radius: 15px;
            overflow: hidden;
            position: relative;
            min-height: 300px;
        }
        .pro-player-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);
            padding: 30px 20px;
        }
        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }
        .btn-primary:hover {
            background-color: var(--primary-hover);
            border-color: var(--primary-hover);
        }
        .text-primary {
            color: var(--primary-color) !important;
        }
        .badge-new {
            background: linear-gradient(135deg, #ff6b6b, #ee5a6f);
        }
        .badge-featured {
            background: linear-gradient(135deg, #f093fb, #f5576c);
        }
        .section-title {
            position: relative;
            display: inline-block;
            padding-bottom: 15px;
        }
        .section-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 60px;
            height: 4px;
            background: var(--primary-color);
            border-radius: 2px;
        }
    </style>
</head>
<body>
    @include('layouts.nav_public')

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Hero Section -->
    <section class="hero-section text-center">
        <div class="container position-relative">
            <h1 class="display-3 fw-bold mb-3">Tienda Oficial Badia Padel Tour</h1>
            <p class="lead mb-4">Equipamiento profesional para jugadores exigentes</p>
            <div class="d-flex justify-content-center gap-3 flex-wrap">
                <a href="#categorias" class="btn btn-light btn-lg px-4">
                    <i class="bi bi-grid-3x3-gap me-2"></i>Ver Categorías
                </a>
                <a href="{{ route('tienda.productos') }}" class="btn btn-outline-light btn-lg px-4">
                    <i class="bi bi-bag me-2"></i>Ver Todo el Catálogo
                </a>
            </div>
        </div>
    </section>

    <!-- Categorías -->
    <section id="categorias" class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title fw-bold">Explora por Categorías</h2>
                <p class="text-muted mt-3">Encuentra exactamente lo que necesitas</p>
            </div>
            <div class="row g-4">
                @foreach($categorias as $categoria)
                    <div class="col-md-6 col-lg-4">
                        <a href="{{ route('tienda.productos', ['categoria' => $categoria->id]) }}" class="text-decoration-none">
                            <div class="card category-card h-100 border-0 shadow-sm">
                                <div class="card-body text-center p-4">
                                    <i class="bi {{ $categoria->icono }} display-1 text-primary mb-3"></i>
                                    <h4 class="card-title mb-2">{{ $categoria->nombre }}</h4>
                                    <p class="card-text text-muted small">{{ $categoria->descripcion }}</p>
                                    <span class="badge bg-light text-dark">{{ $categoria->productos_count }} productos</span>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Productos Destacados -->
    @if($destacados->count() > 0)
    <section class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title fw-bold">Productos Destacados</h2>
                <p class="text-muted mt-3">Los favoritos de los profesionales</p>
            </div>
            <div class="row g-4">
                @foreach($destacados as $producto)
                    <div class="col-md-6 col-lg-3">
                        <div class="card product-card border-0 shadow-sm position-relative">
                            @if($producto->novedad)
                                <span class="product-badge badge badge-new">NUEVO</span>
                            @elseif($producto->destacado)
                                <span class="product-badge badge badge-featured">DESTACADO</span>
                            @endif
                            
                            <div class="position-relative overflow-hidden" style="height: 220px;">
                                <img src="{{ $producto->imagen }}" 
                                     class="card-img-top" 
                                     alt="{{ $producto->nombre }}" 
                                     style="object-fit: cover; height: 100%; cursor: pointer;"
                                     onclick="window.location='{{ route('tienda.producto', $producto->id) }}'"
                                     onerror="this.src='https://images.unsplash.com/photo-1626224583764-f87db24ac4ea?w=400&h=400&fit=crop'">
                            </div>
                            
                            <div class="card-body d-flex flex-column">
                                <small class="text-muted text-uppercase mb-1">{{ $producto->categoria->nombre ?? 'Sin categoría' }}</small>
                                <h6 class="card-title mb-2">{{ Str::limit($producto->nombre, 40) }}</h6>
                                <p class="card-text text-muted small flex-grow-1">{{ Str::limit($producto->descripcion, 60) }}</p>
                                <div class="mt-auto">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <strong class="text-primary fs-5">{{ number_format($producto->precio, 2) }} €</strong>
                                        <small class="text-muted">Stock: {{ $producto->stock }}</small>
                                    </div>
                                    @if($producto->stock > 0)
                                        <a href="{{ route('tienda.producto', $producto->id) }}" class="btn btn-primary w-100 btn-sm">
                                            <i class="bi bi-eye me-1"></i> Ver Detalles
                                        </a>
                                    @else
                                        <button class="btn btn-secondary w-100 btn-sm" disabled>Sin Stock</button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="text-center mt-4">
                <a href="{{ route('tienda.productos') }}" class="btn btn-primary btn-lg px-5">
                    <i class="bi bi-arrow-right me-2"></i>Ver Todos los Destacados
                </a>
            </div>
        </div>
    </section>
    @endif

    <!-- Confían en Nosotros -->
    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title fw-bold">Confían en Nosotros</h2>
                <p class="text-muted mt-3">Equipamiento usado por profesionales del World Padel Tour</p>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="pro-player-card">
                        <img src="https://www.worldpadeltour.com/sites/default/files/styles/jugador_ficha/public/jugadores/24/ale-galan-ficha-wpt-2024.jpg?itok=oW5f8xpP" 
                             alt="Ale Galán" 
                             style="width: 100%; height: 100%; object-fit: cover;"
                             onerror="this.src='https://images.unsplash.com/photo-1560272564-c83b66b1ad12?w=400&h=500&fit=crop'">
                        <div class="pro-player-overlay">
                            <h5 class="mb-1">Ale Galán</h5>
                            <small>World Padel Tour</small>
                            <p class="small mt-2 mb-0">"Uso Adidas Metalbone para mi juego agresivo"</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3">
                    <div class="pro-player-card">
                        <img src="https://www.worldpadeltour.com/sites/default/files/styles/jugador_ficha/public/jugadores/24/gemma-triay-ficha-wpt-2024.jpg?itok=C4lqGF0C" 
                             alt="Gemma Triay" 
                             style="width: 100%; height: 100%; object-fit: cover;"
                             onerror="this.src='https://images.unsplash.com/photo-1607013251379-e6eecfffe234?w=400&h=500&fit=crop'">
                        <div class="pro-player-overlay">
                            <h5 class="mb-1">Gemma Triay</h5>
                            <small>World Padel Tour</small>
                            <p class="small mt-2 mb-0">"Mi Bullpadel Vertex me da la potencia que necesito"</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3">
                    <div class="pro-player-card">
                        <img src="https://www.worldpadeltour.com/sites/default/files/styles/jugador_ficha/public/jugadores/24/miguel-lamperti-ficha-wpt-2024.jpg?itok=3cXqGF0P" 
                             alt="Miguel Lamperti" 
                             style="width: 100%; height: 100%; object-fit: cover;"
                             onerror="this.src='https://images.unsplash.com/photo-1599058917212-d750089bc07e?w=400&h=500&fit=crop'">
                        <div class="pro-player-overlay">
                            <h5 class="mb-1">Miguel Lamperti</h5>
                            <small>World Padel Tour</small>
                            <p class="small mt-2 mb-0">"Nox AT10, precisión y control absolutos"</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3">
                    <div class="pro-player-card">
                        <img src="https://www.worldpadeltour.com/sites/default/files/styles/jugador_ficha/public/jugadores/24/virginia-riera-ficha-wpt-2024.jpg?itok=mW4lqGH1P" 
                             alt="Virginia Riera" 
                             style="width: 100%; height: 100%; object-fit: cover;"
                             onerror="this.src='https://images.unsplash.com/photo-1552374196-1ab2a1c593e8?w=400&h=500&fit=crop'">
                        <div class="pro-player-overlay">
                            <h5 class="mb-1">Virginia Riera</h5>
                            <small>World Padel Tour</small>
                            <p class="small mt-2 mb-0">"StarVie Metheora, mi mejor aliada en la pista"</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Novedades -->
    @if($novedades->count() > 0)
    <section class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title fw-bold">Últimas Novedades</h2>
                <p class="text-muted mt-3">Lo más nuevo en equipamiento de pádel</p>
            </div>
            <div class="row g-4">
                @foreach($novedades as $producto)
                    <div class="col-md-6 col-lg-3">
                        <div class="card product-card border-0 shadow-sm position-relative">
                            <span class="product-badge badge badge-new">NUEVO</span>
                            
                            <div class="position-relative overflow-hidden" style="height: 220px;">
                                <img src="{{ $producto->imagen }}" 
                                     class="card-img-top" 
                                     alt="{{ $producto->nombre }}" 
                                     style="object-fit: cover; height: 100%; cursor: pointer;"
                                     onclick="window.location='{{ route('tienda.producto', $producto->id) }}'"
                                     onerror="this.src='https://images.unsplash.com/photo-1622163642998-1ea32b0bbc67?w=400&h=400&fit=crop'">
                            </div>
                            
                            <div class="card-body">
                                <small class="text-muted text-uppercase mb-1">{{ $producto->categoria->nombre ?? '' }}</small>
                                <h6 class="card-title mb-2">{{ Str::limit($producto->nombre, 40) }}</h6>
                                <strong class="text-primary fs-5">{{ number_format($producto->precio, 2) }} €</strong>
                                <div class="mt-3">
                                    @if($producto->stock > 0)
                                        <a href="{{ route('tienda.producto', $producto->id) }}" class="btn btn-primary w-100 btn-sm">
                                            <i class="bi bi-eye me-1"></i> Ver Detalles
                                        </a>
                                    @else
                                        <button class="btn btn-secondary w-100 btn-sm" disabled>Sin Stock</button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- CTA Final -->
    <section class="py-5 text-center" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
        <div class="container">
            <h2 class="display-5 fw-bold mb-3">¿Listo para mejorar tu juego?</h2>
            <p class="lead mb-4">Descubre todo nuestro catálogo y encuentra el equipamiento perfecto</p>
            <a href="{{ route('tienda.productos') }}" class="btn btn-light btn-lg px-5">
                <i class="bi bi-bag me-2"></i>Ver Catálogo Completo
            </a>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
