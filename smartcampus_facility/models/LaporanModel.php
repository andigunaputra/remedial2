<?php
require_once __DIR__ . '/../config.php';

class LaporanModel {
    private $db;

    public function __construct() {
        $this->db = getDB();
    }

    // Tentukan status otomatis dari jumlah fasilitas rusak
    public static function tentukanStatus($jumlah) {
        if ($jumlah >= 1 && $jumlah <= 2) return 'Ringan';
        elseif ($jumlah >= 3 && $jumlah <= 5) return 'Sedang';
        else return 'Berat';
    }

    public function getAll($user_id) {
        $stmt = $this->db->prepare("SELECT * FROM laporan WHERE user_id = ? ORDER BY created_at DESC");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getById($id, $user_id) {
        $stmt = $this->db->prepare("SELECT * FROM laporan WHERE id = ? AND user_id = ?");
        $stmt->bind_param("ii", $id, $user_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function create($data) {
        $stmt = $this->db->prepare("INSERT INTO laporan (user_id, lokasi_fasilitas, waktu_laporan, jumlah_fasilitas_rusak, status_kerusakan, deskripsi, foto_bukti) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ississs",
            $data['user_id'],
            $data['lokasi_fasilitas'],
            $data['waktu_laporan'],
            $data['jumlah_fasilitas_rusak'],
            $data['status_kerusakan'],
            $data['deskripsi'],
            $data['foto_bukti']
        );
        return $stmt->execute();
    }

    public function update($id, $user_id, $data) {
        $stmt = $this->db->prepare("UPDATE laporan SET lokasi_fasilitas=?, waktu_laporan=?, jumlah_fasilitas_rusak=?, status_kerusakan=?, deskripsi=?, foto_bukti=? WHERE id=? AND user_id=?");
        $stmt->bind_param("ssisssii",
            $data['lokasi_fasilitas'],
            $data['waktu_laporan'],
            $data['jumlah_fasilitas_rusak'],
            $data['status_kerusakan'],
            $data['deskripsi'],
            $data['foto_bukti'],
            $id,
            $user_id
        );
        return $stmt->execute();
    }

    public function delete($id, $user_id) {
        // Ambil foto dulu sebelum hapus
        $laporan = $this->getById($id, $user_id);
        if ($laporan) {
            $stmt = $this->db->prepare("DELETE FROM laporan WHERE id=? AND user_id=?");
            $stmt->bind_param("ii", $id, $user_id);
            if ($stmt->execute()) {
                // Hapus file foto jika ada
                if ($laporan['foto_bukti'] && file_exists(__DIR__ . '/../uploads/' . $laporan['foto_bukti'])) {
                    unlink(__DIR__ . '/../uploads/' . $laporan['foto_bukti']);
                }
                return true;
            }
        }
        return false;
    }

    public function getDashboardStats($user_id) {
        $stats = [];
        $res = $this->db->prepare("SELECT COUNT(*) as total FROM laporan WHERE user_id=?");
        $res->bind_param("i", $user_id);
        $res->execute();
        $stats['total'] = $res->get_result()->fetch_assoc()['total'];

        foreach (['Ringan', 'Sedang', 'Berat'] as $status) {
            $res = $this->db->prepare("SELECT COUNT(*) as cnt FROM laporan WHERE user_id=? AND status_kerusakan=?");
            $res->bind_param("is", $user_id, $status);
            $res->execute();
            $stats[strtolower($status)] = $res->get_result()->fetch_assoc()['cnt'];
        }

        $res = $this->db->prepare("SELECT * FROM laporan WHERE user_id=? ORDER BY created_at DESC LIMIT 5");
        $res->bind_param("i", $user_id);
        $res->execute();
        $stats['terbaru'] = $res->get_result()->fetch_all(MYSQLI_ASSOC);

        return $stats;
    }

    // Untuk API
    public function getAllForAPI($user_id = null) {
        if ($user_id) {
            $stmt = $this->db->prepare("SELECT l.*, u.nama as nama_user FROM laporan l JOIN users u ON l.user_id=u.id WHERE l.user_id=? ORDER BY l.created_at DESC");
            $stmt->bind_param("i", $user_id);
        } else {
            $stmt = $this->db->prepare("SELECT l.*, u.nama as nama_user FROM laporan l JOIN users u ON l.user_id=u.id ORDER BY l.created_at DESC");
        }
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getByIdForAPI($id) {
        $stmt = $this->db->prepare("SELECT l.*, u.nama as nama_user FROM laporan l JOIN users u ON l.user_id=u.id WHERE l.id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
}
