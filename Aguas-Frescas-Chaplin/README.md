# Aguas Frescas Chaplin — Evidencia 2

Aplicación web desarrollada con Laravel y patrón MVC para administrar usuarios, clientes y pedidos de **Aguas Frescas Chaplin**, negocio familiar de Guadalajara fundado en 1972.

## Funcionalidad incluida

- Consulta pública del pedido mediante número de factura.
- Visualización del proceso y fecha actual; cuando está entregado muestra la fotografía de evidencia.
- Inicio y cierre de sesión; panel y módulos protegidos para usuarios registrados.
- Lista, alta y edición de usuarios, con rol, departamento y estado activo/inactivo.
- Lista, creación, consulta y edición de pedidos.
- Cambios de estado: recibido, en preparación, en ruta, entregado y cancelado.
- Carga de fotografía obligatoria al marcar un pedido en ruta o entregado.
- Eliminación lógica, listado de pedidos archivados y recuperación.
- Modelos con relaciones, migraciones con llaves primarias/foráneas y seeders con datos de prueba.

## Instalación

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Crear una base de datos MySQL llamada `aguas_frescas_chaplin` y ajustar las variables `DB_*` en `.env`. Después ejecutar:

```bash
php artisan migrate:fresh --seed
php artisan storage:link
php artisan serve
```

Abrir `http://127.0.0.1:8000`.

## Acceso de prueba

- Administrador: `admin@chaplin.test`
- Contraseña: `Chaplin2026!`

También se crean usuarios de Ventas, Preparación y Reparto con la misma contraseña, clientes de ejemplo y tres pedidos (`F-1001`, `F-1002`, `F-1003`) para probar el seguimiento público.

## Estructura MVC

- `app/Models`: modelos y relaciones Eloquent.
- `app/Http/Controllers`: autenticación, dashboard, usuarios, pedidos y seguimiento público.
- `database/migrations`: tablas, llaves primarias y foráneas.
- `database/seeders`: datos de prueba.
- `resources/views`: vistas Blade y plantillas.
- `routes/web.php`: rutas públicas y protegidas.
