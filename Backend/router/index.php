<?php
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../controllers/UsuarioController.php';

$db = (new Database())->getConnection();
$controller = new UsuarioController($db);

$method = $_SERVER['REQUEST_METHOD'];
$path = $_SERVER['PATH_INFO'] ?? '/';
$segments = explode('/', trim($path, '/'));
$id = $segments[1] ?? null;

if ($segments[0] === 'usuarios') {
    $controller->handleRequest($method, $id);
} else {
    header("Content-Type: application/json");
    echo json_encode(['error' => 'Ruta no encontrada']);
}
