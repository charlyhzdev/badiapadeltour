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
                    <a class="nav-link" href="{{ route('home') }}">Inicio</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('complejos.index') }}">Complejos</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('pistas.index') }}">Pistas</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('tienda.index') }}">Tienda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('guias.index') }}">
                        <i class="bi bi-book me-1"></i>Guías
                    </a>
                </li>
            </ul>

            <div class="d-flex align-items-center">
                <!-- Carrito -->
                <a href="{{ route('tienda.carrito') }}" class="btn btn-link text-white me-2 position-relative">
                    <i class="bi bi-cart3" style="font-size: 1.5rem;"></i>
                    @if(session('carrito') && count(session('carrito')) > 0)
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            {{ count(session('carrito')) }}
                        </span>
                    @endif
                </a>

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
