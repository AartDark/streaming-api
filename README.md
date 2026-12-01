# Streaming API — GA7-220501096-AA5-EV03

API REST en PHP 8.1 y MySQL/MariaDB. Incluye CRUD real sobre la tabla `contenidos`, script de base de datos y consola web para probar GET, POST, PUT y DELETE desde el navegador, sin token y sin Postman.

## Requisitos
- PHP 8.1+ con PDO y PDO MySQL habilitados.
- MySQL/MariaDB (XAMPP es suficiente).

## Instalar en XAMPP
1. Copie el repositorio a `C:\xampp\htdocs\streaming-api`.
2. Inicie Apache y MySQL.
3. En phpMyAdmin, importe `database/streaming.sql`.
4. Con valores predeterminados de XAMPP (host 127.0.0.1, puerto 3306, usuario root, clave vacía) no necesita configurar nada. Si cambian, defina DB_HOST, DB_PORT, DB_NAME, DB_USER y DB_PASSWORD.
5. Abra `http://localhost/streaming-api/public/`. Allí puede crear, consultar, actualizar y eliminar registros; cada acción muestra el método, ruta, código HTTP y JSON devuelto.

Alternativa: desde la raíz del proyecto ejecute `php -S 127.0.0.1:8000 router.php` y visite `http://127.0.0.1:8000/`.

## Rutas
- `GET /api`
- `GET /api/contenidos` (filtros opcionales: buscar, tipo, genero)
- `GET /api/contenidos/{id}`
- `POST /api/contenidos`
- `PUT /api/contenidos/{id}`
- `DELETE /api/contenidos/{id}`

POST y PUT reciben JSON con titulo, tipo (pelicula/serie), genero, anio, duracion_minutos y descripcion. El script SQL de entrega está en `database/streaming.sql`.

La autenticación por token se retiró para cumplir el criterio de evaluación. Es un ejercicio didáctico local: no publique esta API sin controles de acceso con datos reales, pues los visitantes podrán modificar o borrar registros.
