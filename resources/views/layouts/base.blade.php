<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Badia Padel Tour')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        main {
            flex: 1;
        }
        /* Primary color blue */
        .btn-primary, .bg-primary, .text-primary, .link-primary { color: #fff; background-color: #000bff; border-color: #000bff; }
        .btn-primary:hover { background-color: #0008cc; border-color: #0008cc; }
        .badge.bg-primary { background-color: #000bff; }
        /* Override Bootstrap "success" to use primary blue */
        .text-success { color: #000bff !important; }
        .btn-success { background-color: #000bff !important; border-color: #000bff !important; color: #fff !important; }
        .btn-success:hover, .btn-success:focus { background-color: #0008cc !important; border-color: #0008cc !important; }
        .bg-success { background-color: #000bff !important; }
        .badge.bg-success { background-color: #000bff !important; }
        a.text-success { color: #000bff !important; }
        /* Hover effects - blue */
        .hover-shadow { transition: all 0.3s ease; }
        .hover-shadow:hover { transform: translateY(-4px); box-shadow: 0 8px 16px rgba(0, 11, 255, 0.2) !important; }
        .card:hover { border-color: #000bff !important; }
        
        /* Navbar enhancements */
        .nav-link { 
            transition: all 0.2s ease;
            border-bottom: 2px solid transparent;
        }
        .nav-link:hover, .nav-link.active {
            color: #fff !important;
            border-bottom-color: #000bff;
        }
        .navbar-dark .nav-link.active {
            font-weight: 600;
        }
    </style>

    @yield('styles')
</head>
<body class="bg-light">

    @include('layouts.nav_public')

    <main>
        @yield('content')
    </main>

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
    @yield('scripts')
</body>
</html>
