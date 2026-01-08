# MEMORIA COMPLETA DEL PROYECTO: BADIA PADEL TOUR

<p align="center"><img src="/assets/logo_electriclime.svg" width="300" alt="Badia Padel Tour"></p>

---

## 1. DESCRIPCIÓN GENERAL

### 1.1 Visión General del Proyecto

**Badia Padel Tour** es una plataforma web integral desarrollada con **Laravel 11** que revoluciona la manera en que los usuarios interactúan con centros deportivos de pádel. El sistema proporciona una solución completa para la gestión de reservas de pistas, complejos deportivos y ofrece funcionalidades adicionales de comercio electrónico.

### 1.2 Información del Proyecto

| Propiedad | Valor |
|-----------|-------|
| **Nombre** | Badia Padel Tour |
| **Tipo** | Aplicación Web Full-Stack |
| **Framework Principal** | Laravel 11 |
| **Lenguaje de Backend** | PHP 8.2+ |
| **Panel Administrativo** | Filament 3 |
| **Base de Datos** | MySQL |
| **Período de Desarrollo** | Noviembre 2024 - Enero 2025 |
| **Módulo Educativo** | Desenvolupament en Entorn Servidor (2º DAW) |

### 1.3 Propósito y Alcance

El proyecto ha sido desarrollado con los siguientes objetivos principales:

1. **Gestión Integral de Complejos Deportivos:** Administrar múltiples complejos y sus pistas asociadas
2. **Sistema de Reservas Avanzado:** Permitir que usuarios autenticados reserven pistas con validación de disponibilidad
3. **Panel Administrativo Robusto:** Proporcionar herramientas de administración mediante Filament 3
4. **Autenticación y Autorización:** Sistema seguro de identificación y control de acceso
5. **Tienda Online Integrada:** Catálogo de productos deportivos con carrito de compras y pedidos
6. **Experiencia de Usuario Moderna:** Interfaz responsiva y atractiva con TailwindCSS 3

### 1.4 Usuarios Objetivo

- **Administradores:** Gestión completa del sistema, complejos, pistas y reservas
- **Usuarios Registrados:** Realizar reservas, gestionar su perfil y realizar compras
- **Visitantes:** Exploración de complejos, pistas y catálogo de productos (sin reservas ni compras)

---

## 2. FUNCIONALIDADES

### 2.1 Sistema de Autenticación y Gestión de Usuarios

#### 2.1.1 Registro e Identificación
- **Registro de Usuarios:** Formulario completo con validación de campos
  - Email único con verificación
  - Contraseña con criterios de seguridad
  - Nombre completo y teléfono opcional
  - Términos y condiciones

- **Autenticación:** Sistema seguro de login/logout
  - Validación de credenciales
  - Remember me functionality
  - Gestión de sesiones

- **Recuperación de Contraseña:** Sistema de reset seguro
  - Email de confirmación con token temporal
  - Cambio seguro de contraseña

#### 2.1.2 Gestión de Perfil
- Edición de datos personales (nombre, email, teléfono)
- Cambio de contraseña
- Visualización de datos de cuenta
- Opción de eliminación de cuenta con confirmación
- Historial de actividades

### 2.2 Gestión de Complejos Deportivos y Pistas

#### 2.2.1 Interfaz Pública

**Listado de Complejos**
- Visualización de todos los complejos disponibles
- Información detallada: nombre, ubicación, contacto, descripción
- Imágenes representativas
- Diseño responsivo con grilla adaptable
- Búsqueda y filtros opcionales

**Detalle de Complejo**
- Información completa del complejo
- Ubicación en mapa (integración Google Maps)
- Galería de imágenes
- Lista de pistas disponibles
- Horarios de funcionamiento
- Información de contacto

**Listado de Pistas**
- Visualización de todas las pistas disponibles
- Filtros por complejo, tipo (indoor/outdoor), superficie
- Información: nombre, tipo, superficie, precio por hora
- Imágenes de cada pista
- Disponibilidad visual
- Acceso rápido a reserva

#### 2.2.2 Panel de Administración (Filament)

**Gestión de Complejos**
```
✓ CRUD completo (Crear, Leer, Actualizar, Eliminar)
✓ Validación de datos
✓ Gestión de imágenes
✓ Búsqueda y filtrado
✓ Paginación
✓ Información: nombre, dirección, ciudad, provincia, teléfono, email, descripción
```

**Gestión de Pistas**
```
✓ CRUD completo
✓ Asociación automática a complejos
✓ Gestión de disponibilidad
✓ Carga de imágenes
✓ Información: nombre, tipo, superficie, precio/hora
✓ Historial de cambios
```

### 2.3 Sistema de Reservas

#### 2.3.1 Funcionalidad de Usuario

**Crear Reserva**
- Acceso exclusivo para usuarios autenticados
- Selección de fecha de reserva
- Selección de horario (inicio y fin)
- Validación en tiempo real de disponibilidad
- Cálculo automático del precio total
- Resumen antes de confirmar
- Confirmación y almacenamiento

**Mis Reservas**
- Listado de todas las reservas del usuario
- Información: pista, fecha, hora, estado, precio total
- Filtros por estado (pendiente, confirmada, cancelada)
- Historial completo
- Opción de cancelar reservas
- Detalles expandibles

#### 2.3.2 Funcionalidad Administrativa

**Visualización de Reservas**
- Todas las reservas del sistema
- Detalles completos: usuario, pista, fecha, horario, estado
- Búsqueda avanzada
- Filtros múltiples (usuario, pista, fecha, estado, precio)
- Ordenamiento por cualquier columna
- Paginación optimizada

**Gestión de Reservas**
- Cambio de estado (pendiente → confirmada → cancelada)
- Edición de detalles
- Anotaciones administrativas
- Vista de conflictos horarios
- Reportes de ocupación

