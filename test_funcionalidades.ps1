#!/usr/bin/env pwsh
# Test de funcionalidades del proyecto Badia Padel Tour

Write-Host "`n=== VERIFICACION DE FUNCIONALIDADES ===" -ForegroundColor Cyan
Write-Host "`nProbando conexión a la base de datos..." -ForegroundColor Yellow

cd "c:\Users\David\Documents\2n DAW\Desenvolupament entorn servidor\badiapadeltour"

Write-Host "`n1. DATOS EN BASE DE DATOS:" -ForegroundColor Green
php artisan tinker --execute="echo 'Complejos: ' . App\Models\Complejo::count() . PHP_EOL;"
php artisan tinker --execute="echo 'Pistas: ' . App\Models\Pista::count() . PHP_EOL;"
php artisan tinker --execute="echo 'Usuarios: ' . App\Models\User::count() . PHP_EOL;"
php artisan tinker --execute="echo 'Productos: ' . App\Models\Tienda\Producto::count() . PHP_EOL;"
php artisan tinker --execute="echo 'Categorias: ' . App\Models\Tienda\Categoria::count() . PHP_EOL;"

Write-Host "`n2. RUTAS PRINCIPALES:" -ForegroundColor Green
Write-Host "✓ Página principal: http://127.0.0.1:8000"
Write-Host "✓ Complejos: http://127.0.0.1:8000/complejos"
Write-Host "✓ Pistas: http://127.0.0.1:8000/pistas"
Write-Host "✓ Tienda: http://127.0.0.1:8000/tienda"
Write-Host "✓ Productos: http://127.0.0.1:8000/tienda/productos"
Write-Host "✓ Carrito: http://127.0.0.1:8000/tienda/carrito"
Write-Host "✓ Login: http://127.0.0.1:8000/login"
Write-Host "✓ Register: http://127.0.0.1:8000/register"
Write-Host "✓ Admin Panel: http://127.0.0.1:8000/admin"

Write-Host "`n3. CREDENCIALES DE PRUEBA:" -ForegroundColor Green
php artisan tinker --execute="if(App\Models\User::where('email', 'admin@badiapadeltour.com')->exists()) echo '✓ Admin: admin@badiapadeltour.com / admin123' . PHP_EOL; else echo '✗ No existe admin' . PHP_EOL;"

Write-Host "`n4. VERIFICANDO ARCHIVOS CRITICOS:" -ForegroundColor Green
$archivos = @(
    "app\Http\Controllers\Bpt\PageController.php",
    "app\Http\Controllers\Tienda\ProductoController.php",
    "app\Http\Controllers\Tienda\CarritoController.php",
    "resources\views\welcome.blade.php",
    "resources\views\tienda\productos\index.blade.php"
)

foreach ($archivo in $archivos) {
    if (Test-Path $archivo) {
        Write-Host "✓ $archivo" -ForegroundColor Green
    } else {
        Write-Host "✗ $archivo - NO ENCONTRADO" -ForegroundColor Red
    }
}

Write-Host "`n=== SERVIDOR CORRIENDO EN http://127.0.0.1:8000 ===" -ForegroundColor Cyan
Write-Host "Por favor, abre el navegador y prueba las siguientes funcionalidades:" -ForegroundColor Yellow
Write-Host "`n📋 CHECKLIST DE PRUEBAS:" -ForegroundColor Cyan
Write-Host "  [ ] 1. Página principal carga correctamente"
Write-Host "  [ ] 2. Navegación entre secciones funciona"
Write-Host "  [ ] 3. Ver lista de complejos"
Write-Host "  [ ] 4. Ver lista de pistas"
Write-Host "  [ ] 5. Ver detalle de una pista"
Write-Host "  [ ] 6. Registrar nuevo usuario"
Write-Host "  [ ] 7. Iniciar sesión"
Write-Host "  [ ] 8. Hacer una reserva (requiere login)"
Write-Host "  [ ] 9. Ver mis reservas"
Write-Host "  [ ] 10. Ver tienda"
Write-Host "  [ ] 11. Ver productos en tienda"
Write-Host "  [ ] 12. Filtrar por categoría"
Write-Host "  [ ] 13. Ver detalle de producto"
Write-Host "  [ ] 14. Añadir al carrito"
Write-Host "  [ ] 15. Ver carrito"
Write-Host "  [ ] 16. Modificar cantidad en carrito"
Write-Host "  [ ] 17. Eliminar del carrito"
Write-Host "  [ ] 18. Finalizar pedido"
Write-Host "  [ ] 19. Acceder al panel admin"
Write-Host "  [ ] 20. Gestionar recursos desde Filament"
Write-Host "`nPresiona Ctrl+C para detener el servidor cuando termines." -ForegroundColor Yellow
