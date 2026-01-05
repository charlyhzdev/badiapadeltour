<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tienda BPT - Badia Padel Tour</title>
    <link rel="icon" href="/favicon.png">
    
    <!-- Fonts Gopher -->
    <style>
        @font-face {
            font-family: 'Gopher';
            src: url('/fonts/Gopher/Gopher-Regular.ttf') format('truetype');
            font-weight: normal;
            font-style: normal;
        }
        @font-face {
            font-family: 'Gopher';
            src: url('/fonts/Gopher/Gopher-Bold.ttf') format('truetype');
            font-weight: bold;
            font-style: normal;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Gopher', sans-serif;
            background-color: #f5f5f5;
            color: #111111;
        }
        
        .tienda-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 24px 60px;
        }
        
        .tienda-header {
            padding: 60px 0 40px;
        }
        
        .tienda-title {
            font-size: 4rem;
            font-weight: 800;
            color: #111111;
            margin-bottom: 12px;
            letter-spacing: -0.03em;
        }
        
        .tienda-subtitle {
            font-size: 1.1rem;
            color: #666666;
            font-weight: 500;
        }
        
        .categories-section {
            background-color: #ffffff;
            border-radius: 16px;
            padding: 32px;
            margin-bottom: 40px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }
        
        .categories-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
            gap: 24px;
        }
        
        .category-item {
            text-align: center;
            text-decoration: none;
            transition: all 0.3s;
            padding: 16px;
            border-radius: 12px;
            background-color: #fafafa;
        }
        
        .category-item:hover {
            background-color: #111111;
            transform: translateY(-4px);
        }
        
        .category-item:hover .category-icon {
            filter: brightness(0) saturate(100%) invert(88%) sepia(89%) saturate(1352%) hue-rotate(13deg) brightness(104%) contrast(104%);
        }
        
        .category-item:hover .category-name {
            color: #C9FF00;
        }
        
        .category-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 12px;
            font-size: 3rem;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s;
        }
        
        .category-name {
            font-size: 1rem;
            font-weight: 700;
            color: #111111;
            transition: all 0.3s;
        }
        
        .filters-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 32px;
            flex-wrap: wrap;
            gap: 16px;
        }
        
        .filters-button {
            background-color: #111111;
            color: #C9FF00;
            padding: 14px 28px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 0.95rem;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s;
        }
        
        .filters-button:hover {
            background-color: #C9FF00;
            color: #111111;
        }
        
        .results-count {
            font-size: 1.1rem;
            color: #666666;
            font-weight: 600;
        }
        
        .products-section {
            margin-top: 40px;
        }
        
        .section-title {
            font-size: 2rem;
            font-weight: 700;
            color: #111111;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .section-badge {
            background-color: #C9FF00;
            color: #111111;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 700;
            text-transform: uppercase;
        }
        
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 24px;
            margin-bottom: 60px;
        }
        
        .product-card {
            background-color: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            transition: all 0.3s;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            position: relative;
        }
        
        .product-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.1);
        }
        
        .product-badge {
            position: absolute;
            top: 16px;
            left: 16px;
            background-color: #C9FF00;
            color: #111111;
            padding: 8px 16px;
            border-radius: 6px;
            font-weight: 700;
            font-size: 0.8rem;
            text-transform: uppercase;
            z-index: 10;
        }
        
        .product-badge.new {
            background-color: #ff4444;
            color: #ffffff;
        }
        
        .product-image {
            width: 100%;
            height: 350px;
            object-fit: cover;
            background-color: #f5f5f5;
        }
        
        .product-info {
            padding: 24px;
        }
        
        .product-category {
            color: #999999;
            font-size: 0.85rem;
            font-weight: 700;
            text-transform: uppercase;
            margin-bottom: 8px;
            letter-spacing: 0.05em;
        }
        
        .product-name {
            font-size: 1.2rem;
            font-weight: 700;
            color: #111111;
            margin-bottom: 12px;
            line-height: 1.3;
            min-height: 3rem;
        }
        
        .product-description {
            color: #666666;
            font-size: 0.95rem;
            margin-bottom: 16px;
            line-height: 1.5;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        .product-price {
            font-size: 1.8rem;
            font-weight: 800;
            color: #111111;
            margin-bottom: 16px;
        }
        
        .product-actions {
            display: flex;
            gap: 12px;
        }
        
        .btn-view {
            flex: 1;
            background-color: transparent;
            color: #111111;
            border: 2px solid #111111;
            padding: 12px 20px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 0.9rem;
            text-transform: uppercase;
            text-decoration: none;
            text-align: center;
            transition: all 0.2s;
            cursor: pointer;
        }
        
        .btn-view:hover {
            background-color: #111111;
            color: #C9FF00;
        }
        
        .btn-add {
            flex: 1;
            background-color: #C9FF00;
            color: #111111;
            border: 2px solid #C9FF00;
            padding: 12px 20px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 0.9rem;
            text-transform: uppercase;
            text-decoration: none;
            text-align: center;
            transition: all 0.2s;
            cursor: pointer;
        }
        
        .btn-add:hover {
            background-color: #111111;
            color: #C9FF00;
            border-color: #111111;
        }
        
        .btn-catalog {
            display: inline-block;
            background-color: #111111;
            color: #C9FF00;
            padding: 16px 40px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 1.1rem;
            text-transform: uppercase;
            text-decoration: none;
            transition: all 0.2s;
            margin-top: 20px;
        }
        
        .btn-catalog:hover {
            background-color: #C9FF00;
            color: #111111;
            transform: translateY(-2px);
        }
        
        .cta-section {
            background: linear-gradient(135deg, #111111 0%, #2a2a2a 100%);
            color: #ffffff;
            padding: 80px 40px;
            border-radius: 16px;
            text-align: center;
            margin-top: 60px;
        }
        
        .cta-title {
            font-size: 2.5rem;
            font-weight: 800;
            color: #C9FF00;
            margin-bottom: 16px;
        }
        
        .cta-text {
            font-size: 1.2rem;
            color: #ffffff;
            margin-bottom: 32px;
        }
        
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            background-color: #ffffff;
            border-radius: 12px;
        }
        
        .empty-icon {
            font-size: 4rem;
            color: #cccccc;
            margin-bottom: 20px;
        }
        
        .empty-text {
            color: #666666;
            font-size: 1.1rem;
        }
        
        @media (max-width: 768px) {
            .tienda-title {
                font-size: 2.5rem;
            }
            
            .categories-grid {
                grid-template-columns: repeat(auto-fit, minmax(100px, 1fr));
                gap: 16px;
            }
            
            .category-icon {
                width: 60px;
                height: 60px;
                font-size: 2rem;
            }
            
            .products-grid {
                grid-template-columns: 1fr;
                gap: 16px;
            }
            
            .cta-title {
                font-size: 1.8rem;
            }
        }
    </style>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <x-header />

    <div class="tienda-container">
        <!-- Header -->
        <div class="tienda-header">
            <h1 class="tienda-title">Tienda</h1>
            <p class="tienda-subtitle">Descubre nuestra colección completa de palas, ropa y accesorios de pádel</p>
        </div>

        <!-- Categories -->
        <div class="categories-section">
            <div class="categories-grid">
                <a href="{{ route('tienda.productos') }}" class="category-item">
                    <div class="category-icon">🎾</div>
                    <div class="category-name">Todas</div>
                </a>
                
                @foreach($categorias as $categoria)
                    <a href="{{ route('tienda.productos', ['categoria' => $categoria->id]) }}" class="category-item">
                        <div class="category-icon">
                            @if($categoria->nombre == 'Palas')
                                🏸
                            @elseif($categoria->nombre == 'Ropa')
                                👕
                            @elseif($categoria->nombre == 'Accesorios')
                                🎒
                            @else
                                🎾
                            @endif
                        </div>
                        <div class="category-name">{{ $categoria->nombre }}</div>
                    </a>
                @endforeach
            </div>
        </div>

        <!-- Filters Bar -->
        <div class="filters-bar">
            <button class="filters-button" onclick="window.location.href='{{ route('tienda.productos') }}'">
                ⚙️ Ver filtros y ordenar
            </button>
            <span class="results-count">
                @php
                    $totalProductos = $destacados->count() + $novedades->count();
                @endphp
                {{ $totalProductos }} Productos
            </span>
        </div>

        <!-- Productos Destacados -->
        @if($destacados->count() > 0)
            <div class="products-section">
                <h2 class="section-title">
                    Productos Destacados
                    <span class="section-badge">Popular</span>
                </h2>
                
                <div class="products-grid">
                    @foreach($destacados as $producto)
                        <div class="product-card">
                            <span class="product-badge">Destacado</span>
                            
                            <img src="https://images.unsplash.com/photo-1626224583764-f87db24ac4ea?w=600&h=600&fit=crop" 
                                 class="product-image" 
                                 alt="{{ $producto->nombre }}">
                            
                            <div class="product-info">
                                <div class="product-category">{{ $producto->categoria->nombre ?? 'Producto' }}</div>
                                <h3 class="product-name">{{ $producto->nombre }}</h3>
                                <p class="product-description">{{ Str::limit($producto->descripcion, 100) }}</p>
                                <div class="product-price">{{ number_format($producto->precio, 2) }} €</div>
                                
                                <div class="product-actions">
                                    <a href="{{ route('tienda.producto', $producto->id) }}" class="btn-view">Ver Detalles</a>
                                    @if($producto->stock > 0)
                                        <a href="{{ route('tienda.carrito.add', $producto->id) }}" class="btn-add">Añadir</a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Novedades -->
        @if($novedades->count() > 0)
            <div class="products-section">
                <h2 class="section-title">
                    Novedades
                    <span class="section-badge" style="background-color: #ff4444; color: #ffffff;">Nuevo</span>
                </h2>
                
                <div class="products-grid">
                    @foreach($novedades as $producto)
                        <div class="product-card">
                            <span class="product-badge new">Nuevo</span>
                            
                            <img src="https://images.unsplash.com/photo-1626224583764-f87db24ac4ea?w=600&h=600&fit=crop" 
                                 class="product-image" 
                                 alt="{{ $producto->nombre }}">
                            
                            <div class="product-info">
                                <div class="product-category">{{ $producto->categoria->nombre ?? 'Producto' }}</div>
                                <h3 class="product-name">{{ $producto->nombre }}</h3>
                                <p class="product-description">{{ Str::limit($producto->descripcion, 100) }}</p>
                                <div class="product-price">{{ number_format($producto->precio, 2) }} €</div>
                                
                                <div class="product-actions">
                                    <a href="{{ route('tienda.producto', $producto->id) }}" class="btn-view">Ver Detalles</a>
                                    @if($producto->stock > 0)
                                        <a href="{{ route('tienda.carrito.add', $producto->id) }}" class="btn-add">Añadir</a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- CTA Section -->
        <div class="cta-section">
            <h2 class="cta-title">¿Listo para mejorar tu juego?</h2>
            <p class="cta-text">Explora nuestro catálogo completo y encuentra el equipamiento perfecto para ti</p>
            <a href="{{ route('tienda.productos') }}" class="btn-catalog">Ver Catálogo Completo</a>
        </div>
    </div>

    <x-footer />
</body>
</html>
