<?php
class Database {
    private $pdo;

    public function __construct() {
        $config = require __DIR__ . '/.env.php';
        $dsn = "mysql:host={$config['DB_HOST']};dbname={$config['DB_NAME']};charset=utf8";

        try {
            $this->pdo = new PDO($dsn, $config['DB_USER'], $config['DB_PASS']);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $e) {
            die(json_encode(['error' => 'Error de conexión: ' . $e->getMessage()]));
        }
    }

    public function getConnection() {
        return $this->pdo;
    }
}
