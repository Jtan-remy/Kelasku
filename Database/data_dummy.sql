-- ==========================================================
-- KelasKU - DATA DUMMY TAMBAHAN
-- Jalankan SETELAH Schema.sql (database KelasKU sudah ada).
-- Aman dijalankan berulang: baris yang sudah ada dilewati (tidak diduplikasi).
-- Semua akun contoh memakai password: password
-- ==========================================================
USE KelasKU;
SET NAMES utf8mb4;

-- ---------- Akun ----------
INSERT IGNORE INTO pengguna (nama_lengkap, email, kata_sandi_hash, peran, status_akun) VALUES
('Arif Pratama', 'arif.pratama@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'guru', 'AKTIF'),
('Siti Nurhaliza', 'siti.nurhaliza@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'guru', 'AKTIF'),
('Budi Santoso', 'budi.santoso@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'guru', 'AKTIF'),
('Dewi Lestari', 'dewi.lestari@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'guru', 'AKTIF'),
('Rizky Ramadhan', 'rizky.ramadhan@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'guru', 'AKTIF'),
('Hendra Wijaya', 'hendra.wijaya@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'guru', 'MENUNGGU'),
('Bagas Prasetyo', 'bagas.prasetyo@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'murid', 'AKTIF'),
('Citra Maharani', 'citra.maharani@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'murid', 'AKTIF'),
('Dimas Anggara', 'dimas.anggara@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'murid', 'AKTIF'),
('Eka Wulandari', 'eka.wulandari@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'murid', 'AKTIF'),
('Fajar Nugroho', 'fajar.nugroho@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'murid', 'NONAKTIF'),
('Rafi Kurniawan', 'rafi.kurniawan@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'study_buddy', 'AKTIF'),
('Salsabila Putri', 'salsabila.putri@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'study_buddy', 'AKTIF'),
('Tania Permata', 'tania.permata@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'study_buddy', 'MENUNGGU');

SET @adm = (SELECT id_pengguna FROM pengguna WHERE email = 'admin@kelasku.com');
SET @alya = (SELECT id_pengguna FROM pengguna WHERE email = 'alya.putri@email.com');
SET @nadia = (SELECT id_pengguna FROM pengguna WHERE email = 'nadia.rahma@email.com');
SET @arif = (SELECT id_pengguna FROM pengguna WHERE email = 'arif.pratama@email.com');
SET @siti = (SELECT id_pengguna FROM pengguna WHERE email = 'siti.nurhaliza@email.com');
SET @budi = (SELECT id_pengguna FROM pengguna WHERE email = 'budi.santoso@email.com');
SET @dewi = (SELECT id_pengguna FROM pengguna WHERE email = 'dewi.lestari@email.com');
SET @rizky = (SELECT id_pengguna FROM pengguna WHERE email = 'rizky.ramadhan@email.com');
SET @hendra = (SELECT id_pengguna FROM pengguna WHERE email = 'hendra.wijaya@email.com');
SET @bagas = (SELECT id_pengguna FROM pengguna WHERE email = 'bagas.prasetyo@email.com');
SET @citra = (SELECT id_pengguna FROM pengguna WHERE email = 'citra.maharani@email.com');
SET @dimas = (SELECT id_pengguna FROM pengguna WHERE email = 'dimas.anggara@email.com');
SET @eka = (SELECT id_pengguna FROM pengguna WHERE email = 'eka.wulandari@email.com');
SET @fajar = (SELECT id_pengguna FROM pengguna WHERE email = 'fajar.nugroho@email.com');
SET @rafi = (SELECT id_pengguna FROM pengguna WHERE email = 'rafi.kurniawan@email.com');
SET @salsa = (SELECT id_pengguna FROM pengguna WHERE email = 'salsabila.putri@email.com');
SET @tania = (SELECT id_pengguna FROM pengguna WHERE email = 'tania.permata@email.com');

-- ---------- Profil murid ----------
INSERT IGNORE INTO profil_murid (id_pengguna, jenjang_kelas, universitas_tujuan, streak_belajar) VALUES
(@alya, '11 SMA', 'Universitas Indonesia', 4),
(@bagas, '12 SMA', 'Universitas Gadjah Mada', 6),
(@citra, '10 SMA', NULL, 2),
(@dimas, '11 SMA', 'Institut Teknologi Bandung', 3),
(@eka, '12 SMA', 'Universitas Airlangga', 9),
(@fajar, '10 SMA', NULL, 0);

-- ---------- Profil guru ----------
INSERT IGNORE INTO profil_guru (id_pengguna, keahlian_mapel, biografi) VALUES
(@arif, 'Matematika', 'Guru Matematika SMA fokus pada konsep Aljabar dan Persamaan Kuadrat.'),
(@siti, 'Fisika', 'Mengajar Fisika dengan banyak contoh kehidupan sehari-hari, dari kinematika sampai energi.'),
(@budi, 'Kimia', 'Pengajar Kimia yang suka membuat konsep stoikiometri terasa sederhana.'),
(@dewi, 'Biologi', 'Guru Biologi dengan minat pada biologi sel dan sistem tubuh manusia.'),
(@rizky, 'Bahasa Inggris', 'Mengajar grammar dan conversation untuk persiapan ujian dan kehidupan nyata.'),
(@hendra, 'Bahasa Indonesia', 'Guru Bahasa Indonesia, berpengalaman membimbing penulisan teks dan UTBK literasi.');

-- ---------- Profil & jadwal study buddy ----------
INSERT IGNORE INTO profil_study_buddy (id_pengguna, nama_tampilan, perkenalan_singkat, status_layanan, topik_pendampingan, link_whatsapp, link_google_meet) VALUES
(@rafi, 'Rafi Kurniawan', 'Mahasiswa semester akhir yang senang berbagi cara belajar efektif dan mengelola stres ujian.', 'TERSEDIA', 'Kesulitan memahami materi,Persiapan ujian,Strategi UTBK', 'https://wa.me/6281200000001', 'https://meet.google.com/rfi-kurn-001'),
(@salsa, 'Salsabila Putri', 'Pendamping belajar untuk membangun rutinitas dan konsistensi.', 'TIDAK_TERSEDIA', 'Menyusun jadwal belajar,Motivasi dan konsistensi', 'https://wa.me/6281200000002', NULL),
(@tania, 'Tania Permata', 'Siap menemani murid menyusun target belajar mingguan.', 'TERSEDIA', 'Menyusun jadwal belajar,Motivasi dan konsistensi', NULL, NULL);

INSERT INTO jadwal_study_buddy (id_buddy, hari, jam_mulai, jam_selesai, status_slot)
SELECT @rafi, 'Selasa', '16:00:00', '18:00:00', 'AKTIF' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM jadwal_study_buddy WHERE id_buddy = @rafi AND hari = 'Selasa' AND jam_mulai = '16:00:00');
INSERT INTO jadwal_study_buddy (id_buddy, hari, jam_mulai, jam_selesai, status_slot)
SELECT @rafi, 'Kamis', '16:00:00', '18:00:00', 'AKTIF' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM jadwal_study_buddy WHERE id_buddy = @rafi AND hari = 'Kamis' AND jam_mulai = '16:00:00');
INSERT INTO jadwal_study_buddy (id_buddy, hari, jam_mulai, jam_selesai, status_slot)
SELECT @rafi, 'Sabtu', '09:00:00', '11:00:00', 'AKTIF' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM jadwal_study_buddy WHERE id_buddy = @rafi AND hari = 'Sabtu' AND jam_mulai = '09:00:00');
INSERT INTO jadwal_study_buddy (id_buddy, hari, jam_mulai, jam_selesai, status_slot)
SELECT @salsa, 'Senin', '15:00:00', '17:00:00', 'AKTIF' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM jadwal_study_buddy WHERE id_buddy = @salsa AND hari = 'Senin' AND jam_mulai = '15:00:00');
INSERT INTO jadwal_study_buddy (id_buddy, hari, jam_mulai, jam_selesai, status_slot)
SELECT @tania, 'Rabu', '16:00:00', '18:00:00', 'AKTIF' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM jadwal_study_buddy WHERE id_buddy = @tania AND hari = 'Rabu' AND jam_mulai = '16:00:00');

-- ---------- Paket langganan tambahan ----------
INSERT INTO paket_langganan (nama_paket, harga, durasi_hari, batas_pendampingan_mingguan)
SELECT 'Paket Persiapan Ujian 3 Bulan', 249000.00, 90, 7 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM paket_langganan WHERE nama_paket = 'Paket Persiapan Ujian 3 Bulan');
SET @pkt_int = (SELECT id_paket FROM paket_langganan WHERE nama_paket = 'Paket Intensif KelasKU' LIMIT 1);
SET @pkt_ujian = (SELECT id_paket FROM paket_langganan WHERE nama_paket = 'Paket Persiapan Ujian 3 Bulan' LIMIT 1);

-- ---------- Latihan soal & butir soal ----------
INSERT INTO latihan_soal (id_guru, id_admin_peninjau, judul_latihan, mata_pelajaran, kelas, topik, durasi_menit, status_konten, catatan_admin, dibuat_pada)
SELECT @arif, @adm, 'Fungsi Kuadrat dan Grafiknya', 'Matematika', '10', 'Aljabar', 30, 'TERBIT', NULL, NOW() - INTERVAL 1 DAY FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM latihan_soal WHERE id_guru = @arif AND judul_latihan = 'Fungsi Kuadrat dan Grafiknya');
SET @l_fk = (SELECT id_latihan FROM latihan_soal WHERE id_guru = @arif AND judul_latihan = 'Fungsi Kuadrat dan Grafiknya' LIMIT 1);
INSERT INTO butir_soal (id_latihan, urutan_soal, pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d, kunci_jawaban, pembahasan)
SELECT @l_fk, 1, 'Titik puncak grafik fungsi y = x^2 - 4x + 3 adalah ...', '(2, -1)', '(2, 1)', '(-2, -1)', '(4, 3)', 'A', 'Absis puncak x = -b/2a = 4/2 = 2. Ordinat y = 2^2 - 4(2) + 3 = -1. Puncaknya (2, -1).' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM butir_soal WHERE id_latihan = @l_fk AND urutan_soal = 1);
INSERT INTO butir_soal (id_latihan, urutan_soal, pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d, kunci_jawaban, pembahasan)
SELECT @l_fk, 2, 'Persamaan sumbu simetri grafik y = 2x^2 - 8x + 5 adalah ...', 'x = 2', 'x = -2', 'x = 4', 'x = 1', 'A', 'Sumbu simetri x = -b/2a = 8/4 = 2.' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM butir_soal WHERE id_latihan = @l_fk AND urutan_soal = 2);
INSERT INTO butir_soal (id_latihan, urutan_soal, pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d, kunci_jawaban, pembahasan)
SELECT @l_fk, 3, 'Grafik fungsi y = x^2 - 9 memotong sumbu X di titik ...', '(0, -9)', '(-3, 0) dan (3, 0)', '(0, 3) dan (0, -3)', '(-9, 0) dan (9, 0)', 'B', 'Sumbu X berarti y = 0, sehingga x^2 - 9 = 0, (x - 3)(x + 3) = 0, x = 3 atau x = -3.' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM butir_soal WHERE id_latihan = @l_fk AND urutan_soal = 3);
INSERT INTO butir_soal (id_latihan, urutan_soal, pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d, kunci_jawaban, pembahasan)
SELECT @l_fk, 4, 'Nilai maksimum fungsi y = -x^2 + 6x - 5 adalah ...', '3', '5', '4', '-5', 'C', 'Karena a < 0, parabola terbuka ke bawah. Puncak di x = 3, sehingga y = -9 + 18 - 5 = 4.' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM butir_soal WHERE id_latihan = @l_fk AND urutan_soal = 4);
INSERT INTO butir_soal (id_latihan, urutan_soal, pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d, kunci_jawaban, pembahasan)
SELECT @l_fk, 5, 'Grafik fungsi y = x^2 + 2x + 5 memiliki sifat ...', 'Memotong sumbu X di dua titik', 'Menyinggung sumbu X', 'Terbuka ke bawah', 'Terbuka ke atas dan tidak memotong sumbu X', 'D', 'Diskriminan D = 2^2 - 4(1)(5) = -16 < 0 sehingga tidak memotong sumbu X. Karena a > 0, parabola terbuka ke atas.' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM butir_soal WHERE id_latihan = @l_fk AND urutan_soal = 5);

INSERT INTO latihan_soal (id_guru, id_admin_peninjau, judul_latihan, mata_pelajaran, kelas, topik, durasi_menit, status_konten, catatan_admin, dibuat_pada)
SELECT @arif, @adm, 'Trigonometri Dasar', 'Matematika', '10', 'Trigonometri', 25, 'TERBIT', NULL, NOW() - INTERVAL 2 DAY FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM latihan_soal WHERE id_guru = @arif AND judul_latihan = 'Trigonometri Dasar');
SET @l_tri = (SELECT id_latihan FROM latihan_soal WHERE id_guru = @arif AND judul_latihan = 'Trigonometri Dasar' LIMIT 1);
INSERT INTO butir_soal (id_latihan, urutan_soal, pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d, kunci_jawaban, pembahasan)
SELECT @l_tri, 1, 'Pada segitiga siku-siku, sin θ sama dengan ...', 'Sisi samping / sisi miring', 'Sisi depan / sisi miring', 'Sisi depan / sisi samping', 'Sisi miring / sisi depan', 'B', 'Sin = depan per miring (sin-de-mi).' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM butir_soal WHERE id_latihan = @l_tri AND urutan_soal = 1);
INSERT INTO butir_soal (id_latihan, urutan_soal, pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d, kunci_jawaban, pembahasan)
SELECT @l_tri, 2, 'Nilai sin 30° adalah ...', '1/2', '1/2 akar 3', '1', '0', 'A', 'Sudut istimewa: sin 30° = 1/2.' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM butir_soal WHERE id_latihan = @l_tri AND urutan_soal = 2);
INSERT INTO butir_soal (id_latihan, urutan_soal, pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d, kunci_jawaban, pembahasan)
SELECT @l_tri, 3, 'Nilai cos 60° adalah ...', '1/2 akar 3', '1', '1/2', '0', 'C', 'Sudut istimewa: cos 60° = 1/2.' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM butir_soal WHERE id_latihan = @l_tri AND urutan_soal = 3);
INSERT INTO butir_soal (id_latihan, urutan_soal, pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d, kunci_jawaban, pembahasan)
SELECT @l_tri, 4, 'Nilai tan 45° adalah ...', '0', '1', 'akar 3', 'Tidak terdefinisi', 'B', 'tan 45° = sin 45° / cos 45° = 1.' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM butir_soal WHERE id_latihan = @l_tri AND urutan_soal = 4);
INSERT INTO butir_soal (id_latihan, urutan_soal, pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d, kunci_jawaban, pembahasan)
SELECT @l_tri, 5, 'Sebuah segitiga siku-siku memiliki sisi depan 3 dan sisi samping 4. Nilai sin θ adalah ...', '4/5', '3/4', '5/3', '3/5', 'D', 'Sisi miring = akar(3^2 + 4^2) = 5. Maka sin θ = depan/miring = 3/5.' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM butir_soal WHERE id_latihan = @l_tri AND urutan_soal = 5);

