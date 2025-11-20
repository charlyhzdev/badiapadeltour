@extends('layouts.base')

@section('title', 'Nuestros complejos - Badia Padel Tour')

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h2">Nuestros Complejos de Pádel</h1>
            <p class="text-muted">Descubre nuestras instalaciones de pádel de primer nivel</p>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('home') }}" class="btn btn-outline-secondary">Volver al inicio</a>
        </div>
    </div>

    <div class="row">
        @forelse($complejos as $complejo)
            <div class="col-md-6 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">{{ $complejo->nombre }}</h5>
                        <p class="card-text text-muted">{{ $complejo->descripcion }}</p>
                        
                        <div class="mb-3">
                            <small class="text-secondary d-block">
                                📍 {{ $complejo->direccion }}
                            </small>
                            <small class="badge bg-success">
                                {{ $complejo->pistas->count() }} pista(s)
                            </small>
                        </div>

                        <div class="d-grid gap-2">
                            <a href="{{ route('pistas.index') }}" class="btn btn-sm btn-primary">
                                Ver pistas disponibles
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info" role="alert">
                    <strong>Sin complejos disponibles</strong> en este momento.
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection
