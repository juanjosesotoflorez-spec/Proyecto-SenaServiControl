# Migración MVC de SenaServiControl

## Estado de la migración

El esquema de `database/sena_serviteca_1.sql` contiene 19 tablas, tres vistas y cuatro procedimientos almacenados. Laravel debe conectarse a esa base existente; no se deben ejecutar migraciones destructivas ni volver a crear sus tablas sin una revisión del esquema.

Esta primera etapa agrega modelos Eloquent para las tablas y vistas, enums de usuario/servicio y una ruta vertical funcional para inicio de sesión, consulta y registro de clientes, vehículos y servicios. Las transacciones del registro de servicio incluyen asignación, seguimiento inicial, notificación y auditoría. Los estados de servicio contemplan los valores sembrados en la base y los usados por las pantallas heredadas.

La portada pública ya está en `resources/views/home.blade.php`; `HomeController` la renderiza y sirve temporalmente los recursos de `css/`, `js/` e `imagenes/` desde la raíz. Apache envía el inicio del proyecto a Laravel. Estas carpetas de recursos se conservan hasta comprobar que ningún módulo heredado las use.

Se retiraron prototipos Laravel de búsqueda e historial que no tenían rutas registradas y cuyas vistas apuntaban a rutas inexistentes; esas funciones siguen pendientes de migración. También se quitaron la vista `welcome` sin uso y las pruebas de ejemplo generadas por Laravel que no comprobaban comportamiento real.

Los scripts de `codigos_php/` se conservan temporalmente. No son seguros de borrar todavía: los 42 archivos de la raíz de esa carpeta son puntos de entrada que incluyen otros 42 archivos ubicados por rol o compartidos. Las comprobaciones de sintaxis de PHP de los 84 scripts no encontraron errores.

## Destino de los archivos heredados

### Autenticación

| Archivo actual | Destino Laravel |
|---|---|
| `codigos_php/autenticacion/login.php` | `AuthController`, `LoginRequest`, `Usuario` y `resources/views/auth/login.blade.php` — migrado |
| `codigos_php/autenticacion/logout.php` | `AuthController::destroy` y ruta `POST /logout` — migrado |
| `codigos_php/autenticacion/register.php` | `AuthController`, `RegisterClienteRequest` y `resources/views/auth/register.blade.php` — migrado |
| `codigos_php/autenticacion/contacto.php` | `Api\PublicContactController`, ruta `api.contacto.store` y prueba de envío — migrado |

### Administración

| Archivo actual | Destino Laravel |
|---|---|
| `codigos_php/administrador/admin_clientes.php` | `ClienteController`, `ClienteRequest`, `UpdateAdminClienteRequest`, `Cliente` y `resources/views/clientes/` — migrado |
| `codigos_php/administrador/admin_vehiculos.php` | `VehiculoController`, `VehiculoRequest`, `UpdateAdminVehiculoRequest`, `Vehiculo` y `resources/views/vehiculos/` — migrado |
| `codigos_php/administrador/admin_servicios.php` | `ServicioController`, `ServicioRequest`, `Servicio` y `resources/views/servicios/` — migrado |
| `codigos_php/administrador/admin_repuestos.php` | `RepuestoController`, Form Requests, `Repuesto` y `resources/views/repuestos/`; pendiente |
| `codigos_php/administrador/admin_usuarios.php` | `UsuarioAdminController`, `UpdateAdminUsuarioRequest`, `Usuario` y `resources/views/usuarios/`; creación de cuentas pendiente |
| `codigos_php/administrador/dashboard_admin.php` | `DashboardController` y `resources/views/dashboard/index.blade.php` — migrado |

### Clientes

| Archivo actual | Destino Laravel |
|---|---|
| `codigos_php/cliente/cliente_perfil.php` | `ClientePerfilController`, Form Requests y `resources/views/perfil/` |
| `codigos_php/cliente/cliente_servicios.php` | `ServicioController`, `Servicio` y `resources/views/servicios/` — migrado |
| `codigos_php/cliente/cliente_solicitud_servicio.php` | `SolicitudServicioController`, Form Requests, `SolicitudServicio` y `resources/views/solicitudes/` |
| `codigos_php/cliente/cliente_vehiculos.php` | `VehiculoController`, `VehiculoRequest`, `Vehiculo` y `resources/views/vehiculos/` — migrado |
| `codigos_php/cliente/dashboard_cliente.php` | `DashboardController` y vista Blade del panel por rol — migrado |
| `codigos_php/cliente/registro_serviteca.php` | `SolicitudServicioController`, Form Requests y vista de solicitudes |

### Operaciones compartidas

| Archivo actual | Destino Laravel |
|---|---|
| `codigos_php/compartido/asignaciones_tecnicos.php` | `AsignacionTecnicoController`, Form Requests, `HistorialAsignacionTecnico` y vistas; pendiente |
| `codigos_php/compartido/dashboard_sidebar.php` | Layout/componentes Blade en `resources/views/layouts/` y `resources/views/components/` — migrado |
| `codigos_php/compartido/entregas.php` | `EntregaVehiculoController`, `EntregaVehiculoRequest`, `EntregaVehiculo` y pruebas — migrado |
| `codigos_php/compartido/historial_actividades.php` | `ActividadController`, `HistorialActividadUsuario` y vistas; pendiente |
| `codigos_php/compartido/historial_servicios.php` | `ServicioController`, `Servicio` y vistas de historial; pendiente |
| `codigos_php/compartido/incidencias.php` | `IncidenciaController`, Form Requests, `Incidencia` y vistas; pendiente |
| `codigos_php/compartido/mantenimientos.php` | `MantenimientoController`, Form Requests, `Mantenimiento` y vistas; pendiente |
| `codigos_php/compartido/notificaciones.php` | `NotificacionController`, `Notificacion` y vistas; pendiente |
| `codigos_php/compartido/perfil_usuario.php` | `PerfilController`, Form Requests y vistas de perfil; pendiente |
| `codigos_php/compartido/reparaciones.php` | `ReparacionController`, Form Requests, `Reparacion`/`DetalleReparacion` y vistas; pendiente |
| `codigos_php/compartido/reportes.php` | `ReporteController`, exportación PDF/CSV y vistas con pruebas — migrado |
| `codigos_php/compartido/solicitudes_servicio.php` | `SolicitudServicioController`, Form Requests, `SolicitudServicio` y vistas — migrado |
| `codigos_php/compartido/auditoria_helper.php` | `HistorialActividadUsuario` y, al completar la migración, un servicio de auditoría inyectable |