INSERT INTO latihan_soal (id_guru, id_admin_peninjau, judul_latihan, mata_pelajaran, kelas, topik, durasi_menit, status_konten, catatan_admin, dibuat_pada)
SELECT @arif, @adm, 'Barisan dan Deret Aritmetika', 'Matematika', '11', 'Barisan dan Deret', 30, 'TERBIT', NULL, NOW() - INTERVAL 3 DAY FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM latihan_soal WHERE id_guru = @arif AND judul_latihan = 'Barisan dan Deret Aritmetika');
SET @l_bar = (SELECT id_latihan FROM latihan_soal WHERE id_guru = @arif AND judul_latihan = 'Barisan dan Deret Aritmetika' LIMIT 1);
INSERT INTO butir_soal (id_latihan, urutan_soal, pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d, kunci_jawaban, pembahasan)
SELECT @l_bar, 1, 'Suku ke-10 dari barisan 3, 7, 11, ... adalah ...', '36', '39', '43', '40', 'B', 'a = 3, b = 4. U10 = a + 9b = 3 + 36 = 39.' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM butir_soal WHERE id_latihan = @l_bar AND urutan_soal = 1);
INSERT INTO butir_soal (id_latihan, urutan_soal, pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d, kunci_jawaban, pembahasan)
SELECT @l_bar, 2, 'Beda dari barisan 5, 9, 13, 17 adalah ...', '3', '5', '4', '9', 'C', 'b = 9 - 5 = 4.' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM butir_soal WHERE id_latihan = @l_bar AND urutan_soal = 2);
INSERT INTO butir_soal (id_latihan, urutan_soal, pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d, kunci_jawaban, pembahasan)
SELECT @l_bar, 3, 'Jumlah 10 suku pertama deret 2 + 4 + 6 + ... adalah ...', '90', '100', '120', '110', 'D', 'Sn = n/2 (2a + (n-1)b) = 5(4 + 18) = 110.' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM butir_soal WHERE id_latihan = @l_bar AND urutan_soal = 3);
INSERT INTO butir_soal (id_latihan, urutan_soal, pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d, kunci_jawaban, pembahasan)
SELECT @l_bar, 4, 'Suku ke-n suatu barisan adalah Un = 5n - 2. Nilai U8 adalah ...', '38', '40', '36', '42', 'A', 'U8 = 5(8) - 2 = 38.' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM butir_soal WHERE id_latihan = @l_bar AND urutan_soal = 4);
INSERT INTO butir_soal (id_latihan, urutan_soal, pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d, kunci_jawaban, pembahasan)
SELECT @l_bar, 5, 'Jumlah deret 1 + 2 + 3 + ... + 20 adalah ...', '200', '190', '210', '220', 'C', 'Sn = n(n+1)/2 = 20(21)/2 = 210.' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM butir_soal WHERE id_latihan = @l_bar AND urutan_soal = 5);

