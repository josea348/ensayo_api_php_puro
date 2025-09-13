<?php
require_once __DIR__ . '/../dao/UsuarioDAO.php';

class UsuarioService {
    private $dao;

    public function __construct($db) {
        $this->dao = new UsuarioDAO($db);
    }

    public function listarUsuarios($id = null) {
        return $id ? $this->dao->obtenerPorId($id) : $this->dao->obtenerTodos();
    }

    public function crearUsuario($data) {
        if (!isset($data['nombre']) || strlen($data['nombre']) < 3) {
            return ['error' => 'Nombre inválido'];
        }
        $id = $this->dao->crear($data['nombre']);
        return ['id' => $id, 'nombre' => $data['nombre'], 'message' => 'Usuario registrado'];
    }

    public function actualizarUsuario($id, $data) {
        if (!isset($data['nombre']) || strlen($data['nombre']) < 3) {
            return ['error' => 'Nombre inválido'];
        }
        $this->dao->actualizar($id, $data['nombre']);
        return ['message' => 'Usuario actualizado'];
    }

    public function borrarUsuario($id) {
        $this->dao->borrar($id);
        return ['message' => 'Usuario borrado'];
    }
}
