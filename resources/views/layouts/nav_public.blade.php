<nav class="navbar navbar-expand-lg navbar-dark shadow-sm" style="background-color: #000000;">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
            <img src="{{ url('/images/LogoPositivo.png') }}" alt="Logo" style="height:40px;" onerror="this.style.display='none'">
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain" aria-controls="navMain" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navMain">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active text-primary' : '' }}" href="{{ route('home') }}">
                        <i class="bi bi-house me-1"></i>Inicio
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('complejos.*') ? 'active text-primary' : '' }}" href="{{ route('complejos.index') }}">
                        <i class="bi bi-building me-1"></i>Complejos
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('pistas.*') ? 'active text-primary' : '' }}" href="{{ route('pistas.index') }}">
                        <i class="bi bi-grid-3x3 me-1"></i>Pistas
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('tienda.*') ? 'active text-primary' : '' }}" href="{{ route('tienda.index') }}">
                        <i class="bi bi-shop me-1"></i>Tienda
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('guias.*') ? 'active text-primary' : '' }}" href="{{ route('guias.index') }}">
                        <i class="bi bi-book me-1"></i>Guías
                    </a>
                </li>
            </ul>

            <div class="d-flex align-items-center gap-2">
                <!-- Carrito solo en páginas de tienda -->
                @if(request()->routeIs('tienda.*'))
                    <a href="{{ route('tienda.carrito') }}" class="btn btn-outline-light position-relative" title="Ver Carrito">
                        <i class="bi bi-cart3 me-1"></i>Carrito
                        @php
                            $carrito = session()->get('carrito', []);
                            $totalItems = 0;
                            foreach($carrito as $item) {
                                $totalItems += $item['cantidad'] ?? 1;
                            }
                        @endphp
                        @if($totalItems > 0)
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.7rem;">
                                {{ $totalItems }}
                            </span>
                        @endif
                    </a>
                @endif

                @if (Route::has('login'))
                        @auth
                        <div class="dropdown">
                            <button class="btn btn-outline-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle me-1"></i>{{ auth()->user()->name }}
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="{{ route('profile.show') }}"><i class="bi bi-person me-2"></i>Mi Perfil</a></li>
                                <li><a class="dropdown-item" href="{{ url('/dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="bi bi-box-arrow-right me-2"></i>Cerrar Sesión
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-link text-decoration-none text-white me-2">Iniciar Sesión</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn btn-outline-light">Registrarse</a>
                        @endif
                    @endauth
                @endif
            </div>
        </div>
    </div>
</nav>