INSERT INTO latihan_soal (id_guru, id_admin_peninjau, judul_latihan, mata_pelajaran, kelas, topik, durasi_menit, status_konten, catatan_admin, dibuat_pada)
SELECT @siti, @adm, 'Gerak Lurus Beraturan', 'Fisika', '10', 'Kinematika', 25, 'TERBIT', NULL, NOW() - INTERVAL 4 DAY FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM latihan_soal WHERE id_guru = @siti AND judul_latihan = 'Gerak Lurus Beraturan');
SET @l_glb = (SELECT id_latihan FROM latihan_soal WHERE id_guru = @siti AND judul_latihan = 'Gerak Lurus Beraturan' LIMIT 1);
INSERT INTO butir_soal (id_latihan, urutan_soal, pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d, kunci_jawaban, pembahasan)
SELECT @l_glb, 1, 'Sebuah mobil bergerak dengan kecepatan tetap 20 m/s selama 5 s. Jarak yang ditempuh adalah ...', '4 m', '25 m', '100 m', '15 m', 'C', 's = v x t = 20 x 5 = 100 m.' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM butir_soal WHERE id_latihan = @l_glb AND urutan_soal = 1);
INSERT INTO butir_soal (id_latihan, urutan_soal, pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d, kunci_jawaban, pembahasan)
SELECT @l_glb, 2, 'Ciri utama gerak lurus beraturan (GLB) adalah ...', 'Kecepatan tetap', 'Percepatan tetap tidak nol', 'Kecepatan terus bertambah', 'Lintasan berbentuk lingkaran', 'A', 'Pada GLB kecepatan konstan sehingga percepatannya nol.' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM butir_soal WHERE id_latihan = @l_glb AND urutan_soal = 2);
INSERT INTO butir_soal (id_latihan, urutan_soal, pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d, kunci_jawaban, pembahasan)
SELECT @l_glb, 3, 'Seorang pelari menempuh 300 m dalam 50 s. Kecepatannya adalah ...', '5 m/s', '6 m/s', '8 m/s', '150 m/s', 'B', 'v = s / t = 300 / 50 = 6 m/s.' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM butir_soal WHERE id_latihan = @l_glb AND urutan_soal = 3);
INSERT INTO butir_soal (id_latihan, urutan_soal, pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d, kunci_jawaban, pembahasan)
SELECT @l_glb, 4, 'Kecepatan 72 km/jam sama dengan ... m/s.', '36', '7,2', '20', '72', 'C', '72 km/jam = 72 x 1000 m / 3600 s = 20 m/s.' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM butir_soal WHERE id_latihan = @l_glb AND urutan_soal = 4);
INSERT INTO butir_soal (id_latihan, urutan_soal, pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d, kunci_jawaban, pembahasan)
SELECT @l_glb, 5, 'Grafik jarak terhadap waktu (s-t) pada GLB berbentuk ...', 'Parabola', 'Garis lurus mendatar', 'Garis lurus miring naik', 'Lengkung menurun', 'C', 'Karena s = v x t, hubungannya linear sehingga berupa garis lurus miring.' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM butir_soal WHERE id_latihan = @l_glb AND urutan_soal = 5);

INSERT INTO latihan_soal (id_guru, id_admin_peninjau, judul_latihan, mata_pelajaran, kelas, topik, durasi_menit, status_konten, catatan_admin, dibuat_pada)
SELECT @siti, @adm, 'Hukum Newton', 'Fisika', '10', 'Dinamika', 30, 'TERBIT', NULL, NOW() - INTERVAL 5 DAY FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM latihan_soal WHERE id_guru = @siti AND judul_latihan = 'Hukum Newton');
SET @l_new = (SELECT id_latihan FROM latihan_soal WHERE id_guru = @siti AND judul_latihan = 'Hukum Newton' LIMIT 1);
INSERT INTO butir_soal (id_latihan, urutan_soal, pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d, kunci_jawaban, pembahasan)
SELECT @l_new, 1, 'Hukum I Newton juga dikenal sebagai hukum ...', 'Kelembaman (inersia)', 'Aksi-reaksi', 'Gravitasi', 'Percepatan', 'A', 'Hukum I Newton menyatakan benda mempertahankan keadaan diam atau geraknya, yaitu kelembaman.' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM butir_soal WHERE id_latihan = @l_new AND urutan_soal = 1);
INSERT INTO butir_soal (id_latihan, urutan_soal, pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d, kunci_jawaban, pembahasan)
SELECT @l_new, 2, 'Sebuah benda bermassa 5 kg dipercepat 3 m/s^2. Gaya yang bekerja adalah ...', '8 N', '1,67 N', '15 N', '2 N', 'C', 'F = m x a = 5 x 3 = 15 N.' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM butir_soal WHERE id_latihan = @l_new AND urutan_soal = 2);
INSERT INTO butir_soal (id_latihan, urutan_soal, pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d, kunci_jawaban, pembahasan)
SELECT @l_new, 3, 'Pasangan gaya aksi-reaksi memiliki sifat ...', 'Sama besar, searah, pada benda yang sama', 'Sama besar, berlawanan arah, pada benda yang berbeda', 'Berbeda besar, berlawanan arah', 'Sama besar, searah, pada benda yang berbeda', 'B', 'Gaya aksi dan reaksi sama besar, berlawanan arah, dan bekerja pada dua benda yang berbeda.' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM butir_soal WHERE id_latihan = @l_new AND urutan_soal = 3);
INSERT INTO butir_soal (id_latihan, urutan_soal, pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d, kunci_jawaban, pembahasan)
SELECT @l_new, 4, 'Berat benda bermassa 10 kg (g = 10 m/s^2) adalah ...', '1 N', '10 N', '1000 N', '100 N', 'D', 'w = m x g = 10 x 10 = 100 N.' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM butir_soal WHERE id_latihan = @l_new AND urutan_soal = 4);
INSERT INTO butir_soal (id_latihan, urutan_soal, pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d, kunci_jawaban, pembahasan)
SELECT @l_new, 5, 'Benda 4 kg diam di bidang datar (g = 10 m/s^2). Gaya normal pada benda adalah ...', '4 N', '40 N', '0 N', '14 N', 'B', 'Benda diam sehingga N = w = m x g = 4 x 10 = 40 N.' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM butir_soal WHERE id_latihan = @l_new AND urutan_soal = 5);

