@extends('layouts.base')

@section('title', $pista->nombre . ' - Badia Padel Tour')

@section('content')
<div class="container py-5">
    @php
        // Try to find local images in resources/images and public/images
        $localFiles = [];

        // resource images under pistas/{id}
        $rDirById = resource_path('images/pistas/' . $pista->id);
        if (is_dir($rDirById)) {
            foreach (glob($rDirById . '/*.{jpg,jpeg,png,gif,webp}', GLOB_BRACE) as $f) {
                $localFiles[] = url('/images/' . basename($f));
            }
        }

        // public images under pistas/{id}
        $pDirById = public_path('images/pistas/' . $pista->id);
        if (is_dir($pDirById)) {
            foreach (glob($pDirById . '/*.{jpg,jpeg,png,gif,webp}', GLOB_BRACE) as $f) {
                $localFiles[] = asset('images/pistas/' . basename($f));
            }
        }

        // numeric images in resources/images root (1.jpg,2.jpg...)
        $resRoot = resource_path('images');
        if (is_dir($resRoot)) {
            foreach (glob($resRoot . '/[0-9]*.{jpg,jpeg,png,gif,webp}', GLOB_BRACE) as $f) {
                $localFiles[] = url('/images/' . basename($f));
            }
        }

        // public root patterns
        foreach (glob(public_path('images/*.{jpg,jpeg,png,gif,webp}'), GLOB_BRACE) as $f) {
            $localFiles[] = asset('images/' . basename($f));
        }

        // Remove duplicates preserving order
        $images = array_values(array_unique($localFiles));

        // Fallback to Unsplash if no local images found
        if (empty($images)) {
            $query = $pista->tipo ? urlencode($pista->tipo . ' padel') : 'padel';
            $images = [
                "https://source.unsplash.com/1200x500/?{$query},padel",
                "https://source.unsplash.com/1200x500/?padel,court",
                "https://source.unsplash.com/1200x500/?tennis,court",
            ];
        }
    @endphp

    <div class="mb-4">
        <div id="pistaHeroCarousel" class="carousel slide rounded shadow-sm" data-bs-ride="carousel" data-bs-touch="true" style="max-height: 300px; overflow: hidden;">
            <div class="carousel-inner">
                @foreach($images as $idx => $img)
                    <div class="carousel-item {{ $idx === 0 ? 'active' : '' }}">
                        <img src="{{ $img }}" class="d-block w-100 {{ $idx === 0 ? 'rounded-top' : ($idx === count($images)-1 ? 'rounded-bottom' : '') }}" alt="Pista image {{ $idx+1 }}" style="height: 300px; object-fit: cover;">
                    </div>
                @endforeach
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#pistaHeroCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Anterior</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#pistaHeroCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Siguiente</span>
            </button>
        </div>
    </div>
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h3" style="font-family: 'Gopher', sans-serif; font-weight: bold; color: #111111;">{{ $pista->nombre ?? 'Pista' }}</h1>
            <p class="text-muted lead">
                📍 {{ $pista->complejo->nombre ?? 'Complejo' }}
            </p>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('pistas.index') }}" class="btn btn-outline-secondary">Volver al listado</a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h5 class="card-title">Información de la Pista</h5>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label text-muted">Tipo</label>
                            <p>
                                <span class="badge bg-primary">{{ ucfirst($pista->tipo ?? 'N/A') }}</span>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Para Dobles</label>
                            <p>
                                @if($pista->es_dobles)
                                    <span class="badge bg-success">Sí</span>
                                @else
                                    <span class="badge bg-secondary">No</span>
                                @endif
                            </p>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label text-muted">Precio por hora</label>
                            <h4 class="text-success">€{{ number_format($pista->precio_hora ?? 0, 2) }}</h4>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Estado</label>
                            <p>
                                @if($pista->disponible)
                                    <span class="badge bg-success">Disponible</span>
                                @else
                                    <span class="badge bg-danger">No disponible</span>
                                @endif
                            </p>
                        </div>
                    </div>

                    <hr>

                    <div class="row">
                        <div class="col-md-6">
                            <label class="form-label text-muted">Complejo</label>
                            <p class="lead">{{ $pista->complejo->nombre }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Dirección</label>
                            <p class="lead">{{ $pista->complejo->direccion }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title mb-3">¿Deseas reservar?</h5>

                    @auth
                        @if($pista->disponible)
                            <p class="text-muted small">Completa el formulario de reserva y asegura tu pista.</p>
                            <a href="{{ route('reservas.formulario', $pista->id) }}" class="btn btn-lg w-100" style="background-color: #C9FF00; color: #111111; font-family: 'Gopher', sans-serif; font-weight: bold;">
                                Reservar ahora
                            </a>
                        @else
                            <div class="alert alert-warning" role="alert">
                                <strong>No disponible</strong> en este momento.
                            </div>
                        @endif
                    @else
                        <p class="text-muted small">Inicia sesión para realizar una reserva.</p>
                        <a href="{{ route('login') }}" class="btn btn-lg btn-primary w-100 mb-2">
                            Iniciar sesión
                        </a>
                        <a href="{{ route('register') }}" class="btn btn-outline-primary w-100">
                            Crear cuenta
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