### Recepción

| Archivo actual | Destino Laravel |
|---|---|
| `codigos_php/recepcionista/actualizar_fecha_entrega.php` | acción de `ServicioController` y Form Request de fechas; pendiente |
| `codigos_php/recepcionista/guardar_servicios.php` | `ServicioController::store`, `StoreServicioRequest` y los modelos relacionados |
| `codigos_php/recepcionista/recepcionista_clientes.php` | `ClienteController` y vistas de clientes — migrado |
| `codigos_php/recepcionista/recepcionista_servicios.php` | `ServicioController` y vistas de servicios — migrado |
| `codigos_php/recepcionista/recepcionista_vehiculos.php` | `VehiculoController` y vistas de vehículos — migrado |
| `codigos_php/recepcionista/registro_cliente.php` | `ClienteController::store` y `ClienteRequest` — migrado |
| `codigos_php/recepcionista/registro_recepcionista.php` | `RecepcionistaController`, Form Requests, `Recepcionista` y vistas; pendiente |
| `codigos_php/recepcionista/registro_servicios.php` | `ServicioController` y vista de registro de servicios — migrado |
| `codigos_php/recepcionista/dashboard_recepcionista.php` | `DashboardController` y vista Blade del panel por rol — migrado |

### Técnicos

| Archivo actual | Destino Laravel |
|---|---|
| `codigos_php/tecnico/dashboard_tecnico.php` | `DashboardController` y vista Blade del panel por rol — migrado |
| `codigos_php/tecnico/seguimiento_tecnico.php` | `ServicioController::recordProgress`, `RecordServiceProgressRequest`, `Seguimiento` y pruebas |
| `codigos_php/tecnico/tecnico_reparaciones.php` | `ReparacionController`, Form Requests, `Reparacion` y vistas; pendiente |
| `codigos_php/tecnico/tecnico_servicios.php` | `ServicioController`, `Servicio` y vistas — migrado |

### Puntos de compatibilidad

Cada `codigos_php/<nombre>.php` ubicado directamente en la raíz incluye el archivo del mismo nombre en `administrador/`, `autenticacion/`, `cliente/`, `compartido/`, `recepcionista/` o `tecnico/`. Son envoltorios, no implementaciones duplicadas. Se deben retirar únicamente cuando se actualicen todos los enlaces, formularios y redirecciones a rutas Laravel con nombre.

`db.php` debe reemplazarse en el corte final por `config/database.php` y las variables `DB_*` de `.env`; no debe cargarse desde controladores ni vistas. Los procedimientos almacenados se conservan en el dump de la base mientras existan consumidores externos: `registrar_cliente`, `registrar_vehiculo` y `registrar_servicio` corresponden a altas gestionadas por sus controladores; `actualizar_estado_servicio` corresponde a la transición de estado en `ServicioController` o un servicio de dominio. El alta de servicio Laravel agrega en una sola transacción el historial, el seguimiento, la notificación y la auditoría que el procedimiento almacenado no cubre.

## Componentes Laravel agregados

- `app/Models/`: modelos para las 19 tablas, modelos de lectura para las tres vistas y relaciones explícitas sobre los nombres de tabla y claves primarias existentes.
- `app/Enums/`: roles y estado de usuario definidos por la base, más los estados de servicio iniciales verificados en el dump.
- `app/Http/Controllers/`: autenticación, panel, clientes, vehículos y servicios.
- `app/Http/Requests/`: validación de inicio de sesión y de altas de clientes, vehículos y servicios.
- `resources/views/`: layout, inicio de sesión, panel y páginas de clientes, vehículos y servicios.
- `routes/web.php`: rutas web Laravel protegidas con middleware `auth`/`guest`.
- `config/auth.php`: proveedor Eloquent configurado para la tabla heredada `usuario`.
- `.env.example`: conexión local MySQL para `sena_serviteca_1`; las credenciales de despliegue deben mantenerse exclusivamente en `.env`.

## Pasos para completar el corte

1. Importar o respaldar la base existente y configurar `.env` con credenciales locales; no versionar ese archivo.
2. Terminar los módulos que aún aparecen pendientes en la tabla (inventario de repuestos, reparaciones, mantenimientos, incidencias, notificaciones, historial y alta de recepcionistas) y agregar sus pruebas por rol. Los reportes PDF/CSV ya cuentan con rutas y pruebas.
3. Probar cada rol y flujo con una copia de la base; verificar que las consultas, auditorías y cambios transaccionales mantengan el comportamiento anterior.
4. [x] Migrar la portada a `resources/views/home.blade.php`, usar rutas nombradas y dirigir Apache a Laravel.
5. Configurar el servidor web con `laravel/public` como document root. Mantener el código de aplicación, `.env`, `storage/` y `vendor/` fuera del directorio público.
6. Eliminar `codigos_php/`, `db.php` y las dependencias Composer duplicadas solo después de comprobar que no quedan referencias activas y que los flujos migrados están aceptados.
