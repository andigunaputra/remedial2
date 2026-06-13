<?php
require_once __DIR__ . '/../models/LaporanModel.php';

class LaporanController {
    private $model;
    private $uploadDir;

    public function __construct() {
        $this->model = new LaporanModel();
        $this->uploadDir = __DIR__ . '/../uploads/';
    }

    private function cekLogin() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . 'index.php?page=auth&action=login');
            exit;
        }
    }

    public function index() {
        $this->cekLogin();
        $laporans = $this->model->getAll($_SESSION['user_id']);
        require_once __DIR__ . '/../views/laporan/index.php';
    }

    public function create() {
        $this->cekLogin();
        require_once __DIR__ . '/../views/laporan/create.php';
    }

    public function store() {
        $this->cekLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . 'index.php?page=laporan&action=create');
            exit;
        }

        $jumlah = (int)($_POST['jumlah_fasilitas_rusak'] ?? 0);
        $foto = $this->uploadFoto();

        $data = [
            'user_id' => $_SESSION['user_id'],
            'lokasi_fasilitas' => trim($_POST['lokasi_fasilitas'] ?? ''),
            'waktu_laporan' => $_POST['waktu_laporan'] ?? '',
            'jumlah_fasilitas_rusak' => $jumlah,
            'status_kerusakan' => LaporanModel::tentukanStatus($jumlah),
            'deskripsi' => trim($_POST['deskripsi'] ?? ''),
            'foto_bukti' => $foto,
        ];

        $this->model->create($data);
        header('Location: ' . BASE_URL . 'index.php?page=laporan&action=index&msg=created');
        exit;
    }

    public function edit() {
        $this->cekLogin();
        $id = (int)($_GET['id'] ?? 0);
        $laporan = $this->model->getById($id, $_SESSION['user_id']);
        if (!$laporan) {
            header('Location: ' . BASE_URL . 'index.php?page=laporan&action=index');
            exit;
        }
        require_once __DIR__ . '/../views/laporan/edit.php';
    }

    public function update() {
        $this->cekLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . 'index.php?page=laporan&action=index');
            exit;
        }

        $id = (int)($_POST['id'] ?? 0);
        $laporan = $this->model->getById($id, $_SESSION['user_id']);
        if (!$laporan) {
            header('Location: ' . BASE_URL . 'index.php?page=laporan&action=index');
            exit;
        }

        $jumlah = (int)($_POST['jumlah_fasilitas_rusak'] ?? 0);

        // Handle upload foto baru
        $foto = $laporan['foto_bukti']; // tetap pakai yang lama
        if (!empty($_FILES['foto_bukti']['name'])) {
            $fotoBaru = $this->uploadFoto();
            if ($fotoBaru) {
                // Hapus foto lama
                if ($laporan['foto_bukti'] && file_exists($this->uploadDir . $laporan['foto_bukti'])) {
                    unlink($this->uploadDir . $laporan['foto_bukti']);
                }
                $foto = $fotoBaru;
            }
        }

        $data = [
            'lokasi_fasilitas' => trim($_POST['lokasi_fasilitas'] ?? ''),
            'waktu_laporan' => $_POST['waktu_laporan'] ?? '',
            'jumlah_fasilitas_rusak' => $jumlah,
            'status_kerusakan' => LaporanModel::tentukanStatus($jumlah),
            'deskripsi' => trim($_POST['deskripsi'] ?? ''),
            'foto_bukti' => $foto,
        ];

        $this->model->update($id, $_SESSION['user_id'], $data);
        header('Location: ' . BASE_URL . 'index.php?page=laporan&action=index&msg=updated');
        exit;
    }

    public function delete() {
        $this->cekLogin();
        $id = (int)($_GET['id'] ?? 0);
        $this->model->delete($id, $_SESSION['user_id']);
        header('Location: ' . BASE_URL . 'index.php?page=laporan&action=index&msg=deleted');
        exit;
    }

    private function uploadFoto() {
        if (empty($_FILES['foto_bukti']['name'])) return null;

        $file = $_FILES['foto_bukti'];
        $allowed = ['image/jpeg', 'image/jpg', 'image/png'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowedExt = ['jpg', 'jpeg', 'png'];

        if (!in_array($file['type'], $allowed) || !in_array($ext, $allowedExt)) {
            return null;
        }

        if ($file['size'] > 5 * 1024 * 1024) return null; // max 5MB

        $filename = uniqid('foto_') . '.' . $ext;
        if (!is_dir($this->uploadDir)) mkdir($this->uploadDir, 0755, true);
        move_uploaded_file($file['tmp_name'], $this->uploadDir . $filename);
        return $filename;
    }
}
