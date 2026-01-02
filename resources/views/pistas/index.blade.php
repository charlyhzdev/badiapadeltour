@extends('layouts.base')

@section('title', 'Pistas disponibles - Badia Padel Tour')

@section('content')
@php
    // Load local images from resources/images (1.jpg,2.jpg...) or fallback to Unsplash
    $localImages = [];
    $resDir = resource_path('images');
    if (is_dir($resDir)) {
        foreach (glob($resDir . '/*.{jpg,jpeg,png,gif,webp}', GLOB_BRACE) as $f) {
            $name = basename($f);
            // Only include numeric-named images or general images if none numeric
            if (preg_match('/^[0-9]+\.(jpg|jpeg|png|gif|webp)$/i', $name)) {
                $localImages[] = url('/images/' . $name);
            }
        }
        // If no numeric images, include any images
        if (empty($localImages)) {
            foreach (glob($resDir . '/*.{jpg,jpeg,png,gif,webp}', GLOB_BRACE) as $f) {
                $localImages[] = url('/images/' . basename($f));
            }
        }
    }

    $images = !empty($localImages) ? $localImages : [
        'https://images.unsplash.com/photo-1554284126-aa88f22d8d62?auto=format&fit=crop&w=1200&q=60',
        'https://images.unsplash.com/photo-1541534401786-2a5f6f9d8b3b?auto=format&fit=crop&w=1200&q=60',
        'https://images.unsplash.com/photo-1600880292203-757bb62b4baf?auto=format&fit=crop&w=1200&q=60',
    ];
@endphp

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3" style="font-family: 'Gopher', sans-serif; font-weight: bold; color: #111111;">Pistas disponibles</h1>
        <a href="{{ route('home') }}" class="btn btn-secondary">Volver</a>
    </div>

    <div class="row">
        @forelse($pistas as $index => $pista)
            @php $img = $images[$index % count($images)]; @endphp
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <img src="{{ $img }}" class="card-img-top" alt="Pista image" style="height:200px; object-fit:cover;">
                    <div class="card-body">
                        <h5 class="card-title">{{ $pista->nombre ?? 'Pista' }}</h5>
                        <h6 class="card-subtitle mb-2 text-muted">{{ $pista->complejo->nombre ?? 'Complejo' }}</h6>
                        <p class="card-text">Tipo: <strong>{{ ucfirst($pista->tipo ?? '—') }}</strong></p>
                        <p class="card-text">Precio/hora: <strong>€{{ number_format($pista->precio_hora ?? 0, 2) }}</strong></p>
                    </div>
                    <div class="card-footer bg-white d-flex justify-content-between align-items-center">
                        <a href="{{ route('pistas.detalle', $pista->id) }}" class="btn" style="background-color: #C9FF00; color: #111111; font-family: 'Gopher', sans-serif; font-weight: bold;">Ver pista</a>
                        <small class="text-muted">{{ $pista->disponible ? 'Disponible' : 'No disponible' }}</small>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info">No hay pistas disponibles.</div>
            </div>
        @endforelse
    </div>
</div>
@endsection
