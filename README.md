# Badia Padel Tour

<p align="center"><img src="resources/images/LogoPositivo.png" width="400" alt="Badia Padel Tour"></p>

## Descripción

Badia Padel Tour es una aplicación web completa desarrollada con Laravel 11 que gestiona la reserva de pistas de pádel en diferentes complejos deportivos. El sistema incluye:

- Sistema de gestión de complejos deportivos y pistas
- Reservas de pistas con control de disponibilidad
- Sistema de torneos con inscripciones
- Tienda online integrada con carrito de compras
- Panel de administración completo con Filament
- Sistema de autenticación y perfiles de usuario

## Tecnologías

- **Backend:** Laravel 11, PHP 8.2+
- **Frontend:** Blade, TailwindCSS 3
- **Panel Admin:** Filament 3
- **Base de Datos:** MySQL
- **Build Tools:** Vite

## Instalación

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm run build
php artisan serve
```

## Documentación

Para más información sobre el proyecto, consulta [MEMORIA_PROYECTO.md](docs/MEMORIA_PROYECTO.md) y [CHANGELOG.md](CHANGELOG.md).

## Licencia

MIT License
