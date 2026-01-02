@extends('layouts.base')

@section('title', 'Mi Perfil - Badia Padel Tour')

@section('content')
<div class="container py-5">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3 mb-4">
            <div class="card">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <i class="bi bi-person-circle" style="font-size: 4rem; color: #000bff;"></i>
                    </div>
                    <h5>{{ auth()->user()->name }}</h5>
                    <p class="text-muted small">{{ auth()->user()->email }}</p>
                </div>
                <div class="list-group list-group-flush">
                    <a href="#datos-personales" class="list-group-item list-group-item-action active">
                        <i class="bi bi-person me-2"></i>Datos Personales
                    </a>
                    <a href="#medidas" class="list-group-item list-group-item-action">
                        <i class="bi bi-rulers me-2"></i>Mis Medidas
                    </a>
                    <a href="#pedidos" class="list-group-item list-group-item-action">
                        <i class="bi bi-box-seam me-2"></i>Mis Pedidos
                    </a>
                    <a href="#reservas" class="list-group-item list-group-item-action">
                        <i class="bi bi-calendar-check me-2"></i>Mis Reservas
                    </a>
                    <a href="#seguridad" class="list-group-item list-group-item-action">
                        <i class="bi bi-shield-lock me-2"></i>Seguridad
                    </a>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-md-9">
            <!-- Datos Personales -->
            <div id="datos-personales" class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-person me-2"></i>Datos Personales</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('profile.update') }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nombre</label>
                                <input type="text" name="name" class="form-control" value="{{ auth()->user()->name }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" value="{{ auth()->user()->email }}" required>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-2"></i>Guardar Cambios
                        </button>
                    </form>
                </div>
            </div>

            <!-- Mis Medidas -->
            <div id="medidas" class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-rulers me-2"></i>Mis Medidas Deportivas</h5>
                    <span class="badge bg-info">Recomendaciones personalizadas</span>
                </div>
                <div class="card-body">
                    <div class="alert alert-info mb-4">
                        <i class="bi bi-info-circle me-2"></i>
                        Completa tus medidas para recibir recomendaciones personalizadas de productos y tallas.
                    </div>

                    <form action="{{ route('profile.update-medidas') }}" method="POST">
                        @csrf
                        @method('PATCH')
                        
                        <div class="row">
                            <!-- Tallas -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label"><i class="bi bi-shoe-fill me-1"></i>Talla de Pie (EU)</label>
                                <select name="talla_pie" class="form-select">
                                    <option value="">Selecciona...</option>
                                    @for($i = 35; $i <= 48; $i++)
                                        <option value="{{ $i }}" {{ auth()->user()->talla_pie == $i ? 'selected' : '' }}>{{ $i }}</option>
                                    @endfor
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label"><i class="bi bi-person-square me-1"></i>Talla de Camiseta</label>
                                <select name="talla_camiseta" class="form-select">
                                    <option value="">Selecciona...</option>
                                    <option value="XS" {{ auth()->user()->talla_camiseta == 'XS' ? 'selected' : '' }}>XS</option>
                                    <option value="S" {{ auth()->user()->talla_camiseta == 'S' ? 'selected' : '' }}>S</option>
                                    <option value="M" {{ auth()->user()->talla_camiseta == 'M' ? 'selected' : '' }}>M</option>
                                    <option value="L" {{ auth()->user()->talla_camiseta == 'L' ? 'selected' : '' }}>L</option>
                                    <option value="XL" {{ auth()->user()->talla_camiseta == 'XL' ? 'selected' : '' }}>XL</option>
                                    <option value="XXL" {{ auth()->user()->talla_camiseta == 'XXL' ? 'selected' : '' }}>XXL</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label"><i class="bi bi-file-person me-1"></i>Talla de Pantalón</label>
                                <select name="talla_pantalon" class="form-select">
                                    <option value="">Selecciona...</option>
                                    <option value="XS" {{ auth()->user()->talla_pantalon == 'XS' ? 'selected' : '' }}>XS</option>
                                    <option value="S" {{ auth()->user()->talla_pantalon == 'S' ? 'selected' : '' }}>S</option>
                                    <option value="M" {{ auth()->user()->talla_pantalon == 'M' ? 'selected' : '' }}>M</option>
                                    <option value="L" {{ auth()->user()->talla_pantalon == 'L' ? 'selected' : '' }}>L</option>
                                    <option value="XL" {{ auth()->user()->talla_pantalon == 'XL' ? 'selected' : '' }}>XL</option>
                                    <option value="XXL" {{ auth()->user()->talla_pantalon == 'XXL' ? 'selected' : '' }}>XXL</option>
                                </select>
                            </div>

                            <!-- Físicas -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label"><i class="bi bi-arrows-vertical me-1"></i>Altura (cm)</label>
                                <input type="number" name="altura" class="form-control" value="{{ auth()->user()->altura }}" step="0.01" min="120" max="250" placeholder="Ej: 175">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label"><i class="bi bi-activity me-1"></i>Peso (kg)</label>
                                <input type="number" name="peso" class="form-control" value="{{ auth()->user()->peso }}" step="0.01" min="30" max="200" placeholder="Ej: 70">
                            </div>

                            <!-- Nivel de Juego -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label"><i class="bi bi-trophy me-1"></i>Nivel de Juego</label>
                                <select name="nivel_juego" class="form-select">
                                    <option value="">Selecciona...</option>
                                    <option value="principiante" {{ auth()->user()->nivel_juego == 'principiante' ? 'selected' : '' }}>Principiante</option>
                                    <option value="intermedio" {{ auth()->user()->nivel_juego == 'intermedio' ? 'selected' : '' }}>Intermedio</option>
                                    <option value="avanzado" {{ auth()->user()->nivel_juego == 'avanzado' ? 'selected' : '' }}>Avanzado</option>
                                    <option value="profesional" {{ auth()->user()->nivel_juego == 'profesional' ? 'selected' : '' }}>Profesional</option>
                                </select>
                                <div class="form-text">
                                    <strong>Principiante:</strong> < 1 año jugando | 
                                    <strong>Intermedio:</strong> 1-3 años | 
                                    <strong>Avanzado:</strong> 3+ años | 
                                    <strong>Profesional:</strong> Competición
                                </div>
                            </div>

                            <!-- Mano Dominante -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label"><i class="bi bi-hand-index me-1"></i>Mano Dominante</label>
                                <select name="mano_dominante" class="form-select">
                                    <option value="">Selecciona...</option>
                                    <option value="diestra" {{ auth()->user()->mano_dominante == 'diestra' ? 'selected' : '' }}>Diestra</option>
                                    <option value="zurda" {{ auth()->user()->mano_dominante == 'zurda' ? 'selected' : '' }}>Zurda</option>
                                </select>
                            </div>
                        </div>

                        <!-- Recomendaciones basadas en perfil -->
                        @if(auth()->user()->nivel_juego)
                        <div class="alert alert-success mt-3">
                            <h6><i class="bi bi-lightbulb me-2"></i>Recomendaciones para tu nivel:</h6>
                            @if(auth()->user()->nivel_juego == 'principiante')
                                <p class="mb-0 small">Te recomendamos palas de <strong>forma redonda</strong> con <strong>balance bajo</strong> para máximo control y un punto dulce amplio.</p>
                            @elseif(auth()->user()->nivel_juego == 'intermedio')
                                <p class="mb-0 small">Palas de <strong>forma lágrima</strong> con <strong>balance medio</strong> te darán versatilidad entre potencia y control.</p>
                            @elseif(auth()->user()->nivel_juego == 'avanzado')
                                <p class="mb-0 small">Palas de <strong>forma diamante</strong> con materiales de <strong>carbono</strong> para máxima potencia.</p>
                            @else
                                <p class="mb-0 small">Busca palas con tecnologías premium como <strong>grafeno o kevlar</strong> y personaliza tu equipamiento.</p>
                            @endif
                        </div>
                        @endif

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-2"></i>Guardar Medidas
                        </button>
                    </form>
                </div>
            </div>

            <!-- Mis Pedidos -->
            <div id="pedidos" class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-box-seam me-2"></i>Mis Pedidos</h5>
                </div>
                <div class="card-body">
                    @if($pedidos->count() > 0)
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Pedido #</th>
                                        <th>Fecha</th>
                                        <th>Estado</th>
                                        <th>Total</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($pedidos as $pedido)
                                    <tr>
                                        <td><strong>#{{ $pedido->id }}</strong></td>
                                        <td>{{ $pedido->created_at->format('d/m/Y') }}</td>
                                        <td>
                                            @if($pedido->estado == 'pendiente')
                                                <span class="badge bg-warning">Pendiente</span>
                                            @elseif($pedido->estado == 'procesando')
                                                <span class="badge bg-info">Procesando</span>
                                            @elseif($pedido->estado == 'enviado')
                                                <span class="badge bg-primary">Enviado</span>
                                            @elseif($pedido->estado == 'entregado')
                                                <span class="badge bg-success">Entregado</span>
                                            @else
                                                <span class="badge bg-danger">Cancelado</span>
                                            @endif
                                        </td>
                                        <td><strong>{{ number_format($pedido->total, 2) }}€</strong></td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#pedidoModal{{ $pedido->id }}">
                                                <i class="bi bi-eye"></i> Ver
                                            </button>
                                        </td>
                                    </tr>

                                    <!-- Modal Detalle Pedido -->
                                    <div class="modal fade" id="pedidoModal{{ $pedido->id }}" tabindex="-1">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Detalle Pedido #{{ $pedido->id }}</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="row mb-3">
                                                        <div class="col-6">
                                                            <strong>Fecha:</strong> {{ $pedido->created_at->format('d/m/Y H:i') }}
                                                        </div>
                                                        <div class="col-6">
                                                            <strong>Estado:</strong> 
                                                            @if($pedido->estado == 'pendiente')
                                                                <span class="badge bg-warning">Pendiente</span>
                                                            @elseif($pedido->estado == 'procesando')
                                                                <span class="badge bg-info">Procesando</span>
                                                            @elseif($pedido->estado == 'enviado')
                                                                <span class="badge bg-primary">Enviado</span>
                                                            @elseif($pedido->estado == 'entregado')
                                                                <span class="badge bg-success">Entregado</span>
                                                            @else
                                                                <span class="badge bg-danger">Cancelado</span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                    <h6>Productos:</h6>
                                                    <div class="table-responsive">
                                                        <table class="table table-sm">
                                                            <thead>
                                                                <tr>
                                                                    <th>Producto</th>
                                                                    <th>Cantidad</th>
                                                                    <th>Precio</th>
                                                                    <th>Subtotal</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @foreach($pedido->detalles as $detalle)
                                                                <tr>
                                                                    <td>{{ $detalle->producto->nombre }}</td>
                                                                    <td>{{ $detalle->cantidad }}</td>
                                                                    <td>{{ number_format($detalle->precio, 2) }}€</td>
                                                                    <td>{{ number_format($detalle->cantidad * $detalle->precio, 2) }}€</td>
                                                                </tr>
                                                                @endforeach
                                                            </tbody>
                                                            <tfoot>
                                                                <tr>
                                                                    <td colspan="3" class="text-end"><strong>Total:</strong></td>
                                                                    <td><strong>{{ number_format($pedido->total, 2) }}€</strong></td>
                                                                </tr>
                                                            </tfoot>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="bi bi-inbox" style="font-size: 3rem; color: #ccc;"></i>
                            <p class="text-muted mt-3">No tienes pedidos todavía</p>
                            <a href="{{ route('tienda.productos') }}" class="btn btn-primary">
                                <i class="bi bi-shop me-2"></i>Ir a la Tienda
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Mis Reservas -->
            <div id="reservas" class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-calendar-check me-2"></i>Mis Reservas</h5>
                </div>
                <div class="card-body">
                    @if($reservas->count() > 0)
                        <div class="row">
                            @foreach($reservas as $reserva)
                            <div class="col-md-6 mb-3">
                                <div class="card">
                                    <div class="card-body">
                                        <h6>{{ $reserva->pista->nombre }}</h6>
                                        <p class="text-muted small mb-2">{{ $reserva->pista->complejo->nombre }}</p>
                                        <p class="mb-1"><i class="bi bi-calendar3 me-2"></i>{{ \Carbon\Carbon::parse($reserva->fecha)->format('d/m/Y') }}</p>
                                        <p class="mb-1"><i class="bi bi-clock me-2"></i>{{ $reserva->hora_inicio }} - {{ $reserva->hora_fin }}</p>
                                        <span class="badge {{ $reserva->estado == 'confirmada' ? 'bg-success' : 'bg-warning' }}">
                                            {{ ucfirst($reserva->estado) }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="bi bi-calendar-x" style="font-size: 3rem; color: #ccc;"></i>
                            <p class="text-muted mt-3">No tienes reservas</p>
                            <a href="{{ route('complejos') }}" class="btn btn-primary">
                                <i class="bi bi-calendar-plus me-2"></i>Hacer Reserva
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Seguridad -->
            <div id="seguridad" class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-shield-lock me-2"></i>Seguridad</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('password.update') }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label class="form-label">Contraseña Actual</label>
                            <input type="password" name="current_password" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nueva Contraseña</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Confirmar Nueva Contraseña</label>
                            <input type="password" name="password_confirmation" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-key me-2"></i>Cambiar Contraseña
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Smooth scroll para navegación lateral
    document.querySelectorAll('.list-group-item').forEach(item => {
        item.addEventListener('click', function(e) {
            e.preventDefault();
            document.querySelectorAll('.list-group-item').forEach(i => i.classList.remove('active'));
            this.classList.add('active');
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });
</script>
@endsection
