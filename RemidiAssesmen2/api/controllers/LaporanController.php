<?php
require_once __DIR__ . '/../models/LaporanModel.php';

class LaporanController {
    private $model;
    private $uploadDir;

    public function __construct() {
        $this->model = new LaporanModel();
        $this->uploadDir = __DIR__ . '/../uploads/';
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    private function getUserId() {
        return $_SESSION['user_id'] ?? null;
    }

    public function index() {
        $userId = $this->getUserId();
        if (!$userId) return jsonResponse(['error' => 'Unauthorized'], 401);

        $laporans = $this->model->getAll($userId);
        return jsonResponse($laporans);
    }

    public function show($id) {
        $userId = $this->getUserId();
        if (!$userId) return jsonResponse(['error' => 'Unauthorized'], 401);

        $laporan = $this->model->getById($id, $userId);
        if (!$laporan) return jsonResponse(['error' => 'Not Found'], 404);

        return jsonResponse($laporan);
    }

    public function store() {
        $userId = $this->getUserId();
        if (!$userId) return jsonResponse(['error' => 'Unauthorized'], 401);

        // Handle multipart/form-data for uploads
        $jumlah = (int)($_POST['jumlah_fasilitas_rusak'] ?? 0);
        $foto = $this->uploadFoto();

        $data = [
            'user_id' => $userId,
            'lokasi_fasilitas' => trim($_POST['lokasi_fasilitas'] ?? ''),
            'waktu_laporan' => $_POST['waktu_laporan'] ?? date('Y-m-d H:i:s'),
            'jumlah_fasilitas_rusak' => $jumlah,
            'status_kerusakan' => LaporanModel::tentukanStatus($jumlah),
            'deskripsi' => trim($_POST['deskripsi'] ?? ''),
            'foto_bukti' => $foto,
        ];

        if ($this->model->create($data)) {
            return jsonResponse(['message' => 'Laporan berhasil dibuat'], 201);
        }
        return jsonResponse(['error' => 'Gagal membuat laporan'], 500);
    }

    public function update($id) {
        $userId = $this->getUserId();
        if (!$userId) return jsonResponse(['error' => 'Unauthorized'], 401);

        $laporan = $this->model->getById($id, $userId);
        if (!$laporan) return jsonResponse(['error' => 'Not Found'], 404);

        // For PUT/PATCH with file upload in PHP, it's tricky.
        // Usually we use POST with _method=PUT or just stick to POST for uploads.
        // I'll handle it via POST and check for ID.
        
        $input = $_POST;
        if (empty($input)) {
            // Try to get from JSON if no files
            $input = json_decode(file_get_contents('php://input'), true) ?? [];
        }

        $jumlah = (int)($input['jumlah_fasilitas_rusak'] ?? $laporan['jumlah_fasilitas_rusak']);
        $foto = $laporan['foto_bukti'];

        if (!empty($_FILES['foto_bukti']['name'])) {
            $fotoBaru = $this->uploadFoto();
            if ($fotoBaru) {
                if ($laporan['foto_bukti'] && file_exists($this->uploadDir . $laporan['foto_bukti'])) {
                    unlink($this->uploadDir . $laporan['foto_bukti']);
                }
                $foto = $fotoBaru;
            }
        }

        $data = [
            'lokasi_fasilitas' => trim($input['lokasi_fasilitas'] ?? $laporan['lokasi_fasilitas']),
            'waktu_laporan' => $input['waktu_laporan'] ?? $laporan['waktu_laporan'],
            'jumlah_fasilitas_rusak' => $jumlah,
            'status_kerusakan' => LaporanModel::tentukanStatus($jumlah),
            'deskripsi' => trim($input['deskripsi'] ?? $laporan['deskripsi']),
            'foto_bukti' => $foto,
        ];

        if ($this->model->update($id, $userId, $data)) {
            return jsonResponse(['message' => 'Laporan berhasil diperbarui']);
        }
        return jsonResponse(['error' => 'Gagal memperbarui laporan'], 500);
    }

    public function delete($id) {
        $userId = $this->getUserId();
        if (!$userId) return jsonResponse(['error' => 'Unauthorized'], 401);

        if ($this->model->delete($id, $userId)) {
            return jsonResponse(['message' => 'Laporan berhasil dihapus']);
        }
        return jsonResponse(['error' => 'Gagal menghapus laporan'], 500);
    }

    public function stats() {
        $userId = $this->getUserId();
        if (!$userId) return jsonResponse(['error' => 'Unauthorized'], 401);

        $stats = $this->model->getDashboardStats($userId);
        return jsonResponse($stats);
    }

    private function uploadFoto() {
        if (empty($_FILES['foto_bukti']['name'])) return null;
        $file = $_FILES['foto_bukti'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $filename = uniqid('foto_') . '.' . $ext;
        if (!is_dir($this->uploadDir)) mkdir($this->uploadDir, 0755, true);
        if (move_uploaded_file($file['tmp_name'], $this->uploadDir . $filename)) {
            return $filename;
        }
        return null;
    }
}
