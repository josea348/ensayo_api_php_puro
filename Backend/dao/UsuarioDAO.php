<?php
class UsuarioDAO {
    private $pdo;

    public function __construct($db) {
        $this->pdo = $db;
    }

    public function obtenerTodos() {
        $stmt = $this->pdo->query("SELECT * FROM usuarios");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerPorId($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM usuarios WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function crear($nombre) {
        $stmt = $this->pdo->prepare("INSERT INTO usuarios(nombre) VALUES (?)");
        $stmt->execute([$nombre]);
        return $this->pdo->lastInsertId();
    }

    public function actualizar($id, $nombre) {
        $stmt = $this->pdo->prepare("UPDATE usuarios SET nombre=? WHERE id=?");
        return $stmt->execute([$nombre, $id]);
    }

    public function borrar($id) {
        $stmt = $this->pdo->prepare("DELETE FROM usuarios WHERE id=?");
        return $stmt->execute([$id]);
    }
}
