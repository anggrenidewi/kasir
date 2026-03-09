<?php

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'db_kasir');
define('DB_CHARSET', 'utf8mb4');


class Database {
    private static ?Database $instance = null;

    private mysqli $connection;

 
    private function __construct() {
        $this->connection = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

        if ($this->connection->connect_error) {
            die("Koneksi database gagal: " . $this->connection->connect_error);
        }

        $this->connection->set_charset(DB_CHARSET);
    }

    public static function getInstance(): Database {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    public function getConnection(): mysqli {
        return $this->connection;
    }

    public function query(string $sql, string $types = '', array $params = []): array {
        $stmt = $this->connection->prepare($sql);

        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }

        $stmt->execute();
        $result = $stmt->get_result();
        $data = [];

        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }

        $stmt->close();
        return $data;
    }

    public function execute(string $sql, string $types = '', array $params = []): int {
        $stmt = $this->connection->prepare($sql);

        if (!$stmt) {
            error_log("Prepare failed: " . $this->connection->error);
            return 0;
        }

        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }

        $stmt->execute();
        $result = strpos(strtoupper($sql), 'INSERT') === 0
            ? (int)$this->connection->insert_id
            : $stmt->affected_rows;

        $stmt->close();
        return $result;
    }
    
    private function __clone() {}
}
