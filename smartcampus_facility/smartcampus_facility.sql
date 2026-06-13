-- Database: smartcampus_facility
CREATE DATABASE IF NOT EXISTS smartcampus_facility CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE smartcampus_facility;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS laporan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    lokasi_fasilitas VARCHAR(100) NOT NULL,
    waktu_laporan DATETIME NOT NULL,
    jumlah_fasilitas_rusak INT NOT NULL,
    status_kerusakan ENUM('Ringan','Sedang','Berat') NOT NULL,
    deskripsi TEXT,
    foto_bukti VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Sample user (password: admin123)
INSERT INTO users (nama, email, password) VALUES
('Admin Kampus', 'admin@kampus.ac.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');
