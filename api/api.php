<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *'); // o la URL del front
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
  http_response_code(204);
  exit;
}

// Leer el cuerpo del POST (JSON)
$input = file_get_contents('php://input');
$data = json_decode($input, true);

// Procesar datos
$usuario = $data['usuario'] ?? 'desconocido';
$clave   = $data['contrasena'] ?? 0;
if($usuario=='admin'&& $clave=='123')
{ 
    $resultado=true;
    session_start();
    $_SESSION['usuario']=$usuario;
}
else
    $resultado=false;

// Devolver respuesta formato json
echo json_encode([
  'mensaje' => $resultado,
  'enviado'=>$data,
]);