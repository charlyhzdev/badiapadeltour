<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ranking Global - Badia Padel Tour</title>
    <link rel="icon" href="/favicon.png">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root { --electric: #c9ff00; --black: #0f0f0f; --dark-green: #4a5d2f; }
        * { box-sizing: border-box; }
        body { margin: 0; font-family: 'Gopher', 'Inter', sans-serif; color: #fff; background: #0f0f0f; }
        .container { width: min(1200px, calc(100% - 96px)); margin: 0 auto; }
        
        .ranking-section { padding: 80px 0 60px; }
        .ranking-header { text-align: center; margin-bottom: 48px; }
        .ranking-title { margin: 0 0 16px; font-size: 56px; color: var(--electric); font-weight: 800; }
        .ranking-subtitle { margin: 0; font-size: 18px; color: #999; font-weight: 600; }
        
        .points-info { background: #1a1a1a; border-radius: 12px; padding: 32px; margin-bottom: 40px; }
        .points-info-title { margin: 0 0 20px; font-size: 24px; color: var(--electric); font-weight: 800; text-align: center; }
        .points-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; }
        .points-item { text-align: center; padding: 16px; background: #222; border-radius: 8px; }
        .points-item-title { margin: 0 0 8px; font-size: 14px; color: #888; text-transform: uppercase; font-weight: 700; }
        .points-item-value { margin: 0; font-size: 24px; color: var(--electric); font-weight: 800; }
        
        .ranking-table-container { background: #1a1a1a; border-radius: 12px; overflow: hidden; }
        .ranking-table { width: 100%; border-collapse: collapse; }
        .ranking-table thead { background: #222; }
        .ranking-table th { padding: 18px 20px; text-align: left; font-size: 13px; color: #888; text-transform: uppercase; font-weight: 700; letter-spacing: 0.05em; }
        .ranking-table th.text-center { text-align: center; }
        .ranking-table th.text-right { text-align: right; }
        .ranking-table tbody tr { border-bottom: 1px solid #2a2a2a; transition: background 0.2s; }
        .ranking-table tbody tr:hover { background: #222; }
        .ranking-table td { padding: 20px; font-size: 15px; color: #fff; }
        
        .position-cell { text-align: center; font-weight: 800; font-size: 18px; }
        .position-medal { font-size: 24px; }
        
        .user-cell { display: flex; align-items: center; gap: 12px; }
        .user-avatar { width: 40px; height: 40px; border-radius: 50%; background: var(--dark-green); display: flex; align-items: center; justify-content: center; font-weight: 800; color: var(--electric); }
        .user-info { display: flex; flex-direction: column; }
        .user-name { font-weight: 700; color: #fff; }
        .user-meta { font-size: 12px; color: #888; }
        
        .points-cell { text-align: right; font-weight: 800; color: var(--electric); font-size: 18px; }
        .stats-cell { text-align: center; color: #ccc; }
        
        .current-user-row { background: rgba(201, 255, 0, 0.1) !important; }
        
        @media (max-width: 960px) {
            .ranking-title { font-size: 42px; }
            .ranking-table { font-size: 14px; }
            .ranking-table td { padding: 16px 12px; }
        }
        
        @media (max-width: 640px) {
            .container { width: calc(100% - 48px); }
            .ranking-title { font-size: 36px; }
            .ranking-table-container { overflow-x: auto; }
        }
    </style>
</head>
<body>
    @include('components.header')

    <section class="ranking-section">
        <div class="container">
            <div class="ranking-header">
                <h1 class="ranking-title">🏆 Ranking Global</h1>
                <p class="ranking-subtitle">Clasificación de los mejores jugadores de BPT</p>
            </div>

            <!-- Info sobre puntos -->
            <div class="points-info">
                <h2 class="points-info-title">¿Cómo ganar puntos?</h2>
                <div class="points-grid">
                    <div class="points-item">
                        <p class="points-item-title">🥇 1er Lugar</p>
                        <p class="points-item-value">100 pts</p>
                    </div>
                    <div class="points-item">
                        <p class="points-item-title">🥈 2do Lugar</p>
                        <p class="points-item-value">75 pts</p>
                    </div>
                    <div class="points-item">
                        <p class="points-item-title">🥉 3er Lugar</p>
                        <p class="points-item-value">50 pts</p>
                    </div>
                    <div class="points-item">
                        <p class="points-item-title">⚡ Participación</p>
                        <p class="points-item-value">25 pts</p>
                    </div>
                </div>
            </div>

            <!-- Tabla de ranking -->
            <div class="ranking-table-container">
                <table class="ranking-table">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 80px;">Posición</th>
                            <th>Jugador</th>
                            <th class="text-center">Torneos</th>
                            <th class="text-center">Victorias</th>
                            <th class="text-right">Puntos</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rankings as $ranking)
                            <tr class="{{ Auth::check() && $ranking->user_id == Auth::id() ? 'current-user-row' : '' }}">
                                <td class="position-cell">
                                    @if($ranking->posicion_global == 1)
                                        <span class="position-medal">🥇</span>
                                    @elseif($ranking->posicion_global == 2)
                                        <span class="position-medal">🥈</span>
                                    @elseif($ranking->posicion_global == 3)
                                        <span class="position-medal">🥉</span>
                                    @else
                                        {{ $ranking->posicion_global }}
                                    @endif
                                </td>
                                <td>
                                    <div class="user-cell">
                                        <div class="user-avatar">
                                            {{ strtoupper(substr($ranking->user->name, 0, 1)) }}
                                        </div>
                                        <div class="user-info">
                                            <span class="user-name">{{ $ranking->user->name }}</span>
                                            @if(Auth::check() && $ranking->user_id == Auth::id())
                                                <span class="user-meta">Tú</span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="stats-cell">{{ $ranking->torneos_jugados }}</td>
                                <td class="stats-cell">{{ $ranking->torneos_ganados }}</td>
                                <td class="points-cell">{{ number_format($ranking->puntos_totales, 0) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="text-align: center; padding: 40px; color: #666;">
                                    No hay datos de ranking disponibles
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Paginación -->
            @if($rankings->hasPages())
                <div style="margin-top: 32px;">
                    {{ $rankings->links() }}
                </div>
            @endif
        </div>
    </section>

    @include('components.footer')
</body>
</html>
