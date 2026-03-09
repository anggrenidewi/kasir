<?php

require_once BASE_PATH . '/models/User.php';

class AuthController {
    private User $userModel;

    public function __construct() {
        $this->userModel = new User();
        startSession();
    }

    public function login(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(APP_URL . '/index.php?page=login');
        }

        $username = sanitize($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($username) || empty($password)) {
            setFlash('danger', 'Username dan password wajib diisi!');
            redirect(APP_URL . '/index.php?page=login');
        }

        $user = $this->userModel->login($username, $password);

        if ($user === null) {
            setFlash('danger', 'Username atau password salah!');
            redirect(APP_URL . '/index.php?page=login');
        }

        $_SESSION['user_id']   = $user['id'];
        $_SESSION['user']      = [
            'id'          => $user['id'],
            'username'    => $user['username'],
            'nama_lengkap'=> $user['nama_lengkap'],
            'role'        => $user['role'],
        ];
        $_SESSION['login_time'] = time();

        setFlash('success', 'Selamat datang, ' . $user['nama_lengkap'] . '!');
        redirect(APP_URL . '/index.php?page=dashboard');
    }

    public function logout(): void {
        $_SESSION = [];
        session_destroy();
        redirect(APP_URL . '/index.php?page=login');
    }
}
