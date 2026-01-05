<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Perfil | {{ config('app.name', 'BPT') }}</title>
    <link rel="icon" href="/favicon.png">
    
    <!-- Fonts Gopher -->
    <style>
        @font-face {
            font-family: 'Gopher';
            src: url('/fonts/Gopher/Gopher-Regular.ttf') format('truetype');
            font-weight: normal;
            font-style: normal;
        }
        @font-face {
            font-family: 'Gopher';
            src: url('/fonts/Gopher/Gopher-Bold.ttf') format('truetype');
            font-weight: bold;
            font-style: normal;
        }
        
        body {
            font-family: 'Gopher', sans-serif;
            background-color: #111111;
            margin: 0;
            padding: 0;
            min-height: 100vh;
        }
        
        .perfil-container {
            max-width: 900px;
            margin: 0 auto;
            padding: 60px 24px;
        }
        
        .perfil-title {
            color: #C9FF00;
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 40px;
            letter-spacing: -0.02em;
            text-align: center;
        }
        
        .perfil-card {
            background-color: #1a1a1a;
            border: 1px solid #2a2a2a;
            border-radius: 16px;
            padding: 40px;
            margin-bottom: 24px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.3);
        }
        
        .card-title {
            color: #C9FF00;
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 24px;
            letter-spacing: -0.01em;
        }
        
        .perfil-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px 0;
            border-bottom: 1px solid #2a2a2a;
        }
        
        .perfil-row:last-child {
            border-bottom: none;
        }
        
        .perfil-label {
            color: #C9FF00;
            font-weight: 700;
            font-size: 1rem;
        }
        
        .perfil-value {
            color: #ffffff;
            font-size: 1rem;
            text-align: right;
        }
        
        .btn-primary {
            background-color: #C9FF00;
            color: #000000;
            padding: 14px 32px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 0.95rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            text-decoration: none;
            display: inline-block;
            transition: all 0.2s;
            border: none;
            cursor: pointer;
            margin-top: 16px;
        }
        
        .btn-primary:hover {
            opacity: 0.9;
            transform: translateY(-2px);
        }
        
        .btn-danger {
            background-color: transparent;
            color: #ff4444;
            padding: 14px 32px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 0.95rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            border: 2px solid #ff4444;
            cursor: pointer;
            transition: all 0.2s;
        }
        
        .btn-danger:hover {
            background-color: #ff4444;
            color: #ffffff;
        }
        
        @media (max-width: 768px) {
            .perfil-title {
                font-size: 2rem;
            }
            
            .perfil-card {
                padding: 24px;
            }
            
            .perfil-row {
                flex-direction: column;
                align-items: flex-start;
                gap: 8px;
            }
            
            .perfil-value {
                text-align: left;
            }
        }
    </style>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <x-header />

    <div class="perfil-container">
        <h1 class="perfil-title">Mi Perfil</h1>
        
        <!-- Información del Perfil -->
        <div class="perfil-card">
            <h2 class="card-title">Información Personal</h2>
            
            <div class="perfil-row">
                <span class="perfil-label">Nombre:</span>
                <span class="perfil-value">{{ Auth::user()->name }}</span>
            </div>
            
            <div class="perfil-row">
                <span class="perfil-label">Apellidos:</span>
                <span class="perfil-value">{{ Auth::user()->apellidos ?? 'N/A' }}</span>
            </div>
            
            <div class="perfil-row">
                <span class="perfil-label">Email:</span>
                <span class="perfil-value">{{ Auth::user()->email }}</span>
            </div>
            
            <div class="perfil-row">
                <span class="perfil-label">DNI:</span>
                <span class="perfil-value">{{ Auth::user()->dni ?? 'N/A' }}</span>
            </div>
            
            <div class="perfil-row">
                <span class="perfil-label">Teléfono:</span>
                <span class="perfil-value">{{ Auth::user()->telefono ?? 'N/A' }}</span>
            </div>
            
            <a href="{{ route('profile.edit') }}" class="btn-primary">Editar Perfil</a>
        </div>

        <!-- Acciones de Cuenta -->
        <div class="perfil-card">
            <h2 class="card-title">Acciones de Cuenta</h2>
            
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-danger">Cerrar Sesión</button>
            </form>
        </div>
    </div>

    <x-footer />
</body>
</html>
