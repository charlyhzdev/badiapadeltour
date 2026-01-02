<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>BPT - Badia Padel Tour</title>
<<<<<<< HEAD
    <link rel="icon" href="/favicon.png">
=======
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
        :root{--electric:#C9FF00;--black:#111111;--footer-teal:#3B8080}
        body{font-family:'Gopher',sans-serif;margin:0;color:#111}
        /* Header */
        .site-header{background:var(--black);padding:22px 0}
        .site-header .container{display:flex;align-items:center;justify-content:space-between}
        .brand{display:flex;align-items:center;gap:12px;color:var(--electric);font-weight:700}
        .brand img{height:34px}
        .main-nav{display:flex;gap:28px;align-items:center}
        .main-nav a{color:#fff;text-decoration:none;font-weight:600}
        .main-nav a:hover{color:var(--electric)}
        .auth-actions{display:flex;align-items:center;gap:12px}
        .auth-login{color:#BFEF3F;text-decoration:none;font-weight:600}
        .auth-register{background:var(--electric);color:var(--black);padding:10px 16px;border-radius:8px;font-weight:700;text-decoration:none}

        /* Stats */
        .stats{background:#fff;padding:48px 0;text-align:center}
        .stats .stat h3{font-size:36px;margin:0;font-weight:800;color:#111}
        .stats .stat h3 .plus{color:var(--electric);margin-left:6px}
        .stats .stat p{margin:8px 0 0;color:#777;text-transform:capitalize}

        /* Map */
        .map{background:#000;position:relative;padding:0}
        .map img{display:block;margin:0 auto;max-width:none;width:auto;height:auto;}
        .map .map-text{position:absolute;left:48px;bottom:48px;color:#fff;text-align:left}
        .map .map-text h4{font-size:14px;color:#fff;opacity:.9;margin:0 0 8px}
        .map .map-text h2{font-size:48px;color:#fff;margin:0;font-weight:800}

        /* Footer */
        .site-footer{background:var(--footer-teal);color:#fff;padding:40px 0}
        .site-footer .brand{color:var(--electric);font-weight:700}
        .site-footer .footer-line{height:4px;background:var(--electric);margin:18px 0}
        .site-footer .foot-links a{color:#fff;text-decoration:none;margin-right:18px}
        .site-footer .copyright{color:#fff;opacity:.95;margin-top:12px}

        @media(max-width:768px){.main-nav{display:none}}
    </style>
</head>
<body>

    <!-- Header -->
    <header class="site-header">
        <div class="container">
            <a href="{{ route('home') }}" class="brand">
                <img src="/bpt/Assets/logo_electriclime.svg" alt="Badia">
                <span>BADIA <small style="font-weight:400;color:#fff;margin-left:6px">Padel Tour</small></span>
            </a>

            <nav class="main-nav" aria-label="Main navigation">
                <a href="{{ route('pistas.index') }}">Pistas</a>
                <a href="#">Torneos</a>
                <a href="{{ route('tienda.index') }}">Tienda</a>
                <a href="{{ route('contacto') }}">Contacto</a>
            </nav>

            <div class="auth-actions">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="auth-login">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="auth-login">Iniciar Sesión</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="auth-register">Registrarse</a>
                        @endif
                    @endauth
                @endif
            </div>
        </div>
    </header>

    <!-- Stats Section -->
    <section class="stats">
        <div class="container">
            <div class="row text-center">
                <div class="col-6 col-md-3 stat">
                    <h3>14<span class="plus">+</span></h3>
                    <p>complejos deportivos</p>
                </div>
                <div class="col-6 col-md-3 stat">
                    <h3>2.371<span class="plus">+</span></h3>
                    <p>usuarios registrados</p>
                </div>
                <div class="col-6 col-md-3 stat">
                    <h3>9<span class="plus">+</span></h3>
                    <p>años experiencia</p>
                </div>
                <div class="col-6 col-md-3 stat">
                    <h3>79<span class="plus">+</span></h3>
                    <p>productos físicos</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Map Section -->
    <section class="map">
        <img src="/bpt/Assets/MAPA.png" alt="Mapa de ubicaciones" />
        <div class="map-text">
            <h4>Ubicaciones</h4>
            <h2>Seguimos Creciendo Día A Día</h2>
        </div>
    </section>

    <!-- Footer -->
    <footer class="site-footer">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-4 d-flex align-items-center">
                    <a href="{{ route('home') }}" class="brand">
                        <img src="/bpt/Assets/logo_electriclime.svg" alt="Badia">
                        <span>BADIA <small style="font-weight:400;color:#fff;margin-left:6px">Padel Tour</small></span>
                    </a>
                </div>
                <div class="col-md-4 text-center foot-links">
                    <a href="{{ route('pistas.index') }}">Pistas</a>
                    <a href="#">Torneos</a>
                    <a href="{{ route('tienda.index') }}">Tienda</a>
                </div>
                <div class="col-md-4 text-end">
                    <div class="d-inline-block">
                        <img src="/bpt/Assets/icon_email.svg" alt="email" style="height:20px;margin-right:12px">
                        <img src="/bpt/Assets/icon_instagram.svg" alt="ig" style="height:20px;margin-right:12px">
                        <img src="/bpt/Assets/icon_facebook.svg" alt="fb" style="height:20px">
                    </div>
                </div>
            </div>
            <div class="footer-line"></div>
            <div class="row">
                <div class="col-12 text-center copyright">© 2025 Badia Padel Tour — Gestión Profesional De Complejos Deportivos. Todos Los Derechos Reservados.</div>
            </div>
        </div>
    </footer>

</body>
</html>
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