INSERT INTO latihan_soal (id_guru, id_admin_peninjau, judul_latihan, mata_pelajaran, kelas, topik, durasi_menit, status_konten, catatan_admin, dibuat_pada)
SELECT @budi, @adm, 'Struktur Atom dan Tabel Periodik', 'Kimia', '10', 'Struktur Atom', 30, 'TERBIT', NULL, NOW() - INTERVAL 6 DAY FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM latihan_soal WHERE id_guru = @budi AND judul_latihan = 'Struktur Atom dan Tabel Periodik');
SET @l_atm = (SELECT id_latihan FROM latihan_soal WHERE id_guru = @budi AND judul_latihan = 'Struktur Atom dan Tabel Periodik' LIMIT 1);
INSERT INTO butir_soal (id_latihan, urutan_soal, pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d, kunci_jawaban, pembahasan)
SELECT @l_atm, 1, 'Partikel penyusun atom yang bermuatan positif adalah ...', 'Elektron', 'Neutron', 'Proton', 'Foton', 'C', 'Proton bermuatan positif, elektron negatif, neutron netral.' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM butir_soal WHERE id_latihan = @l_atm AND urutan_soal = 1);
INSERT INTO butir_soal (id_latihan, urutan_soal, pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d, kunci_jawaban, pembahasan)
SELECT @l_atm, 2, 'Nomor atom suatu unsur menunjukkan jumlah ...', 'Neutron', 'Proton', 'Elektron valensi', 'Nukleon', 'B', 'Nomor atom (Z) sama dengan jumlah proton dalam inti.' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM butir_soal WHERE id_latihan = @l_atm AND urutan_soal = 2);
INSERT INTO butir_soal (id_latihan, urutan_soal, pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d, kunci_jawaban, pembahasan)
SELECT @l_atm, 3, 'Atom 23Na dengan nomor atom 11 memiliki neutron sebanyak ...', '11', '23', '12', '34', 'C', 'Neutron = nomor massa - nomor atom = 23 - 11 = 12.' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM butir_soal WHERE id_latihan = @l_atm AND urutan_soal = 3);
INSERT INTO butir_soal (id_latihan, urutan_soal, pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d, kunci_jawaban, pembahasan)
SELECT @l_atm, 4, 'Konfigurasi elektron atom Na (Z = 11) adalah ...', '2 9', '2 7 2', '8 3', '2 8 1', 'D', 'Kulit K maksimum 2, kulit L maksimum 8, sisanya 1 elektron di kulit M: 2 8 1.' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM butir_soal WHERE id_latihan = @l_atm AND urutan_soal = 4);
INSERT INTO butir_soal (id_latihan, urutan_soal, pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d, kunci_jawaban, pembahasan)
SELECT @l_atm, 5, 'Unsur-unsur dalam satu golongan memiliki ...', 'Jumlah kulit yang sama', 'Jumlah elektron valensi yang sama', 'Nomor atom yang sama', 'Massa atom yang sama', 'B', 'Unsur segolongan memiliki jumlah elektron valensi sama sehingga sifat kimianya mirip.' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM butir_soal WHERE id_latihan = @l_atm AND urutan_soal = 5);

INSERT INTO latihan_soal (id_guru, id_admin_peninjau, judul_latihan, mata_pelajaran, kelas, topik, durasi_menit, status_konten, catatan_admin, dibuat_pada)
SELECT @budi, @adm, 'Stoikiometri Dasar', 'Kimia', '10', 'Stoikiometri', 35, 'TERBIT', NULL, NOW() - INTERVAL 7 DAY FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM latihan_soal WHERE id_guru = @budi AND judul_latihan = 'Stoikiometri Dasar');
SET @l_sto = (SELECT id_latihan FROM latihan_soal WHERE id_guru = @budi AND judul_latihan = 'Stoikiometri Dasar' LIMIT 1);
INSERT INTO butir_soal (id_latihan, urutan_soal, pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d, kunci_jawaban, pembahasan)
SELECT @l_sto, 1, 'Jika Ar H = 1 dan O = 16, maka Mr H2O adalah ...', '16', '17', '18', '34', 'C', 'Mr H2O = 2(1) + 16 = 18.' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM butir_soal WHERE id_latihan = @l_sto AND urutan_soal = 1);
INSERT INTO butir_soal (id_latihan, urutan_soal, pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d, kunci_jawaban, pembahasan)
SELECT @l_sto, 2, 'Jumlah mol dari 36 gram air (Mr = 18) adalah ...', '1 mol', '2 mol', '4 mol', '0,5 mol', 'B', 'n = massa / Mr = 36 / 18 = 2 mol.' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM butir_soal WHERE id_latihan = @l_sto AND urutan_soal = 2);
INSERT INTO butir_soal (id_latihan, urutan_soal, pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d, kunci_jawaban, pembahasan)
SELECT @l_sto, 3, 'Jumlah partikel dalam 1 mol zat adalah ...', '6,02 x 10^20', '3,01 x 10^23', '6,02 x 10^22', '6,02 x 10^23', 'D', 'Bilangan Avogadro: 1 mol = 6,02 x 10^23 partikel.' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM butir_soal WHERE id_latihan = @l_sto AND urutan_soal = 3);
INSERT INTO butir_soal (id_latihan, urutan_soal, pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d, kunci_jawaban, pembahasan)
SELECT @l_sto, 4, 'Massa 0,5 mol CO2 (Ar C = 12, O = 16) adalah ...', '44 gram', '22 gram', '11 gram', '88 gram', 'B', 'Mr CO2 = 44. Massa = n x Mr = 0,5 x 44 = 22 gram.' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM butir_soal WHERE id_latihan = @l_sto AND urutan_soal = 4);
INSERT INTO butir_soal (id_latihan, urutan_soal, pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d, kunci_jawaban, pembahasan)
SELECT @l_sto, 5, 'Volume 2 mol gas pada keadaan STP (22,4 L/mol) adalah ...', '22,4 L', '11,2 L', '44,8 L', '67,2 L', 'C', 'V = n x 22,4 = 2 x 22,4 = 44,8 L.' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM butir_soal WHERE id_latihan = @l_sto AND urutan_soal = 5);

INSERT INTO latihan_soal (id_guru, id_admin_peninjau, judul_latihan, mata_pelajaran, kelas, topik, durasi_menit, status_konten, catatan_admin, dibuat_pada)
SELECT @dewi, @adm, 'Sel dan Organel', 'Biologi', '11', 'Biologi Sel', 25, 'TERBIT', NULL, NOW() - INTERVAL 8 DAY FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM latihan_soal WHERE id_guru = @dewi AND judul_latihan = 'Sel dan Organel');
SET @l_sel = (SELECT id_latihan FROM latihan_soal WHERE id_guru = @dewi AND judul_latihan = 'Sel dan Organel' LIMIT 1);
INSERT INTO butir_soal (id_latihan, urutan_soal, pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d, kunci_jawaban, pembahasan)
SELECT @l_sel, 1, 'Organel yang berfungsi menghasilkan energi (ATP) adalah ...', 'Ribosom', 'Mitokondria', 'Lisosom', 'Badan Golgi', 'B', 'Mitokondria adalah pusat respirasi sel yang menghasilkan ATP.' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM butir_soal WHERE id_latihan = @l_sel AND urutan_soal = 1);
INSERT INTO butir_soal (id_latihan, urutan_soal, pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d, kunci_jawaban, pembahasan)
SELECT @l_sel, 2, 'Tempat berlangsungnya sintesis protein adalah ...', 'Ribosom', 'Vakuola', 'Sentriol', 'Lisosom', 'A', 'Ribosom merangkai asam amino menjadi protein.' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM butir_soal WHERE id_latihan = @l_sel AND urutan_soal = 2);
INSERT INTO butir_soal (id_latihan, urutan_soal, pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d, kunci_jawaban, pembahasan)
SELECT @l_sel, 3, 'Dinding sel yang tersusun dari selulosa dimiliki oleh ...', 'Sel hewan', 'Sel manusia', 'Sel tumbuhan', 'Semua sel hewan', 'C', 'Dinding sel selulosa merupakan ciri sel tumbuhan.' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM butir_soal WHERE id_latihan = @l_sel AND urutan_soal = 3);
INSERT INTO butir_soal (id_latihan, urutan_soal, pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d, kunci_jawaban, pembahasan)
SELECT @l_sel, 4, 'Kloroplas berfungsi sebagai tempat ...', 'Respirasi sel', 'Pencernaan intrasel', 'Sintesis lipid', 'Fotosintesis', 'D', 'Kloroplas mengandung klorofil untuk fotosintesis.' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM butir_soal WHERE id_latihan = @l_sel AND urutan_soal = 4);
INSERT INTO butir_soal (id_latihan, urutan_soal, pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d, kunci_jawaban, pembahasan)
SELECT @l_sel, 5, 'Organel yang mengandung enzim pencernaan untuk menguraikan zat sisa adalah ...', 'Vakuola', 'Nukleolus', 'Lisosom', 'Sentriol', 'C', 'Lisosom berisi enzim hidrolitik yang mencerna materi di dalam sel.' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM butir_soal WHERE id_latihan = @l_sel AND urutan_soal = 5);

