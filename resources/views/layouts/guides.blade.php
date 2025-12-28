<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Guías y Consejos - Badia Padel Tour')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        .guide-accordion .accordion-button:not(.collapsed) {
            background-color: #000bff;
            color: white;
        }
        .guide-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .guide-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 11, 255, 0.15);
        }
        .size-guide-table th {
            background-color: #000bff;
            color: white;
        }
    </style>
</head>
<body class="bg-light">

    @include('layouts.nav_public')

    <main>
        @yield('content')
    </main>

    <footer class="text-white mt-5" style="background-color: #000000;">
        <div class="container py-4">
            <div class="row">
                <div class="col-md-4">
                    <h5>Badia Padel Tour</h5>
                    <p class="small">Tu tienda especializada en pádel</p>
                </div>
                <div class="col-md-4">
                    <h6>Enlaces útiles</h6>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('home') }}" class="text-white-50 text-decoration-none">Inicio</a></li>
                        <li><a href="{{ route('guias.index') }}" class="text-white-50 text-decoration-none">Guías</a></li>
                        <li><a href="{{ route('tienda.productos') }}" class="text-white-50 text-decoration-none">Tienda</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h6>Contacto</h6>
                    <p class="small text-white-50">info@badiapadeltour.com</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>
