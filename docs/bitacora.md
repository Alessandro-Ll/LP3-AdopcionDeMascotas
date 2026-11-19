# Bitácora de Desarrollo — Plataforma de Adopción de Mascotas (Huellas Huánuco)

**Estudiante:** Llanto Ildefonso, Alessandro D´niro  
**Asignatura:** Lenguaje de Programación III  
**Docente:** Mg. Omar Sulca Correa  

| Fecha | Actividad realizada | Tiempo | Dificultades y solución |
| :--- | :--- | :---: | :--- |
| 02/11/2026 | Configuración inicial del proyecto Laravel 12, conexión a base de datos MySQL en Laragon y definición de migraciones (`users`, `mascotas`, `solicitud_adopcions`). | 3 h | Conflicto con las tablas por defecto de Laravel; se ejecutó `php artisan migrate:fresh` tras ajustar las claves foráneas. |
| 05/11/2026 | Implementación de autenticación nativa (`LoginController`, `RegisterController`) y middleware personalizado `CheckRole` para separar accesos de `admin`, `refugio` y `adoptante`. | 4 h | El redireccionamiento tras el login fallaba porque faltaba registrar el alias `role` en `bootstrap/app.php`; se registró el middleware correctamente. |
| 09/11/2026 | Desarrollo del catálogo público (`CatalogController`) con filtro dinámico por especie y vista de detalle de mascota (`catalog/show.blade.php`). | 3 h | Error `RelationNotFoundException` al cargar `Mascota::with('user')`; se corrigió cambiando la relación a `refugio()` en el controlador. |
| 12/11/2026 | Implementación del módulo del Adoptante (`SolicitudController`): envío de solicitudes de adopción con validación y listado de historial personal. | 3.5 h | Se evitó que un usuario envíe solicitudes duplicadas o con campos vacíos agregando reglas de validación `required` en el backend y alertas flash. |
| 15/11/2026 | Desarrollo completo del módulo Refugio (`MascotaController` y vistas CRUD: `dashboard`, `create`, `edit`) y del módulo Administrador (`AdminSolicitudController`). | 4.5 h | Error `Route [admin.dashboard] not defined` y vistas faltantes de refugio; se definieron los grupos de rutas protegidas y se crearon las vistas Blade. |
| 18/11/2026 | Rediseño integral de la interfaz gráfica (UI/UX) utilizando CSS puro moderno: tarjetas con bordes redondeados, badges de estado, KPIs en dashboards y diseño dividido en login/registro. | 4 h | Las vistas de autenticación perdían el menú superior; se integraron dentro de `@extends('layouts.app')` para mantener la navegación uniforme. |
| 19/11/2026 | Ejecución de pruebas manuales, exportación de `database/script.sql`, documentación de evidencias visuales e integración en rama `main` mediante Pull Request. | 2.5 h | Verificación de ejecución limpia desde clon nuevo y revisión de acceso del docente en el repositorio privado de GitHub. |