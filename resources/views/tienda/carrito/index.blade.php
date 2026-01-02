@extends('layouts.base')

@section('title', 'Mi Carrito - Badia Padel Tour')

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col">
            <h1 class="mb-2"><i class="bi bi-cart3 me-2"></i>Mi Carrito</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Inicio</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('tienda.index') }}">Tienda</a></li>
                    <li class="breadcrumb-item active">Carrito</li>
                </ol>
            </nav>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (!empty($carrito))
        <div class="row">
            <div class="col-lg-8 mb-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Productos en tu carrito ({{ count($carrito) }})</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 80px;">Imagen</th>
                                        <th>Producto</th>
                                        <th style="width: 120px;">Precio</th>
                                        <th style="width: 150px;">Cantidad</th>
                                        <th style="width: 120px;">Subtotal</th>
                                        <th style="width: 80px;"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $total = 0; @endphp
                                    @foreach ($carrito as $id => $item)
                                        @php 
                                            $subtotal = $item['precio'] * $item['cantidad'];
                                            $total += $subtotal;
                                        @endphp
                                        <tr>
                                            <td>
                                                <img src="{{ $item['imagen'] ?? 'https://via.placeholder.com/80' }}" 
                                                     alt="{{ $item['nombre'] }}" 
                                                     class="img-thumbnail"
                                                     style="width: 60px; height: 60px; object-fit: cover;"
                                                     onerror="this.src='https://via.placeholder.com/80'">
                                            </td>
                                            <td class="align-middle">
                                                <strong>{{ $item['nombre'] }}</strong>
                                            </td>
                                            <td class="align-middle">
                                                <strong class="text-primary">{{ number_format($item['precio'], 2) }} €</strong>
                                            </td>
                                            <td class="align-middle">
                                                <div class="input-group input-group-sm" style="width: 130px;">
                                                    <form method="POST" action="{{ route('tienda.carrito.update', $id) }}" class="d-inline">
                                                        @csrf
                                                        <input type="hidden" name="action" value="decrease">
                                                        <button type="submit" class="btn btn-outline-secondary" {{ $item['cantidad'] <= 1 ? 'disabled' : '' }}>
                                                            <i class="bi bi-dash"></i>
                                                        </button>
                                                    </form>
                                                    <input type="text" class="form-control text-center" value="{{ $item['cantidad'] }}" readonly>
                                                    <form method="POST" action="{{ route('tienda.carrito.update', $id) }}" class="d-inline">
                                                        @csrf
                                                        <input type="hidden" name="action" value="increase">
                                                        <button type="submit" class="btn btn-outline-secondary">
                                                            <i class="bi bi-plus"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                            <td class="align-middle">
                                                <strong>{{ number_format($subtotal, 2) }} €</strong>
                                            </td>
                                            <td class="align-middle">
                                                <form method="POST" action="{{ route('tienda.carrito.remove', $id) }}" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Eliminar">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                
                <div class="mt-3">
                    <a href="{{ route('tienda.productos') }}" class="btn btn-outline-primary">
                        <i class="bi bi-arrow-left me-2"></i>Seguir Comprando
                    </a>
                    <a href="{{ route('tienda.carrito.clear') }}" class="btn btn-outline-danger">
                        <i class="bi bi-trash me-2"></i>Vaciar Carrito
                    </a>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="card shadow-sm sticky-top" style="top: 20px;">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="bi bi-receipt me-2"></i>Resumen del Pedido</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-3">
                            <span>Productos ({{ count($carrito) }}):</span>
                            <strong>{{ number_format($total, 2) }} €</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span>Envío:</span>
                            <strong>
                                @if($total >= 50)
                                    <span class="text-success">GRATIS</span>
                                @else
                                    {{ number_format(4.95, 2) }} €
                                @endif
                            </strong>
                        </div>
                        
                        @if($total < 50)
                            <div class="alert alert-info small mb-3">
                                <i class="bi bi-info-circle me-1"></i>
                                Añade {{ number_format(50 - $total, 2) }} € más para envío gratuito
                            </div>
                        @endif
                        
                        <hr>
                        <div class="d-flex justify-content-between mb-4">
                            <h5 class="mb-0">Total:</h5>
                            <h5 class="mb-0 text-primary">
                                @if($total >= 50)
                                    {{ number_format($total, 2) }} €
                                @else
                                    {{ number_format($total + 4.95, 2) }} €
                                @endif
                            </h5>
                        </div>
                        
                        @auth
                            <form method="POST" action="{{ route('tienda.pedido.store') }}">
                                @csrf
                                <button type="submit" class="btn btn-primary w-100 btn-lg mb-2">
                                    <i class="bi bi-check-circle me-2"></i>Finalizar Compra
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-primary w-100 btn-lg mb-2">
                                <i class="bi bi-person-fill me-2"></i>Iniciar Sesión
                            </a>
                            <p class="text-center small text-muted mb-0">
                                ¿No tienes cuenta? <a href="{{ route('register') }}">Regístrate</a>
                            </p>
                        @endauth
                        
                        <div class="mt-3 pt-3 border-top">
                            <small class="text-muted">
                                <i class="bi bi-shield-check me-1"></i>Compra 100% segura<br>
                                <i class="bi bi-truck me-1"></i>Envío en 24-48h<br>
                                <i class="bi bi-arrow-clockwise me-1"></i>Devoluciones en 30 días
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card text-center shadow-sm">
                    <div class="card-body py-5">
                        <i class="bi bi-cart-x" style="font-size: 5rem; color: #ccc;"></i>
                        <h3 class="mt-4 mb-3">Tu carrito está vacío</h3>
                        <p class="text-muted mb-4">Añade productos desde nuestra tienda y comienza a comprar</p>
                        <a href="{{ route('tienda.productos') }}" class="btn btn-primary btn-lg px-5">
                            <i class="bi bi-shop me-2"></i>Ir a la Tienda
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
