CREATE DATABASE IF NOT EXISTS KelasKU
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE KelasKU;

-- ==========================================================
-- 1. PENGGUNA & PROFIL (SESUAI HALAMAN REGISTER & KELOLA PENGGUNA)
-- ==========================================================
CREATE TABLE pengguna (
    id_pengguna INT AUTO_INCREMENT PRIMARY KEY,
    nama_lengkap VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    kata_sandi_hash VARCHAR(255) NOT NULL,
    peran ENUM('murid', 'guru', 'study_buddy', 'admin') NOT NULL,
    status_akun ENUM('AKTIF', 'MENUNGGU', 'NONAKTIF') DEFAULT 'AKTIF',
    dibuat_pada DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE profil_murid (
    id_pengguna INT PRIMARY KEY,
    jenjang_kelas VARCHAR(30) DEFAULT '12 SMA',
    universitas_tujuan VARCHAR(100) DEFAULT NULL,
    streak_belajar INT DEFAULT 0,
    FOREIGN KEY (id_pengguna) REFERENCES pengguna(id_pengguna) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE profil_guru (
    id_pengguna INT PRIMARY KEY,
    keahlian_mapel VARCHAR(80) DEFAULT 'Umum',
    biografi TEXT,
    FOREIGN KEY (id_pengguna) REFERENCES pengguna(id_pengguna) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE profil_study_buddy (
    id_pengguna INT PRIMARY KEY,
    nama_tampilan VARCHAR(100) NOT NULL,
    perkenalan_singkat TEXT,
    status_layanan ENUM('TERSEDIA', 'TIDAK_TERSEDIA') DEFAULT 'TERSEDIA',
    topik_pendampingan VARCHAR(255) DEFAULT NULL, -- Disimpan dipisah koma, misal: "Kesulitan materi,Jadwal belajar,Motivasi"
    link_whatsapp VARCHAR(255) DEFAULT NULL,
    link_google_meet VARCHAR(255) DEFAULT NULL,
    FOREIGN KEY (id_pengguna) REFERENCES pengguna(id_pengguna) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ==========================================================
-- 2. PAKET LANGGANAN & PEMBAYARAN
-- ==========================================================
CREATE TABLE paket_langganan (
    id_paket INT AUTO_INCREMENT PRIMARY KEY,
    nama_paket VARCHAR(80) NOT NULL,
    harga DECIMAL(12,2) NOT NULL,
    durasi_hari INT NOT NULL,
    batas_pendampingan_mingguan INT NOT NULL
) ENGINE=InnoDB;

CREATE TABLE transaksi (
    id_transaksi INT AUTO_INCREMENT PRIMARY KEY,
    id_murid INT NOT NULL,
    id_paket INT NOT NULL,
    nominal DECIMAL(12,2) NOT NULL,
    metode_pembayaran VARCHAR(50) NOT NULL,
    status_pembayaran ENUM('MENUNGGU', 'BERHASIL', 'GAGAL') DEFAULT 'MENUNGGU',
    dibayar_pada DATETIME DEFAULT NULL,
    FOREIGN KEY (id_murid) REFERENCES profil_murid(id_pengguna) ON DELETE CASCADE,
    FOREIGN KEY (id_paket) REFERENCES paket_langganan(id_paket) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ==========================================================
-- 3. KONTEN GURU & KURASI ADMIN (LATIHAN SOAL & VIDEO BELAJAR)
-- ==========================================================
CREATE TABLE latihan_soal (
    id_latihan INT AUTO_INCREMENT PRIMARY KEY,
    id_guru INT NOT NULL,
    id_admin_peninjau INT DEFAULT NULL,
    judul_latihan VARCHAR(150) NOT NULL,
    mata_pelajaran VARCHAR(60) NOT NULL,
    kelas VARCHAR(20) NOT NULL,
    topik VARCHAR(80) NOT NULL,
    durasi_menit INT NOT NULL DEFAULT 30,
    status_konten ENUM('DRAF', 'MENUNGGU', 'REVISI', 'TERBIT') DEFAULT 'DRAF',
    catatan_admin TEXT DEFAULT NULL,
    dibuat_pada DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_guru) REFERENCES profil_guru(id_pengguna) ON DELETE RESTRICT,
    FOREIGN KEY (id_admin_peninjau) REFERENCES pengguna(id_pengguna) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE butir_soal (
    id_soal INT AUTO_INCREMENT PRIMARY KEY,
    id_latihan INT NOT NULL,
    urutan_soal INT NOT NULL DEFAULT 1,
    pertanyaan TEXT NOT NULL,
    opsi_a VARCHAR(255) NOT NULL,
    opsi_b VARCHAR(255) NOT NULL,
    opsi_c VARCHAR(255) NOT NULL,
    opsi_d VARCHAR(255) NOT NULL,
    kunci_jawaban ENUM('A', 'B', 'C', 'D') NOT NULL,
    pembahasan TEXT,
    FOREIGN KEY (id_latihan) REFERENCES latihan_soal(id_latihan) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE video_belajar (
    id_video INT AUTO_INCREMENT PRIMARY KEY,
    id_guru INT NOT NULL,
    id_admin_peninjau INT DEFAULT NULL,
    id_latihan_pendamping INT DEFAULT NULL,
    judul_video VARCHAR(150) NOT NULL,
    deskripsi TEXT,
    file_video VARCHAR(255) NOT NULL,
    thumbnail_video VARCHAR(255) DEFAULT NULL,
    mata_pelajaran VARCHAR(60) NOT NULL,
    kelas VARCHAR(20) NOT NULL,
    topik VARCHAR(80) NOT NULL,
    durasi_menit INT DEFAULT 0,
    status_konten ENUM('DRAF', 'MENUNGGU', 'REVISI', 'TERBIT') DEFAULT 'DRAF',
    catatan_admin TEXT DEFAULT NULL,
    dibuat_pada DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_guru) REFERENCES profil_guru(id_pengguna) ON DELETE RESTRICT,
    FOREIGN KEY (id_admin_peninjau) REFERENCES pengguna(id_pengguna) ON DELETE SET NULL,
    FOREIGN KEY (id_latihan_pendamping) REFERENCES latihan_soal(id_latihan) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE riwayat_latihan_murid (
    id_riwayat INT AUTO_INCREMENT PRIMARY KEY,
    id_murid INT NOT NULL,
    id_latihan INT NOT NULL,
    skor DECIMAL(5,2) DEFAULT 0.00,
    jumlah_benar INT DEFAULT 0,
    total_soal INT DEFAULT 0,
    selesai_pada DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_murid) REFERENCES profil_murid(id_pengguna) ON DELETE CASCADE,
    FOREIGN KEY (id_latihan) REFERENCES latihan_soal(id_latihan) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ==========================================================
-- 4. STUDY BUDDY (JADWAL TERSEDIA & PERMINTAAN PENDAMPINGAN)
-- ==========================================================
CREATE TABLE jadwal_study_buddy (
    id_jadwal INT AUTO_INCREMENT PRIMARY KEY,
    id_buddy INT NOT NULL,
    hari ENUM('Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu') NOT NULL,
    jam_mulai TIME NOT NULL,
    jam_selesai TIME NOT NULL,
    status_slot ENUM('AKTIF', 'NONAKTIF') DEFAULT 'AKTIF',
    FOREIGN KEY (id_buddy) REFERENCES profil_study_buddy(id_pengguna) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE permintaan_pendampingan (
    id_permintaan INT AUTO_INCREMENT PRIMARY KEY,
    id_murid INT NOT NULL,
    id_buddy INT NOT NULL,
    topik_pendampingan VARCHAR(100) NOT NULL,
    tanggal_pendampingan DATE NOT NULL,
    slot_waktu VARCHAR(50) NOT NULL, -- Contoh: "16.00 - 16.30 WIB"
    pesan_murid TEXT NOT NULL,
    status ENUM('MENUNGGU', 'DITERIMA', 'DITOLAK', 'SELESAI') DEFAULT 'MENUNGGU',
    catatan_tindak_lanjut TEXT DEFAULT NULL,
    dibuat_pada DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_murid) REFERENCES profil_murid(id_pengguna) ON DELETE CASCADE,
    FOREIGN KEY (id_buddy) REFERENCES profil_study_buddy(id_pengguna) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ==========================================================
-- 5. DATA AWAL (SEED DATA SESUAI WIREFRAME)
-- ==========================================================
INSERT INTO pengguna (nama_lengkap, email, kata_sandi_hash, peran, status_akun) VALUES
('Alya Putri', 'alya.putri@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'murid', 'AKTIF'),
('Arif Pratama', 'arif.pratama@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'guru', 'AKTIF'),
('Nadia Rahma', 'nadia.rahma@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'study_buddy', 'AKTIF'),
('Admin Utama', 'admin@kelasku.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'AKTIF');
-- Password default semua akun di atas: "password"

INSERT INTO profil_murid (id_pengguna, jenjang_kelas, universitas_tujuan, streak_belajar)
VALUES (1, '11 SMA', 'Universitas Indonesia', 4);

INSERT INTO profil_guru (id_pengguna, keahlian_mapel, biografi)
VALUES (2, 'Matematika', 'Guru Matematika SMA fokus pada konsep Aljabar dan Persamaan Kuadrat.');

INSERT INTO profil_study_buddy (id_pengguna, nama_tampilan, perkenalan_singkat, status_layanan, topik_pendampingan, link_whatsapp, link_google_meet)
VALUES (
    3,
    'Nadia Rahma',
    'Teman diskusi untuk menyusun strategi belajar, mengatur waktu, dan membangun kebiasaan konsisten.',
    'TERSEDIA',
    'Kesulitan memahami materi,Menyusun jadwal belajar,Motivasi dan konsistensi,Persiapan ujian',
    'https://wa.me/6281200000000',
    'https://meet.google.com/abc-defg-hij'
);

INSERT INTO jadwal_study_buddy (id_buddy, hari, jam_mulai, jam_selesai, status_slot) VALUES
(3, 'Senin', '16:00:00', '18:30:00', 'AKTIF'),
(3, 'Rabu', '16:00:00', '18:30:00', 'AKTIF'),
(3, 'Jumat', '15:00:00', '17:00:00', 'AKTIF');

INSERT INTO paket_langganan (nama_paket, harga, durasi_hari, batas_pendampingan_mingguan) VALUES
('Paket Gratis', 0.00, 365, 2),
('Paket Intensif KelasKU', 99000.00, 30, 5);

INSERT INTO latihan_soal (id_guru, id_admin_peninjau, judul_latihan, mata_pelajaran, kelas, topik, durasi_menit, status_konten)
VALUES (2, 4, 'Persamaan kuadrat', 'Matematika', '10', 'Aljabar', 30, 'TERBIT');

INSERT INTO butir_soal (id_latihan, urutan_soal, pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d, kunci_jawaban, pembahasan)
VALUES (
    1,
    1,
    'Akar-akar dari x^2 - 5x + 6 = 0 adalah ...',
    '2 dan 3',
    '-2 dan -3',
    '1 dan -6',
    '-1 dan 6',
    'A',
    'x^2 - 5x + 6 = (x - 2)(x - 3) = 0. Maka x = 2 atau x = 3.'
);

INSERT INTO permintaan_pendampingan (id_murid, id_buddy, topik_pendampingan, tanggal_pendampingan, slot_waktu, pesan_murid, status)
VALUES (
    1,
    3,
    'Jadwal belajar',
    '2026-12-02',
    '16.00 - 16.30 WIB',
    'Saya kesulitan membagi waktu antara tugas sekolah dan persiapan ujian. Ingin dibantu menyusun jadwal belajar yang realistis.',
    'DITERIMA'
);