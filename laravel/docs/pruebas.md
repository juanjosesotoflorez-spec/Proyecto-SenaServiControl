# Guía de pruebas y verificación

Esta guía reúne las comprobaciones automatizadas y manuales para revisar que la aplicación siga funcionando después de un cambio. No reemplaza una revisión del código ni una copia de seguridad de la base de datos.

## 1. Preparación

Los comandos de esta guía se ejecutan desde `laravel\`. Desde la raíz del proyecto, abre PowerShell y entra a esa carpeta:

```powershell
Set-Location .\laravel
```

Antes de ejecutar las pruebas, confirma que PHP y Composer estén disponibles y que las dependencias de Laravel estén instaladas (`vendor\`). Para compilar los recursos del frontend también se necesita Node.js y las dependencias de npm (`node_modules\`).

## 2. Pruebas automatizadas

### Herramientas utilizadas

Las pruebas se implementan con las herramientas de prueba incluidas en Laravel (basadas en `Illuminate\Foundation\Testing\TestCase`) y **PHPUnit**. No se agregó una extensión o plugin adicional de Laravel para ejecutarlas:

- Laravel declara la versión mayor `^12.0` y PHP `^8.2` en [`composer.json`](../composer.json).
- PHPUnit está declarado como dependencia de desarrollo (`phpunit/phpunit`, `^11.5.3`) en ese mismo archivo.
- [`phpunit.xml`](../phpunit.xml) define las suites `Unit` y `Feature`, carga el autoloader de Composer y configura valores propios del entorno de pruebas.
- `php artisan test` es el comando de Laravel que ejecuta esas pruebas y presenta sus resultados.

Vite no ejecuta pruebas funcionales: `npm run build` únicamente comprueba que los recursos de CSS y JavaScript puedan compilarse para producción.

### Cómo se preparan y aíslan

- La clase base [`TestCase.php`](../tests/TestCase.php) inicia la aplicación de pruebas de Laravel y establece un secreto JWT conocido solo durante los tests.
- Las pruebas que heredan de [`LegacyApiTestCase.php`](../tests/Feature/Api/LegacyApiTestCase.php) configuran SQLite en memoria (`:memory:`) y crean las tablas mínimas que necesitan. Al terminar el proceso de prueba, esa base temporal desaparece; no se usa el MySQL de XAMPP ni la conexión de `.env`.
- Los demás casos usan la clase base de Laravel y las herramientas que requiere cada prueba. Por ejemplo, [PublicContactMessageTest.php](../tests/Feature/Api/PublicContactMessageTest.php) usa `Mail::fake()` para verificar el mensaje sin enviarlo a un servidor SMTP real.
- Las pruebas funcionales realizan solicitudes HTTP al código de la aplicación y comprueban respuestas, redirecciones, validaciones, permisos y datos. Las unitarias verifican unidades acotadas como modelos y tokens.

### Ejecutar todas las pruebas

```powershell
php artisan test
```

Laravel ejecuta las suites `Unit` y `Feature`. El código de salida debe ser `0` y PHPUnit debe indicar que todas las pruebas pasaron.

### Ejecutar una suite

```powershell
php artisan test --testsuite=Unit
php artisan test --testsuite=Feature
```

- **Unit:** comprueba unidades pequeñas como los modelos heredados y el servicio de tokens.
- **Feature:** comprueba flujos de la aplicación, autorización, páginas, API, reportes y operaciones.

### Ejecutar un archivo o una prueba concreta

```powershell
# Ejecutar todos los casos de un archivo
php artisan test tests\Feature\OperationsModulesTest.php

# Ejecutar un caso cuyo nombre coincida con el filtro
php artisan test --filter=test_landing_page_uses_named_routes_without_legacy_public_directory_paths
```

### Qué cubre cada archivo

**Pruebas unitarias**

- [DomainModelsTest.php](../tests/Unit/DomainModelsTest.php): correspondencia de los modelos con tablas y claves heredadas, enums y modelos de solo lectura.
- [JwtTokenServiceTest.php](../tests/Unit/JwtTokenServiceTest.php): emisión, lectura y revocación de tokens.

**Pruebas funcionales**

- [LegacyAuthRoutesTest.php](../tests/Feature/LegacyAuthRoutesTest.php): portada, navegación, acceso de invitados, redirecciones por rol y encabezados de seguridad.
- [ClienteRegistrationTest.php](../tests/Feature/Api/ClienteRegistrationTest.php): registro y acceso web, validación de datos y creación de cuentas de clientes.
- [ClienteContactUpdateTest.php](../tests/Feature/Api/ClienteContactUpdateTest.php): actualización de datos de contacto y validaciones de correo.
- [JwtAuthenticationTest.php](../tests/Feature/Api/JwtAuthenticationTest.php): autenticación de API con token Bearer, rechazo de credenciales inválidas y cierre de sesión.
- [VehiculoOwnershipTest.php](../tests/Feature/Api/VehiculoOwnershipTest.php): asociación de vehículos con clientes y restricciones para consultar o asignar vehículos.
- [PublicContactMessageTest.php](../tests/Feature/Api/PublicContactMessageTest.php): validación del formulario de contacto, contenido del mensaje y comportamiento de correo.
- [ClienteProfileTest.php](../tests/Feature/ClienteProfileTest.php): edición del perfil, carga de foto y acceso según el rol.
- [AdminRecordsTest.php](../tests/Feature/AdminRecordsTest.php): administración de clientes, vehículos y usuarios, incluyendo restricciones por relaciones e historial.
- [OperationsModulesTest.php](../tests/Feature/OperationsModulesTest.php): reportes PDF/CSV, detalles de servicios, permisos por rol, entregas, progreso técnico y paneles.

## 3. Compilación y rutas

```powershell
# Comprobar que los recursos frontend se compilan
npm run build

