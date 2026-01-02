@extends('layouts.base')

@section('title', 'Mis Pedidos - Badia Padel Tour')

@section('content')
<div class="container py-5">
    <h1 class="mb-4">Mis Pedidos</h1>

    @forelse ($pedidos as $pedido)
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Pedido #{{ $pedido->id }}</h5>
                <span class="badge bg-{{ $pedido->estado === 'entregado' ? 'success' : ($pedido->estado === 'cancelado' ? 'danger' : 'warning') }}">
                    {{ ucfirst($pedido->estado) }}
                </span>
            </div>
            <div class="card-body">
                <p><strong>Fecha:</strong> {{ $pedido->created_at->format('d/m/Y H:i') }}</p>
                <p><strong>Total:</strong> {{ number_format($pedido->total, 2) }} €</p>
                
                @if($pedido->productos->count() > 0)
                    <h6 class="mt-3">Productos:</h6>
                    <ul class="list-group">
                        @foreach($pedido->productos as $producto)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                {{ $producto->nombre }}
                                <span>
                                    <span class="badge bg-primary rounded-pill">x{{ $producto->pivot->cantidad }}</span>
                                    <span class="ms-2">{{ number_format($producto->pivot->precio_unitario * $producto->pivot->cantidad, 2) }} €</span>
                                </span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    @empty
        <div class="alert alert-info">
            <h4>No tienes pedidos</h4>
            <p>Realiza tu primera compra en nuestra tienda</p>
            <a href="{{ route('tienda.productos') }}" class="btn btn-primary">Ir a la Tienda</a>
        </div>
    @endforelse
</div>
@endsection
