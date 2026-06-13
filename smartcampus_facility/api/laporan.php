<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../models/LaporanModel.php';

$model = new LaporanModel();

// Ambil method dan path
$method = $_SERVER['REQUEST_METHOD'];
$uri = $_SERVER['REQUEST_URI'];

// Parse ID dari URL: /api/laporan/123
preg_match('/\/api\/laporan(?:\/(\d+))?/', $uri, $matches);
$id = $matches[1] ?? null;

function jsonResponse($data, $code = 200) {
    http_response_code($code);
    echo json_encode(['status' => $code < 400 ? 'success' : 'error', 'data' => $data]);
    exit;
}

switch ($method) {
    case 'GET':
        if ($id) {
            $laporan = $model->getByIdForAPI($id);
            if ($laporan) jsonResponse($laporan);
            else jsonResponse(['message' => 'Data tidak ditemukan'], 404);
        } else {
            $laporans = $model->getAllForAPI();
            jsonResponse($laporans);
        }
        break;

    case 'POST':
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input) $input = $_POST;

        $jumlah = (int)($input['jumlah_fasilitas_rusak'] ?? 0);
        $data = [
            'user_id' => $input['user_id'] ?? 1,
            'lokasi_fasilitas' => $input['lokasi_fasilitas'] ?? '',
            'waktu_laporan' => $input['waktu_laporan'] ?? date('Y-m-d H:i:s'),
            'jumlah_fasilitas_rusak' => $jumlah,
            'status_kerusakan' => LaporanModel::tentukanStatus($jumlah),
            'deskripsi' => $input['deskripsi'] ?? '',
            'foto_bukti' => $input['foto_bukti'] ?? null,
        ];

        if (empty($data['lokasi_fasilitas'])) {
            jsonResponse(['message' => 'lokasi_fasilitas wajib diisi'], 400);
        }

        if ($model->create($data)) {
            jsonResponse(['message' => 'Laporan berhasil ditambahkan'], 201);
        } else {
            jsonResponse(['message' => 'Gagal menyimpan laporan'], 500);
        }
        break;

    case 'PUT':
    case 'PATCH':
        if (!$id) jsonResponse(['message' => 'ID diperlukan'], 400);
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input) jsonResponse(['message' => 'Data tidak valid'], 400);

        $laporan = $model->getByIdForAPI($id);
        if (!$laporan) jsonResponse(['message' => 'Data tidak ditemukan'], 404);

        $jumlah = (int)($input['jumlah_fasilitas_rusak'] ?? $laporan['jumlah_fasilitas_rusak']);
        $data = [
            'lokasi_fasilitas' => $input['lokasi_fasilitas'] ?? $laporan['lokasi_fasilitas'],
            'waktu_laporan' => $input['waktu_laporan'] ?? $laporan['waktu_laporan'],
            'jumlah_fasilitas_rusak' => $jumlah,
            'status_kerusakan' => LaporanModel::tentukanStatus($jumlah),
            'deskripsi' => $input['deskripsi'] ?? $laporan['deskripsi'],
            'foto_bukti' => $input['foto_bukti'] ?? $laporan['foto_bukti'],
        ];

        if ($model->update($id, $laporan['user_id'], $data)) {
            jsonResponse(['message' => 'Laporan berhasil diperbarui']);
        } else {
            jsonResponse(['message' => 'Gagal memperbarui laporan'], 500);
        }
        break;

    case 'DELETE':
        if (!$id) jsonResponse(['message' => 'ID diperlukan'], 400);
        $laporan = $model->getByIdForAPI($id);
        if (!$laporan) jsonResponse(['message' => 'Data tidak ditemukan'], 404);

        if ($model->delete($id, $laporan['user_id'])) {
            jsonResponse(['message' => 'Laporan berhasil dihapus']);
        } else {
            jsonResponse(['message' => 'Gagal menghapus laporan'], 500);
        }
        break;

    default:
        jsonResponse(['message' => 'Method tidak didukung'], 405);
}
