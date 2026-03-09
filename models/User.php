<?php
require_once BASE_PATH . '/config/database.php';
require_once BASE_PATH . '/helpers/functions.php';

class User {
    private Database $db;

    public int    $id;
    public string $username;
    public string $password;
    public string $nama_lengkap;
    public string $role;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function login(string $username, string $password): ?array {
        $sql    = "SELECT * FROM users WHERE username = ? LIMIT 1";
        $result = $this->db->query($sql, 's', [$username]);

        if (empty($result)) return null;

        $user = $result[0];
        if (!verifyPassword($password, $user['password'])) return null;

        return $user;
    }

    public function getAll(): array {
        return $this->db->query("SELECT id, username, nama_lengkap, role, created_at FROM users ORDER BY id DESC");
    }

    public function findById(int $id): ?array {
        $result = $this->db->query("SELECT * FROM users WHERE id = ? LIMIT 1", 'i', [$id]);
        return $result[0] ?? null;
    }

    public function create(string $username, string $password, string $namaLengkap, string $role): int {
        $sql  = "INSERT INTO users (username, password, nama_lengkap, role) VALUES (?,?,?,?)";
        $hash = hashPassword($password);
        return $this->db->execute($sql, 'ssss', [$username, $hash, $namaLengkap, $role]);
    }

    public function update(int $id, string $namaLengkap, string $role, string $password = ''): int {
        if (!empty($password)) {
            $sql = "UPDATE users SET nama_lengkap=?, role=?, password=? WHERE id=?";
            return $this->db->execute($sql, 'sssi', [$namaLengkap, $role, hashPassword($password), $id]);
        }
        $sql = "UPDATE users SET nama_lengkap=?, role=? WHERE id=?";
        return $this->db->execute($sql, 'ssi', [$namaLengkap, $role, $id]);
    }

    public function delete(int $id): int {
        return $this->db->execute("DELETE FROM users WHERE id = ?", 'i', [$id]);
    }
}
