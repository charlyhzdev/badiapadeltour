<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>BPT - Badia Padel Tour</title>
<<<<<<< HEAD
    <link rel="icon" href="/favicon.png">
=======
>>>>>>> 77ee55725e888d4075bd9d67ce15336e98d4c328
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            font-family: 'Gopher', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #FFFFFF;
            color: #111111;
        }
        .navbar {
            background-color: #111111;
            padding: 1rem 0;
        }
        .navbar-brand img {
            height: 40px;
        }
        .navbar-nav .nav-link {
            color: #FFFFFF;
            font-weight: normal;
            margin: 0 1rem;
        }
        .navbar-nav .nav-link.active {
            color: #C9FF00;
            font-weight: bold;
        }
        .btn-login {
            color: #FFFFFF;
            text-decoration: none;
            margin-right: 1rem;
            font-weight: normal;
        }
        .btn-register {
            background-color: #C9FF00;
            color: #111111;
            border: none;
            padding: 0.5rem 1rem;
            font-weight: bold;
            text-decoration: none;
            border-radius: 4px;
        }
        .hero {
            position: relative;
            height: 500px;
            overflow: hidden;
        }
        .hero video {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .hero-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
        }
        .hero h1 {
            color: #FFFFFF;
            font-size: 3rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }
        .hero h2 {
            color: #FFFFFF;
            font-size: 2rem;
            font-weight: normal;
            margin-bottom: 2rem;
        }
        .hero .btn {
            background-color: #C9FF00;
            color: #111111;
            border: none;
            padding: 1rem 2rem;
            font-size: 1.2rem;
            font-weight: bold;
            text-decoration: none;
            border-radius: 4px;
        }
        .stats {
            background-color: #FFFFFF;
            padding: 3rem 0;
            text-align: center;
        }
        .stats .stat {
            margin-bottom: 2rem;
        }
        .stats h3 {
            color: #C9FF00;
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }
        .stats p {
            color: #111111;
            font-size: 1rem;
            font-weight: normal;
        }
        .map {
            position: relative;
            height: 400px;
            background-color: #111111;
        }
        .map img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .map-overlay {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
            color: #FFFFFF;
        }
        .map h2 {
            color: #C9FF00;
            font-size: 2rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }
        .map h3 {
            color: #FFFFFF;
            font-size: 1.5rem;
            font-weight: normal;
        }
        .footer {
            background-color: #3B8080;
            color: #FFFFFF;
            padding: 3rem 0;
        }
        .footer .logo-section {
            text-align: center;
            margin-bottom: 2rem;
        }
        .footer .logo-section img {
            height: 40px;
            margin-bottom: 1rem;
        }
        .footer .logo-section p {
            font-weight: normal;
            margin-bottom: 1rem;
        }
        .footer .social-icons {
            display: flex;
            justify-content: center;
            gap: 1rem;
        }
        .footer .social-icons img {
            height: 24px;
        }
        .footer .links-section h5,
        .footer .contact-section h5 {
            color: #C9FF00;
            font-weight: bold;
            margin-bottom: 1rem;
        }
        .footer .links-section ul {
            list-style: none;
            padding: 0;
        }
        .footer .links-section li {
            margin-bottom: 0.5rem;
        }
        .footer .links-section a {
            color: #FFFFFF;
            text-decoration: none;
            font-weight: normal;
        }
        .footer .contact-section p {
            font-weight: normal;
            margin-bottom: 0.5rem;
        }
        .footer .contact-section img {
            height: 16px;
            margin-right: 0.5rem;
        }
        .footer hr {
            border-color: #C9FF00;
            margin: 2rem 0;
        }
        .footer .copyright {
            text-align: center;
            font-weight: normal;
        }
    </style>
</head>
<body>

<<<<<<< HEAD
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <img src="/bpt/Assets/logo_electriclime.svg" alt="BPT">
=======
    <nav class="navbar navbar-expand-lg navbar-dark shadow-sm sticky-top" style="background-color: #111111;">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}" style="font-family: 'Gopher', sans-serif; font-weight: bold; color: #C9FF00;">
                BPT
>>>>>>> 77ee55725e888d4075bd9d67ce15336e98d4c328
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('home') }}">Inicio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('pistas.index') }}">Pistas</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Torneos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('tienda.index') }}">Tienda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('contacto') }}">Contacto</a>
                    </li>
                </ul>
                <div class="d-flex align-items-center">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="btn btn-outline-light me-2">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="btn-login">Iniciar Sesión</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="btn-register">Registrarse</a>
                            @endif
                        @endauth
                    @endif
                </div>
            </div>
        </div>
    </nav>

<<<<<<< HEAD
    <!-- Hero Section -->
    <section class="hero">
        <video autoplay muted loop>
            <source src="/bpt/Assets/Video.mp4" type="video/mp4">
        </video>
        <div class="hero-overlay">
            <div>
                <h1>PADEL CLUB</h1>
                <h2>LIVE THE EXPERIENCE</h2>
                <a href="{{ route('complejos.index') }}" class="btn">VER COMPLEJOS</a>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats">
        <div class="container">
            <div class="row">
                <div class="col-md-3 stat">
                    <h3>14</h3>
                    <p>complejos deportivos</p>