# Iniciar Vite en modo de desarrollo con recarga automática
npm run dev

# Consultar las rutas registradas por Laravel
php artisan route:list
```

La compilación detecta problemas de empaquetado de CSS o JavaScript; no comprueba por sí sola el comportamiento visual en un navegador. `route:list` confirma qué rutas están registradas, pero no prueba cada flujo.

## 4. Lista de comprobación manual en XAMPP

Usa una copia local de la base de datos y cuentas de prueba. No hagas estas comprobaciones directamente sobre datos productivos.

1. **Preparar el entorno:** inicia Apache y MySQL en XAMPP y confirma que `.env` apunta a la base local prevista. No publiques ni compartas sus credenciales.
2. **Abrir la portada:** visita `http://localhost/SENA_SERVITECA_1/`. Comprueba que cargue la página, que los enlaces principales funcionen y que no aparezcan errores de recursos en la pestaña *Network* del navegador.
3. **Probar acceso:** abre el formulario de inicio de sesión, intenta credenciales incorrectas y confirma que se muestre un error sin revelar información sensible. Luego inicia sesión con una cuenta de prueba.
4. **Revisar permisos por rol:** entra con cuentas locales de administrador, recepcionista, técnico y cliente. Confirma que cada rol vea únicamente las páginas y acciones que le corresponden; prueba también abrir directamente una URL restringida.
5. **Revisar operaciones:** según el rol, prueba consultar o registrar servicios, ver detalles, actualizar el avance técnico y registrar una entrega válida. Confirma que no se permita entregar un servicio que aún no está finalizado.
6. **Revisar datos del cliente:** comprueba que un cliente solo pueda consultar sus propios vehículos y servicios; revisa también la edición del perfil y la validación de datos duplicados usando datos de prueba.
7. **Revisar reportes:** genera un PDF y una exportación CSV con filtros. Verifica que el archivo se descargue, abra correctamente y corresponda a los filtros elegidos.
8. **Revisar contacto:** envía un mensaje de prueba y valida el resultado en el buzón configurado. No uses direcciones ni contenido reales de clientes para esta comprobación.
9. **Revisar diseño adaptable:** prueba al menos una vista móvil estrecha y una vista de escritorio. Busca desbordamientos, controles difíciles de usar y errores en *Console* y *Network*.
10. **Revisar errores del servidor:** ante un fallo, consulta `laravel\storage\logs\laravel.log` y los registros de Apache/PHP de XAMPP. No pegues aquí contraseñas, tokens ni datos personales de esos registros.

Las rutas y respuestas exactas pueden variar según el módulo. En general, comprueba que el usuario autorizado complete la acción y que un usuario no autorizado reciba una denegación o redirección al acceso.

## 5. Límites y precauciones

- Los tests automatizados verifican la lógica con datos aislados; no certifican la conexión con el MySQL real de XAMPP ni validan datos existentes.
- En las pruebas de contacto se simula el correo. Que pasen no demuestra que SMTP esté configurado ni que un mensaje llegue a una bandeja real. La entrega real requiere una prueba manual controlada con el correo configurado.
- La compilación de Vite y las pruebas de PHPUnit no sustituyen las pruebas manuales en navegador. Actualmente no hay una suite automatizada de extremo a extremo de navegador documentada.
- No uses `migrate:fresh`, `db:wipe` ni otros comandos destructivos contra una base con datos reales. Antes de probar cambios de esquema, respalda la base y confirma que estás trabajando sobre una copia.

## 6. Última comprobación registrada

**Fecha:** 30 de noviembre de 2026.

| Comprobación | Comando | Resultado |
| --- | --- | --- |
| Pruebas automatizadas | `php artisan test` | **91 pruebas aprobadas, 447 aserciones**: 25 unitarias y 66 funcionales. |
| Compilación frontend | `npm run build` | Correcta con Vite 6.4.6; procesó 124 módulos. |
| Ejecuciones dirigidas | `php artisan test --testsuite=Unit`, `--testsuite=Feature`, selector de archivo y `--filter` | Selectores verificados; las pruebas seleccionadas pasaron. |

Estos resultados son una referencia de esa ejecución, no una garantía de que futuras modificaciones sigan pasando. Repite `php artisan test` y `npm run build` después de cambios relevantes.
