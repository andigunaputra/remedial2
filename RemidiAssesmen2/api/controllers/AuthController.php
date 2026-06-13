<?php
require_once __DIR__ . '/../models/UserModel.php';

class AuthController {
    private $userModel;

    public function __construct() {
        $this->userModel = new UserModel();
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function login() {
        $input = json_decode(file_get_contents('php://input'), true);
        $email = $input['email'] ?? '';
        $password = $input['password'] ?? '';

        if (empty($email) || empty($password)) {
            return jsonResponse(['error' => 'Email dan password wajib diisi'], 400);
        }

        $user = $this->userModel->findByEmail($email);
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_nama'] = $user['nama'];
            return jsonResponse([
                'message' => 'Login berhasil',
                'user' => [
                    'id' => $user['id'],
                    'nama' => $user['nama'],
                    'email' => $user['email']
                ]
            ]);
        }

        return jsonResponse(['error' => 'Email atau password salah'], 401);
    }

    public function register() {
        $input = json_decode(file_get_contents('php://input'), true);
        $nama = $input['nama'] ?? '';
        $email = $input['email'] ?? '';
        $password = $input['password'] ?? '';

        if (empty($nama) || empty($email) || empty($password)) {
            return jsonResponse(['error' => 'Semua field wajib diisi'], 400);
        }

        if ($this->userModel->emailExists($email)) {
            return jsonResponse(['error' => 'Email sudah terdaftar'], 400);
        }

        if ($this->userModel->create($nama, $email, $password)) {
            return jsonResponse(['message' => 'Registrasi berhasil'], 201);
        }

        return jsonResponse(['error' => 'Gagal registrasi'], 500);
    }

    public function me() {
        if (!isset($_SESSION['user_id'])) {
            return jsonResponse(['error' => 'Unauthorized'], 401);
        }

        $user = $this->userModel->findById($_SESSION['user_id']);
        return jsonResponse(['user' => $user]);
    }

    public function logout() {
        session_destroy();
        return jsonResponse(['message' => 'Logout berhasil']);
    }
}
