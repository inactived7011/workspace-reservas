# Bitácora de Desarrollo - WorkSpace Hub

| Fecha | Actividad realizada | Tiempo | Responsable | Dificultades y solución |
| :--- | :--- | :--- | :--- | :--- |
| 05/11/2026 | Instalación base de Laravel y Breeze | — | Braulio Echevarria | Error de permisos en Composer. Solución: Ejecutar terminal como Administrador. |
| 05/11/2026 | Creación de Seeders de prueba | — | Braulio Echevarria | Ninguna. |
| 05/11/2026 | Configuración de vistas y rutas por rol | — | Braulio Echevarria | Error 404 tras login. Solución: Crear ruta puente en web.php. |
| 05/11/2026 | Aplicación de Branding (Tailwind) | — | Braulio Echevarria | Ninguna. |
| 12/11/2026 | Desarrollo de vistas y modal de reservas (Hito 2) | 3 horas | Braulio Echevarria | Conflicto con Alpine.js en bucles. Solución: Modal nativo x-data. |
| 17/11/2026 | Estructuración de documentación Hito 3 y cálculo de pesos | 1.5 horas | Braulio Echevarria | Ninguna. Ajuste de porcentajes al 70%. |
| 01/12/2026 | Implementación del CRUD completo de espacios en Panel Administrador (AdminController + vista) | 1.5 horas | Se protegió la eliminación de espacios con reservas asociadas y se usaron modales Alpine nativos con validación backend. |
| 01/12/2026 | Implementación de CRUD de espacios en Panel Admin y corrección de RoleMiddleware | 1.5 horas | Error `Target class [App\Http\Middleware\RoleMiddleware] does not exist` por falta de archivo del middleware tras registrar alias en `bootstrap/app.php`. Solución: creación de `RoleMiddleware.php` y `php artisan optimize:clear`. |
| 01/12/2026 | Implementación de reservas globales, reportes de ingresos y exportación CSV | 1.5 horas | Al integrar pestañas en `admin/dashboard.blade.php` se sobrescribió la tabla CRUD y el commit cayó en `main`. Solución: migración a rama `feature/modulo-reportes`, restauración completa de la vista y consolidación de consultas. |
| 01/12/2026 | Actualización de DatabaseSeeder con roles y reservas semilla, refactorización de ClienteController y generación de database/script.sql | 0.5 horas | Se detectó que `DatabaseSeeder` no asignaba rol `admin` en clones nuevos y faltaba `script.sql`. Solución: actualización del seeder, redondeo de totales y volcado SQL. |