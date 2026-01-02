@extends('layouts.base')

@section('title', $producto->nombre . ' - Badia Padel Tour')

@section('content')
<div class="container py-5">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('tienda.index') }}">Tienda</a></li>
            <li class="breadcrumb-item"><a href="{{ route('tienda.productos') }}">Productos</a></li>
            @if($producto->categoria)
                <li class="breadcrumb-item"><a href="{{ route('tienda.productos', ['categoria' => $producto->categoria_id]) }}">{{ $producto->categoria->nombre }}</a></li>
            @endif
            <li class="breadcrumb-item active">{{ $producto->nombre }}</li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-md-6 mb-4">
            @if($producto->imagen)
                <img src="{{ $producto->imagen }}" 
                     class="img-fluid rounded shadow" 
                     alt="{{ $producto->nombre }}"
                     onerror="this.src='https://images.unsplash.com/photo-1626224583764-f87db24ac4ea?w=800&h=800&fit=crop'">
            @else
                <div class="bg-secondary rounded shadow d-flex align-items-center justify-content-center" style="height: 500px;">
                    <i class="bi bi-image text-white" style="font-size: 5rem;"></i>
                </div>
            @endif
        </div>

        <div class="col-md-6">
            @if($producto->novedad)
                <span class="badge bg-danger mb-2">NUEVO</span>
            @endif
            @if($producto->destacado)
                <span class="badge bg-warning text-dark mb-2">DESTACADO</span>
            @endif

            @if($producto->categoria)
                <p class="text-muted text-uppercase small mb-2">{{ $producto->categoria->nombre }}</p>
            @endif

            <h1 class="mb-3">{{ $producto->nombre }}</h1>
            <h3 class="text-primary mb-4">{{ number_format($producto->precio, 2) }} €</h3>

            <div class="mb-4">
                <h5>Descripción</h5>
                <p class="text-muted">{{ $producto->descripcion }}</p>
            </div>

            <!-- Selector de Tallas (para ropa y calzado) -->
            @if($producto->categoria && in_array($producto->categoria->slug, ['ropa', 'calzado']))
                <div class="mb-4">
                    <label class="form-label"><strong><i class="bi bi-rulers me-2"></i>Selecciona tu talla:</strong></label>
                    <select class="form-select form-select-lg" id="tallaSelector" required>
                        <option value="">Elige una talla...</option>
                        @if($producto->categoria->slug === 'calzado')
                            @for($i = 36; $i <= 47; $i++)
                                <option value="{{ $i }}" 
                                    @auth 
                                        {{ auth()->user()->talla_pie == $i ? 'selected' : '' }}
                                    @endauth>
                                    {{ $i }} EU
                                    @auth
                                        @if(auth()->user()->talla_pie == $i)
                                            (Tu talla)
                                        @endif
                                    @endauth
                                </option>
                            @endfor
                        @elseif($producto->categoria->slug === 'ropa')
                            @foreach(['XS', 'S', 'M', 'L', 'XL', 'XXL'] as $talla)
                                <option value="{{ $talla }}"
                                    @auth
                                        {{ auth()->user()->talla_camiseta == $talla ? 'selected' : '' }}
                                    @endauth>
                                    {{ $talla }}
                                    @auth
                                        @if(auth()->user()->talla_camiseta == $talla)
                                            (Tu talla)
                                        @endif
                                    @endauth
                                </option>
                            @endforeach
                        @endif
                    </select>
                    <div class="form-text">
                        <i class="bi bi-info-circle me-1"></i>
                        @auth
                            @if(!auth()->user()->talla_pie && $producto->categoria->slug === 'calzado')
                                <a href="{{ route('profile.show') }}#medidas">Completa tu perfil</a> para recomendaciones personalizadas
                            @elseif(!auth()->user()->talla_camiseta && $producto->categoria->slug === 'ropa')
                                <a href="{{ route('profile.show') }}#medidas">Completa tu perfil</a> para recomendaciones personalizadas
                            @endif
                        @else
                            <a href="{{ route('login') }}">Inicia sesión</a> para recomendaciones personalizadas
                        @endauth
                        | <a href="{{ route('guias.index') }}#size-guides" target="_blank">Ver guía de tallas</a>
                    </div>
                </div>
            @endif

            <!-- Recomendaciones basadas en nivel (solo para palas) -->
            @if($producto->categoria && $producto->categoria->slug === 'palas')
                @auth
                    @if(auth()->user()->nivel_juego)
                        <div class="alert alert-info mb-4">
                            <h6 class="mb-2"><i class="bi bi-lightbulb me-2"></i>Recomendación para tu nivel ({{ ucfirst(auth()->user()->nivel_juego) }}):</h6>
                            <p class="small mb-0">
                                @if(auth()->user()->nivel_juego === 'principiante')
                                    @if(str_contains(strtolower($producto->nombre), 'wilson') || str_contains(strtolower($producto->descripcion), 'control'))
                                        <i class="bi bi-check-circle-fill text-success me-1"></i>✓ Excelente elección para principiantes
                                    @else
                                        <i class="bi bi-exclamation-circle-fill text-warning me-1"></i>Esta pala es más recomendable para nivel intermedio o avanzado
                                    @endif
                                @elseif(auth()->user()->nivel_juego === 'intermedio')
                                    @if(str_contains(strtolower($producto->descripcion), 'lágrima') || str_contains(strtolower($producto->descripcion), 'híbrida'))
                                        <i class="bi bi-check-circle-fill text-success me-1"></i>✓ Perfecta para tu nivel de juego
                                    @endif
                                @elseif(auth()->user()->nivel_juego === 'avanzado' || auth()->user()->nivel_juego === 'profesional')
                                    @if(str_contains(strtolower($producto->descripcion), 'diamante') || str_contains(strtolower($producto->descripcion), 'potencia'))
                                        <i class="bi bi-check-circle-fill text-success me-1"></i>✓ Ideal para jugadores avanzados
                                    @endif
                                @endif
                            </p>
                        </div>
                    @else
                        <div class="alert alert-secondary mb-4">
                            <i class="bi bi-info-circle me-2"></i>
                            <a href="{{ route('profile.show') }}#medidas">Completa tu perfil</a> para recibir recomendaciones personalizadas
                        </div>
                    @endif
                @endauth
            @endif

            <div class="mb-4">
                <div class="d-flex align-items-center gap-3">
                    <div>
                        <strong>Stock disponible:</strong>
                        <span class="badge {{ $producto->stock > 10 ? 'bg-success' : ($producto->stock > 0 ? 'bg-warning' : 'bg-danger') }}">
                            @if($producto->stock > 10)
                                <i class="bi bi-check-circle me-1"></i>Disponible ({{ $producto->stock }} unidades)
                            @elseif($producto->stock > 0)
                                <i class="bi bi-exclamation-triangle me-1"></i>Últimas unidades ({{ $producto->stock }})
                            @else
                                <i class="bi bi-x-circle me-1"></i>Agotado
                            @endif
                        </span>
                    </div>
                </div>
            </div>

            <div class="d-flex gap-2 mb-4">
                @if($producto->stock > 0)
                    <button onclick="addToCart()" class="btn btn-primary btn-lg flex-grow-1" id="addToCartBtn">
                        <i class="bi bi-cart-plus"></i> Añadir al Carrito
                    </button>
                @else
                    <button class="btn btn-secondary btn-lg flex-grow-1" disabled>Sin Stock</button>
                @endif
                <a href="{{ route('tienda.productos') }}" class="btn btn-outline-secondary btn-lg">
                    <i class="bi bi-arrow-left"></i>
                </a>
            </div>

            <div class="border-top pt-3">
                <small class="text-muted">
                    <i class="bi bi-truck"></i> Envío gratuito en pedidos superiores a 50€<br>
                    <i class="bi bi-shield-check"></i> Garantía oficial de fabricante<br>
                    <i class="bi bi-arrow-clockwise"></i> Devoluciones en 30 días
                </small>
            </div>
        </div>
    </div>

    <!-- Productos Relacionados -->
    @if($relacionados->count() > 0)
        <div class="mt-5">
            <h3 class="mb-4"><i class="bi bi-star me-2"></i>Productos Relacionados</h3>
            <div class="row g-4">
                @foreach($relacionados as $rel)
                    <div class="col-md-3">
                        <div class="card h-100 shadow-sm">
                            <div class="position-relative overflow-hidden" style="height: 200px;">
                                <img src="{{ $rel->imagen }}" 
                                     class="card-img-top" 
                                     alt="{{ $rel->nombre }}" 
                                     style="object-fit: cover; height: 100%;"
                                     onerror="this.src='https://images.unsplash.com/photo-1622163642998-1ea32b0bbc67?w=400&h=400&fit=crop'">
                                @if($rel->novedad)
                                    <span class="position-absolute top-0 start-0 badge bg-danger m-2">NUEVO</span>
                                @endif
                                @if($rel->destacado)
                                    <span class="position-absolute top-0 end-0 badge bg-warning text-dark m-2">TOP</span>
                                @endif
                            </div>
                            <div class="card-body">
                                <h6 class="card-title">{{ Str::limit($rel->nombre, 40) }}</h6>
                                <p class="text-primary mb-2"><strong>{{ number_format($rel->precio, 2) }} €</strong></p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="text-muted">
                                        @if($rel->stock > 10)
                                            <i class="bi bi-check-circle text-success"></i> Disponible
                                        @elseif($rel->stock > 0)
                                            <i class="bi bi-exclamation-circle text-warning"></i> Pocas unidades
                                        @else
                                            <i class="bi bi-x-circle text-danger"></i> Agotado
                                        @endif
                                    </small>
                                </div>
                                <a href="{{ route('tienda.producto', $rel->id) }}" class="btn btn-outline-primary btn-sm w-100 mt-2">
                                    Ver Detalles
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
    function addToCart() {
        const tallaSelector = document.getElementById('tallaSelector');
        
        // Verificar si se requiere talla y si está seleccionada
        if (tallaSelector) {
            const tallaSeleccionada = tallaSelector.value;
            if (!tallaSeleccionada) {
                alert('Por favor, selecciona una talla antes de añadir al carrito');
                tallaSelector.focus();
                return;
            }
            // Aquí podrías guardar la talla en la sesión si lo necesitas
            console.log('Talla seleccionada:', tallaSeleccionada);
        }
        
        // Redirigir a añadir al carrito
        window.location.href = '{{ route("tienda.carrito.add", $producto->id) }}';
    }
    
    // Mostrar tooltip al pasar sobre el botón si no hay talla seleccionada
    document.addEventListener('DOMContentLoaded', function() {
        const addBtn = document.getElementById('addToCartBtn');
        const tallaSelector = document.getElementById('tallaSelector');
        
        if (addBtn && tallaSelector) {
            addBtn.addEventListener('mouseenter', function() {
                if (!tallaSelector.value) {
                    this.setAttribute('title', 'Selecciona una talla primero');
                }
            });
        }
    });
</script>
@endsection
