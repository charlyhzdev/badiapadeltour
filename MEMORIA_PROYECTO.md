# MEMORIA DEL PROYECTO: BADIA PADEL TOUR

## Información del Proyecto

**Nombre:** Badia Padel Tour  
**Curso:** 2º DAW - Desarrollo de Aplicaciones Web  
**Módulo:** Desenvolupament en Entorn Servidor  
**Período:** Noviembre - Diciembre 2025  
**Framework:** Laravel 11  
**Panel Admin:** Filament 3  

---

## 1. INTRODUCCIÓN Y OBJETIVOS

### 1.1 Descripción del Proyecto

Badia Padel Tour es una aplicación web completa desarrollada con Laravel 11 que gestiona la reserva de pistas de pádel en diferentes complejos deportivos. El sistema permite a los usuarios explorar complejos, ver pistas disponibles, hacer reservas autenticadas y, como funcionalidad extra, acceder a una tienda online integrada para la compra de productos deportivos.

### 1.2 Objetivos Principales

- **Sistema de Gestión de Complejos Deportivos:** Administración de complejos y sus pistas asociadas
- **Sistema de Reservas:** Reserva de pistas por usuarios autenticados con gestión de horarios
- **Panel de Administración:** Interfaz administrativa completa usando Filament para gestionar todos los recursos
- **Sistema de Autenticación:** Registro, login y gestión de perfiles de usuario
- **Tienda Online (Extra):** Catálogo de productos con categorías, carrito de compras y gestión de pedidos

### 1.3 Tecnologías Utilizadas

- **Backend:** Laravel 11, PHP 8.2+
- **Frontend:** Blade Templates, TailwindCSS 3
- **Panel Admin:** Filament 3
- **Base de Datos:** MySQL
- **Build Tools:** Vite
- **Testing:** Pest PHP
- **Control de Versiones:** Git + GitLab

---

## 2. ARQUITECTURA Y ESTRUCTURA DEL PROYECTO

### 2.1 Patrón MVC (Model-View-Controller)

El proyecto sigue estrictamente el patrón MVC de Laravel:

#### Modelos (Models)
- `Complejo`: Representa un complejo deportivo
- `Pista`: Representa una pista de pádel dentro de un complejo
- `Reserva`: Representa una reserva de pista por un usuario
- `User`: Usuario del sistema
- `Producto`, `Categoria`, `Pedido`, `PedidoProducto`: Sistema de tienda

