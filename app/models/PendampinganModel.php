<?php
class PendampinganModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    // ===================== ADMIN (ringkasan, tanpa isi percakapan) =====================

    /** Jumlah permintaan per status di seluruh platform. */
    public function hitungPerStatus(): array
    {
        $hasil = ['MENUNGGU' => 0, 'DITERIMA' => 0, 'SELESAI' => 0];
        $baris = $this->db->query(
            'SELECT status, COUNT(*) AS jumlah FROM permintaan_pendampingan GROUP BY status'
        )->fetchAll();
        foreach ($baris as $b) {
            if (isset($hasil[$b['status']])) {
                $hasil[$b['status']] = (int) $b['jumlah'];
            }
        }
        return $hasil;
    }

    // ===================== STUDY BUDDY: PERMINTAAN =====================

    public function hitungPerStatusBuddy(int $idBuddy): array
    {
        $hasil = ['MENUNGGU' => 0, 'DITERIMA' => 0, 'SELESAI' => 0];
        $stmt = $this->db->prepare(
            'SELECT status, COUNT(*) AS jumlah FROM permintaan_pendampingan WHERE id_buddy = :buddy GROUP BY status'
        );
        $stmt->execute([':buddy' => $idBuddy]);
        foreach ($stmt->fetchAll() as $b) {
            if (isset($hasil[$b['status']])) {
                $hasil[$b['status']] = (int) $b['jumlah'];
            }
        }
        return $hasil;
    }

    /**
     * Filter: q (nama murid), status, topik.
     * Status kosong = aktif (MENUNGGU + DITERIMA); 'SEMUA' = tanpa filter status.
     */
    private function susunFilter(int $idBuddy, array $filter, bool $denganTopik = true): array
    {
        $kondisi = ['p.id_buddy = :buddy'];
        $param   = [':buddy' => $idBuddy];

        $status = $filter['status'] ?? '';
        if ($status === '') {
            $kondisi[] = "p.status IN ('MENUNGGU', 'DITERIMA')";
        } elseif ($status !== 'SEMUA') {
            $kondisi[] = 'p.status = :status';
            $param[':status'] = $status;
        }
        if (($filter['q'] ?? '') !== '') {
            $kondisi[] = 'm.nama_lengkap LIKE :q';
            $param[':q'] = '%' . addcslashes($filter['q'], '%_\\') . '%';
        }
        if ($denganTopik && ($filter['topik'] ?? '') !== '') {
            $kondisi[] = 'p.topik_pendampingan = :topik';
            $param[':topik'] = $filter['topik'];
        }
        return ['WHERE ' . implode(' AND ', $kondisi), $param];
    }

    public function hitungDaftarBuddy(int $idBuddy, array $filter): int
    {
        [$where, $param] = $this->susunFilter($idBuddy, $filter);
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM permintaan_pendampingan p
             JOIN pengguna m ON m.id_pengguna = p.id_murid {$where}"
        );
        $stmt->execute($param);
        return (int) $stmt->fetchColumn();
    }

    public function daftarBuddy(int $idBuddy, array $filter, string $urut, int $batas, int $geser): array
    {
        [$where, $param] = $this->susunFilter($idBuddy, $filter);
        $urutan = $urut === 'terbaru'
            ? 'p.dibuat_pada DESC, p.id_permintaan DESC'
            : 'p.tanggal_pendampingan ASC, p.slot_waktu ASC, p.id_permintaan ASC';

        $stmt = $this->db->prepare(
            "SELECT p.id_permintaan, p.topik_pendampingan, p.tanggal_pendampingan, p.slot_waktu, p.status,
                    m.nama_lengkap AS nama_murid
             FROM permintaan_pendampingan p
             JOIN pengguna m ON m.id_pengguna = p.id_murid
             {$where}
             ORDER BY {$urutan}
             LIMIT :batas OFFSET :geser"
        );
        foreach ($param as $kunci => $nilai) {
            $stmt->bindValue($kunci, $nilai);
        }
        $stmt->bindValue(':batas', $batas, PDO::PARAM_INT);
        $stmt->bindValue(':geser', $geser, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /** Jumlah per topik dengan filter status/nama yang sama (filter topik diabaikan). */
    public function hitungPerTopik(int $idBuddy, array $filter): array
    {
        [$where, $param] = $this->susunFilter($idBuddy, $filter, false);
        $stmt = $this->db->prepare(
            "SELECT p.topik_pendampingan AS topik, COUNT(*) AS jumlah
             FROM permintaan_pendampingan p
             JOIN pengguna m ON m.id_pengguna = p.id_murid
             {$where}
             GROUP BY p.topik_pendampingan"
        );
        $stmt->execute($param);
        $hasil = [];
        foreach ($stmt->fetchAll() as $b) {
            $hasil[$b['topik']] = (int) $b['jumlah'];
        }
        return $hasil;
    }

    /** Detail satu permintaan; hanya milik buddy yang bersangkutan. */
    public function detailBuddy(int $idPermintaan, int $idBuddy): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT p.*, m.nama_lengkap AS nama_murid, pm.jenjang_kelas
             FROM permintaan_pendampingan p
             JOIN pengguna m ON m.id_pengguna = p.id_murid
             LEFT JOIN profil_murid pm ON pm.id_pengguna = p.id_murid
             WHERE p.id_permintaan = :id AND p.id_buddy = :buddy
             LIMIT 1'
        );
        $stmt->execute([':id' => $idPermintaan, ':buddy' => $idBuddy]);
        return $stmt->fetch() ?: null;
    }

    /**
     * Ubah status hanya jika status saat ini ada di $dari (mencegah lompatan alur).
     * $catatan null = pertahankan catatan tindak lanjut yang lama.
     */
    public function ubahStatusBuddy(int $idPermintaan, int $idBuddy, array $dari, string $ke, ?string $catatan): bool
    {
        if (!in_array($ke, ['DITERIMA', 'DITOLAK', 'SELESAI'], true) || !$dari) {
            throw new InvalidArgumentException('Transisi status tidak valid.');
        }
        $penanda = [];
        $param = [
            ':ke' => $ke, ':catatan' => $catatan, ':id' => $idPermintaan, ':buddy' => $idBuddy,
        ];
        foreach (array_values($dari) as $i => $status) {
            $penanda[] = ':dari' . $i;
            $param[':dari' . $i] = $status;
        }
        $stmt = $this->db->prepare(
            'UPDATE permintaan_pendampingan
             SET status = :ke, catatan_tindak_lanjut = COALESCE(:catatan, catatan_tindak_lanjut)
             WHERE id_permintaan = :id AND id_buddy = :buddy AND status IN (' . implode(',', $penanda) . ')'
        );
        $stmt->execute($param);
        return $stmt->rowCount() > 0;
    }

    // ===================== STUDY BUDDY: PROFIL & JADWAL =====================

    public function profilBuddy(int $idBuddy): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM profil_study_buddy WHERE id_pengguna = :id LIMIT 1');
        $stmt->execute([':id' => $idBuddy]);
        return $stmt->fetch() ?: null;
    }

    public function jadwalBuddy(int $idBuddy): array
    {
        $stmt = $this->db->prepare(
            "SELECT hari, jam_mulai, jam_selesai, status_slot FROM jadwal_study_buddy
             WHERE id_buddy = :id
             ORDER BY FIELD(hari, 'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'), jam_mulai"
        );
        $stmt->execute([':id' => $idBuddy]);
        return $stmt->fetchAll();
    }

    /**
     * Simpan profil + ganti seluruh slot jadwal dalam satu transaksi.
     * $profil: nama, perkenalan, status, topik (?string), wa (?string), meet (?string)
     * $jadwal: daftar [hari, mulai (HH:MM), selesai (HH:MM), aktif (bool)]
     */
    public function simpanProfilBuddy(int $idBuddy, array $profil, array $jadwal): void
    {
        $this->db->beginTransaction();
        try {
            $this->db->prepare(
                'INSERT INTO profil_study_buddy
                    (id_pengguna, nama_tampilan, perkenalan_singkat, status_layanan, topik_pendampingan, link_whatsapp, link_google_meet)
                 VALUES (:id, :nama, :kenal, :status, :topik, :wa, :meet)
                 ON DUPLICATE KEY UPDATE
                    nama_tampilan = VALUES(nama_tampilan),
                    perkenalan_singkat = VALUES(perkenalan_singkat),
                    status_layanan = VALUES(status_layanan),
                    topik_pendampingan = VALUES(topik_pendampingan),
                    link_whatsapp = VALUES(link_whatsapp),
                    link_google_meet = VALUES(link_google_meet)'
            )->execute([
                ':id' => $idBuddy, ':nama' => $profil['nama'], ':kenal' => $profil['perkenalan'],
                ':status' => $profil['status'], ':topik' => $profil['topik'],
                ':wa' => $profil['wa'], ':meet' => $profil['meet'],
            ]);

            $this->db->prepare('DELETE FROM jadwal_study_buddy WHERE id_buddy = :id')->execute([':id' => $idBuddy]);

            $ins = $this->db->prepare(
                'INSERT INTO jadwal_study_buddy (id_buddy, hari, jam_mulai, jam_selesai, status_slot)
                 VALUES (:id, :hari, :mulai, :selesai, :status)'
            );
            foreach ($jadwal as $j) {
                $ins->execute([
                    ':id' => $idBuddy, ':hari' => $j['hari'],
                    ':mulai' => $j['mulai'] . ':00', ':selesai' => $j['selesai'] . ':00',
                    ':status' => $j['aktif'] ? 'AKTIF' : 'NONAKTIF',
                ]);
            }

            $this->db->commit();
        } catch (Throwable $err) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $err;
        }
    }
    // ===================== MURID =====================

    /** Kunci = nilai topik pada permintaan; nilai = label di profil Study Buddy. */
    public const TOPIK = [
        'Kesulitan materi' => 'Kesulitan memahami materi',
        'Jadwal belajar'   => 'Menyusun jadwal belajar',
        'Motivasi'         => 'Motivasi dan konsistensi',
        'Persiapan ujian'  => 'Persiapan ujian',
        'Diskusi tugas'    => 'Diskusi tugas',
    ];

    /** Menerima topik versi pendek maupun label panjang, mengembalikan kunci pendek. */
    public static function normalisasiTopik(?string $csv): array
    {
        $kebalikan = array_flip(self::TOPIK);
        $hasil = [];
        foreach (explode(',', (string) $csv) as $t) {
            $t = trim($t);
            $kunci = isset(self::TOPIK[$t]) ? $t : ($kebalikan[$t] ?? null);
            if ($kunci !== null && !in_array($kunci, $hasil, true)) {
                $hasil[] = $kunci;
            }
        }
        return $hasil;
    }

    public function daftarBuddyTersedia(): array
    {
        return $this->db->query(
            "SELECT ps.id_pengguna, ps.nama_tampilan, ps.perkenalan_singkat, ps.topik_pendampingan
             FROM profil_study_buddy ps
             JOIN pengguna u ON u.id_pengguna = ps.id_pengguna
             WHERE ps.status_layanan = 'TERSEDIA' AND u.status_akun = 'AKTIF' AND u.peran = 'study_buddy'
             ORDER BY ps.nama_tampilan"
        )->fetchAll();
    }

    /** @return array<int, array<string, list<array{0:string,1:string}>>> [id_buddy][hari] = [[mulai, selesai], ...] */
    public function jadwalAktifBuddy(array $idBuddy): array
    {
        if (!$idBuddy) {
            return [];
        }
        $penanda = implode(',', array_fill(0, count($idBuddy), '?'));
        $stmt = $this->db->prepare(
            "SELECT id_buddy, hari, jam_mulai, jam_selesai FROM jadwal_study_buddy
             WHERE status_slot = 'AKTIF' AND id_buddy IN ({$penanda}) ORDER BY jam_mulai"
        );
        $stmt->execute(array_values($idBuddy));
        $hasil = [];
        foreach ($stmt->fetchAll() as $b) {
            $hasil[(int) $b['id_buddy']][$b['hari']][] = [$b['jam_mulai'], $b['jam_selesai']];
        }
        return $hasil;
    }

    /** @return array<int, array<string, list<string>>> [id_buddy][tanggal] = [slot, ...] yang sudah dipesan */
    public function slotTerpakai(array $idBuddy, string $dariTanggal): array
    {
        if (!$idBuddy) {
            return [];
        }
        $penanda = implode(',', array_fill(0, count($idBuddy), '?'));
        $stmt = $this->db->prepare(
            "SELECT id_buddy, tanggal_pendampingan, slot_waktu FROM permintaan_pendampingan
             WHERE id_buddy IN ({$penanda}) AND tanggal_pendampingan >= ? AND status IN ('MENUNGGU', 'DITERIMA')"
        );
        $stmt->execute(array_merge(array_values($idBuddy), [$dariTanggal]));
        $hasil = [];
        foreach ($stmt->fetchAll() as $b) {
            $hasil[(int) $b['id_buddy']][$b['tanggal_pendampingan']][] = $b['slot_waktu'];
        }
        return $hasil;
    }

    /** Jumlah permintaan murid (selain yang ditolak) pada rentang tanggal sesi. */
    public function hitungPermintaanRentang(int $idMurid, string $mulai, string $selesai): int
    {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM permintaan_pendampingan
             WHERE id_murid = :murid AND status <> 'DITOLAK' AND tanggal_pendampingan BETWEEN :a AND :b"
        );
        $stmt->execute([':murid' => $idMurid, ':a' => $mulai, ':b' => $selesai]);
        return (int) $stmt->fetchColumn();
    }

    /** Buat permintaan; slot yang sudah terisi ditolak (RuntimeException). */
    public function buatPermintaan(int $idMurid, int $idBuddy, string $topik, string $tanggal, string $slot, string $pesan): int
    {
        $this->db->beginTransaction();
        try {
            $cek = $this->db->prepare(
                "SELECT COUNT(*) FROM permintaan_pendampingan
                 WHERE id_buddy = :buddy AND tanggal_pendampingan = :tgl AND slot_waktu = :slot
                   AND status IN ('MENUNGGU', 'DITERIMA') FOR UPDATE"
            );
            $cek->execute([':buddy' => $idBuddy, ':tgl' => $tanggal, ':slot' => $slot]);
            if ((int) $cek->fetchColumn() > 0) {
                throw new RuntimeException('Waktu tersebut baru saja dipesan orang lain. Pilih waktu lain.');
            }

            $this->db->prepare(
                'INSERT INTO permintaan_pendampingan (id_murid, id_buddy, topik_pendampingan, tanggal_pendampingan, slot_waktu, pesan_murid)
                 VALUES (:murid, :buddy, :topik, :tgl, :slot, :pesan)'
            )->execute([
                ':murid' => $idMurid, ':buddy' => $idBuddy, ':topik' => $topik,
                ':tgl' => $tanggal, ':slot' => $slot, ':pesan' => $pesan,
            ]);
            $id = (int) $this->db->lastInsertId();
            $this->db->commit();
            return $id;
        } catch (Throwable $err) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $err;
        }
    }

    /** Catatan tindak lanjut milik Study Buddy sengaja tidak ikut diambil. */
    public function daftarPermintaanMurid(int $idMurid, int $batas = 20): array
    {
        $stmt = $this->db->prepare(
            'SELECT p.id_permintaan, p.topik_pendampingan, p.tanggal_pendampingan, p.slot_waktu, p.status,
                    ps.nama_tampilan AS nama_buddy, ps.link_whatsapp, ps.link_google_meet
             FROM permintaan_pendampingan p
             JOIN profil_study_buddy ps ON ps.id_pengguna = p.id_buddy
             WHERE p.id_murid = :murid
             ORDER BY p.dibuat_pada DESC, p.id_permintaan DESC
             LIMIT :batas'
        );
        $stmt->bindValue(':murid', $idMurid, PDO::PARAM_INT);
        $stmt->bindValue(':batas', $batas, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}