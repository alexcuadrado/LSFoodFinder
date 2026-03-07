<?php

class Database {
    private static $instance = null;
    private $conn;

    private $connection;
    private $host;
    private $db_name;
    private $username;
    private $password;

    private function __construct() {
        $envFilePath = __DIR__ . '/../.env';
        $env = file_exists($envFilePath) ? parse_ini_file($envFilePath) : [];

        $this->connection = $env['DB_CONNECTION'] ?? getenv('DB_CONNECTION') ?: 'mysql';
        $this->db_name = $env['DB_DATABASE'] ?? getenv('DB_DATABASE') ?: 'project_db';
        $this->username = $env['DB_USERNAME'] ?? getenv('DB_USERNAME') ?: 'root';
        $this->password = $env['DB_PASSWORD'] ?? getenv('DB_PASSWORD') ?: 'root';

        try {
            $dsn = "mysql:host=" . $this->connection . ";dbname=" . $this->db_name . ";charset=utf8mb4";
            $this->conn = new PDO($dsn, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $exception) {
            die("Error de conexión: " . $exception->getMessage());
        }
    }

    public static function getInstance() {
        if (self::$instance == null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    public function getConnection() {
        return $this->conn;
    }
}