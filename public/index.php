<?php
require_once __DIR__ . '/../app/Response.php';
require_once __DIR__ . '/../app/Database.php';
require_once __DIR__ . '/../app/Controllers/ContentController.php';

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
$basePath = rtrim(dirname($script), '/');
if ($basePath !== '' && $basePath !== '.' && str_starts_with($path, $basePath)) {
    $path = substr($path, strlen($basePath)) ?: '/';
}
$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

if ($path === '/' || $path === '/index.php') {
    header('Content-Type: text/html; charset=utf-8');
    readfile(__DIR__ . '/explorer.html');
    exit;
}
if ($method === 'OPTIONS') {
    http_response_code(204);
    exit;
}

try {
    $db = Database::connection();
    $controller = new ContentController($db);

    if ($path === '/api' && $method === 'GET') {
        Response::json(['nombre' => 'Streaming API', 'estado' => 'activo', 'base_datos' => 'MySQL/MariaDB', 'requiere_token' => false]);
    }
    if ($path === '/api/contenidos') {
        if ($method === 'GET') $controller->index();
        if ($method === 'POST') {
            $body = json_decode(file_get_contents('php://input') ?: '{}', true);
            $controller->create(is_array($body) ? $body : []);
        }
    }
    if (preg_match('#^/api/contenidos/(\\d+)$#', $path, $matches)) {
        $id = (int)$matches[1];
        if ($method === 'GET') $controller->show($id);
        if ($method === 'PUT') {
            $body = json_decode(file_get_contents('php://input') ?: '{}', true);
            $controller->update($id, is_array($body) ? $body : []);
        }
        if ($method === 'DELETE') $controller->delete($id);
    }
    if (str_starts_with($path, '/api/')) {
        header('Allow: GET, POST, PUT, DELETE, OPTIONS');
        Response::json(['mensaje' => 'Ruta o método no disponible'], 405);
    }
} catch (PDOException $error) {
    error_log($error->getMessage());
    Response::json(['mensaje' => 'No se pudo conectar a MySQL. Importe database/streaming.sql y revise DB_HOST, DB_PORT, DB_NAME, DB_USER y DB_PASSWORD.'], 503);
}

http_response_code(404);
header('Content-Type: application/json; charset=utf-8');
echo json_encode(['mensaje' => 'Ruta no encontrada'], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