INSERT INTO latihan_soal (id_guru, id_admin_peninjau, judul_latihan, mata_pelajaran, kelas, topik, durasi_menit, status_konten, catatan_admin, dibuat_pada)
SELECT @rizky, @adm, 'Simple Past Tense', 'Bahasa Inggris', '10', 'Grammar', 20, 'TERBIT', NULL, NOW() - INTERVAL 9 DAY FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM latihan_soal WHERE id_guru = @rizky AND judul_latihan = 'Simple Past Tense');
SET @l_pst = (SELECT id_latihan FROM latihan_soal WHERE id_guru = @rizky AND judul_latihan = 'Simple Past Tense' LIMIT 1);
INSERT INTO butir_soal (id_latihan, urutan_soal, pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d, kunci_jawaban, pembahasan)
SELECT @l_pst, 1, 'She ___ to school by bus yesterday.', 'go', 'goes', 'went', 'gone', 'C', 'Yesterday menunjukkan lampau, sehingga memakai bentuk lampau go yaitu went.' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM butir_soal WHERE id_latihan = @l_pst AND urutan_soal = 1);
INSERT INTO butir_soal (id_latihan, urutan_soal, pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d, kunci_jawaban, pembahasan)
SELECT @l_pst, 2, 'They ___ football last Sunday.', 'play', 'played', 'plays', 'playing', 'B', 'Kalimat lampau menggunakan verb-2 yaitu played.' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM butir_soal WHERE id_latihan = @l_pst AND urutan_soal = 2);
INSERT INTO butir_soal (id_latihan, urutan_soal, pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d, kunci_jawaban, pembahasan)
SELECT @l_pst, 3, 'I ___ see him at the party last night.', 'am not', 'do not', 'did not', 'was not', 'C', 'Kalimat negatif simple past memakai did not + verb dasar.' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM butir_soal WHERE id_latihan = @l_pst AND urutan_soal = 3);
INSERT INTO butir_soal (id_latihan, urutan_soal, pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d, kunci_jawaban, pembahasan)
SELECT @l_pst, 4, '___ you watch the movie last night?', 'Were', 'Do', 'Does', 'Did', 'D', 'Pertanyaan simple past memakai Did + subject + verb dasar.' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM butir_soal WHERE id_latihan = @l_pst AND urutan_soal = 4);
INSERT INTO butir_soal (id_latihan, urutan_soal, pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d, kunci_jawaban, pembahasan)
SELECT @l_pst, 5, 'Bentuk lampau dari kata "buy" adalah ...', 'bought', 'buyed', 'buying', 'boughten', 'A', 'Buy adalah kata kerja tak beraturan: buy - bought - bought.' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM butir_soal WHERE id_latihan = @l_pst AND urutan_soal = 5);

INSERT INTO latihan_soal (id_guru, id_admin_peninjau, judul_latihan, mata_pelajaran, kelas, topik, durasi_menit, status_konten, catatan_admin, dibuat_pada)
SELECT @arif, NULL, 'Limit Fungsi Aljabar', 'Matematika', '11', 'Limit', 30, 'MENUNGGU', NULL, NOW() - INTERVAL 10 DAY FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM latihan_soal WHERE id_guru = @arif AND judul_latihan = 'Limit Fungsi Aljabar');
SET @l_lim = (SELECT id_latihan FROM latihan_soal WHERE id_guru = @arif AND judul_latihan = 'Limit Fungsi Aljabar' LIMIT 1);
INSERT INTO butir_soal (id_latihan, urutan_soal, pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d, kunci_jawaban, pembahasan)
SELECT @l_lim, 1, 'Nilai lim x->2 (x^2 - 4)/(x - 2) adalah ...', '0', '2', '4', 'Tidak terdefinisi', 'C', 'Faktorkan: (x - 2)(x + 2)/(x - 2) = x + 2. Substitusi x = 2 memberi 4.' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM butir_soal WHERE id_latihan = @l_lim AND urutan_soal = 1);
INSERT INTO butir_soal (id_latihan, urutan_soal, pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d, kunci_jawaban, pembahasan)
SELECT @l_lim, 2, 'Nilai lim x->3 (2x + 1) adalah ...', '5', '7', '6', '9', 'B', 'Substitusi langsung: 2(3) + 1 = 7.' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM butir_soal WHERE id_latihan = @l_lim AND urutan_soal = 2);
INSERT INTO butir_soal (id_latihan, urutan_soal, pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d, kunci_jawaban, pembahasan)
SELECT @l_lim, 3, 'Nilai lim x->0 (x^2 + 5x)/x adalah ...', '0', '1', '5', 'Tak hingga', 'C', 'Sederhanakan menjadi x + 5. Substitusi x = 0 memberi 5.' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM butir_soal WHERE id_latihan = @l_lim AND urutan_soal = 3);

INSERT INTO latihan_soal (id_guru, id_admin_peninjau, judul_latihan, mata_pelajaran, kelas, topik, durasi_menit, status_konten, catatan_admin, dibuat_pada)
SELECT @siti, NULL, 'Usaha dan Energi', 'Fisika', '11', 'Energi', 25, 'MENUNGGU', NULL, NOW() - INTERVAL 11 DAY FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM latihan_soal WHERE id_guru = @siti AND judul_latihan = 'Usaha dan Energi');
SET @l_ush = (SELECT id_latihan FROM latihan_soal WHERE id_guru = @siti AND judul_latihan = 'Usaha dan Energi' LIMIT 1);
INSERT INTO butir_soal (id_latihan, urutan_soal, pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d, kunci_jawaban, pembahasan)
SELECT @l_ush, 1, 'Gaya 10 N memindahkan benda sejauh 3 m searah gaya. Usaha yang dilakukan adalah ...', '13 J', '30 J', '3 J', '300 J', 'B', 'W = F x s = 10 x 3 = 30 J.' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM butir_soal WHERE id_latihan = @l_ush AND urutan_soal = 1);
INSERT INTO butir_soal (id_latihan, urutan_soal, pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d, kunci_jawaban, pembahasan)
SELECT @l_ush, 2, 'Satuan energi dalam SI adalah ...', 'Watt', 'Newton', 'Joule', 'Pascal', 'C', 'Energi dan usaha dinyatakan dalam joule (J).' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM butir_soal WHERE id_latihan = @l_ush AND urutan_soal = 2);
INSERT INTO butir_soal (id_latihan, urutan_soal, pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d, kunci_jawaban, pembahasan)
SELECT @l_ush, 3, 'Energi kinetik benda 2 kg yang bergerak 3 m/s adalah ...', '6 J', '18 J', '9 J', '3 J', 'C', 'Ek = 1/2 m v^2 = 1/2 x 2 x 9 = 9 J.' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM butir_soal WHERE id_latihan = @l_ush AND urutan_soal = 3);

INSERT INTO latihan_soal (id_guru, id_admin_peninjau, judul_latihan, mata_pelajaran, kelas, topik, durasi_menit, status_konten, catatan_admin, dibuat_pada)
SELECT @budi, NULL, 'Larutan Asam dan Basa', 'Kimia', '11', 'Asam Basa', 30, 'DRAF', NULL, NOW() - INTERVAL 12 DAY FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM latihan_soal WHERE id_guru = @budi AND judul_latihan = 'Larutan Asam dan Basa');
SET @l_asb = (SELECT id_latihan FROM latihan_soal WHERE id_guru = @budi AND judul_latihan = 'Larutan Asam dan Basa' LIMIT 1);
INSERT INTO butir_soal (id_latihan, urutan_soal, pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d, kunci_jawaban, pembahasan)
SELECT @l_asb, 1, 'pH larutan HCl 0,01 M adalah ...', '1', '2', '3', '12', 'B', 'HCl asam kuat, [H+] = 0,01 = 10^-2 sehingga pH = 2.' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM butir_soal WHERE id_latihan = @l_asb AND urutan_soal = 1);
INSERT INTO butir_soal (id_latihan, urutan_soal, pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d, kunci_jawaban, pembahasan)
SELECT @l_asb, 2, 'Larutan dengan pH = 7 pada suhu 25°C bersifat ...', 'Asam kuat', 'Basa', 'Netral', 'Asam lemah', 'C', 'pH 7 menandakan larutan netral.' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM butir_soal WHERE id_latihan = @l_asb AND urutan_soal = 2);