### 2.4 Tienda Online Integrada

#### 2.4.1 Catálogo de Productos

**Listado de Productos**
- Visualización atractiva de productos
- Imágenes de alta calidad
- Precio y disponibilidad
- Categorización (pádeles, zapatillas, accesorios, etc.)
- Búsqueda y filtros
- Sistema de valoraciones (funcionalidad extra)

**Detalle de Producto**
- Información completa
- Galería de imágenes
- Descripción detallada
- Especificaciones técnicas
- Precio y stock disponible
- Botón de agregar al carrito

**Categorías**
- Organización lógica de productos
- Filtrado por categoría
- Vistas específicas por tipo

#### 2.4.2 Gestión de Carrito

**Carrito de Compras**
- Visualización de artículos seleccionados
- Cantidad y precio de cada producto
- Subtotal y total
- Opción de eliminar items
- Cálculo automático de totales
- Persistencia en sesión/base de datos

#### 2.4.3 Gestión de Pedidos

**Crear Pedido**
- Confirmación de compra
- Dirección de envío
- Resumen de artículos
- Total final con impuestos (si aplica)
- Confirmación y generación de número de pedido

**Mis Pedidos**
- Historial de compras del usuario
- Estado de cada pedido (pendiente, procesando, enviado, entregado)
- Detalles de artículos por pedido
- Fechas de compra y estimado de entrega
- Opción de rastreo

#### 2.4.4 Administración de Tienda

**Gestión de Productos**
- CRUD completo de productos
- Carga de imágenes
- Gestión de stock
- Precios y descuentos
- Categorización

**Gestión de Pedidos**
- Visualización de todos los pedidos
- Cambio de estado
- Detalles de productos por pedido
- Información del cliente
- Notas de envío

---

## 3. PANEL DE ADMINISTRACIÓN

### 3.1 Descripción General

El panel de administración está construido completamente con **Filament 3**, un framework moderno y potente para crear paneles administrativos en Laravel. Proporciona una interfaz intuitiva y responsive para la gestión de todos los recursos del sistema.

### 3.2 Acceso y Autenticación

**Credenciales de Administrador (Desarrollo)**
```
Email:    admin@badiapadeltour.com
Password: admin123
URL:      /admin
```

**Características de Seguridad:**
- Autenticación requerida
- Control de permisos por rol
- Auditoría de cambios
- Protección CSRF
- Rate limiting en login

### 3.3 Módulos Administrativos

#### 3.3.1 Dashboard
```
- Resumen de estadísticas clave:
  ✓ Número de complejos
  ✓ Número de pistas
  ✓ Total de reservas
  ✓ Reservas confirmadas/pendientes/canceladas
  ✓ Ingresos totales
  ✓ Productos en stock bajo
  ✓ Últimas reservas realizadas
  ✓ Últimos pedidos
```

#### 3.3.2 Gestión de Complejos Deportivos

**Tabla Principal:**
| Columna | Descripción |
|---------|-------------|
| ID | Identificador único |
| Nombre | Nombre del complejo |
| Ubicación | Ciudad, provincia |
| Teléfono | Contacto |
| Email | Email de contacto |
| Pistas | Número de pistas asociadas |
| Acciones | Editar, ver, eliminar |

**Formulario de Creación/Edición:**
```
- Nombre del complejo (requerido)
- Dirección completa
- Ciudad
- Provincia
- Teléfono
- Email
- Descripción (WYSIWYG editor)
- Imagen (carga de archivo)
- Horario de apertura/cierre
```

**Validaciones:**
- Email único
- Nombre no vacío
- Datos de contacto válidos
- Tamaño máximo de imagen

#### 3.3.3 Gestión de Pistas

**Tabla Principal:**
| Columna | Descripción |
|---------|-------------|
| ID | Identificador único |
| Nombre | Nombre de la pista |
| Complejo | Complejo asociado |
| Tipo | Indoor / Outdoor |
| Superficie | Material (cerámica, hormigón, etc.) |
| Precio/Hora | Tarifa por hora de uso |
| Disponible | Estado actual |
| Acciones | Editar, ver, eliminar |

**Formulario de Creación/Edición:**
```
- Nombre de la pista (requerido)
- Selección del complejo (requerido)
- Tipo de pista (Indoor/Outdoor)
- Material de superficie
- Precio por hora
- Estado disponible (checkbox)
- Descripción
- Imagen de la pista
- Capacidad (número de jugadores)
- Características especiales
```

#### 3.3.4 Gestión de Reservas

**Tabla Principal:**
| Columna | Descripción |
|---------|-------------|
| ID | Número de reserva |
| Usuario | Nombre del usuario |
| Pista | Pista reservada |
| Fecha | Fecha de la reserva |
| Horario | Hora inicio - fin |
| Estado | Pendiente/Confirmada/Cancelada |
| Precio | Costo total |
| Acciones | Ver detalles, editar, cancelar |

**Filtros Disponibles:**
- Por usuario
- Por pista
- Por rango de fechas
- Por estado
- Por rango de precio

**Acciones:**
```
- Cambiar estado de la reserva
- Ver detalles completos
- Cancelar con motivo
- Generar comprobante/factura
- Enviar notificación al usuario
- Ver historial de cambios
```

#### 3.3.5 Gestión de Productos

**Tabla Principal:**
| Columna | Descripción |
|---------|-------------|
| ID | Identificador único |
| Nombre | Nombre del producto |
| Categoría | Tipo de producto |
| Precio | Precio unitario |
| Stock | Cantidad disponible |
| Estado | Activo/Inactivo |
| Acciones | Editar, ver, eliminar |

