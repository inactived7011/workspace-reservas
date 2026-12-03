# WorkSpace Hub

Aplicación web para la gestión y reserva de espacios de coworking (escritorios compartidos, salas de reuniones y oficinas privadas). Incluye autenticación con control de acceso por roles (`admin` y `cliente`), administración de catálogo, control de reservas y exportación de reportes financieros en CSV.

## Funcionalidades principales

### Panel Cliente (`/cliente/dashboard`)
- Exploración del catálogo de espacios disponibles ordenados por tarifa por hora.
- Búsqueda por nombre, ubicación o tipo, y filtrado por categoría de espacio.
- Creación de reservas con validación de disponibilidad, fecha, rango horario y cálculo automático del monto total según la duración y el precio por hora.
- Consulta del historial personal de reservas y cancelación de reservas propias.

### Panel Administrador (`/admin/dashboard` y `/admin/reservas`)
- Resumen de métricas del catálogo (total de espacios, disponibles e inactivos).
- CRUD completo de espacios: registro, edición, activación/desactivación de disponibilidad y eliminación protegida (impide borrar espacios con reservas asociadas).
- Listado global de reservas con filtros por estado (`Confirmada`, `Cancelada`) y rango de fechas.
- Cambio de estado de reservas, cálculo de ingresos confirmados y resumen de ingresos agrupado por espacio.
- Exportación de reportes filtrados en formato CSV (UTF-8 con BOM para Excel) y opción de impresión/PDF.

## Stack tecnológico

- **Backend:** PHP 8.3+, Laravel 13, Laravel Breeze (autenticación y perfil)
- **Base de datos:** SQLite (`database/database.sqlite`)
- **Frontend:** Blade, Tailwind CSS, Alpine.js 3
- **Build tool:** Vite 8

## Instalación local

### Requisitos previos
- PHP >= 8.3 (con extensión `pdo_sqlite`)
- Composer
- Node.js y npm

### Pasos

```bash
# 1. Clonar el repositorio
git clone https://github.com/inactived7011/workspace-reservas.git
cd workspace-reservas

# 2. Instalar dependencias de PHP y frontend
composer install
npm install

# 3. Configurar variables de entorno
cp .env.example .env

# 4. Crear el archivo de base de datos SQLite
# En Linux / macOS / Git Bash:
touch database/database.sqlite
# En PowerShell (Windows):
# New-Item -ItemType File -Path database/database.sqlite -Force

# 5. Generar clave de aplicación, ejecutar migraciones y poblar datos iniciales
php artisan key:generate
php artisan migrate --seed

# 6. Compilar assets e iniciar el servidor local
npm run build
php artisan serve
```

La aplicación quedará disponible en `http://127.0.0.1:8000`. Al iniciar sesión, `/dashboard` redirige automáticamente al panel correspondiente según el rol del usuario.

> **Respaldo SQL:** El repositorio incluye `database/script.sql` con el esquema completo y los datos iniciales exportados de SQLite como alternativa de respaldo si se prefiere importar la base de datos manualmente.

## Credenciales de prueba

Generadas automáticamente al ejecutar `php artisan migrate --seed` (`DatabaseSeeder`):

| Rol | Correo | Contraseña | Acceso inicial |
| :--- | :--- | :--- | :--- |
| Administrador | `admin@admin.com` | `password123` | `/admin/dashboard` |
| Cliente | `cliente@cliente.com` | `password123` | `/cliente/dashboard` |