INSERT INTO latihan_soal (id_guru, id_admin_peninjau, judul_latihan, mata_pelajaran, kelas, topik, durasi_menit, status_konten, catatan_admin, dibuat_pada)
SELECT @dewi, @adm, 'Sistem Pencernaan Manusia', 'Biologi', '11', 'Sistem Pencernaan', 25, 'REVISI', 'Soal nomor 3 sudah baik, tetapi pembahasan nomor 1 dan 2 masih terlalu singkat. Tambahkan penjelasan proses singkat, lalu ajukan kembali.', NOW() - INTERVAL 13 DAY FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM latihan_soal WHERE id_guru = @dewi AND judul_latihan = 'Sistem Pencernaan Manusia');
SET @l_cer = (SELECT id_latihan FROM latihan_soal WHERE id_guru = @dewi AND judul_latihan = 'Sistem Pencernaan Manusia' LIMIT 1);
INSERT INTO butir_soal (id_latihan, urutan_soal, pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d, kunci_jawaban, pembahasan)
SELECT @l_cer, 1, 'Enzim amilase pada air liur berfungsi mencerna ...', 'Protein', 'Lemak', 'Amilum', 'Vitamin', 'C', 'Amilase menguraikan amilum menjadi maltosa.' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM butir_soal WHERE id_latihan = @l_cer AND urutan_soal = 1);
INSERT INTO butir_soal (id_latihan, urutan_soal, pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d, kunci_jawaban, pembahasan)
SELECT @l_cer, 2, 'Penyerapan sari makanan terjadi terutama di ...', 'Lambung', 'Usus halus', 'Usus besar', 'Kerongkongan', 'B', 'Vili pada usus halus memperluas permukaan penyerapan.' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM butir_soal WHERE id_latihan = @l_cer AND urutan_soal = 2);
INSERT INTO butir_soal (id_latihan, urutan_soal, pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d, kunci_jawaban, pembahasan)
SELECT @l_cer, 3, 'Organ yang menghasilkan empedu adalah ...', 'Pankreas', 'Lambung', 'Hati', 'Ginjal', 'C', 'Empedu dihasilkan hati dan disimpan di kantung empedu.' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM butir_soal WHERE id_latihan = @l_cer AND urutan_soal = 3);

-- ---------- Video belajar ----------
-- Nilai file_video yang berawalan https:// adalah TAUTAN video; selain itu nama berkas di public/uploads/videos.
-- Klip tautan di bawah hanyalah klip sampel publik untuk menguji pemutar. Ganti lewat Editor Video dengan video pembelajaran sebenarnya.
SET @l_kuad = (SELECT id_latihan FROM latihan_soal WHERE id_guru = @arif AND judul_latihan = 'Persamaan kuadrat' LIMIT 1);
INSERT INTO video_belajar (id_guru, id_admin_peninjau, id_latihan_pendamping, judul_video, deskripsi, file_video, thumbnail_video, mata_pelajaran, kelas, topik, durasi_menit, status_konten)
SELECT @arif, @adm, @l_kuad, 'Trik Cepat Menentukan Akar Persamaan Kuadrat', 'Video singkat format vertikal (portrait) tentang cara cepat memfaktorkan persamaan kuadrat.', '028dfd9db36945b55ed3495c89667b7f.mp4', 'd1d7981d12985e5fba62682e28ffdde8.png', 'Matematika', '10', 'Aljabar', 1, 'TERBIT' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM video_belajar WHERE id_guru = @arif AND judul_video = 'Trik Cepat Menentukan Akar Persamaan Kuadrat')
AND NOT EXISTS (SELECT 1 FROM video_belajar WHERE id_guru = @arif AND file_video = '028dfd9db36945b55ed3495c89667b7f.mp4' AND '028dfd9db36945b55ed3495c89667b7f.mp4' <> '');
INSERT INTO video_belajar (id_guru, id_admin_peninjau, id_latihan_pendamping, judul_video, deskripsi, file_video, thumbnail_video, mata_pelajaran, kelas, topik, durasi_menit, status_konten)
SELECT @arif, @adm, @l_fk, 'Mengenal Fungsi Kuadrat', 'Pengantar fungsi kuadrat dan bentuk grafik parabola (format layar lebar).', '2090d63c67d430e9b04319d374e21bdd.mp4', '516ac98f5f5f1b2ee5e501aabba5f581.png', 'Matematika', '10', 'Aljabar', 1, 'TERBIT' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM video_belajar WHERE id_guru = @arif AND judul_video = 'Mengenal Fungsi Kuadrat')
AND NOT EXISTS (SELECT 1 FROM video_belajar WHERE id_guru = @arif AND file_video = '2090d63c67d430e9b04319d374e21bdd.mp4' AND '2090d63c67d430e9b04319d374e21bdd.mp4' <> '');
INSERT INTO video_belajar (id_guru, id_admin_peninjau, id_latihan_pendamping, judul_video, deskripsi, file_video, thumbnail_video, mata_pelajaran, kelas, topik, durasi_menit, status_konten)
SELECT @siti, @adm, @l_glb, 'Pengantar Gerak Lurus (klip sampel tautan)', 'Contoh video dari tautan langsung (.mp4). Klip sampel publik untuk menguji pemutar; ganti dengan video pembelajaran asli.', 'https://download.blender.org/peach/bigbuckbunny_movies/BigBuckBunny_320x180.mp4', NULL, 'Fisika', '10', 'Kinematika', 10, 'TERBIT' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM video_belajar WHERE id_guru = @siti AND judul_video = 'Pengantar Gerak Lurus (klip sampel tautan)')
AND NOT EXISTS (SELECT 1 FROM video_belajar WHERE id_guru = @siti AND file_video = 'https://download.blender.org/peach/bigbuckbunny_movies/BigBuckBunny_320x180.mp4' AND 'https://download.blender.org/peach/bigbuckbunny_movies/BigBuckBunny_320x180.mp4' <> '');
INSERT INTO video_belajar (id_guru, id_admin_peninjau, id_latihan_pendamping, judul_video, deskripsi, file_video, thumbnail_video, mata_pelajaran, kelas, topik, durasi_menit, status_konten)
SELECT @budi, @adm, @l_atm, 'Ringkasan Struktur Atom (klip sampel tautan)', 'Contoh video dari tautan langsung (.mp4). Klip sampel publik untuk menguji pemutar; ganti dengan video pembelajaran asli.', 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ElephantsDream.mp4', NULL, 'Kimia', '10', 'Struktur Atom', 11, 'TERBIT' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM video_belajar WHERE id_guru = @budi AND judul_video = 'Ringkasan Struktur Atom (klip sampel tautan)')
AND NOT EXISTS (SELECT 1 FROM video_belajar WHERE id_guru = @budi AND file_video = 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ElephantsDream.mp4' AND 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ElephantsDream.mp4' <> '');
INSERT INTO video_belajar (id_guru, id_admin_peninjau, id_latihan_pendamping, judul_video, deskripsi, file_video, thumbnail_video, mata_pelajaran, kelas, topik, durasi_menit, status_konten)
SELECT @dewi, @adm, @l_sel, 'Mengenal Organel Sel (klip sampel tautan)', 'Contoh video dari tautan langsung (.mp4). Klip sampel publik untuk menguji pemutar; ganti dengan video pembelajaran asli.', 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerBlazes.mp4', NULL, 'Biologi', '11', 'Biologi Sel', 1, 'TERBIT' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM video_belajar WHERE id_guru = @dewi AND judul_video = 'Mengenal Organel Sel (klip sampel tautan)')
AND NOT EXISTS (SELECT 1 FROM video_belajar WHERE id_guru = @dewi AND file_video = 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerBlazes.mp4' AND 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerBlazes.mp4' <> '');
INSERT INTO video_belajar (id_guru, id_admin_peninjau, id_latihan_pendamping, judul_video, deskripsi, file_video, thumbnail_video, mata_pelajaran, kelas, topik, durasi_menit, status_konten)
SELECT @rizky, NULL, @l_pst, 'Tips Menghafal Irregular Verbs (klip sampel tautan)', 'Contoh video yang sedang menunggu tinjauan admin. Klip sampel publik; ganti dengan video asli.', 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerJoyrides.mp4', NULL, 'Bahasa Inggris', '10', 'Grammar', 1, 'MENUNGGU' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM video_belajar WHERE id_guru = @rizky AND judul_video = 'Tips Menghafal Irregular Verbs (klip sampel tautan)')
AND NOT EXISTS (SELECT 1 FROM video_belajar WHERE id_guru = @rizky AND file_video = 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerJoyrides.mp4' AND 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerJoyrides.mp4' <> '');
INSERT INTO video_belajar (id_guru, id_admin_peninjau, id_latihan_pendamping, judul_video, deskripsi, file_video, thumbnail_video, mata_pelajaran, kelas, topik, durasi_menit, status_konten)
SELECT @siti, NULL, @l_ush, 'Konsep Dasar Usaha dan Energi', 'Draf video yang belum diisi sumbernya.', '', NULL, 'Fisika', '11', 'Energi', 0, 'DRAF' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM video_belajar WHERE id_guru = @siti AND judul_video = 'Konsep Dasar Usaha dan Energi')
AND NOT EXISTS (SELECT 1 FROM video_belajar WHERE id_guru = @siti AND file_video = '' AND '' <> '');