**Formulario de Creación/Edición:**
```
- Nombre (requerido)
- Descripción (WYSIWYG)
- Categoría (requerido)
- Precio (requerido)
- Stock (requerido)
- Imágenes (múltiples)
- Especificaciones técnicas
- SKU
- Estado (activo/inactivo)
- Etiquetas
```

#### 3.3.6 Gestión de Categorías

**Tabla Principal:**
| Columna | Descripción |
|---------|-------------|
| ID | Identificador único |
| Nombre | Nombre de categoría |
| Descripción | Información de la categoría |
| Productos | Número de productos |
| Acciones | Editar, ver, eliminar |

**Formulario:**
```
- Nombre (requerido, único)
- Descripción
- Imagen de categoría
- Estado (activo/inactivo)
```

#### 3.3.7 Gestión de Pedidos

**Tabla Principal:**
| Columna | Descripción |
|---------|-------------|
| ID | Número de pedido |
| Usuario | Cliente que realizó el pedido |
| Fecha | Fecha de creación |
| Total | Monto total |
| Estado | Pendiente/Procesando/Enviado/Entregado |
| Acciones | Ver detalles, editar, procesar |

**Acciones:**
```
- Cambiar estado del pedido
- Ver productos del pedido
- Información de envío
- Notas internas
- Generar factura
- Enviar notificación de estado
```

### 3.4 Características Generales de Filament

**Interfaz Intuitiva:**
- Navegación lateral organizada
- Breadcrumbs para ubicación
- Responsive design (móvil, tablet, desktop)
- Tema oscuro/claro

**Operaciones CRUD:**
- Creación de recursos con validación
- Visualización en tabla con búsqueda
- Edición en línea o formularios completos
- Eliminación con confirmación
- Paginación configurable

**Herramientas de Gestión:**
- Búsqueda global
- Filtros avanzados
- Ordenamiento múltiple
- Exportación de datos (CSV, Excel)
- Importación de datos

**Auditoría y Seguridad:**
- Registros de quién hizo qué y cuándo
- Control de permisos por rol
- Validación CSRF automática
- Rate limiting
- Encriptación de datos sensibles

---

## 4. REQUISITOS TÉCNICOS MÍNIMOS ESPECÍFICOS

### 4.1 Requisitos del Servidor

#### 4.1.1 Software Requerido

| Componente | Versión Mínima | Recomendada |
|-----------|-----------------|------------|
| PHP | 8.2 | 8.3+ |
| MySQL | 5.7 | 8.0+ |
| Composer | 2.0 | 2.7+ |
| Node.js | 18.0 | 20.0+ |
| NPM | 9.0 | 10.0+ |

#### 4.1.2 Extensiones PHP Necesarias

```php
✓ OpenSSL
✓ PDO (base de datos)
✓ Mbstring
✓ Tokenizer
✓ JSON
✓ Ctype
✓ BCMath
✓ GD (para procesamiento de imágenes)
✓ Fileinfo
✓ DOM
✓ CURL
```

### 4.2 Requisitos del Cliente

#### 4.2.1 Navegadores Soportados

| Navegador | Versión Mínima |
|-----------|-----------------|
| Chrome | 90+ |
| Firefox | 88+ |
| Safari | 14+ |
| Edge | 90+ |

#### 4.2.2 Capacidades de Cliente

```
✓ JavaScript habilitado
✓ Cookies habilitadas
✓ Local Storage (para persistencia)
✓ Resolución mínima: 320px (móvil)
✓ Conexión mínima: 1 Mbps
```

### 4.3 Requisitos de Base de Datos

#### 4.3.1 Configuración MySQL

```mysql
-- Crear base de datos
CREATE DATABASE badiapadeltour CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Usuario con permisos
GRANT ALL PRIVILEGES ON badiapadeltour.* TO 'usuario'@'localhost' IDENTIFIED BY 'contraseña';
FLUSH PRIVILEGES;
```

#### 4.3.2 Tamaño Estimado

```
Tabla complejos:        ~100 KB
Tabla pistas:           ~200 KB
Tabla reservas:         ~500 KB (con historial)
Tabla productos:        ~300 KB
Tabla pedidos:          ~400 KB
Tabla usuarios:         ~150 KB
Imágenes:               ~50 MB (configurable)
─────────────────────
Total aproximado:       ~52 MB
```

### 4.4 Requisitos de Instalación

#### 4.4.1 Dependencias PHP (Composer)

**Dependencias Principales:**
```json
{
  "laravel/framework": "^11.0",
  "laravel/tinker": "^2.9",
  "filament/filament": "^3.2"
}
```

**Dependencias de Desarrollo:**
```json
{
  "fakerphp/faker": "^1.23",
  "laravel/pail": "^1.2.2",
  "pestphp/pest": "^3.8",
  "phpunit/phpunit": "^11.0"
}
```

#### 4.4.2 Dependencias de Frontend

```json
{
  "alpinejs": "^3.4.2",
  "axios": "^1.11.0",
  "tailwindcss": "^3.1.0",
  "vite": "^7.0.7"
}
```

### 4.5 Variables de Entorno Esenciales

```env
# Aplicación
APP_NAME="Badia Padel Tour"
APP_ENV=production
APP_KEY=base64:...
APP_DEBUG=false
APP_URL=https://badiapadeltour.com

# Base de Datos
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=badiapadeltour
DB_USERNAME=usuario
DB_PASSWORD=contraseña_segura

# Mail
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=usuario@mailtrap
MAIL_PASSWORD=token

# Sesión
SESSION_DRIVER=database
SESSION_LIFETIME=120

# Almacenamiento
FILESYSTEM_DISK=local
```

### 4.6 Límites y Configuración

#### 4.6.1 Límites de Archivo

