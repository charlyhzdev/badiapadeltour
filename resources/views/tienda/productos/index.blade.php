@extends('layouts.base')

@section('title', 'Catálogo de Productos - Badia Padel Tour')

@section('content')
<div class="container py-5">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="mb-3">Catálogo de Productos</h1>
            <p class="text-muted">{{ $productos->total() }} productos disponibles</p>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('tienda.carrito') }}" class="btn btn-primary">
                <i class="bi bi-cart3"></i> Ver Carrito
                @php
                    $carrito = session()->get('carrito', []);
                    $totalItems = array_sum(array_column($carrito, 'cantidad'));
                @endphp
                @if($totalItems > 0)
                    <span class="badge bg-danger">{{ $totalItems }}</span>
                @endif
            </a>
        </div>
    </div>

    <!-- Filtros y Ordenamiento -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('tienda.productos') }}" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Categoría</label>
                    <select name="categoria" class="form-select" onchange="this.form.submit()">
                        <option value="">Todas las categorías</option>
                        @foreach($categorias as $cat)
                            <option value="{{ $cat->id }}" {{ request('categoria') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->nombre }} ({{ $cat->productos_count }})
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="col-md-3">
                    <label class="form-label">Ordenar por</label>
                    <select name="orden" class="form-select" onchange="this.form.submit()">
                        <option value="nombre_asc" {{ request('orden') == 'nombre_asc' ? 'selected' : '' }}>Nombre (A-Z)</option>
                        <option value="nombre_desc" {{ request('orden') == 'nombre_desc' ? 'selected' : '' }}>Nombre (Z-A)</option>
                        <option value="precio_asc" {{ request('orden') == 'precio_asc' ? 'selected' : '' }}>Precio: Menor a Mayor</option>
                        <option value="precio_desc" {{ request('orden') == 'precio_desc' ? 'selected' : '' }}>Precio: Mayor a Menor</option>
                        <option value="destacados" {{ request('orden') == 'destacados' ? 'selected' : '' }}>Destacados</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Filtros</label>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="destacados" id="destacados" 
                               {{ request('destacados') ? 'checked' : '' }} onchange="this.form.submit()">
                        <label class="form-check-label" for="destacados">
                            Solo Destacados
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="novedades" id="novedades" 
                               {{ request('novedades') ? 'checked' : '' }} onchange="this.form.submit()">
                        <label class="form-check-label" for="novedades">
                            Solo Novedades
                        </label>
                    </div>
                </div>

                <div class="col-md-3 d-flex align-items-end">
                    <a href="{{ route('tienda.productos') }}" class="btn btn-outline-secondary w-100">
                        <i class="bi bi-x-circle"></i> Limpiar Filtros
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Productos -->
    <div class="row g-4">
        @forelse ($productos as $producto)
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 shadow-sm product-card position-relative">
                    @if($producto->novedad)
                        <span class="position-absolute top-0 start-0 badge bg-danger m-2" style="z-index: 10;">NUEVO</span>
                    @elseif($producto->destacado)
                        <span class="position-absolute top-0 start-0 badge bg-warning text-dark m-2" style="z-index: 10;">DESTACADO</span>
                    @endif

                    <div class="position-relative overflow-hidden" style="height: 220px;">
                        @if($producto->imagen)
                            <img src="{{ $producto->imagen }}" 
                                 class="card-img-top" 
                                 alt="{{ $producto->nombre }}" 
                                 style="object-fit: cover; height: 100%; cursor: pointer;"
                                 onclick="window.location='{{ route('tienda.producto', $producto->id) }}'"
                                 onerror="this.src='https://images.unsplash.com/photo-1626224583764-f87db24ac4ea?w=400&h=400&fit=crop'">
                        @else
                            <div class="bg-secondary d-flex align-items-center justify-content-center" style="height: 100%;">
                                <i class="bi bi-image text-white" style="font-size: 3rem;"></i>
                            </div>
                        @endif
                    </div> 
                                 class="card-img-top" 
                                 alt="{{ $producto->nombre }}" 
                                 style="object-fit: cover; height: 100%;">
                        @else
                            <div class="bg-secondary d-flex align-items-center justify-content-center h-100">
                                <i class="bi bi-image text-white" style="font-size: 3rem;"></i>
                            </div>
                        @endif
                    </div>

                    <div class="card-body d-flex flex-column">
                        <small class="text-muted text-uppercase mb-1">{{ $producto->categoria->nombre ?? 'Sin categoría' }}</small>
                        <h6 class="card-title mb-2">{{ Str::limit($producto->nombre, 50) }}</h6>
                        <p class="card-text text-muted small flex-grow-1">{{ Str::limit($producto->descripcion, 80) }}</p>
                        
                        <div class="mt-auto">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <strong class="text-primary fs-5">{{ number_format($producto->precio, 2) }} €</strong>
                                <small class="text-muted">Stock: {{ $producto->stock }}</small>
                            </div>
                            
                            <div class="d-flex gap-2">
                                <a href="{{ route('tienda.producto', $producto->id) }}" class="btn btn-outline-primary btn-sm flex-grow-1">
                                    <i class="bi bi-eye"></i> Ver
                                </a>
                                @if($producto->stock > 0)
                                    <a href="{{ route('tienda.carrito.add', $producto->id) }}" class="btn btn-primary btn-sm flex-grow-1">
                                        <i class="bi bi-cart-plus"></i> Añadir
                                    </a>
                                @else
                                    <button class="btn btn-secondary btn-sm flex-grow-1" disabled>Sin Stock</button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info text-center">
                    <i class="bi bi-info-circle fs-1"></i>
                    <p class="mt-3 mb-0">No hay productos disponibles con los filtros seleccionados.</p>
                    <a href="{{ route('tienda.productos') }}" class="btn btn-primary mt-3">Ver Todos los Productos</a>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Paginación -->
    @if($productos->hasPages())
        <div class="d-flex justify-content-center mt-5">
            {{ $productos->links() }}
        </div>
    @endif
</div>

<style>
    .product-card {
        transition: all 0.3s ease;
    }
    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 16px rgba(0,0,0,0.2) !important;
    }
</style>
@endsection
