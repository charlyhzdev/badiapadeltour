<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>BPT - Badia Padel Tour</title>
    <link rel="icon" href="/favicon.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body {
            font-family: 'Gopher', sans-serif;
            background-color: #FFFFFF;
            color: #111111;
        }
        .navbar {
            background-color: #111111;
        }
        .btn-primary {
            background-color: #C9FF00;
            border-color: #C9FF00;
            color: #111111;
            font-weight: bold;
        }
        .btn-primary:hover {
            background-color: #B8EE00;
            border-color: #B8EE00;
        }
        .text-paradiso {
            color: #3B8080;
        }
        .bg-turtle-green {
            background-color: #283300;
        }
        .text-electric-lime {
            color: #C9FF00;
        }
        .video-section {
            position: relative;
            width: 100%;
            height: 500px;
            overflow: hidden;
        }
        .video-section video {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .map-section {
            background-color: #283300;
            padding: 50px 0;
        }
        .map-section img {
            max-width: 100%;
            height: auto;
        }
        .features-section {
            padding: 50px 0;
            background-color: #FFFFFF;
        }
        .feature-card {
            text-align: center;
            padding: 20px;
            border: none;
            background-color: #FFFFFF;
        }
        .feature-icon {
            width: 64px;
            height: 64px;
            margin-bottom: 20px;
        }
        .footer {
            background-color: #111111;
            color: #FFFFFF;
            padding: 50px 0;
        }
        .footer h5 {
            color: #C9FF00;
            font-weight: bold;
        }
        .footer a {
            color: #FFFFFF;
            text-decoration: none;
        }
        .footer a:hover {
            color: #C9FF00;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <img src="/bpt/Assets/logo_electriclime.svg" alt="BPT" height="40">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link active text-electric-lime" href="{{ route('home') }}">Inicio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="{{ route('pistas.index') }}">Pistas</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="{{ route('contacto') }}">Contacto</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="{{ route('tienda.index') }}">Tienda</a>
                    </li>
                </ul>
                <div class="d-flex">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="btn btn-outline-light me-2">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-link text-white me-2">Iniciar Sesión</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="btn btn-primary">Registrarse</a>
                            @endif
                        @endauth
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <!-- Video Section -->
    <section class="video-section">
        <video autoplay muted loop>
            <source src="/bpt/Assets/Video.mp4" type="video/mp4">
            Your browser does not support the video tag.
        </video>
    </section>

    <!-- Map Section -->
    <section class="map-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12">
                    <img src="/bpt/Assets/MAPA.png" alt="Mapa de ubicaciones" class="img-fluid">
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features-section">
        <div class="container">
            <div class="row text-center mb-5">
                <div class="col-12">
                    <h6 class="text-paradiso text-uppercase" style="font-weight: normal;">Nuestras Instalaciones</h6>
                    <h2 style="font-weight: bold; color: #111111;">Elige dónde quieres jugar</h2>
                    <p style="font-weight: normal; color: #111111;">Contamos con múltiples complejos equipados con las mejores pistas indoor y outdoor.</p>
                </div>
            </div>
            <div class="row">
                @forelse($complejos as $complejo)
                <div class="col-md-4 mb-4">
                    <div class="card feature-card">
                        <div class="card-body">
                            <h5 class="card-title" style="font-weight: bold;">{{ $complejo->nombre }}</h5>
                            <p class="card-text" style="font-weight: normal;">{{ $complejo->descripcion ?? 'Instalaciones de primera calidad.' }}</p>
                            <a href="{{ route('pistas.index') }}" class="btn btn-primary">Ver Pistas</a>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12">
                    <p style="font-weight: normal;">No hay complejos disponibles.</p>
                </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-3">
                    <img src="/bpt/Assets/logo_electriclime.svg" alt="BPT" height="30">
                    <p style="font-weight: normal;">Badia Padel Tour<br>Reserva tus pistas fácilmente.</p>
                </div>
                <div class="col-md-3">
                    <h5>Enlaces</h5>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('home') }}">Inicio</a></li>
                        <li><a href="{{ route('pistas.index') }}">Pistas</a></li>
                        <li><a href="{{ route('contacto') }}">Contacto</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h5>Contacto</h5>
                    <p style="font-weight: normal;"><img src="/bpt/Assets/mail_icon.svg" alt="mail" height="16"> info@bpt.com</p>
                    <p style="font-weight: normal;"><img src="/bpt/Assets/phone_icon.svg" alt="phone" height="16"> +34 600 000 000</p>
                </div>
                <div class="col-md-3">
                    <h5>Síguenos</h5>
                    <div class="d-flex gap-2">
                        <a href="#"><img src="/bpt/Assets/facebook_icon.svg" alt="Facebook" height="24"></a>
                        <a href="#"><img src="/bpt/Assets/instagram_icon.svg" alt="Instagram" height="24"></a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>