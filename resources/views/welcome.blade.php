<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Badia Padel Tour</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        /* Ajustes personalizados para el Hero */
        .card-img-top-placeholder {
            height: 200px;
            background-color: #e9ecef;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
        }
        /* Ensure dark buttons and badges are visible */
        .btn-dark { background-color: #000; border-color: #000; color: #fff; }
        /* Ensure dark buttons and badges are visible */
        .btn-dark { background-color: #000; border-color: #000; color: #fff; }
        .btn-dark:hover { background-color: #000bff !important; border-color: #000bff !important; }
    </style>
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark shadow-sm sticky-top" style="background-color: #000000;">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
                <img src="{{ url('/images/LogoPositivo.png') }}" alt="Logo" style="height:36px;" onerror="this.style.display='none'">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active border-bottom border-primary border-2 text-white" aria-current="page" href="{{ route('home') }}">Inicio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="{{ route('pistas.index') }}">Reservar Pista</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="{{ route('tienda.index') }}">Tienda</a>
                    </li>
                </ul>
                <div class="d-flex">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/admin') }}" class="btn btn-outline-dark">Ir al Panel Admin</a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-link text-decoration-none text-secondary me-2">Iniciar Sesión</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="btn btn-dark">Registrarse</a>
                            @endif
                        @endauth
                    @endif
                </div>
            </div>
        </div>
    </nav>

    @php
        // Build hero images list from resources/images 1.jpg,2.jpg,... fallback to Unsplash
        $heroImages = [];
        $resDir = resource_path('images');
        if (is_dir($resDir)) {
            foreach (glob($resDir . '/[0-9]*.{jpg,jpeg,png,gif,webp}', GLOB_BRACE) as $f) {
                $heroImages[] = url('/images/' . basename($f));
            }
        }
        if (empty($heroImages)) {
            $heroImages = [
                'https://images.unsplash.com/photo-1626245347648-8a8b21c4484b?q=80&w=2070&auto=format&fit=crop',
            ];
        }

        // Load images for complex cards (use numeric images from resources or Unsplash fallback)
        $complexImages = [];
        $resDir = resource_path('images');
        if (is_dir($resDir)) {
            foreach (glob($resDir . '/[0-9]*.{jpg,jpeg,png,gif,webp}', GLOB_BRACE) as $f) {
                $complexImages[] = url('/images/' . basename($f));
            }
        }
        if (empty($complexImages)) {
            $complexImages = [
                'https://images.unsplash.com/photo-1534438327276-14e5300c3a48?q=80&w=800&auto=format&fit=crop',
                'https://images.unsplash.com/photo-1554284126-aa88f22d8d62?q=80&w=800&auto=format&fit=crop',
                'https://images.unsplash.com/photo-1541534401786-2a5f6f9d8b3b?q=80&w=800&auto=format&fit=crop',
            ];
        }
    @endphp

    <div id="homeHeroCarousel" class="carousel slide mb-5 position-relative" data-bs-ride="carousel" data-bs-touch="true" style="max-height: 500px; overflow: hidden;">
        <div class="carousel-inner position-relative h-100">
            @foreach($heroImages as $i => $img)
                <div class="carousel-item {{ $i === 0 ? 'active' : '' }}">
                    <div class="d-block w-100" style="height:500px; background-image: url('{{ $img }}'); background-size:cover; background-position:center; position: relative;">
                        <div class="position-absolute w-100 h-100" style="background: linear-gradient(135deg, rgba(0,11,255,0.3) 0%, rgba(0,0,0,0.2) 100%); top: 0; left: 0;"></div>
                    </div>
                </div>
            @endforeach
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#homeHeroCarousel" data-bs-slide="prev" style="z-index: 10;">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Anterior</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#homeHeroCarousel" data-bs-slide="next" style="z-index: 10;">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Siguiente</span>
        </button>
        <div class="position-absolute w-100 h-100 d-flex align-items-center justify-content-center" style="top: 0; left: 0; z-index: 5;">
            <div class="text-center text-white" style="text-shadow: 2px 2px 8px rgba(0,0,0,0.5);">
                <h1 class="display-3 fw-bold mb-3">Tu pista de pádel,<br>a un clic de distancia.</h1>
                <p class="lead mb-4" style="max-width: 700px; margin-left: auto; margin-right: auto;">Gestión profesional de complejos deportivos. Encuentra tu pista ideal, reserva al instante y juega sin preocupaciones.</p>
                <a href="{{ route('pistas.index') }}" class="btn btn-light btn-lg fw-bold px-3 text-uppercase" style="background-color: #fff; color: #000bff; border: none;">
                    Ver Pistas Disponibles
                </a>
            </div>
        </div>
    </div>

    <div class="container py-5">
        <div class="text-center mb-5">
            <h6 class="text-uppercase fw-bold" style="color: #000bff">Nuestras Instalaciones</h6>
            <h2 class="fw-bold">Elige dónde quieres jugar</h2>
            <p class="text-muted">Contamos con múltiples complejos equipados con las mejores pistas indoor y outdoor.</p>
        </div>

        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            @forelse($complejos as $index => $complejo)
                @php $img = $complexImages[$index % count($complexImages)]; @endphp
                <div class="col">
                    <div class="card h-100 shadow-sm border-0 overflow-hidden hover-shadow transition" style="cursor: pointer;">
                        <div class="position-relative" style="height:220px; overflow:hidden;">
                            <img src="{{ $img }}" alt="{{ $complejo->nombre }}" class="w-100 h-100" style="object-fit:cover;">
                            @if($complejo->activo)
                                <span class="badge bg-primary position-absolute top-3 end-3">Abierto</span>
                            @endif
                        </div>
                        
                        <div class="card-body">
                            <h5 class="card-title fw-bold text-dark mb-2">{{ $complejo->nombre }}</h5>
                            <p class="card-text text-muted small mb-3">
                                <i class="bi bi-geo-alt-fill"></i> {{ $complejo->direccion }}
                            </p>
                            <p class="card-text text-secondary small">
                                {{ $complejo->descripcion ?? 'Disfruta de nuestras instalaciones de primera calidad.' }}
                            </p>
                        </div>
                        <div class="card-footer bg-light border-0 pb-3 pt-0">
                            <a href="{{ route('pistas.index') }}" class="btn btn-primary w-100">
                                <i class="bi bi-play"></i> Ver Pistas
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-warning text-center p-5" role="alert">
                        <h4 class="alert-heading">Aún no hay complejos activos</h4>
                        <p>Accede al panel de administración para crear el primero.</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>

    <footer class="text-white mt-5 position-relative overflow-hidden" style="background-color: #000000;">
        <div class="container py-5 position-relative z-1">
            <div class="row">
                <div class="col-md-3 mb-4 mb-md-0">
                    <img src="{{ url('/images/LogoPositivo.png') }}" alt="Logo" style="height:56px;" onerror="this.style.display='none'">
                    <p class="text-white-50 small mt-3"><strong>Badia Padel Tour</strong><br>Reserva tus pistas de pádel fácilmente y disfruta del juego con amigos.</p>
                </div>
                <div class="col-md-3 mb-4 mb-md-0">
                    <h6 class="text-white fw-bold mb-3">🔗 Enlaces</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="{{ route('home') }}" class="text-white-50 text-decoration-none">↳ Inicio</a></li>
                        <li class="mb-2"><a href="{{ route('complejos.index') }}" class="text-white-50 text-decoration-none">↳ Complejos</a></li>
                        <li class="mb-2"><a href="{{ route('pistas.index') }}" class="text-white-50 text-decoration-none">↳ Pistas Disponibles</a></li>
                    </ul>
                </div>
                <div class="col-md-3 mb-4 mb-md-0">
                    <h6 class="text-white fw-bold mb-3">📋 Contacto</h6>
                    <p class="text-white-50 small mb-1"><i class="bi bi-envelope"></i> soporte@badiapadeltour.local</p>
                    <p class="text-white-50 small mb-3"><i class="bi bi-telephone"></i> +34 600 000 000</p>
                </div>
                <div class="col-md-3">
                    <h6 class="text-white fw-bold mb-3">🌐 Síguenos</h6>
                    <div class="d-flex gap-2">
                        <a href="#" class="btn btn-sm btn-outline-light"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="btn btn-sm btn-outline-light"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="btn btn-sm btn-outline-light"><i class="bi bi-twitter-x"></i></a>
                        <a href="#" class="btn btn-sm btn-outline-light"><i class="bi bi-linkedin"></i></a>
                    </div>
                </div>
            </div>
            <hr class="border-secondary mt-4">
            <div class="text-center">
                <small class="text-white-50">&copy; {{ date('Y') }} <strong>Badia Padel Tour</strong> — Gestión profesional de complejos deportivos. Todos los derechos reservados.</small>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>