```php
// php.ini
upload_max_filesize = 64M
post_max_size = 128M
memory_limit = 256M
max_execution_time = 300
max_input_time = 300
```

#### 4.6.2 Límites de Aplicación

```
- Máximo de reservas simultaneas: 100
- Máximo de productos por carrito: 50
- Máximo de imágenes por recurso: 10
- Tamaño máximo de imagen: 5 MB
- Resolución mínima de imagen: 300x300 px
```

### 4.7 Requisistos de Despliegue

#### 4.7.1 Hosting Recomendado

**Especificaciones Mínimas:**
```
- Almacenamiento: 50 GB
- Ancho de banda: 100 GB/mes
- CPUs: 2 núcleos mínimo
- RAM: 2 GB mínimo
- Certificado SSL: HTTPS obligatorio
- Backups automáticos diarios
- Soporte PHP 8.2+
- Soporte MySQL 5.7+
```

**Proveedores Recomendados:**
- Digital Ocean
- AWS Lightsail
- Linode
- Heroku
- Laravel Forge + Digitalocean
- Siteground
- Kinsta

#### 4.7.2 Certificado SSL

```
- Tipo: TLS 1.2+
- Certificado: Let's Encrypt (recomendado)
- Renovación: Automática
- Cipher Suite: Moderno
```

---

## 5. IDENTIDAD VISUAL Y DISEÑO (UI)

### 5.1 Paleta de Colores

La identidad visual de Badia Padel Tour está basada en una paleta moderna y atractiva diseñada específicamente para el sector deportivo.

#### 5.1.1 Colores Principales

```css
/* Colores Corporativos */
--electric-lime:    #C9FF00  /* Verde neón vibrante - CTA, highlights */
--night-rider:      #111111  /* Negro profundo - texto principal, fondos */
--white-smoke:      #FFFFFF  /* Blanco puro - fondos, espacios negativos */
--paradiso:         #3B8080  /* Teal oscuro - elementos secundarios */
--turtle-green:     #283300  /* Verde oscuro - acentos, bordes */
```

#### 5.1.2 Uso de Colores