=======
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

    <video autoplay muted loop style="width:100%; height:500px; object-fit:cover;">
        <source src="/assets/video.mp4" type="video/mp4">
    </video>

    <section class="py-5" style="background-color: #283300;">
        <div class="container">
            <img src="/assets/mapa" alt="Mapa de ubicaciones" class="img-fluid">
        </div>
    </section>

    <div class="container py-5">
        <div class="text-center mb-5">
            <h6 class="text-uppercase fw-bold" style="color: #3B8080; font-family: 'Gopher', sans-serif;">Nuestras Instalaciones</h6>
            <h2 class="fw-bold" style="font-family: 'Gopher', sans-serif; color: #111111;">Elige dónde quieres jugar</h2>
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
                            <a href="{{ route('pistas.index') }}" class="btn w-100" style="background-color: #C9FF00; color: #111111; font-family: 'Gopher', sans-serif; font-weight: bold;">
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

    <footer class="text-white mt-5 position-relative overflow-hidden" style="background-color: #111111;">
        <div class="container py-5 position-relative z-1">
            <div class="row">
                <div class="col-md-3 mb-4 mb-md-0">
                    <h5 style="font-family: 'Gopher', sans-serif; font-weight: bold; color: #C9FF00;">BPT</h5>
                    <p class="text-white-50 small mt-3"><strong>Badia Padel Tour</strong><br>Reserva tus pistas de pádel fácilmente y disfruta del juego con amigos.</p>
>>>>>>> 77ee55725e888d4075bd9d67ce15336e98d4c328
                </div>
                <div class="col-md-3 stat">
                    <h3>2.371+</h3>
                    <p>usuarios registrados</p>
                </div>
                <div class="col-md-3 stat">
                    <h3>9+</h3>
                    <p>años de experiencia</p>
                </div>
                <div class="col-md-3 stat">
                    <h3>79+</h3>
                    <p>productos físicos</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Map Section -->
    <section class="map">
        <img src="/bpt/Assets/MAPA.png" alt="Mapa">
        <div class="map-overlay">
            <h2>Ubicaciones</h2>
            <h3>SEGUIMOS CRECIENDO DIA A DIA</h3>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4 logo-section">
                    <img src="/bpt/Assets/logo_electriclime.svg" alt="BPT">
                    <p>Badia Padel Tour - Reserva tus pistas fácilmente y disfruta del juego con amigos.</p>
                    <div class="social-icons">
                        <a href="#"><img src="/bpt/Assets/facebook_icon.svg" alt="Facebook"></a>
                        <a href="#"><img src="/bpt/Assets/instagram_icon.svg" alt="Instagram"></a>
                        <a href="#"><img src="/bpt/Assets/chat_icon.svg" alt="Chat"></a>
                    </div>
                </div>
                <div class="col-md-4 links-section">
                    <h5>Enlaces Rápidos</h5>
                    <ul>
                        <li><a href="{{ route('home') }}">Inicio</a></li>
                        <li><a href="{{ route('pistas.index') }}">Pistas</a></li>
                        <li><a href="#">Torneos</a></li>
                        <li><a href="{{ route('tienda.index') }}">Tienda</a></li>
                        <li><a href="{{ route('contacto') }}">Contacto</a></li>
                    </ul>
                </div>
<<<<<<< HEAD
                <div class="col-md-4 contact-section">
                    <h5>Contacto</h5>
                    <p><img src="/bpt/Assets/location_icon.svg" alt="location">Badia del Vallès, Barcelona</p>
                    <p><img src="/bpt/Assets/mail_icon.svg" alt="mail">info@bpt.com</p>
                    <p><img src="/bpt/Assets/phone_icon.svg" alt="phone">+34 600 000 000</p>
=======
                <div class="col-md-3 mb-4 mb-md-0">
                    <h6 class="text-white fw-bold mb-3" style="font-family: 'Gopher', sans-serif;">📋 Contacto</h6>
                    <p class="text-white-50 small mb-1"><img src="/assets/mail_icon" alt="mail" style="height:16px;"> soporte@badiapadeltour.local</p>
                    <p class="text-white-50 small mb-3"><img src="/assets/phone_icon" alt="phone" style="height:16px;"> +34 600 000 000</p>
                </div>
                <div class="col-md-3">
                    <h6 class="text-white fw-bold mb-3">🌐 Síguenos</h6>
                    <div class="d-flex gap-2">
                        <a href="#" class="btn btn-sm btn-outline-light"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="btn btn-sm btn-outline-light"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="btn btn-sm btn-outline-light"><i class="bi bi-twitter-x"></i></a>
                        <a href="#" class="btn btn-sm btn-outline-light"><i class="bi bi-linkedin"></i></a>
                    </div>
>>>>>>> 77ee55725e888d4075bd9d67ce15336e98d4c328
                </div>
            </div>
            <hr>
            <div class="copyright">
                <p>&copy; 2026 Badia Padel Tour. Todos los derechos reservados.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>