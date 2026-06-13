<?php
require_once __DIR__ . '/../models/UserModel.php';

class AuthController {
    private $model;

    public function __construct() {
        $this->model = new UserModel();
    }

    public function login() {
        if (isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . 'index.php?page=dashboard');
            exit;
        }

        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            if (empty($email) || empty($password)) {
                $error = 'Email dan password wajib diisi.';
            } else {
                $user = $this->model->findByEmail($email);
                if ($user && password_verify($password, $user['password'])) {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_nama'] = $user['nama'];
                    $_SESSION['user_email'] = $user['email'];
                    header('Location: ' . BASE_URL . 'index.php?page=dashboard');
                    exit;
                } else {
                    $error = 'Email atau password salah.';
                }
            }
        }
        require_once __DIR__ . '/../views/auth/login.php';
    }

    public function register() {
        if (isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . 'index.php?page=dashboard');
            exit;
        }

        $error = '';
        $success = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nama = trim($_POST['nama'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            if (empty($nama) || empty($email) || empty($password)) {
                $error = 'Semua field wajib diisi.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'Format email tidak valid.';
            } elseif (strlen($password) < 6) {
                $error = 'Password minimal 6 karakter.';
            } elseif ($this->model->emailExists($email)) {
                $error = 'Email sudah terdaftar.';
            } else {
                if ($this->model->create($nama, $email, $password)) {
                    $success = 'Registrasi berhasil! Silakan login.';
                } else {
                    $error = 'Registrasi gagal, coba lagi.';
                }
            }
        }
        require_once __DIR__ . '/../views/auth/register.php';
    }

    public function logout() {
        session_destroy();
        header('Location: ' . BASE_URL . 'index.php?page=auth&action=login');
        exit;
    }
}
