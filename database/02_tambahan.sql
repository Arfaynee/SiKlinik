USE db_klinik;

-- Tabel tambahan untuk login. Tidak mengubah tiga tabel inti latihan.
CREATE TABLE IF NOT EXISTS users (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(80) NOT NULL,
    username VARCHAR(40) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('petugas','kepala_klinik') NOT NULL,
    dibuat_pada TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Akun demo: petugas / petugas123 dan kepala / kepala123.
INSERT IGNORE INTO users (nama, username, password_hash, role) VALUES
('Petugas Pendaftaran', 'petugas', '$2y$12$YTW6nrJjWaP0/KFBSMFuse1o7Z7Pn7N9Pvf7ZlFM7ivWf3mG/V4ym', 'petugas'),
('Kepala Klinik', 'kepala', '$2y$12$mjNZOEhNyDvBQJohlrqzRuNBj6t5CGNiynphrivAjsyDq3EMs5LpC', 'kepala_klinik');

-- Log koreksi kunjungan. Tabel ini tambahan opsional untuk memenuhi pencatatan waktu koreksi.
CREATE TABLE IF NOT EXISTS log_perubahan_kunjungan (
    id_log BIGINT AUTO_INCREMENT PRIMARY KEY,
    id_kunjungan INT NOT NULL,
    id_user INT NULL,
    data_lama TEXT NOT NULL,
    data_baru TEXT NOT NULL,
    waktu_koreksi TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_log_kunjungan (id_kunjungan),
    CONSTRAINT fk_log_kunjungan FOREIGN KEY (id_kunjungan)
      REFERENCES kunjungan(id_kunjungan),
    CONSTRAINT fk_log_user FOREIGN KEY (id_user)
      REFERENCES users(id_user) ON DELETE SET NULL
) ENGINE=InnoDB;
