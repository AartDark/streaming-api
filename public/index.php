<?php
require_once __DIR__.'/../app/Response.php';
require_once __DIR__.'/../app/Database.php';
require_once __DIR__.'/../app/Controllers/ContentController.php';
$path=parse_url($_SERVER['REQUEST_URI']??'/',PHP_URL_PATH)?:'/';
$method=strtoupper($_SERVER['REQUEST_METHOD']??'GET');
if ($path==='/' || $path==='/index.php') { header('Content-Type: text/html; charset=utf-8'); readfile(__DIR__.'/explorer.html'); exit; }
if ($method==='OPTIONS') { http_response_code(204); exit; }
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
try {
  $db=Database::connection(); $c=new ContentController($db);
  if ($path==='/api' && $method==='GET') Response::json(['nombre'=>'Streaming API','estado'=>'activo','base_datos'=>'MySQL/MariaDB','requiere_token'=>false]);
  if ($path==='/api/contenidos') {
    if ($method==='GET') $c->index();
    if ($method==='POST') { $b=json_decode(file_get_contents('php://input')?:'{}',true); $c->create(is_array($b)?$b:[]); }
  }
  if (preg_match('#^/api/contenidos/(\d+)$#',$path,$m)) {
    $id=(int)$m[1];
    if ($method==='GET') $c->show($id);
    if ($method==='PUT') { $b=json_decode(file_get_contents('php://input')?:'{}',true); $c->update($id,is_array($b)?$b:[]); }
    if ($method==='DELETE') $c->delete($id);
  }
  if (str_starts_with($path,'/api/')) { header('Allow: GET, POST, PUT, DELETE, OPTIONS'); Response::json(['mensaje'=>'Ruta o método no disponible'],405); }
} catch (PDOException $e) {
  error_log($e->getMessage());
  Response::json(['mensaje'=>'No se pudo conectar a MySQL. Importe database/streaming.sql y revise DB_HOST, DB_PORT, DB_NAME, DB_USER y DB_PASSWORD.'],503);
}
http_response_code(404); header('Content-Type: application/json; charset=utf-8');
echo json_encode(['mensaje'=>'Ruta no encontrada'],JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT);
