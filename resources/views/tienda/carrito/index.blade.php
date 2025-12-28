@extends('layouts.base')

@section('title', 'Mi Carrito - Badia Padel Tour')

@section('content')
<div class="container py-5">
    <h1 class="mb-4">Mi Carrito</h1>

    @if (!empty($carrito))
        <div class="row">
            <div class="col-md-8">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Producto</th>
                                <th>Precio</th>
                                <th>Cantidad</th>
                                <th>Subtotal</th>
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
                                    <td>{{ $item['nombre'] }}</td>
                                    <td>{{ number_format($item['precio'], 2) }} €</td>
                                    <td>{{ $item['cantidad'] }}</td>
                                    <td>{{ number_format($subtotal, 2) }} €</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3" class="text-end">Total:</th>
                                <th>{{ number_format($total, 2) }} €</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Resumen del Pedido</h5>
                        <hr>
                        <p class="d-flex justify-content-between">
                            <span>Subtotal:</span>
                            <strong>{{ number_format($total, 2) }} €</strong>
                        </p>
                        <hr>
                        @auth
                            <form method="POST" action="{{ route('tienda.pedido.store') }}">
                                @csrf
                                <button type="submit" class="btn btn-primary w-100 mb-2">Realizar Pedido</button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-primary w-100 mb-2">
                                <i class="bi bi-person-fill me-2"></i>Iniciar Sesión para Comprar
                            </a>
                            <p class="text-muted small text-center mb-2">
                                ¿No tienes cuenta? <a href="{{ route('register') }}">Regístrate aquí</a>
                            </p>
                        @endauth
                        <a href="{{ route('tienda.carrito.clear') }}" class="btn btn-outline-danger w-100 mb-2">Vaciar Carrito</a>
                        <a href="{{ route('tienda.productos') }}" class="btn btn-outline-secondary w-100">Seguir Comprando</a>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="alert alert-info">
            <h4>Tu carrito está vacío</h4>
            <p>Añade productos desde nuestra tienda</p>
            <a href="{{ route('tienda.productos') }}" class="btn btn-primary">Ir a la Tienda</a>
        </div>
    @endif
</div>
@endsection
