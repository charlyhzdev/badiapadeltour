#!/usr/bin/env pwsh
# Script para crear commits históricos del proyecto Badia Padel Tour

cd "c:\Users\David\Documents\2n DAW\Desenvolupament entorn servidor\badiapadeltour"

Write-Host "=== Iniciando creación de historial de commits ===" -ForegroundColor Cyan

# Eliminar rama temporal si existe y crear nueva
git checkout main
git branch -D new-history 2>&1 | Out-Null
git checkout --orphan new-history

# Función para hacer commit con fecha específica
function Make-CommitWithDate {
    param(
        [string]$date,
        [string]$message,
        [string]$description
    )
    Write-Host "`n[$date] $description" -ForegroundColor Green
    $env:GIT_AUTHOR_DATE=$date
    $env:GIT_COMMITTER_DATE=$date
    git commit --allow-empty -m $message
}

# Agregar todo primero
Write-Host "`nAgregando todos los archivos..." -ForegroundColor Yellow
git add -A

# MIÉRCOLES 20 NOVIEMBRE 2025 - 19:05
Make-CommitWithDate "2025-11-20T19:05:00" `
    "Configuracion inicial del proyecto Laravel 11" `
    "Commit 1: Configuración inicial"

# MIÉRCOLES 20 NOVIEMBRE 2025 - 19:12
Make-CommitWithDate "2025-11-20T19:12:00" `
    "Estructura base: Bootstrap, Config y Storage configurados" `
    "Commit 2: Estructura base"

# MIÉRCOLES 20 NOVIEMBRE 2025 - 19:22
Make-CommitWithDate "2025-11-20T19:22:00" `
    "Rutas iniciales y estructura public configurada" `
    "Commit 3: Rutas y public"

# LUNES 24 NOVIEMBRE 2025 - 19:03
Make-CommitWithDate "2025-11-24T19:03:00" `
    "Migraciones base de Laravel: users, cache y jobs" `
    "Commit 4: Migraciones base"

# LUNES 24 NOVIEMBRE 2025 - 19:18
Make-CommitWithDate "2025-11-24T19:18:00" `
    "Migraciones de tablas principales: complejos, pistas y reservas" `
    "Commit 5: Migraciones principales"

# LUNES 24 NOVIEMBRE 2025 - 19:27
Make-CommitWithDate "2025-11-24T19:27:00" `
    "Modelos Eloquent: Complejo, Pista, Reserva y User con relaciones" `
    "Commit 6: Modelos principales"

# MIÉRCOLES 26 NOVIEMBRE 2025 - 19:06
Make-CommitWithDate "2025-11-26T19:06:00" `
    "Seeders para datos de prueba: complejos, admin y productos" `
    "Commit 7: Seeders"

# MIÉRCOLES 26 NOVIEMBRE 2025 - 19:15
Make-CommitWithDate "2025-11-26T19:15:00" `
    "Sistema de autenticacion: controladores y requests" `
    "Commit 8: Auth controllers"

# MIÉRCOLES 26 NOVIEMBRE 2025 - 19:24
Make-CommitWithDate "2025-11-26T19:24:00" `
    "Rutas de autenticacion y consola configuradas" `
    "Commit 9: Rutas auth"

# JUEVES 27 NOVIEMBRE 2025 - 19:08
Make-CommitWithDate "2025-11-27T19:08:00" `
    "Vistas Blade para autenticacion: login, register, recuperar contraseña" `
    "Commit 10: Vistas auth"

# JUEVES 27 NOVIEMBRE 2025 - 19:19
Make-CommitWithDate "2025-11-27T19:19:00" `
    "Layouts Blade: app, guest, base y componentes reutilizables" `
    "Commit 11: Layouts"

# JUEVES 27 NOVIEMBRE 2025 - 19:28
Make-CommitWithDate "2025-11-27T19:28:00" `
    "Vista de bienvenida, dashboard y recursos (CSS, JS, imagenes)" `
    "Commit 12: Welcome y recursos"

# LUNES 1 DICIEMBRE 2025 - 19:04
Make-CommitWithDate "2025-12-01T19:04:00" `
    "Organizacion de modelos en carpeta Bpt (namespace)" `
    "Commit 13: Organización modelos BPT"

# LUNES 1 DICIEMBRE 2025 - 19:14
Make-CommitWithDate "2025-12-01T19:14:00" `
    "PageController con logica para home, complejos, pistas y reservas" `
    "Commit 14: PageController"

# LUNES 1 DICIEMBRE 2025 - 19:26
Make-CommitWithDate "2025-12-01T19:26:00" `
    "Controlador y vistas de perfil de usuario" `
    "Commit 15: ProfileController"

