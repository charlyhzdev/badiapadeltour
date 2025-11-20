@extends('layouts.base')

@section('title', $producto->nombre . ' - Badia Padel Tour')

@section('content')
<div class="container py-5">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('tienda.index') }}">Tienda</a></li>
            <li class="breadcrumb-item"><a href="{{ route('tienda.productos') }}">Productos</a></li>
            @if($producto->categoria)
                <li class="breadcrumb-item"><a href="{{ route('tienda.productos', ['categoria' => $producto->categoria_id]) }}">{{ $producto->categoria->nombre }}</a></li>
            @endif
            <li class="breadcrumb-item active">{{ $producto->nombre }}</li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-md-6 mb-4">
            @if($producto->imagen)
                <img src="https://images.unsplash.com/photo-1626224583764-f87db24ac4ea?w=800&h=800&fit=crop" 
                     class="img-fluid rounded shadow" 
                     alt="{{ $producto->nombre }}">
            @else
                <div class="bg-secondary rounded shadow d-flex align-items-center justify-content-center" style="height: 500px;">
                    <i class="bi bi-image text-white" style="font-size: 5rem;"></i>
                </div>
            @endif
        </div>

        <div class="col-md-6">
            @if($producto->novedad)
                <span class="badge bg-danger mb-2">NUEVO</span>
            @endif
            @if($producto->destacado)
                <span class="badge bg-warning text-dark mb-2">DESTACADO</span>
            @endif

            @if($producto->categoria)
                <p class="text-muted text-uppercase small mb-2">{{ $producto->categoria->nombre }}</p>
            @endif

            <h1 class="mb-3">{{ $producto->nombre }}</h1>
            <h3 class="text-primary mb-4">{{ number_format($producto->precio, 2) }} €</h3>

            <div class="mb-4">
                <h5>Descripción</h5>
                <p class="text-muted">{{ $producto->descripcion }}</p>
            </div>

            <div class="mb-4">
                <div class="d-flex align-items-center gap-3">
                    <div>
                        <strong>Stock disponible:</strong>
                        <span class="badge {{ $producto->stock > 10 ? 'bg-success' : ($producto->stock > 0 ? 'bg-warning' : 'bg-danger') }}">
                            {{ $producto->stock }} unidades
                        </span>
                    </div>
                </div>
            </div>

            <div class="d-flex gap-2 mb-4">
                @if($producto->stock > 0)
                    <a href="{{ route('tienda.carrito.add', $producto->id) }}" class="btn btn-primary btn-lg flex-grow-1">
                        <i class="bi bi-cart-plus"></i> Añadir al Carrito
                    </a>
                @else
                    <button class="btn btn-secondary btn-lg flex-grow-1" disabled>Sin Stock</button>
                @endif
                <a href="{{ route('tienda.productos') }}" class="btn btn-outline-secondary btn-lg">
                    <i class="bi bi-arrow-left"></i>
                </a>
            </div>

            <div class="border-top pt-3">
                <small class="text-muted">
                    <i class="bi bi-truck"></i> Envío gratuito en pedidos superiores a 50€<br>
                    <i class="bi bi-shield-check"></i> Garantía oficial de fabricante<br>
                    <i class="bi bi-arrow-clockwise"></i> Devoluciones en 30 días
                </small>
            </div>
        </div>
    </div>

    <!-- Productos Relacionados -->
    @if($relacionados->count() > 0)
        <div class="mt-5">
            <h3 class="mb-4">Productos Relacionados</h3>
            <div class="row g-4">
                @foreach($relacionados as $rel)
                    <div class="col-md-3">
                        <div class="card h-100 shadow-sm">
                            <div class="position-relative overflow-hidden" style="height: 200px;">
                                <img src="https://images.unsplash.com/photo-1622163642998-1ea32b0bbc67?w=400&h=400&fit=crop" 
                                     class="card-img-top" 
                                     alt="{{ $rel->nombre }}" 
                                     style="object-fit: cover; height: 100%;">
                            </div>
                            <div class="card-body">
                                <h6 class="card-title">{{ Str::limit($rel->nombre, 40) }}</h6>
                                <p class="text-primary mb-2"><strong>{{ number_format($rel->precio, 2) }} €</strong></p>
                                <a href="{{ route('tienda.producto', $rel->id) }}" class="btn btn-outline-primary btn-sm w-100">
                                    Ver Detalles
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