-- ---------- Riwayat latihan murid ----------
INSERT INTO riwayat_latihan_murid (id_murid, id_latihan, skor, jumlah_benar, total_soal, selesai_pada)
SELECT @alya, @l_fk, 80.0, 4, 5, NOW() - INTERVAL 0 DAY FROM DUAL
WHERE @l_fk IS NOT NULL AND NOT EXISTS (SELECT 1 FROM riwayat_latihan_murid WHERE id_murid = @alya AND id_latihan = @l_fk AND DATE(selesai_pada) = CURDATE() - INTERVAL 0 DAY);
INSERT INTO riwayat_latihan_murid (id_murid, id_latihan, skor, jumlah_benar, total_soal, selesai_pada)
SELECT @alya, @l_tri, 60.0, 3, 5, NOW() - INTERVAL 1 DAY FROM DUAL
WHERE @l_tri IS NOT NULL AND NOT EXISTS (SELECT 1 FROM riwayat_latihan_murid WHERE id_murid = @alya AND id_latihan = @l_tri AND DATE(selesai_pada) = CURDATE() - INTERVAL 1 DAY);
INSERT INTO riwayat_latihan_murid (id_murid, id_latihan, skor, jumlah_benar, total_soal, selesai_pada)
SELECT @alya, @l_glb, 100.0, 5, 5, NOW() - INTERVAL 2 DAY FROM DUAL
WHERE @l_glb IS NOT NULL AND NOT EXISTS (SELECT 1 FROM riwayat_latihan_murid WHERE id_murid = @alya AND id_latihan = @l_glb AND DATE(selesai_pada) = CURDATE() - INTERVAL 2 DAY);
INSERT INTO riwayat_latihan_murid (id_murid, id_latihan, skor, jumlah_benar, total_soal, selesai_pada)
SELECT @alya, @l_sel, 60.0, 3, 5, NOW() - INTERVAL 6 DAY FROM DUAL
WHERE @l_sel IS NOT NULL AND NOT EXISTS (SELECT 1 FROM riwayat_latihan_murid WHERE id_murid = @alya AND id_latihan = @l_sel AND DATE(selesai_pada) = CURDATE() - INTERVAL 6 DAY);
INSERT INTO riwayat_latihan_murid (id_murid, id_latihan, skor, jumlah_benar, total_soal, selesai_pada)
SELECT @bagas, @l_atm, 80.0, 4, 5, NOW() - INTERVAL 0 DAY FROM DUAL
WHERE @l_atm IS NOT NULL AND NOT EXISTS (SELECT 1 FROM riwayat_latihan_murid WHERE id_murid = @bagas AND id_latihan = @l_atm AND DATE(selesai_pada) = CURDATE() - INTERVAL 0 DAY);
INSERT INTO riwayat_latihan_murid (id_murid, id_latihan, skor, jumlah_benar, total_soal, selesai_pada)
SELECT @bagas, @l_sto, 100.0, 5, 5, NOW() - INTERVAL 1 DAY FROM DUAL
WHERE @l_sto IS NOT NULL AND NOT EXISTS (SELECT 1 FROM riwayat_latihan_murid WHERE id_murid = @bagas AND id_latihan = @l_sto AND DATE(selesai_pada) = CURDATE() - INTERVAL 1 DAY);
INSERT INTO riwayat_latihan_murid (id_murid, id_latihan, skor, jumlah_benar, total_soal, selesai_pada)
SELECT @bagas, @l_new, 60.0, 3, 5, NOW() - INTERVAL 3 DAY FROM DUAL
WHERE @l_new IS NOT NULL AND NOT EXISTS (SELECT 1 FROM riwayat_latihan_murid WHERE id_murid = @bagas AND id_latihan = @l_new AND DATE(selesai_pada) = CURDATE() - INTERVAL 3 DAY);
INSERT INTO riwayat_latihan_murid (id_murid, id_latihan, skor, jumlah_benar, total_soal, selesai_pada)
SELECT @bagas, @l_bar, 80.0, 4, 5, NOW() - INTERVAL 5 DAY FROM DUAL
WHERE @l_bar IS NOT NULL AND NOT EXISTS (SELECT 1 FROM riwayat_latihan_murid WHERE id_murid = @bagas AND id_latihan = @l_bar AND DATE(selesai_pada) = CURDATE() - INTERVAL 5 DAY);
INSERT INTO riwayat_latihan_murid (id_murid, id_latihan, skor, jumlah_benar, total_soal, selesai_pada)
SELECT @citra, @l_pst, 100.0, 5, 5, NOW() - INTERVAL 0 DAY FROM DUAL
WHERE @l_pst IS NOT NULL AND NOT EXISTS (SELECT 1 FROM riwayat_latihan_murid WHERE id_murid = @citra AND id_latihan = @l_pst AND DATE(selesai_pada) = CURDATE() - INTERVAL 0 DAY);
INSERT INTO riwayat_latihan_murid (id_murid, id_latihan, skor, jumlah_benar, total_soal, selesai_pada)
SELECT @citra, @l_fk, 40.0, 2, 5, NOW() - INTERVAL 2 DAY FROM DUAL
WHERE @l_fk IS NOT NULL AND NOT EXISTS (SELECT 1 FROM riwayat_latihan_murid WHERE id_murid = @citra AND id_latihan = @l_fk AND DATE(selesai_pada) = CURDATE() - INTERVAL 2 DAY);
INSERT INTO riwayat_latihan_murid (id_murid, id_latihan, skor, jumlah_benar, total_soal, selesai_pada)
SELECT @dimas, @l_tri, 60.0, 3, 5, NOW() - INTERVAL 1 DAY FROM DUAL
WHERE @l_tri IS NOT NULL AND NOT EXISTS (SELECT 1 FROM riwayat_latihan_murid WHERE id_murid = @dimas AND id_latihan = @l_tri AND DATE(selesai_pada) = CURDATE() - INTERVAL 1 DAY);
INSERT INTO riwayat_latihan_murid (id_murid, id_latihan, skor, jumlah_benar, total_soal, selesai_pada)
SELECT @dimas, @l_glb, 80.0, 4, 5, NOW() - INTERVAL 4 DAY FROM DUAL
WHERE @l_glb IS NOT NULL AND NOT EXISTS (SELECT 1 FROM riwayat_latihan_murid WHERE id_murid = @dimas AND id_latihan = @l_glb AND DATE(selesai_pada) = CURDATE() - INTERVAL 4 DAY);
INSERT INTO riwayat_latihan_murid (id_murid, id_latihan, skor, jumlah_benar, total_soal, selesai_pada)
SELECT @eka, @l_sto, 100.0, 5, 5, NOW() - INTERVAL 0 DAY FROM DUAL
WHERE @l_sto IS NOT NULL AND NOT EXISTS (SELECT 1 FROM riwayat_latihan_murid WHERE id_murid = @eka AND id_latihan = @l_sto AND DATE(selesai_pada) = CURDATE() - INTERVAL 0 DAY);
INSERT INTO riwayat_latihan_murid (id_murid, id_latihan, skor, jumlah_benar, total_soal, selesai_pada)
SELECT @eka, @l_atm, 100.0, 5, 5, NOW() - INTERVAL 1 DAY FROM DUAL
WHERE @l_atm IS NOT NULL AND NOT EXISTS (SELECT 1 FROM riwayat_latihan_murid WHERE id_murid = @eka AND id_latihan = @l_atm AND DATE(selesai_pada) = CURDATE() - INTERVAL 1 DAY);
INSERT INTO riwayat_latihan_murid (id_murid, id_latihan, skor, jumlah_benar, total_soal, selesai_pada)
SELECT @eka, @l_sel, 80.0, 4, 5, NOW() - INTERVAL 2 DAY FROM DUAL
WHERE @l_sel IS NOT NULL AND NOT EXISTS (SELECT 1 FROM riwayat_latihan_murid WHERE id_murid = @eka AND id_latihan = @l_sel AND DATE(selesai_pada) = CURDATE() - INTERVAL 2 DAY);
INSERT INTO riwayat_latihan_murid (id_murid, id_latihan, skor, jumlah_benar, total_soal, selesai_pada)
SELECT @eka, @l_bar, 100.0, 5, 5, NOW() - INTERVAL 3 DAY FROM DUAL
WHERE @l_bar IS NOT NULL AND NOT EXISTS (SELECT 1 FROM riwayat_latihan_murid WHERE id_murid = @eka AND id_latihan = @l_bar AND DATE(selesai_pada) = CURDATE() - INTERVAL 3 DAY);
INSERT INTO riwayat_latihan_murid (id_murid, id_latihan, skor, jumlah_benar, total_soal, selesai_pada)
SELECT @eka, @l_new, 80.0, 4, 5, NOW() - INTERVAL 4 DAY FROM DUAL
WHERE @l_new IS NOT NULL AND NOT EXISTS (SELECT 1 FROM riwayat_latihan_murid WHERE id_murid = @eka AND id_latihan = @l_new AND DATE(selesai_pada) = CURDATE() - INTERVAL 4 DAY);

