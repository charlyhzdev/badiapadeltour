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
        .hero-section {
            background: linear-gradient(rgba(25, 135, 84, 0.8), rgba(25, 135, 84, 0.8)), url('https://images.unsplash.com/photo-1626245347648-8a8b21c4484b?q=80&w=2070&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 100px 0;
        }
        .card-img-top-placeholder {
            height: 200px;
            background-color: #e9ecef;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
        }
    </style>
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold text-success" href="{{ route('home') }}">
                <i class="bi bi-circle-fill"></i> Badia Padel Tour
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active border-bottom border-success border-2" aria-current="page" href="{{ route('home') }}">Inicio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('pistas.index') }}">Reservar Pista</a>
                    </li>
                </ul>
                <div class="d-flex">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/admin') }}" class="btn btn-outline-success">Ir al Panel Admin</a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-link text-decoration-none text-secondary me-2">Iniciar Sesión</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="btn btn-success">Registrarse</a>
                            @endif
                        @endauth
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <div class="hero-section text-center mb-5">
        <div class="container">
            <h1 class="display-4 fw-bold">Tu pista de pádel,<br>a un clic de distancia.</h1>
            <p class="lead mb-4 mx-auto" style="max-width: 700px;">
                Gestión profesional de complejos deportivos. Encuentra tu pista ideal, reserva al instante y juega sin preocupaciones.
            </p>
            <a href="{{ route('pistas.index') }}" class="btn btn-light btn-lg text-success fw-bold px-5">
                Ver Pistas Disponibles
            </a>
        </div>
    </div>

    <div class="container py-5">
        <div class="text-center mb-5">
            <h6 class="text-success text-uppercase fw-bold">Nuestras Instalaciones</h6>
            <h2 class="fw-bold">Elige dónde quieres jugar</h2>
            <p class="text-muted">Contamos con múltiples complejos equipados con las mejores pistas indoor y outdoor.</p>
        </div>

        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            @forelse($complejos as $complejo)
                <div class="col">
                    <div class="card h-100 shadow-sm border-0 hover-shadow">
                        <div class="card-img-top-placeholder text-secondary">
                            <i class="bi bi-building"></i>
                        </div>
                        
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h5 class="card-title fw-bold mb-0">{{ $complejo->nombre }}</h5>
                                @if($complejo->activo)
                                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill">Abierto</span>
                                @endif
                            </div>
                            <p class="card-text text-muted small mb-3">
                                <i class="bi bi-geo-alt-fill text-danger"></i> {{ $complejo->direccion }}
                            </p>
                            <p class="card-text text-secondary">
                                {{ $complejo->descripcion ?? 'Disfruta de nuestras instalaciones de primera calidad.' }}
                            </p>
                        </div>
                        <div class="card-footer bg-white border-0 pb-4 pt-0">
                            <a href="{{ route('pistas.index') }}" class="btn btn-outline-success w-100">
                                Ver Pistas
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

    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container text-center">
            <p class="mb-0 text-white-50">
                &copy; {{ date('Y') }} Badia Padel Tour. Proyecto RA5-RA6.
            </p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>