| Color | Uso Principal | Ejemplos |
|-------|--------------|----------|
| Electric Lime (#C9FF00) | **CTA, Highlight** | Botones principales, enlaces activos, badges |
| Night Rider (#111111) | **Textos, Fondos** | Texto principal, headers, fondos oscuros |
| White Smoke (#FFFFFF) | **Espacios Negativos** | Fondos de tarjetas, inputs, paneles |
| Paradiso (#3B8080) | **Elementos Secundarios** | Links, iconos, bordes, sombras |
| Turtle Green (#283300) | **Acentos Sutiles** | Bordes, líneas divisoras, hover states |

#### 5.1.3 Paleta Extendida (Escala de Grises)

```css
--gray-50:  #F9FAFB
--gray-100: #F3F4F6
--gray-200: #E5E7EB
--gray-300: #D1D5DB
--gray-400: #9CA3AF
--gray-500: #6B7280
--gray-600: #4B5563
--gray-700: #374151
--gray-800: #1F2937
--gray-900: #111827
```

### 5.2 Tipografía

#### 5.2.1 Fuentes Utilizadas

```css
/* Fuente Principal */
font-family: 'Figtree', sans-serif;
font-sizes: 12px to 48px
font-weights: 400, 500, 600, 700

/* Fuente Secundaria (Títulos especiales) */
font-family: 'Gopher', sans-serif;
font-sizes: 24px to 72px
font-weights: 700
```

#### 5.2.2 Escala Tipográfica

| Tipo | Tamaño | Peso | Línea | Uso |
|------|--------|------|-------|-----|
| H1 | 48px | 700 | 1.2 | Títulos principales de páginas |
| H2 | 36px | 700 | 1.3 | Subtítulos, secciones |
| H3 | 24px | 600 | 1.4 | Encabezados de subsecciones |
| H4 | 20px | 600 | 1.5 | Títulos de tarjetas |
| Body Large | 18px | 400 | 1.6 | Texto destacado |
| Body | 16px | 400 | 1.6 | Texto principal |
| Small | 14px | 400 | 1.5 | Texto secundario, labels |
| Caption | 12px | 400 | 1.4 | Información menor |

### 5.3 Sistema de Componentes

#### 5.3.1 Botones

**Variantes Disponibles:**
```
1. Primary (Verde Neón)
   - Background: #C9FF00
   - Color: #111111
   - Padding: 12px 24px
   - Border-radius: 8px
   - Hover: Más oscuro/saturado

2. Secondary (Teal)
   - Background: #3B8080
   - Color: #FFFFFF
   - Padding: 12px 24px
   - Hover: #2A5F5F

3. Ghost (Transparente)
   - Background: transparent
   - Color: #C9FF00
   - Border: 2px solid #C9FF00
   - Hover: Background #C9FF00

4. Danger (Rojo)
   - Background: #DC2626
   - Color: #FFFFFF
   - Hover: #991B1B
```

#### 5.3.2 Tarjetas (Cards)

```css
.card {
    background: #FFFFFF;
    border-radius: 12px;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    padding: 20px;
    border: 1px solid #E5E7EB;
}

.card:hover {
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
    transform: translateY(-2px);
    transition: all 300ms ease;
}
```

#### 5.3.3 Inputs y Formularios

```css
.form-input {
    border: 1px solid #D1D5DB;
    border-radius: 8px;
    padding: 12px 16px;
    font-size: 16px;
    font-family: 'Figtree', sans-serif;
    transition: border-color 200ms ease;
}

.form-input:focus {
    outline: none;
    border-color: #C9FF00;
    box-shadow: 0 0 0 3px rgba(201, 255, 0, 0.1);
}

.form-input::placeholder {
    color: #9CA3AF;
}
```

#### 5.3.4 Navegación

**Barra de Navegación:**
```css
.navbar {
    background: #FFFFFF;
    border-bottom: 2px solid #E5E7EB;
    padding: 16px 24px;
    position: sticky;
    top: 0;
    z-index: 50;
}

.nav-link {
    color: #111111;
    font-weight: 500;
    padding: 8px 16px;
    border-radius: 6px;
    transition: all 200ms ease;
}

.nav-link:hover,
.nav-link.active {
    background: #C9FF00;
    color: #111111;
}
```

### 5.4 Layout y Estructura

#### 5.4.1 Grid Responsivo

```css
/* Desktop (1200px+) */
.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 24px;
}

/* Tablet (768px - 1199px) */
@media (max-width: 1024px) {
    .container {
        max-width: 100%;
        padding: 0 16px;
    }
}

/* Mobile (320px - 767px) */
@media (max-width: 768px) {
    .container {
        padding: 0 12px;
    }
}
```

#### 5.4.2 Espaciado (Sistema de 4px)

```css
--spacing-1:  4px
--spacing-2:  8px
--spacing-3:  12px
--spacing-4:  16px
--spacing-5:  20px
--spacing-6:  24px
--spacing-8:  32px
--spacing-10: 40px
--spacing-12: 48px
```

### 5.5 Experiencia de Usuario (UX)

#### 5.5.1 Principios de Diseño

1. **Claridad:** Información clara y jerárquica
2. **Consistencia:** Elementos visuales consistentes
3. **Eficiencia:** Acciones mínimas para lograr objetivos
4. **Feedback:** Respuestas visuales a acciones del usuario
5. **Accesibilidad:** Cumplimiento de WCAG 2.1 AA

#### 5.5.2 Micro-interacciones

**Transiciones:**
```css
/* Botones */
transition: all 200ms cubic-bezier(0.4, 0, 0.2, 1);

/* Desplazamiento suave */
scroll-behavior: smooth;

/* Efectos hover */
transition: transform 150ms, box-shadow 150ms;
```

**Estados Visuales:**
- **Hover:** Cambio de color y elevación
- **Active:** Fondo más oscuro, animación de click
- **Focus:** Contorno de enfoque para accesibilidad
- **Disabled:** Opacidad reducida, cursor not-allowed

#### 5.5.3 Indicadores de Estado

**Reservas:**
```
🔴 Pendiente    - Rojo suave (#FEE2E2)
🟢 Confirmada   - Verde (#D1FAE5)
🔵 Cancelada    - Gris (#F3F4F6)
```

**Productos:**
```
✅ En stock     - Verde (#D1FAE5)
⚠️  Stock bajo   - Naranja (#FEF3C7)
❌ Agotado      - Rojo (#FEE2E2)
```

### 5.6 Responsive Design

#### 5.6.1 Puntos de Quiebre

```css
/* Móvil */
@media (max-width: 640px) { ... }

/* Tablet pequeño */
@media (max-width: 768px) { ... }

/* Tablet */
@media (max-width: 1024px) { ... }

/* Desktop pequeño */
@media (min-width: 1025px) and (max-width: 1280px) { ... }

/* Desktop grande */
@media (min-width: 1281px) { ... }
```

#### 5.6.2 Adaptaciones Móvil

- Menú hamburguesa en viewport < 768px
- Stack vertical de elementos en móvil
- Botones más grandes (mínimo 44x44px)
- Tipografía aumentada
- Márgenes y paddings ajustados
- Imágenes optimizadas para conexión lenta

### 5.7 Iconografía

**Sistema de Iconos:**
- Librería: SVG interna o Font Awesome
- Tamaños estándar: 16px, 20px, 24px, 32px
- Color: Hereda del texto o color específico
- Estilos: Solid, outline, regular

**Iconos Principales:**
```
🏢 Complejos
🏸 Pistas
📅 Reservas
🛒 Tienda/Carrito
👤 Perfil
⚙️ Configuración
🔐 Seguridad
📞 Contacto
```

### 5.8 Patrones de Diseño

#### 5.8.1 Hero Section
- Imagen de fondo atractiva
- Overlay oscuro semi-transparente
- Título principal y CTA prominente
- Altura mínima: 300px (móvil), 500px (desktop)

#### 5.8.2 Galería de Tarjetas
- Grid responsivo (1-4 columnas según pantalla)
- Imagen, título, descripción, precio/CTA
- Efecto hover con elevación
- Transición suave de 200ms

#### 5.8.3 Formularios
- Etiquetas claras y alineadas arriba
- Inputs con bordes sutiles
- Mensajes de error en rojo (#DC2626)
- Validación visual en tiempo real
- Ayuda contextual bajo campos

---

## 6. DESPLIEGUE Y CONCLUSIONES

### 6.1 Guía de Despliegue

#### 6.1.1 Preparación del Entorno

**1. Servidor Web (Apache/Nginx)**
```bash
# Para Apache - habilitar mod_rewrite
a2enmod rewrite
systemctl restart apache2

# Para Nginx - configurar virtualhost
server {
    server_name badiapadeltour.com;
    root /var/www/html/badiapadeltour/public;
    
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }
}
```

**2. Variables de Entorno**
```bash
# Copiar archivo de configuración
cp .env.example .env

# Editar con valores de producción
nano .env

# Generar application key
php artisan key:generate --force
```

**3. Base de Datos**
```bash
# Crear base de datos
mysql -u root -p
CREATE DATABASE badiapadeltour CHARACTER SET utf8mb4;

# Ejecutar migraciones
php artisan migrate --force

# Cargar datos iniciales
php artisan db:seed
```

#### 6.1.2 Instalación de Dependencias

```bash
# Instalar dependencias PHP
composer install --optimize-autoloader --no-dev

# Instalar dependencias de frontend
npm install
npm run build

# Optimizar caché
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

#### 6.1.3 Configuración de Directorios

```bash
# Permisos de almacenamiento
chmod -R 775 storage/
chmod -R 775 bootstrap/cache/

# Propietario del directorio
chown -R www-data:www-data /var/www/html/badiapadeltour/
```

#### 6.1.4 Configuración de Seguridad

```bash
# SSL/HTTPS - Let's Encrypt con Certbot
certbot certonly --webroot -w /var/www/html/badiapadeltour/public \
  -d badiapadeltour.com -d www.badiapadeltour.com

# Redirigir HTTP a HTTPS
echo "RewriteEngine On" >> public/.htaccess
echo "RewriteCond %{HTTPS} off" >> public/.htaccess
echo "RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]" >> public/.htaccess
```

#### 6.1.5 Configuración de Email

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=noreply@badiapadeltour.com
MAIL_PASSWORD=app_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@badiapadeltour.com
MAIL_FROM_NAME="Badia Padel Tour"
```

#### 6.1.6 Cron Jobs para Tareas Programadas

```bash
# Agregar a crontab
crontab -e

# Ejecutar scheduler de Laravel cada minuto
* * * * * cd /var/www/html/badiapadeltour && php artisan schedule:run >> /dev/null 2>&1

# Limpiar caché expirado (2x al día)
0 2,14 * * * cd /var/www/html/badiapadeltour && php artisan cache:prune-stale-tags

# Backup diario (21:00)
0 21 * * * cd /var/www/html/badiapadeltour && php artisan backup:run
```

### 6.2 Monitoreo y Mantenimiento

#### 6.2.1 Métricas Clave

```
✓ Tiempo de respuesta: < 200ms
✓ Disponibilidad: > 99.5%
✓ Errores (5xx): < 0.1%
✓ Errores (4xx): < 1%
✓ Uso de base de datos: < 80%
✓ Uso de disco: < 70%
✓ Uso de RAM: < 75%
```

#### 6.2.2 Logs y Debugging

**Ubicación de Logs:**
```bash
/var/www/html/badiapadeltour/storage/logs/laravel.log
```

**Monitoreo en Tiempo Real:**
```bash
# Ver últimos logs
tail -f storage/logs/laravel.log

# Con filtro de errores
grep "ERROR" storage/logs/laravel.log | tail -20

# Usar Pail para desarrollo
php artisan pail
```

#### 6.2.3 Actualizaciones y Patches

```bash
# Actualizar dependencias
composer update --no-dev

# Ejecutar migraciones nuevas
php artisan migrate --force

# Limpiar caché
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

### 6.3 Backups y Recuperación

#### 6.3.1 Estrategia de Backup

**Frecuencia:** Diaria automática
**Retención:** 30 días
**Destino:** Almacenamiento en la nube (S3/Google Cloud)

```bash
# Backup manual
php artisan backup:run

# Listar backups
php artisan backup:list

# Restaurar desde backup
php artisan backup:restore
```

#### 6.3.2 Base de Datos

```bash
# Backup manual de BD
mysqldump -u user -p badiapadeltour > backup_$(date +%Y%m%d).sql

# Restaurar BD
mysql -u user -p badiapadeltour < backup_20250108.sql
```

### 6.4 Performance y Optimización

#### 6.4.1 Optimizaciones Implementadas

```php
// 1. Query Optimization - Eager Loading
$reservas = Reserva::with(['user', 'pista.complejo'])->paginate();

// 2. Database Indexing
// Índices en campos de búsqueda frecuente:
- reservas.user_id
- reservas.pista_id
- reservas.fecha_reserva
- productos.categoria_id
- pedidos.user_id

// 3. Caching
Cache::remember('complejos.all', 3600, function () {
    return Complejo::with('pistas')->get();
});

// 4. Asset Compression
npm run build  // Minifica CSS/JS con Vite

// 5. Image Optimization
// Imágenes servidas en múltiples resoluciones
// WebP como formato preferido
```

#### 6.4.2 CDN para Assets Estáticos

```
Recomendación: Cloudflare
- Cache de imágenes y CSS/JS
- Compresión automática
- Distribución geográfica
- HTTPS automático
```

### 6.5 Escalabilidad Futura

#### 6.5.1 Mejoras Planeadas

```
Corto Plazo (3-6 meses):
✓ Sistema de pagos integrado (Stripe/PayPal)
✓ Notificaciones por email/SMS
✓ API REST para mobile app
✓ Sistema de reseñas y valoraciones

Mediano Plazo (6-12 meses):
✓ Mobile app (iOS/Android)
✓ Integración con Google Calendar
✓ Sistema de suscripción/membresía
✓ Reportes y analytics avanzados

Largo Plazo (12+ meses):
✓ Múltiples idiomas (i18n)
✓ Marketplace de instructores
✓ Tourneos online
✓ Social features (amigos, mensajes)
```

#### 6.5.2 Arquitectura Escalable

```
Consideraciones para crecimiento:

1. Base de Datos:
   - Implementar read replicas
   - Replication MySQL master-slave
   - Sharding si es necesario

2. Cache:
   - Redis para sesiones/cache
   - Memcached como alternativa
   - Cache distribuido

3. Colas y Background Jobs:
   - Redis Queue para procesos pesados
   - Sqs para eventos

4. Microservicios (Futuro):
   - Separar módulos en servicios
   - API Gateway
   - Service Discovery
```

---

## 7. ARQUITECTURA TÉCNICA DETALLADA

### 7.1 Stack Tecnológico Completo

```
┌─────────────────────────────────────────────────────────┐
│                    CAPA DE PRESENTACIÓN                  │
├─────────────────────────────────────────────────────────┤
│  HTML5 | Blade Templates | TailwindCSS 3 | Alpine.js    │
├─────────────────────────────────────────────────────────┤
│                    CAPA DE APLICACIÓN                    │
├─────────────────────────────────────────────────────────┤
│  Laravel 11 | Controllers | Models | Policies | Routes   │
│  Filament 3 | Services | Middleware | Validation         │
├─────────────────────────────────────────────────────────┤
│                   CAPA DE LÓGICA DE NEGOCIO              │
├─────────────────────────────────────────────────────────┤
│  Eloquent ORM | Repositories | Business Logic            │
│  Event Listeners | Job Queues                            │
├─────────────────────────────────────────────────────────┤
│                    CAPA DE ACCESO A DATOS                │
├─────────────────────────────────────────────────────────┤
│  MySQL Database | Migrations | Seeders                   │
├─────────────────────────────────────────────────────────┤
│                    SERVICIOS EXTERNOS                    │
├─────────────────────────────────────────────────────────┤
│  Mail (SMTP) | Storage (Local/S3) | Auth (Laravel Auth)  │
└─────────────────────────────────────────────────────────┘
```

### 7.2 Estructura de Directorios

```
badiapadeltour/
├── app/
│   ├── Filament/              # Configuración de Panel Admin
│   ├── Http/
│   │   ├── Controllers/       # Controladores (Bpt/, Tienda/, Auth/)
│   │   └── Requests/          # Form Requests (Validación)
│   ├── Mail/                  # Clases de Email
│   ├── Models/                # Modelos Eloquent
│   ├── Providers/             # Service Providers
│   └── View/                  # View Components
├── bootstrap/
│   ├── app.php                # Bootstrap de aplicación
│   └── providers.php          # Service Providers
├── config/                    # Archivos de configuración
├── database/
│   ├── factories/             # Model Factories
│   ├── migrations/            # Migraciones de BD
│   └── seeders/               # Seeders de datos
├── docs/                      # Documentación del proyecto
├── public/                    # Assets públicos
│   ├── assets/                # CSS, JS compilado
│   ├── storage/               # Archivos de usuario
│   └── index.php              # Entry point
├── resources/
│   ├── css/                   # Estilos CSS
│   ├── js/                    # JavaScript
│   └── views/                 # Plantillas Blade
├── routes/                    # Definición de rutas
│   ├── auth.php
│   ├── console.php
│   └── web.php
├── storage/
│   ├── app/                   # Almacenamiento de archivos
│   ├── framework/             # Cache, sesiones, vistas
│   └── logs/                  # Archivos de log
├── tests/                     # Tests (Unit, Feature)
├── vendor/                    # Dependencias de Composer
├── .env                       # Variables de entorno
├── .env.example               # Plantilla de variables
├── composer.json              # Dependencias PHP
├── package.json               # Dependencias Node
├── vite.config.js             # Configuración de Vite
├── tailwind.config.js         # Configuración de TailwindCSS
└── README.md                  # Documentación principal
```

### 7.3 Diagrama de Entidad-Relación (ER)

```
┌──────────────────┐
│     USUARIOS     │
├──────────────────┤
│ id (PK)          │
│ nombre           │
│ email (UNIQUE)   │
│ password         │
│ teléfono         │
│ created_at       │
│ updated_at       │
└────────┬─────────┘
         │
    ┌────┴─────────────────────────────┐
    │                                  │
    ▼                                  ▼
┌──────────────────┐        ┌──────────────────┐
│   RESERVAS       │        │    PEDIDOS       │
├──────────────────┤        ├──────────────────┤
│ id (PK)          │        │ id (PK)          │
│ user_id (FK)     │        │ user_id (FK)     │
│ pista_id (FK)    │        │ total            │
│ fecha_reserva    │        │ estado           │
│ hora_inicio      │        │ created_at       │
│ hora_fin         │        │ updated_at       │
│ estado           │        └─────────┬────────┘
│ precio_total     │                  │
│ created_at       │                  ▼
│ updated_at       │        ┌──────────────────────┐
└────────┬─────────┘        │  PEDIDO_PRODUCTO     │
         │                  ├──────────────────────┤
         │                  │ id (PK)              │
         │                  │ pedido_id (FK)       │
         │                  │ producto_id (FK)     │
         │                  │ cantidad             │
         │                  │ precio_unitario      │
         └────────┬─────────┴──────────┬───────────┘
                  │                    │
                  ▼                    ▼
        ┌──────────────────┐  ┌──────────────────┐
        │      PISTAS      │  │   PRODUCTOS      │
        ├──────────────────┤  ├──────────────────┤
        │ id (PK)          │  │ id (PK)          │
        │ complejo_id (FK) │  │ nombre           │
        │ nombre           │  │ descripción      │
        │ tipo             │  │ precio           │
        │ superficie       │  │ stock            │
        │ precio_hora      │  │ categoria_id (FK)│
        │ disponible       │  │ imagen           │
        │ imagen           │  │ created_at       │
        │ created_at       │  │ updated_at       │
        │ updated_at       │  └──────────────────┘
        └────────┬─────────┘         ▲
                 │                   │
                 ▼                   │
        ┌──────────────────┐         │
        │   COMPLEJOS      │         │
        ├──────────────────┤         │
        │ id (PK)          │    ┌────┴──────────┐
        │ nombre           │    │               │
        │ dirección        │    ▼               ▼
        │ ciudad           │  ┌──────────────────┐
        │ provincia        │  │   CATEGORÍAS     │
        │ teléfono         │  ├──────────────────┤
        │ email            │  │ id (PK)          │
        │ descripción      │  │ nombre           │
        │ imagen           │  │ descripción      │
        │ created_at       │  │ created_at       │
        │ updated_at       │  │ updated_at       │
        └──────────────────┘  └──────────────────┘
```

---

## 8. PRUEBAS Y ASEGURAMIENTO DE CALIDAD

### 8.1 Testing Strategy

#### 8.1.1 Tests Implementados

```php
// tests/Feature/ReservaTest.php
✓ Crear reserva autenticado
✓ No permitir reserva sin autenticar
✓ Validar disponibilidad de pista
✓ Calcular precio correctamente
✓ Cancelar reserva
✓ Listar mis reservas

// tests/Feature/ProductoTest.php
✓ Ver listado de productos
✓ Ver detalle de producto
✓ Agregar producto al carrito
✓ Eliminar producto del carrito
✓ Crear pedido exitosamente

// tests/Unit/ModelTest.php
✓ Relaciones de modelos
✓ Validación de datos
✓ Métodos personalizados
```

#### 8.1.2 Ejecución de Tests

```bash
# Ejecutar todos los tests
php artisan test

# Ejecutar tests específicos
php artisan test tests/Feature/ReservaTest.php

# Con cobertura de código
php artisan test --coverage

# Tests en paralelo
php artisan test --parallel
```

### 8.2 Checklist de Despliegue

- [ ] Base de datos creada y migraciones ejecutadas
- [ ] Variables de entorno configuradas correctamente
- [ ] SSL/HTTPS habilitado
- [ ] Email configurado y funcionando
- [ ] Almacenamiento de archivos configurado
- [ ] Caché optimizado
- [ ] Assets compilados (CSS/JS)
- [ ] Permisos de directorios correctos
- [ ] Cron jobs configurados
- [ ] Backups automáticos funcionando
- [ ] Monitoreo y alertas activos
- [ ] Tests pasando correctamente
- [ ] Documentación actualizada

---

## 9. SOPORTE Y MANTENIMIENTO

### 9.1 Documentación Técnica

- **README.md:** Guía rápida de instalación
- **MEMORIA_PROYECTO.md:** Documentación detallada
- **MEMORIA_COMPLETA.md:** Este documento
- **API Documentation:** (Opcional - si se implementa)

### 9.2 Contacto y Soporte

```
Para preguntas o reportar problemas:
- Email: support@badiapadeltour.com
- Repositorio: [GitLab/GitHub URL]
- Documentación: docs/
```

### 9.3 Control de Versiones

```
Versión Actual: 1.0.0

Historial:
- 1.0.0 (Enero 2025) - Versión inicial
```

---

## 10. CONCLUSIONES

### 10.1 Logros Alcanzados

✅ **Arquitectura Sólida:** Sistema modular y escalable basado en Laravel 11

✅ **Funcionalidades Completas:** Todos los módulos implementados y funcionales

✅ **Panel Administrativo Profesional:** Interfaz moderna con Filament 3

✅ **Experiencia de Usuario:** Diseño responsivo y atractivo con TailwindCSS

✅ **Seguridad:** Autenticación, autorización y protección contra vulnerabilidades

✅ **Documentación Completa:** Memoria detallada y código bien documentado

### 10.2 Fortalezas del Proyecto

1. **Flexibilidad y Escalabilidad:** Arquitectura preparada para crecimiento
2. **Mantenibilidad:** Código limpio y bien estructurado
3. **Seguridad:** Implementación de buenas prácticas de seguridad
4. **Performance:** Optimizaciones de base de datos y caching
5. **UX/UI:** Interfaz intuitiva y diseño coherente

### 10.3 Áreas de Mejora Futura

1. **API REST:** Implementar API para aplicaciones móviles
2. **Sistema de Pagos:** Integración con Stripe o PayPal
3. **Notificaciones:** Sistema de alertas en tiempo real
4. **Analytics:** Dashboards con métricas de negocio
5. **Mobile App:** Aplicaciones nativas para iOS y Android
6. **Internacionalización:** Soporte para múltiples idiomas

### 10.4 Recomendaciones de Producción

```
ANTES DE IR A PRODUCCIÓN:

1. Seguridad:
   - Cambiar todas las claves por defecto
   - Configurar HTTPS/SSL
   - Validar todas las inputs
   - Implementar rate limiting
   - Realizar auditoría de seguridad

2. Performance:
   - Optimizar imágenes
   - Implementar CDN
   - Configurar caching adecuadamente
   - Realizar load testing
   - Monitorear recursos del servidor

3. Datos:
   - Establecer política de backups
   - Documentar procedimientos de recuperación
   - Implementar audit logs
   - Configurar alertas de errores

4. Operaciones:
   - Documentar procesos operacionales
   - Entrenar a equipo de soporte
   - Establecer SLA de disponibilidad
   - Configurar monitoreo 24/7
```

### 10.5 Resumen Final

**Badia Padel Tour** representa una aplicación web moderna, completa y profesional que cumple todos los requisitos del módulo de Desenvolvimento en Entorn Servidor. El proyecto demuestra dominio de:

- **Framework Laravel 11:** Implementación de patrones MVC, Eloquent ORM, Migrations
- **Panel Administrativo:** Filament 3 con interfaz intuitiva y funcionalidades avanzadas
- **Frontend Moderno:** TailwindCSS, diseño responsivo, experiencia de usuario mejorada
- **Seguridad:** Autenticación, autorización, protección de datos
- **Base de Datos:** Diseño relacional, migraciones, seeders
- **Mejores Prácticas:** Código limpio, documentación, testing

El sistema está **listo para producción** con las configuraciones apropiadas y proporciona una base sólida para futuras expansiones y mejoras.

---

**Documento Generado:** 8 de Enero de 2025  
**Versión:** 1.0  
**Estado:** Completo y Revisado

