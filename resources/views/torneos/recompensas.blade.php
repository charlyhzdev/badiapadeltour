<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Recompensas - Badia Padel Tour</title>
    <link rel="icon" href="/favicon.png">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root { --electric: #c9ff00; --black: #0f0f0f; --dark-green: #4a5d2f; }
        * { box-sizing: border-box; }
        body { margin: 0; font-family: 'Gopher', 'Inter', sans-serif; color: #fff; background: #0f0f0f; }
        .container { width: min(1200px, calc(100% - 96px)); margin: 0 auto; }
        
        .recompensas-section { padding: 80px 0 60px; }
        .recompensas-header { text-align: center; margin-bottom: 48px; }
        .recompensas-title { margin: 0 0 16px; font-size: 56px; color: var(--electric); font-weight: 800; }
        .recompensas-subtitle { margin: 0; font-size: 18px; color: #999; font-weight: 600; }
        
        .user-points-card { background: var(--dark-green); border-radius: 12px; padding: 24px; text-align: center; margin-bottom: 40px; }
        .user-points-label { margin: 0 0 8px; font-size: 14px; color: #ccc; text-transform: uppercase; font-weight: 700; }
        .user-points-value { margin: 0; font-size: 48px; color: var(--electric); font-weight: 800; }
        
        .recompensas-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; }
        .recompensa-card { background: #1a1a1a; border-radius: 14px; overflow: hidden; transition: transform 0.3s, box-shadow 0.3s; }
        .recompensa-card:hover { transform: translateY(-4px); box-shadow: 0 16px 40px rgba(201, 255, 0, 0.2); }
        
        .recompensa-icon { width: 100%; height: 180px; background: #222; display: flex; align-items: center; justify-content: center; font-size: 64px; }
        .recompensa-body { padding: 20px; }
        .recompensa-name { margin: 0 0 8px; font-size: 18px; font-weight: 800; color: #fff; }
        .recompensa-desc { margin: 0 0 16px; font-size: 14px; color: #999; line-height: 1.5; }
        .recompensa-cost { margin: 0 0 16px; font-size: 24px; color: var(--electric); font-weight: 800; }
        .recompensa-btn { background: var(--electric); color: #000; border: none; border-radius: 8px; padding: 12px 0; font-weight: 800; font-size: 13px; width: 100%; text-transform: uppercase; cursor: pointer; transition: background 0.2s; }
        .recompensa-btn:hover { background: #b8ee00; }
        .recompensa-btn.disabled { background: #3a3a3a; color: #666; cursor: not-allowed; }
        
        .alert { padding: 14px 18px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; font-weight: 600; }
        .alert-success { background: rgba(74, 222, 128, 0.1); color: #4ade80; border: 2px solid #4ade80; }
        .alert-error { background: rgba(239, 68, 68, 0.1); color: #ef4444; border: 2px solid #ef4444; }
        
        @media (max-width: 960px) {
            .recompensas-grid { grid-template-columns: repeat(2, 1fr); }
            .recompensas-title { font-size: 42px; }
        }
        
        @media (max-width: 640px) {
            .container { width: calc(100% - 48px); }
            .recompensas-grid { grid-template-columns: 1fr; }
            .recompensas-title { font-size: 36px; }
        }
    </style>
</head>
<body>
    @include('components.header')

    <section class="recompensas-section">
        <div class="container">
            <div class="recompensas-header">
                <h1 class="recompensas-title">🎁 Recompensas</h1>
                <p class="recompensas-subtitle">Canjea tus puntos por descuentos y premios exclusivos</p>
            </div>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif

            @auth
                <div class="user-points-card">
                    <p class="user-points-label">Tus Puntos Disponibles</p>
                    <p class="user-points-value">{{ number_format($userPuntos, 0) }}</p>
                </div>
            @endauth

            <div class="recompensas-grid">
                @forelse($recompensas as $recompensa)
                    <div class="recompensa-card">
                        <div class="recompensa-icon">
                            @if($recompensa->tipo === 'Descuento')
                                🎟️
                            @elseif($recompensa->tipo === 'Producto')
                                🎁
                            @else
                                🆓
                            @endif
                        </div>
                        <div class="recompensa-body">
                            <h3 class="recompensa-name">{{ $recompensa->nombre }}</h3>
                            <p class="recompensa-desc">{{ $recompensa->descripcion }}</p>
                            <p class="recompensa-cost">{{ number_format($recompensa->costo_puntos, 0) }} pts</p>
                            
                            @auth
                                @if($userPuntos >= $recompensa->costo_puntos && $recompensa->estaDisponible())
                                    <form action="{{ route('torneos.canjear', $recompensa->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="recompensa-btn">Canjear</button>
                                    </form>
                                @else
                                    <button class="recompensa-btn disabled" disabled>
                                        @if(!$recompensa->estaDisponible())
                                            No Disponible
                                        @else
                                            Puntos Insuficientes
                                        @endif
                                    </button>
                                @endif
                            @else
                                <a href="{{ route('login') }}" class="recompensa-btn" style="display: block; text-align: center; text-decoration: none; line-height: 1.5;">
                                    Iniciar Sesión
                                </a>
                            @endauth
                        </div>
                    </div>
                @empty
                    <div style="grid-column: 1 / -1; text-align: center; padding: 60px 20px;">
                        <p style="font-size: 24px; color: #666; margin: 0;">No hay recompensas disponibles</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    @include('components.footer')
</body>
</html>