-- ---------- Permintaan pendampingan ----------
INSERT INTO permintaan_pendampingan (id_murid, id_buddy, topik_pendampingan, tanggal_pendampingan, slot_waktu, pesan_murid, status, catatan_tindak_lanjut)
SELECT @bagas, @nadia, 'Persiapan ujian', CURDATE() + INTERVAL 2 DAY, '16.00 - 16.30 WIB', 'Saya ingin menyusun strategi belajar 3 bulan menjelang UTBK, terutama untuk Matematika dan Fisika.', 'MENUNGGU', NULL FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM permintaan_pendampingan WHERE id_murid = @bagas AND id_buddy = @nadia AND topik_pendampingan = 'Persiapan ujian' AND pesan_murid = 'Saya ingin menyusun strategi belajar 3 bulan menjelang UTBK, terutama untuk Matematika dan Fisika.');
INSERT INTO permintaan_pendampingan (id_murid, id_buddy, topik_pendampingan, tanggal_pendampingan, slot_waktu, pesan_murid, status, catatan_tindak_lanjut)
SELECT @citra, @rafi, 'Kesulitan memahami materi', CURDATE() + INTERVAL 3 DAY, '16.00 - 16.30 WIB', 'Saya sering bingung saat belajar persamaan kuadrat dan butuh teman diskusi untuk membahas contoh soal.', 'DITERIMA', NULL FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM permintaan_pendampingan WHERE id_murid = @citra AND id_buddy = @rafi AND topik_pendampingan = 'Kesulitan memahami materi' AND pesan_murid = 'Saya sering bingung saat belajar persamaan kuadrat dan butuh teman diskusi untuk membahas contoh soal.');
INSERT INTO permintaan_pendampingan (id_murid, id_buddy, topik_pendampingan, tanggal_pendampingan, slot_waktu, pesan_murid, status, catatan_tindak_lanjut)
SELECT @dimas, @nadia, 'Motivasi dan konsistensi', CURDATE() - INTERVAL 5 DAY, '16.30 - 17.00 WIB', 'Semangat belajar saya naik turun. Ingin dibantu membangun rutinitas harian yang konsisten.', 'SELESAI', 'Sudah menyusun jadwal belajar 2 jam per hari dan target mingguan. Evaluasi lagi dua minggu ke depan.' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM permintaan_pendampingan WHERE id_murid = @dimas AND id_buddy = @nadia AND topik_pendampingan = 'Motivasi dan konsistensi' AND pesan_murid = 'Semangat belajar saya naik turun. Ingin dibantu membangun rutinitas harian yang konsisten.');
INSERT INTO permintaan_pendampingan (id_murid, id_buddy, topik_pendampingan, tanggal_pendampingan, slot_waktu, pesan_murid, status, catatan_tindak_lanjut)
SELECT @eka, @nadia, 'Menyusun jadwal belajar', CURDATE() - INTERVAL 2 DAY, '15.00 - 15.30 WIB', 'Jadwal les dan sekolah saya padat, mohon bantuan menyusun jadwal belajar yang realistis.', 'DITOLAK', 'Jadwal pada hari itu bentrok. Silakan ajukan ulang pada slot Senin atau Rabu.' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM permintaan_pendampingan WHERE id_murid = @eka AND id_buddy = @nadia AND topik_pendampingan = 'Menyusun jadwal belajar' AND pesan_murid = 'Jadwal les dan sekolah saya padat, mohon bantuan menyusun jadwal belajar yang realistis.');
INSERT INTO permintaan_pendampingan (id_murid, id_buddy, topik_pendampingan, tanggal_pendampingan, slot_waktu, pesan_murid, status, catatan_tindak_lanjut)
SELECT @alya, @rafi, 'Strategi UTBK', CURDATE() + INTERVAL 4 DAY, '16.30 - 17.00 WIB', 'Ingin tahu cara membagi waktu belajar untuk UTBK sambil menjaga nilai rapor.', 'MENUNGGU', NULL FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM permintaan_pendampingan WHERE id_murid = @alya AND id_buddy = @rafi AND topik_pendampingan = 'Strategi UTBK' AND pesan_murid = 'Ingin tahu cara membagi waktu belajar untuk UTBK sambil menjaga nilai rapor.');

-- ---------- Transaksi langganan ----------
INSERT INTO transaksi (id_murid, id_paket, nominal, metode_pembayaran, status_pembayaran, dibayar_pada)
SELECT @bagas, @pkt_int, (SELECT harga FROM paket_langganan WHERE id_paket = @pkt_int), 'QRIS', 'BERHASIL', NOW() - INTERVAL 5 DAY FROM DUAL
WHERE @pkt_int IS NOT NULL AND NOT EXISTS (SELECT 1 FROM transaksi WHERE id_murid = @bagas AND id_paket = @pkt_int AND metode_pembayaran = 'QRIS' AND status_pembayaran = 'BERHASIL');
INSERT INTO transaksi (id_murid, id_paket, nominal, metode_pembayaran, status_pembayaran, dibayar_pada)
SELECT @citra, @pkt_int, (SELECT harga FROM paket_langganan WHERE id_paket = @pkt_int), 'BCA Virtual Account', 'MENUNGGU', NULL FROM DUAL
WHERE @pkt_int IS NOT NULL AND NOT EXISTS (SELECT 1 FROM transaksi WHERE id_murid = @citra AND id_paket = @pkt_int AND metode_pembayaran = 'BCA Virtual Account' AND status_pembayaran = 'MENUNGGU');
INSERT INTO transaksi (id_murid, id_paket, nominal, metode_pembayaran, status_pembayaran, dibayar_pada)
SELECT @dimas, @pkt_int, (SELECT harga FROM paket_langganan WHERE id_paket = @pkt_int), 'GoPay', 'GAGAL', NULL FROM DUAL
WHERE @pkt_int IS NOT NULL AND NOT EXISTS (SELECT 1 FROM transaksi WHERE id_murid = @dimas AND id_paket = @pkt_int AND metode_pembayaran = 'GoPay' AND status_pembayaran = 'GAGAL');
INSERT INTO transaksi (id_murid, id_paket, nominal, metode_pembayaran, status_pembayaran, dibayar_pada)
SELECT @eka, @pkt_int, (SELECT harga FROM paket_langganan WHERE id_paket = @pkt_int), 'DANA', 'BERHASIL', NOW() - INTERVAL 40 DAY FROM DUAL
WHERE @pkt_int IS NOT NULL AND NOT EXISTS (SELECT 1 FROM transaksi WHERE id_murid = @eka AND id_paket = @pkt_int AND metode_pembayaran = 'DANA' AND status_pembayaran = 'BERHASIL');

-- Selesai. Akun contoh baru: bagas.prasetyo / citra.maharani / dimas.anggara / eka.wulandari (murid),
--   siti.nurhaliza / budi.santoso / dewi.lestari / rizky.ramadhan (guru), rafi.kurniawan (study buddy), semuanya @email.com, password: password
