<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>BPT - Badia Padel Tour</title>
    <link rel="icon" href="/favicon.png">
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

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <img src="/bpt/Assets/logo_electriclime.svg" alt="BPT">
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
                <div class="col-md-4 contact-section">
                    <h5>Contacto</h5>
                    <p><img src="/bpt/Assets/location_icon.svg" alt="location">Badia del Vallès, Barcelona</p>
                    <p><img src="/bpt/Assets/mail_icon.svg" alt="mail">info@bpt.com</p>
                    <p><img src="/bpt/Assets/phone_icon.svg" alt="phone">+34 600 000 000</p>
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