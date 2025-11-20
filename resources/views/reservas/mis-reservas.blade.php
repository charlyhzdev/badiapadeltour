@extends('layouts.base')

@section('title', 'Mis reservas - Badia Padel Tour')

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h3">Mis Reservas</h1>
            <p class="text-muted">Aquí están todas tus reservas de pádel</p>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('pistas.index') }}" class="btn btn-outline-primary">
                Hacer nueva reserva
            </a>
        </div>
    </div>

    @if($reservas->count() > 0)
        <div class="row">
            @foreach($reservas as $reserva)
                <div class="col-md-6 mb-4">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <div class="row align-items-center mb-3">
                                <div class="col">
                                    <h5 class="card-title mb-1">
                                        {{ $reserva->pista->nombre }}
                                    </h5>
                                    <small class="text-muted">
                                        {{ $reserva->pista->complejo->nombre }}
                                    </small>
                                </div>
                                <div class="col-auto">
                                    @if($reserva->estado === 'pendiente')
                                        <span class="badge bg-warning">Pendiente</span>
                                    @elseif($reserva->estado === 'confirmada')
                                        <span class="badge bg-success">Confirmada</span>
                                    @elseif($reserva->estado === 'completada')
                                        <span class="badge bg-info">Completada</span>
                                    @else
                                        <span class="badge bg-danger">{{ ucfirst($reserva->estado) }}</span>
                                    @endif
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <small class="text-muted d-block">Fecha</small>
                                    <p class="lead">
                                        📅 {{ \Carbon\Carbon::parse($reserva->fecha_reserva)->format('d/m/Y') }}
                                    </p>
                                </div>
                                <div class="col-md-6">
                                    <small class="text-muted d-block">Hora</small>
                                    <p class="lead">
                                        🕐 {{ $reserva->hora_inicio }} - {{ $reserva->hora_fin }}
                                    </p>
                                </div>
                            </div>

                            <hr>

                            <div class="row">
                                <div class="col-md-6">
                                    <small class="text-muted">Tipo de pista</small>
                                    <p>{{ ucfirst($reserva->pista->tipo) }}</p>
                                </div>
                                <div class="col-md-6">
                                    <small class="text-muted">Precio total</small>
                                    <p class="text-success lead">
                                        €{{ number_format($reserva->precio_total, 2) }}
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer bg-light">
                            <small class="text-muted">
                                Reservado el {{ $reserva->created_at->format('d/m/Y H:i') }}
                            </small>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="alert alert-info" role="alert">
            <h4 class="alert-heading">No tienes reservas</h4>
            <p>Aún no has realizado ninguna reserva. ¡Haz tu primera reserva ahora!</p>
            <hr>
            <p class="mb-0">
                <a href="{{ route('pistas.index') }}" class="btn btn-sm btn-primary">
                    Ver pistas disponibles
                </a>
            </p>
        </div>
    @endif
</div>
@endsection
