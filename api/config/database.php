<?php

class Database {
    private $host = 'localhost';
    private $db_name = 'joemark_db';
    private $username = 'root';
    private $password = '';
    private $conn;
    private $schemaPath;

    public function __construct() {
        $this->schemaPath = __DIR__ . '/../../database/schema.sql';
    }

    public function getConnection() {
        if ($this->conn !== null) {
            return $this->conn;
        }

        try {
            $this->conn = new PDO(
                "mysql:host={$this->host};charset=utf8mb4",
                $this->username,
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

            $this->conn->exec("CREATE DATABASE IF NOT EXISTS `{$this->db_name}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            $this->conn->exec("USE `{$this->db_name}`");

            $this->ensureSchema();

        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(['message' => 'Database connection failed: ' . $e->getMessage()]);
            exit;
        }

        return $this->conn;
    }

    private function ensureSchema() {
        $stmt = $this->conn->query("SHOW TABLES LIKE 'items'");
        $tableExists = $stmt->fetch();

        if (!$tableExists) {
            $schema = file_get_contents($this->schemaPath);
            if ($schema === false) {
                throw new RuntimeException('Failed to read schema file.');
            }

            $statements = explode(';', $schema);
            foreach ($statements as $statement) {
                $statement = trim($statement);
                if (!empty($statement) && stripos($statement, 'CREATE DATABASE') === false && stripos($statement, 'USE ') === false) {
                    $this->conn->exec($statement);
                }
            }
        }
    }
}