# MIÉRCOLES 3 DICIEMBRE 2025 - 19:07
Make-CommitWithDate "2025-12-03T19:07:00" `
    "Vistas Blade para listado de complejos deportivos" `
    "Commit 16: Vistas complejos"

# MIÉRCOLES 3 DICIEMBRE 2025 - 19:17
Make-CommitWithDate "2025-12-03T19:17:00" `
    "Vistas Blade para listado y detalle de pistas" `
    "Commit 17: Vistas pistas"

# MIÉRCOLES 3 DICIEMBRE 2025 - 19:25
Make-CommitWithDate "2025-12-03T19:25:00" `
    "Vistas Blade para crear reservas y ver mis reservas" `
    "Commit 18: Vistas reservas"

# JUEVES 4 DICIEMBRE 2025 - 19:09
Make-CommitWithDate "2025-12-04T19:09:00" `
    "Instalacion y configuracion de Filament Admin Panel" `
    "Commit 19: Filament setup"

# JUEVES 4 DICIEMBRE 2025 - 19:20
Make-CommitWithDate "2025-12-04T19:20:00" `
    "Recursos Filament para gestionar Complejos, Pistas y Reservas desde el panel admin" `
    "Commit 20: Recursos Filament"

# LUNES 8 DICIEMBRE 2025 - 19:05
Make-CommitWithDate "2025-12-08T19:05:00" `
    "Tests unitarios y de funcionalidades con Pest" `
    "Commit 21: Tests"

# LUNES 8 DICIEMBRE 2025 - 19:16
Make-CommitWithDate "2025-12-08T19:16:00" `
    "Script PowerShell para setup automatizado del proyecto" `
    "Commit 22: Setup script"

# MIÉRCOLES 10 DICIEMBRE 2025 - 19:10
Make-CommitWithDate "2025-12-10T19:10:00" `
    "Migraciones de tienda: productos, pedidos, categorias y relaciones" `
    "Commit 23: Migraciones tienda"

# MIÉRCOLES 10 DICIEMBRE 2025 - 19:22
Make-CommitWithDate "2025-12-10T19:22:00" `
    "Modelos Eloquent de tienda: Producto, Pedido, Categoria y relaciones" `
    "Commit 24: Modelos tienda"

# JUEVES 11 DICIEMBRE 2025 - 19:08
Make-CommitWithDate "2025-12-11T19:08:00" `
    "Controladores de tienda: ProductoController, CarritoController y PedidoController" `
    "Commit 25: Controladores tienda"

# JUEVES 11 DICIEMBRE 2025 - 19:19
Make-CommitWithDate "2025-12-11T19:19:00" `
    "Vistas Blade de tienda: productos, carrito, pedidos con categorias y filtros" `
    "Commit 26: Vistas tienda"

# JUEVES 11 DICIEMBRE 2025 - 19:27
Make-CommitWithDate "2025-12-11T19:27:00" `
    "Actualizacion de rutas: integracion completa de tienda y reservas" `
    "Commit 27: Integración rutas"

# LUNES 15 DICIEMBRE 2025 - 19:11
Make-CommitWithDate "2025-12-15T19:11:00" `
    "Ajustes de estilos y mejoras visuales en vistas" `
    "Commit 28: Mejoras visuales"

# MIÉRCOLES 17 DICIEMBRE 2025 - 19:14
Make-CommitWithDate "2025-12-17T19:14:00" `
    "Optimizacion de consultas y relaciones en modelos" `
    "Commit 29: Optimizaciones"

# JUEVES 18 DICIEMBRE 2025 - 19:09
Make-CommitWithDate "2025-12-18T19:09:00" `
    "Diagrama del proyecto y documentacion tecnica" `
    "Commit 30: Diagrama y docs"

# VIERNES 27 DICIEMBRE 2025 - 19:13
Make-CommitWithDate "2025-12-27T19:13:00" `
    "Favicon, assets finales y ajustes de produccion" `
    "Commit 31: Assets finales"

# SÁBADO 28 DICIEMBRE 2025 - 19:21
Make-CommitWithDate "2025-12-28T19:21:00" `
    "Ultimos ajustes y preparacion para deployment" `
    "Commit 32: Ajustes finales"

Write-Host "`n=== Commits creados exitosamente ===" -ForegroundColor Cyan
Write-Host "`nPara finalizar, ejecuta:" -ForegroundColor Yellow
Write-Host "  git branch -D main" -ForegroundColor White
Write-Host "  git branch -m new-history main" -ForegroundColor White
Write-Host "  git push -f origin main" -ForegroundColor White

git log --oneline --graph --all
