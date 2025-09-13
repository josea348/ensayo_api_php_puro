<?php
require_once __DIR__ . '/../services/UsuarioService.php';

class UsuarioController {
    private $service;

    public function __construct($db) {
        $this->service = new UsuarioService($db);
    }

    public function handleRequest($method, $id = null) {
        header("Content-Type: application/json");

        switch ($method) {
            case 'GET':
                echo json_encode($this->service->listarUsuarios($id));
                break;
            case 'POST':
                $data = json_decode(file_get_contents("php://input"), true);
                echo json_encode($this->service->crearUsuario($data));
                break;
            case 'PUT':
                $data = json_decode(file_get_contents("php://input"), true);
                echo json_encode($this->service->actualizarUsuario($id, $data));
                break;
            case 'DELETE':
                echo json_encode($this->service->borrarUsuario($id));
                break;
            default:
                echo json_encode(['error' => 'Método no permitido']);
        }
    }
}