#### Controladores (Controllers)
- **Bpt/PageController:** Controlador principal para vistas públicas (home, complejos, pistas, reservas)
- **Bpt/ProfileController:** Gestión de perfil de usuario
- **Auth/*:** Controladores de autenticación (login, register, password reset)
- **Tienda/ProductoController:** Gestión de productos
- **Tienda/CarritoController:** Gestión del carrito de compras
- **Tienda/PedidoController:** Gestión de pedidos

#### Vistas (Views)
- `welcome.blade.php`: Página de inicio
- `complejos/`: Vistas de complejos deportivos
- `pistas/`: Vistas de pistas (listado y detalle)
- `reservas/`: Vistas de creación y listado de reservas
- `tienda/`: Vistas de tienda, productos, carrito y pedidos
- `auth/`: Vistas de autenticación
- `profile/`: Vistas de perfil de usuario
- `layouts/`: Layouts reutilizables (app, guest, base, navegación)

### 2.2 Base de Datos - Estructura

#### Tabla `complejos`
```
- id
- nombre
- direccion
- ciudad
- provincia
- telefono
- email
- descripcion
- imagen
- timestamps
```

#### Tabla `pistas`
```
- id
- complejo_id (FK)
- nombre
- tipo (indoor/outdoor)
- superficie
- precio_hora
- disponible (boolean)
- imagen
- timestamps
```

#### Tabla `reservas`
```
- id
- user_id (FK)
- pista_id (FK)
- fecha_reserva
- hora_inicio
- hora_fin
- estado (pendiente/confirmada/cancelada)
- precio_total
- timestamps
```

#### Tabla `productos` (Tienda)
```
- id
- nombre
- descripcion
- precio
- stock
- categoria_id (FK)
- imagen
- timestamps
```

#### Tabla `categorias` (Tienda)
```
- id
- nombre
- descripcion
- timestamps
```

#### Tabla `pedidos` (Tienda)
```
- id
- user_id (FK)
- total
- estado
- timestamps
```

#### Tabla `pedido_producto` (Pivot)
```
- id
- pedido_id (FK)
- producto_id (FK)
- cantidad
- precio_unitario
```

### 2.3 Relaciones Eloquent

- **Complejo** `hasMany` **Pista**
- **Pista** `belongsTo` **Complejo** y `hasMany` **Reserva**
- **User** `hasMany` **Reserva** y `hasMany` **Pedido**
- **Reserva** `belongsTo` **User** y `belongsTo` **Pista**
- **Categoria** `hasMany` **Producto**
- **Producto** `belongsTo` **Categoria** y `belongsToMany` **Pedido**
- **Pedido** `belongsTo` **User** y `belongsToMany` **Producto**

---

## 3. FUNCIONALIDADES IMPLEMENTADAS

### 3.1 Sistema de Autenticación

- **Registro de usuarios:** Formulario completo con validación
- **Login/Logout:** Sistema seguro de autenticación
- **Recuperación de contraseña:** Email de reset password
- **Verificación de email:** Sistema de verificación de correo
- **Gestión de perfil:** Edición de datos personales, cambio de contraseña, eliminación de cuenta

### 3.2 Gestión de Complejos y Pistas

#### Área Pública
- Listado de todos los complejos deportivos con información y imágenes
- Listado de pistas disponibles con filtros
- Detalle de pista individual con información completa
- Diseño responsivo con TailwindCSS

#### Panel Admin (Filament)
- CRUD completo de complejos deportivos
- CRUD completo de pistas
- Gestión de disponibilidad de pistas
- Subida de imágenes para complejos y pistas
- Tablas con paginación, búsqueda y filtros

### 3.3 Sistema de Reservas

#### Usuarios Autenticados
- Formulario de reserva con selección de fecha y horario
- Validación de disponibilidad en tiempo real
- Cálculo automático de precio según duración
- Listado de "Mis Reservas" con estado (pendiente/confirmada/cancelada)
- Restricción: solo usuarios autenticados pueden reservar

#### Panel Admin
- Visualización de todas las reservas
- Gestión de estados de reservas
- Filtros por usuario, pista, fecha y estado

### 3.4 Tienda Online (Funcionalidad Extra)

#### Catálogo de Productos
- Listado de productos con imágenes, precio y stock
- Sistema de categorías (Palas, Ropa, Zapatillas, Accesorios, etc.)
- Filtrado por categorías
- Búsqueda de productos
- Detalle de producto individual

#### Carrito de Compras
- Añadir productos al carrito
- Modificar cantidades
- Eliminar productos
- Persistencia del carrito (sesión)
- Cálculo automático de totales

#### Gestión de Pedidos
- Finalización de pedido (usuarios autenticados)
- Listado de pedidos realizados
- Estados de pedido (pendiente, procesando, enviado, entregado)
- Historial completo de compras

### 3.5 Panel de Administración (Filament)

#### Recursos Administrables
- **Complejos:** Gestión completa con formularios personalizados
- **Pistas:** Gestión vinculada a complejos
- **Reservas:** Visualización y gestión de todas las reservas
- **Usuarios:** (Si se implementa) Gestión de usuarios registrados
- **Productos:** CRUD de productos de tienda
- **Categorías:** Gestión de categorías de productos
- **Pedidos:** Visualización y gestión de pedidos

#### Características del Panel
- Interfaz moderna y responsiva
- Tablas con búsqueda, ordenación y paginación
- Filtros avanzados
- Formularios con validación
- Subida de archivos (imágenes)
- Dashboard con estadísticas (si se implementa)

---

## 4. DESARROLLO CRONOLÓGICO

### Fase 1: Configuración Inicial (20 Noviembre 2025)
- Instalación de Laravel 11
- Configuración de entorno (.env)
- Estructura base del proyecto
- Configuración de base de datos
- Bootstrap, Config y Storage

### Fase 2: Base de Datos y Modelos (24 Noviembre 2025)
- Creación de migraciones (users, cache, jobs)
- Migraciones de tablas principales (complejos, pistas, reservas)
- Modelos Eloquent con relaciones
- Seeders para datos de prueba

### Fase 3: Sistema de Autenticación (26-27 Noviembre 2025)
- Controladores de Auth
- Rutas de autenticación
- Vistas Blade de login/register
- Sistema de recuperación de contraseña
- Layouts y componentes reutilizables

### Fase 4: Funcionalidad Principal BPT (1-3 Diciembre 2025)
- PageController con lógica de negocio
- ProfileController
- Vistas de complejos, pistas y reservas
- Sistema de reservas completo
- Validaciones y reglas de negocio

### Fase 5: Panel de Administración (4 Diciembre 2025)
- Instalación y configuración de Filament
- Recursos Filament para Complejos, Pistas y Reservas
- Personalización del panel admin
- Configuración de permisos y accesos

### Fase 6: Testing y Scripts (8 Diciembre 2025)
- Tests unitarios con Pest
- Tests de funcionalidades
- Script de setup automatizado (setup.ps1)

### Fase 7: Tienda Online - Extra (10-11 Diciembre 2025)
- Migraciones de tienda (productos, pedidos, categorías)
- Modelos de tienda con relaciones
- Controladores de tienda
- Vistas de catálogo, carrito y pedidos
- Integración de rutas de tienda

### Fase 8: Refinamiento Final (15-18 Diciembre 2025)
- Mejoras visuales y UX
- Optimizaciones de consultas
- Diagrama del proyecto
- Documentación técnica

### Fase 9: Ajustes Finales (27-28 Diciembre 2025)
- Favicon y assets finales
- Ajustes de producción
- Preparación para deployment
- Memoria del proyecto

---

## 5. RUTAS PRINCIPALES

### Rutas Públicas
```php
GET  /                          -> home (PageController@home)
GET  /complejos                 -> complejos.index
GET  /pistas                    -> pistas.index
GET  /pistas/{id}               -> pistas.detalle
GET  /tienda                    -> tienda.index
GET  /tienda/productos          -> tienda.productos
GET  /tienda/productos/{id}     -> tienda.producto
GET  /tienda/carrito            -> tienda.carrito
```

### Rutas Autenticadas
```php
GET  /dashboard                 -> dashboard
GET  /profile                   -> profile.edit
GET  /reservar/{pistaId}        -> reservas.formulario
POST /reservar/{pistaId}        -> reservas.guardar
GET  /mis-reservas              -> reservas.mis-reservas
GET  /tienda/carrito/add/{id}   -> tienda.carrito.add
GET  /tienda/pedido             -> tienda.pedido
POST /tienda/pedido/finalizar   -> tienda.pedido.store
```

### Panel Admin
```php
GET  /admin                     -> Filament Dashboard
```

---

## 6. SEEDERS Y DATOS DE PRUEBA

### AdminUserSeeder
Crea un usuario administrador con credenciales predefinidas para acceso al panel Filament.

```php
Email: admin@badiapadeltour.com
Password: admin123
```

### ComplejoSeeder
Crea complejos deportivos de ejemplo con sus respectivas pistas asociadas.

### ProductoSeeder / TiendaCompleteSeeder
Crea productos de ejemplo en diferentes categorías para la tienda online.

---

## 7. SEGURIDAD Y VALIDACIONES

### Validaciones Implementadas
- **Reservas:** Validación de disponibilidad, solapamiento de horarios, fecha futura
- **Autenticación:** Validación de emails, contraseñas seguras (mínimo 8 caracteres)
- **Productos:** Validación de stock antes de añadir al carrito
- **Formularios:** Validación en backend y frontend
- **CSRF Protection:** Tokens CSRF en todos los formularios
- **Autorización:** Middleware auth para rutas protegidas

### Protección de Rutas
- Middleware `auth` para reservas y gestión de perfil
- Middleware `guest` para páginas de login/register
- Filament con autenticación propia para panel admin

---

## 8. ESTILOS Y DISEÑO

### TailwindCSS
- Framework CSS utility-first para diseño responsivo
- Configuración personalizada en `tailwind.config.js`
- Componentes reutilizables estilizados

### Componentes Blade
- `application-logo`
- `primary-button`, `secondary-button`, `danger-button`
- `input-label`, `text-input`, `input-error`
- `dropdown`, `modal`, `nav-link`

### Diseño Responsivo
- Mobile-first approach
- Breakpoints de Tailwind (sm, md, lg, xl, 2xl)
- Navegación adaptable con menú hamburguesa en móvil

---

## 9. TESTING

### Pest PHP
Framework de testing moderno y expresivo para PHP.

### Tests Implementados
- **Feature Tests:**
  - `Auth/AuthenticationTest`: Tests de login/logout
  - `Auth/RegistrationTest`: Tests de registro
  - `Auth/PasswordResetTest`: Tests de recuperación de contraseña
  - `ProfileTest`: Tests de edición de perfil

- **Unit Tests:**
  - Tests de modelos
  - Tests de relaciones Eloquent

### Ejecución de Tests
```bash
./vendor/bin/pest
```

---

## 10. INSTALACIÓN Y CONFIGURACIÓN

### Requisitos
- PHP >= 8.2
- Composer
- Node.js >= 18
- MySQL >= 8.0
- Git

### Pasos de Instalación

1. **Clonar el repositorio:**
```bash
git clone https://gitlab.com/bdpt/badiapadeltour.git
cd badiapadeltour
```

2. **Instalar dependencias PHP:**
```bash
composer install
```

3. **Instalar dependencias JavaScript:**
```bash
npm install
```

4. **Configurar entorno:**
```bash
cp .env.example .env
php artisan key:generate
```

5. **Configurar base de datos en `.env`:**
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=badiapadeltour
DB_USERNAME=root
DB_PASSWORD=
```

6. **Ejecutar migraciones y seeders:**
```bash
php artisan migrate --seed
```

7. **Compilar assets:**
```bash
npm run dev
```

8. **Iniciar servidor:**
```bash
php artisan serve
```

### Script Automatizado (Windows)
```powershell
.\scripts\setup.ps1
```

---

## 11. ESTRUCTURA DE ARCHIVOS PRINCIPAL

```
badiapadeltour/
├── app/
│   ├── Filament/
│   │   └── Resources/          # Recursos Filament
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/           # Autenticación
│   │   │   ├── Bpt/            # Controladores BPT
│   │   │   └── Tienda/         # Controladores Tienda
│   │   └── Requests/           # Form Requests
│   ├── Models/
│   │   ├── Bpt/                # Modelos BPT
│   │   └── Tienda/             # Modelos Tienda
│   └── Providers/              # Service Providers
├── database/
│   ├── migrations/             # Migraciones
│   └── seeders/                # Seeders
├── public/
│   ├── css/                    # CSS compilado
│   ├── js/                     # JS compilado
│   └── images/                 # Imágenes públicas
├── resources/
│   ├── css/                    # CSS fuente
│   ├── js/                     # JS fuente
│   ├── images/                 # Imágenes recursos
│   └── views/                  # Vistas Blade
├── routes/
│   ├── web.php                 # Rutas web
│   ├── auth.php                # Rutas auth
│   └── console.php             # Comandos Artisan
├── scripts/
│   └── setup.ps1               # Script de setup
├── tests/                      # Tests Pest
├── .env.example                # Ejemplo de variables de entorno
├── composer.json               # Dependencias PHP
├── package.json                # Dependencias JS
├── tailwind.config.js          # Config Tailwind
└── vite.config.js              # Config Vite
```

---

## 12. MEJORAS FUTURAS Y AMPLIACIONES

### Funcionalidades Potenciales
- **Sistema de Pagos:** Integración con Stripe/PayPal para reservas y tienda
- **Notificaciones:** Email/SMS de confirmación de reservas y pedidos
- **Calendario Interactivo:** Selector visual de horarios disponibles
- **Valoraciones:** Sistema de reviews para complejos y productos
- **Dashboard con Estadísticas:** Gráficos de reservas, ventas, usuarios
- **API REST:** API para aplicación móvil
- **Sistema de Descuentos:** Cupones y promociones en tienda
- **Reservas Recurrentes:** Opción de reservar semanalmente
- **Gestión de Torneos:** Sistema de torneos de pádel
- **Chat/Soporte:** Sistema de mensajería interna

### Optimizaciones Técnicas
- **Cache:** Implementar cache de consultas frecuentes
- **Queue Jobs:** Jobs en cola para emails y procesos pesados
- **Optimización de Imágenes:** Compresión automática con Intervention Image
- **CDN:** Uso de CDN para assets estáticos
- **Docker:** Containerización para deployment
- **CI/CD:** Pipeline de integración y deployment continuo

---

## 13. CONCLUSIONES

### Logros Alcanzados
✅ Sistema completo de gestión de complejos y pistas de pádel  
✅ Sistema de reservas funcional con validaciones  
✅ Panel de administración profesional con Filament  
✅ Sistema de autenticación robusto  
✅ Tienda online completa (funcionalidad extra)  
✅ Diseño responsivo y moderno  
✅ Tests implementados  
✅ Documentación completa  

### Aprendizajes
- Dominio del framework Laravel 11 y sus características más recientes
- Implementación de relaciones Eloquent complejas
- Integración de Filament para paneles administrativos
- Testing con Pest PHP
- Diseño responsivo con TailwindCSS
- Buenas prácticas de desarrollo web (MVC, SOLID)
- Control de versiones con Git y commits organizados

### Valoración Final
El proyecto Badia Padel Tour representa una aplicación web completa y funcional que cumple todos los objetivos planteados. Se ha logrado desarrollar un sistema robusto, escalable y con una base sólida para futuras ampliaciones. La implementación de la tienda online como funcionalidad extra demuestra la capacidad de extender el proyecto más allá de los requisitos básicos.

---

## 14. ANEXOS

### Enlaces Útiles
- **GitLab:** https://gitlab.com/bdpt/badiapadeltour
- **Laravel Docs:** https://laravel.com/docs/11.x
- **Filament Docs:** https://filamentphp.com/docs
- **TailwindCSS Docs:** https://tailwindcss.com/docs

### Credenciales de Prueba

#### Usuario Admin (Panel Filament)
```
Email: admin@badiapadeltour.com
Password: admin123
```

#### Usuario Normal (Opcional, según seeder)
```
Email: user@badiapadeltour.com
Password: password
```

### Comandos Útiles

```bash
# Limpiar cache
php artisan optimize:clear

# Ejecutar migraciones
php artisan migrate

# Ejecutar seeders
php artisan db:seed

# Ejecutar tests
./vendor/bin/pest

# Compilar assets para producción
npm run build

# Ver rutas
php artisan route:list

# Generar clave de aplicación
php artisan key:generate

# Crear enlace simbólico storage
php artisan storage:link
```

---

**Proyecto desarrollado para el módulo Desenvolupament en Entorn Servidor**  
**2º DAW - Curso 2025**  
**Framework: Laravel 11 | Panel Admin: Filament 3 | Frontend: Blade + TailwindCSS**

---

*Memoria actualizada: 28 de Diciembre de 2025*
