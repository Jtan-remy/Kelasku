<?php
class KontenModel
{
    public const JENIS_VALID = ['latihan', 'video'];

    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    // ===================== SUMBER VIDEO (berkas unggahan atau tautan) =====================

    /** Panjang maksimum nilai kolom file_video (VARCHAR 255). */
    public const MAKS_TAUTAN = 255;

    /**
     * Mengenali tautan video yang didukung dan mengubahnya menjadi data pemutar.
     * Dukungan: YouTube, Vimeo, Google Drive (pratinjau), serta berkas langsung .mp4 / .webm lewat https.
     * @return array{jenis:string,url:string,embed:?string,poster:string,rasio:?float,label:string}|null
     */
    public static function kenaliTautanVideo(string $url): ?array
    {
        $url = trim($url);
        if ($url === '' || strlen($url) > self::MAKS_TAUTAN || preg_match('/[\s<>"\'\\\\]/', $url)) {
            return null;
        }
        $bagian = parse_url($url);
        if (!is_array($bagian) || strtolower((string) ($bagian['scheme'] ?? '')) !== 'https'
            || isset($bagian['user']) || isset($bagian['pass']) || empty($bagian['host'])) {
            return null;
        }
        $host = (string) preg_replace('/^(www|m)\./', '', strtolower($bagian['host']));
        $path = (string) ($bagian['path'] ?? '');
        $query = [];
        parse_str((string) ($bagian['query'] ?? ''), $query);

        $dasar = ['url' => $url, 'embed' => null, 'poster' => '', 'rasio' => null];

        // --- YouTube ---
        $idYt = null;
        $shorts = false;
        if (in_array($host, ['youtube.com', 'music.youtube.com', 'youtube-nocookie.com'], true)) {
            if ($path === '/watch' && isset($query['v']) && is_string($query['v'])) {
                $idYt = $query['v'];
            } elseif (preg_match('#^/(embed|shorts|live|v)/([A-Za-z0-9_-]{11})(?:/|$)#', $path, $m)) {
                $idYt = $m[2];
                $shorts = $m[1] === 'shorts';
            }
        } elseif ($host === 'youtu.be' && preg_match('#^/([A-Za-z0-9_-]{11})/?$#', $path, $m)) {
            $idYt = $m[1];
        }
        if ($idYt !== null) {
            if (!preg_match('/^[A-Za-z0-9_-]{11}$/', $idYt)) {
                return null;
            }
            return array_merge($dasar, [
                'jenis'  => 'youtube',
                'embed'  => 'https://www.youtube-nocookie.com/embed/' . $idYt . '?rel=0&modestbranding=1&playsinline=1',
                'poster' => 'https://i.ytimg.com/vi/' . $idYt . '/hqdefault.jpg',
                'rasio'  => $shorts ? 9 / 16 : 16 / 9,
                'label'  => 'YouTube',
            ]);
        }

        // --- Vimeo ---
        if ($host === 'vimeo.com' && preg_match('#^/(\d{5,12})(?:/([a-f0-9]{6,20}))?/?$#', $path, $m)) {
            return array_merge($dasar, [
                'jenis' => 'vimeo',
                'embed' => 'https://player.vimeo.com/video/' . $m[1] . (isset($m[2]) ? '?h=' . $m[2] : ''),
                'rasio' => 16 / 9,
                'label' => 'Vimeo',
            ]);
        }
        if ($host === 'player.vimeo.com' && preg_match('#^/video/(\d{5,12})/?$#', $path, $m)) {
            return array_merge($dasar, [
                'jenis' => 'vimeo',
                'embed' => 'https://player.vimeo.com/video/' . $m[1],
                'rasio' => 16 / 9,
                'label' => 'Vimeo',
            ]);
        }

        // --- Google Drive ---
        if ($host === 'drive.google.com' && preg_match('#^/file/d/([A-Za-z0-9_-]{10,})(?:/|$)#', $path, $m)) {
            return array_merge($dasar, [
                'jenis' => 'drive',
                'embed' => 'https://drive.google.com/file/d/' . $m[1] . '/preview',
                'rasio' => 16 / 9,
                'label' => 'Google Drive',
            ]);
        }

        // --- Berkas video langsung ---
        if (strpos($host, '.') !== false && preg_match('/\.(mp4|webm)$/i', $path)) {
            return array_merge($dasar, ['jenis' => 'langsung', 'label' => 'Tautan video langsung']);
        }

        return null;
    }

    /**
     * Data pemutar untuk nilai kolom file_video.
     * Nilai berawalan https:// dianggap tautan; selain itu dianggap nama berkas unggahan.
     * @return array{jenis:string,url:string,embed:?string,poster:string,rasio:?float,label:string}
     */
    public static function sumberVideo(?string $nilai): array
    {
        $nilai = trim((string) $nilai);
        $kosong = ['jenis' => 'kosong', 'url' => '', 'embed' => null, 'poster' => '', 'rasio' => null, 'label' => ''];
        if ($nilai === '') {
            return $kosong;
        }
        if (stripos($nilai, 'https://') === 0) {
            return self::kenaliTautanVideo($nilai) ?? $kosong;
        }
        return [
            'jenis'  => 'berkas',
            'url'    => BASE_URL . '/uploads/videos/' . rawurlencode(basename($nilai)),
            'embed'  => null,
            'poster' => '',
            'rasio'  => null,
            'label'  => 'Berkas unggahan',
        ];
    }

    /** true bila nilai file_video adalah tautan (bukan berkas di server). */
    public static function adalahTautan(?string $nilai): bool
    {
        return stripos(trim((string) $nilai), 'https://') === 0;
    }

    /** URL poster/thumbnail: gambar unggahan guru lebih dulu, lalu poster bawaan penyedia video. */
    public static function posterVideo(array $baris): string
    {
        if (!empty($baris['thumbnail_video'])) {
            return BASE_URL . '/uploads/thumbnails/' . rawurlencode(basename((string) $baris['thumbnail_video']));
        }
        return self::sumberVideo($baris['file_video'] ?? '')['poster'];
    }

    // ===================== RINGKASAN & ANTREAN ADMIN =====================

    /** Hitungan konten menunggu & terbit (latihan soal + video belajar). */
    public function ringkasan(): array
    {
        $sql = "SELECT
            (SELECT COUNT(*) FROM latihan_soal  WHERE status_konten = 'MENUNGGU') AS latihan_menunggu,
            (SELECT COUNT(*) FROM video_belajar WHERE status_konten = 'MENUNGGU') AS video_menunggu,
            (SELECT COUNT(*) FROM latihan_soal  WHERE status_konten = 'TERBIT')   AS latihan_terbit,
            (SELECT COUNT(*) FROM video_belajar WHERE status_konten = 'TERBIT')   AS video_terbit";
        $r = array_map('intval', $this->db->query($sql)->fetch());
        $r['menunggu_total'] = $r['latihan_menunggu'] + $r['video_menunggu'];
        $r['terbit_total']   = $r['latihan_terbit'] + $r['video_terbit'];
        return $r;
    }

    /** Jumlah mata pelajaran, kelas, dan topik yang sudah dipakai konten. */
    public function strukturPembelajaran(): array
    {
        $sql = "SELECT COUNT(DISTINCT mata_pelajaran) AS mapel,
                       COUNT(DISTINCT kelas)          AS kelas,
                       COUNT(DISTINCT topik)          AS topik
                FROM (
                    SELECT mata_pelajaran, kelas, topik FROM latihan_soal
                    UNION ALL
                    SELECT mata_pelajaran, kelas, topik FROM video_belajar
                ) AS gabungan";
        return array_map('intval', $this->db->query($sql)->fetch());
    }

    /**
     * Antrean konten berstatus MENUNGGU.
     * Kolom "ukuran": jumlah soal (latihan) atau durasi menit (video).
     */
    public function antreanTinjauan(string $jenis = 'semua', int $batas = 50, bool $terbaruDulu = false): array
    {
        $latihan = "SELECT 'latihan' AS jenis, l.id_latihan AS id, l.judul_latihan AS judul,
                           g.nama_lengkap AS nama_guru, l.mata_pelajaran, l.kelas, l.topik,
                           (SELECT COUNT(*) FROM butir_soal b WHERE b.id_latihan = l.id_latihan) AS ukuran,
                           l.dibuat_pada AS diajukan
                    FROM latihan_soal l
                    JOIN pengguna g ON g.id_pengguna = l.id_guru
                    WHERE l.status_konten = 'MENUNGGU'";

        $video = "SELECT 'video' AS jenis, v.id_video AS id, v.judul_video AS judul,
                         g.nama_lengkap AS nama_guru, v.mata_pelajaran, v.kelas, v.topik,
                         v.durasi_menit AS ukuran, v.dibuat_pada AS diajukan
                  FROM video_belajar v
                  JOIN pengguna g ON g.id_pengguna = v.id_guru
                  WHERE v.status_konten = 'MENUNGGU'";

        $bagian = match ($jenis) {
            'latihan' => [$latihan],
            'video'   => [$video],
            default   => [$latihan, $video],
        };
        $urutan = $terbaruDulu ? 'DESC' : 'ASC'; // nilai dari whitelist, bukan input pengguna

        $stmt = $this->db->prepare(
            'SELECT * FROM (' . implode(' UNION ALL ', $bagian) . ") AS antrean
             ORDER BY diajukan {$urutan} LIMIT :batas"
        );
        $stmt->bindValue(':batas', $batas, PDO::PARAM_INT);
        $stmt->execute();
        return array_map(function (array $b): array {
            $b['id'] = (int) $b['id'];
            $b['ukuran'] = (int) $b['ukuran'];
            return $b;
        }, $stmt->fetchAll());
    }

    /** Detail satu konten yang masih MENUNGGU (null jika tidak ada / sudah diputuskan). */
    public function detailMenunggu(string $jenis, int $id): ?array
    {
        if ($jenis === 'latihan') {
            $sql = "SELECT l.id_latihan AS id, l.judul_latihan AS judul, l.mata_pelajaran, l.kelas, l.topik,
                           l.durasi_menit, l.dibuat_pada AS diajukan, g.nama_lengkap AS nama_guru,
                           (SELECT COUNT(*) FROM butir_soal b WHERE b.id_latihan = l.id_latihan) AS jumlah_soal
                    FROM latihan_soal l
                    JOIN pengguna g ON g.id_pengguna = l.id_guru
                    WHERE l.id_latihan = :id AND l.status_konten = 'MENUNGGU'";
        } elseif ($jenis === 'video') {
            $sql = "SELECT v.id_video AS id, v.judul_video AS judul, v.deskripsi, v.file_video, v.thumbnail_video,
                           v.mata_pelajaran, v.kelas, v.topik, v.durasi_menit, v.dibuat_pada AS diajukan,
                           g.nama_lengkap AS nama_guru
                    FROM video_belajar v
                    JOIN pengguna g ON g.id_pengguna = v.id_guru
                    WHERE v.id_video = :id AND v.status_konten = 'MENUNGGU'";
        } else {
            return null;
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        $baris = $stmt->fetch();
        if (!$baris) {
            return null;
        }
        $baris['jenis'] = $jenis;
        $baris['versi'] = $this->sidikJari($jenis, $id);
        return $baris;
    }

    /**
     * Sidik jari isi konten (judul, metadata, soal / berkas video).
     * Dipakai admin agar keputusan hanya berlaku untuk versi yang benar-benar ia tinjau,
     * karena guru boleh mengubah konten selama berstatus MENUNGGU.
     */
    public function sidikJari(string $jenis, int $id): ?string
    {
        if ($jenis === 'latihan') {
            $stmt = $this->db->prepare(
                'SELECT judul_latihan, mata_pelajaran, kelas, topik, durasi_menit FROM latihan_soal WHERE id_latihan = :id'
            );
            $stmt->execute([':id' => $id]);
            $induk = $stmt->fetch();
            if (!$induk) {
                return null;
            }
            $butir = $this->db->prepare(
                'SELECT urutan_soal, pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d, kunci_jawaban, pembahasan
                 FROM butir_soal WHERE id_latihan = :id ORDER BY urutan_soal, id_soal'
            );
            $butir->execute([':id' => $id]);
            return hash('sha256', json_encode([$induk, $butir->fetchAll()], JSON_UNESCAPED_UNICODE));
        }
        if ($jenis === 'video') {
            $stmt = $this->db->prepare(
                'SELECT judul_video, deskripsi, file_video, thumbnail_video, mata_pelajaran, kelas, topik,
                        durasi_menit, id_latihan_pendamping FROM video_belajar WHERE id_video = :id'
            );
            $stmt->execute([':id' => $id]);
            $baris = $stmt->fetch();
            return $baris ? hash('sha256', json_encode($baris, JSON_UNESCAPED_UNICODE)) : null;
        }
        return null;
    }

    public function butirSoal(int $idLatihan): array
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM butir_soal WHERE id_latihan = :id ORDER BY urutan_soal ASC, id_soal ASC'
        );
        $stmt->execute([':id' => $idLatihan]);
        return $stmt->fetchAll();
    }

    public const PUTUSAN_OK      = 'ok';
    public const PUTUSAN_SUDAH   = 'sudah';    // sudah diputuskan / tidak lagi MENUNGGU
    public const PUTUSAN_BERUBAH = 'berubah';  // guru mengubah isi setelah admin membuka halaman

    /**
     * Setujui (TERBIT) atau minta revisi (REVISI). Hanya berlaku untuk konten MENUNGGU.
     * $versi (sidik jari dari detailMenunggu) memastikan admin memutuskan versi yang ia lihat.
     * @return string salah satu konstanta PUTUSAN_*
     */
    public function putuskan(string $jenis, int $id, string $status, ?string $catatan, int $idAdmin, ?string $versi = null): string
    {
        if (!in_array($jenis, self::JENIS_VALID, true) || !in_array($status, ['TERBIT', 'REVISI'], true)) {
            throw new InvalidArgumentException('Jenis atau status konten tidak valid.');
        }
        $tabel   = $jenis === 'latihan' ? 'latihan_soal' : 'video_belajar';
        $kolomId = $jenis === 'latihan' ? 'id_latihan' : 'id_video';

        $this->db->beginTransaction();
        try {
            // Kunci baris: guru yang sedang menyimpan perubahan akan menunggu giliran
            $cek = $this->db->prepare("SELECT status_konten FROM {$tabel} WHERE {$kolomId} = :id FOR UPDATE");
            $cek->execute([':id' => $id]);
            if ($cek->fetchColumn() !== 'MENUNGGU') {
                $this->db->rollBack();
                return self::PUTUSAN_SUDAH;
            }
            if ($versi !== null && !hash_equals((string) $this->sidikJari($jenis, $id), $versi)) {
                $this->db->rollBack();
                return self::PUTUSAN_BERUBAH;
            }

            $this->db->prepare(
                "UPDATE {$tabel}
                 SET status_konten = :status, catatan_admin = :catatan, id_admin_peninjau = :admin
                 WHERE {$kolomId} = :id"
            )->execute([
                ':status'  => $status,
                ':catatan' => $catatan,
                ':admin'   => $idAdmin,
                ':id'      => $id,
            ]);
            $this->db->commit();
            return self::PUTUSAN_OK;
        } catch (Throwable $err) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $err;
        }
    }

    public function ringkasanGuru(int $idGuru): array
    {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) AS total,
                    COALESCE(SUM(status_konten IN ('DRAF','REVISI')), 0) AS draf_revisi,
                    COALESCE(SUM(status_konten = 'MENUNGGU'), 0)         AS menunggu,
                    COALESCE(SUM(status_konten = 'TERBIT'), 0)           AS terbit
             FROM latihan_soal WHERE id_guru = :guru"
        );
        $stmt->execute([':guru' => $idGuru]);
        return array_map('intval', $stmt->fetch());
    }

    private function susunFilterLatihan(int $idGuru, array $filter): array
    {
        $kondisi = ['id_guru = :guru'];
        $param   = [':guru' => $idGuru];
        if (($filter['q'] ?? '') !== '') {
            $kondisi[] = 'judul_latihan LIKE :q';
            $param[':q'] = '%' . addcslashes($filter['q'], '%_\\') . '%';
        }
        if (($filter['kelas'] ?? '') !== '') {
            $kondisi[] = 'kelas = :kelas';
            $param[':kelas'] = $filter['kelas'];
        }
        if (($filter['status'] ?? '') !== '') {
            $kondisi[] = 'status_konten = :status';
            $param[':status'] = $filter['status'];
        }
        return ['WHERE ' . implode(' AND ', $kondisi), $param];
    }

    public function hitungLatihanGuru(int $idGuru, array $filter): int
    {
        [$where, $param] = $this->susunFilterLatihan($idGuru, $filter);
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM latihan_soal {$where}");
        $stmt->execute($param);
        return (int) $stmt->fetchColumn();
    }

    public function daftarLatihanGuru(int $idGuru, array $filter, int $batas, int $geser): array
    {
        [$where, $param] = $this->susunFilterLatihan($idGuru, $filter);
        $stmt = $this->db->prepare(
            "SELECT id_latihan, judul_latihan, mata_pelajaran, kelas, topik, status_konten, catatan_admin,
                    (SELECT COUNT(*) FROM butir_soal b WHERE b.id_latihan = latihan_soal.id_latihan) AS jumlah_soal
             FROM latihan_soal {$where}
             ORDER BY dibuat_pada DESC, id_latihan DESC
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

    public function kelasLatihanGuru(int $idGuru): array
    {
        $stmt = $this->db->prepare('SELECT DISTINCT kelas FROM latihan_soal WHERE id_guru = :guru ORDER BY kelas');
        $stmt->execute([':guru' => $idGuru]);
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    /** Hanya mengembalikan latihan milik guru yang bersangkutan. */
    public function latihanMilikGuru(int $idLatihan, int $idGuru): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM latihan_soal WHERE id_latihan = :id AND id_guru = :guru LIMIT 1');
        $stmt->execute([':id' => $idLatihan, ':guru' => $idGuru]);
        return $stmt->fetch() ?: null;
    }

    /**
     * Simpan latihan + seluruh butir soal dalam satu transaksi.
     * $status: 'DRAF' (simpan draf / tarik kembali) atau 'MENUNGGU' (ajukan ke admin).
     * Latihan yang sedang MENUNGGU boleh diubah oleh gurunya; jika $hanyaBilaMenunggu = true
     * simpanan dibatalkan (RuntimeException) bila admin ternyata sudah memutuskan lebih dulu.
     */
    public function simpanLatihan(?int $idLatihan, int $idGuru, array $identitas, string $status, array $soal, bool $hanyaBilaMenunggu = false): int
    {
        if (!in_array($status, ['DRAF', 'MENUNGGU'], true)) {
            throw new InvalidArgumentException('Status simpan tidak valid.');
        }

        $this->db->beginTransaction();
        try {
            if ($idLatihan === null) {
                $this->db->prepare(
                    'INSERT INTO latihan_soal (id_guru, judul_latihan, mata_pelajaran, kelas, topik, durasi_menit, status_konten)
                     VALUES (:guru, :judul, :mapel, :kelas, :topik, :durasi, :status)'
                )->execute([
                    ':guru' => $idGuru, ':judul' => $identitas['judul'], ':mapel' => $identitas['mapel'],
                    ':kelas' => $identitas['kelas'], ':topik' => $identitas['topik'],
                    ':durasi' => $identitas['durasi'], ':status' => $status,
                ]);
                $idLatihan = (int) $this->db->lastInsertId();
            } else {
                // Kunci baris dulu agar status tidak berubah di tengah proses
                $cek = $this->db->prepare(
                    'SELECT status_konten FROM latihan_soal WHERE id_latihan = :id AND id_guru = :guru FOR UPDATE'
                );
                $cek->execute([':id' => $idLatihan, ':guru' => $idGuru]);
                $statusLama = $cek->fetchColumn();
                if ($statusLama === false) {
                    throw new RuntimeException('Latihan tidak ditemukan.');
                }
                if ($hanyaBilaMenunggu && $statusLama !== 'MENUNGGU') {
                    throw new RuntimeException('Admin sudah memutuskan latihan ini sebelum perubahanmu tersimpan. Muat ulang halaman untuk melihat statusnya.');
                }

                $tambahan = $status === 'MENUNGGU' ? ', catatan_admin = NULL' : '';
                $this->db->prepare(
                    "UPDATE latihan_soal
                     SET judul_latihan = :judul, mata_pelajaran = :mapel, kelas = :kelas, topik = :topik,
                         durasi_menit = :durasi, status_konten = :status{$tambahan}
                     WHERE id_latihan = :id AND id_guru = :guru"
                )->execute([
                    ':judul' => $identitas['judul'], ':mapel' => $identitas['mapel'], ':kelas' => $identitas['kelas'],
                    ':topik' => $identitas['topik'], ':durasi' => $identitas['durasi'], ':status' => $status,
                    ':id' => $idLatihan, ':guru' => $idGuru,
                ]);
                $this->db->prepare('DELETE FROM butir_soal WHERE id_latihan = :id')->execute([':id' => $idLatihan]);
            }

            $ins = $this->db->prepare(
                'INSERT INTO butir_soal (id_latihan, urutan_soal, pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d, kunci_jawaban, pembahasan)
                 VALUES (:l, :u, :p, :a, :b, :c, :d, :k, :h)'
            );
            foreach (array_values($soal) as $i => $s) {
                $ins->execute([
                    ':l' => $idLatihan, ':u' => $i + 1, ':p' => $s['pertanyaan'],
                    ':a' => $s['opsi_a'], ':b' => $s['opsi_b'], ':c' => $s['opsi_c'], ':d' => $s['opsi_d'],
                    ':k' => $s['kunci'], ':h' => $s['pembahasan'],
                ]);
            }

            $this->db->commit();
            return $idLatihan;
        } catch (Throwable $err) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $err;
        }
    }

    // ===================== GURU: VIDEO BELAJAR =====================

    public function daftarVideoGuru(int $idGuru, string $q = ''): array
    {
        $sql   = 'SELECT id_video, judul_video, file_video, thumbnail_video, durasi_menit, status_konten
                  FROM video_belajar WHERE id_guru = :guru';
        $param = [':guru' => $idGuru];
        if ($q !== '') {
            $sql .= ' AND judul_video LIKE :q';
            $param[':q'] = '%' . addcslashes($q, '%_\\') . '%';
        }
        $stmt = $this->db->prepare($sql . ' ORDER BY dibuat_pada DESC, id_video DESC');
        $stmt->execute($param);
        return $stmt->fetchAll();
    }

    public function videoMilikGuru(int $idVideo, int $idGuru): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM video_belajar WHERE id_video = :id AND id_guru = :guru LIMIT 1');
        $stmt->execute([':id' => $idVideo, ':guru' => $idGuru]);
        return $stmt->fetch() ?: null;
    }

    /** Daftar latihan milik guru untuk dropdown "Latihan pendamping". */
    public function daftarLatihanPendamping(int $idGuru): array
    {
        $stmt = $this->db->prepare(
            'SELECT id_latihan, judul_latihan, status_konten FROM latihan_soal
             WHERE id_guru = :guru ORDER BY dibuat_pada DESC, id_latihan DESC'
        );
        $stmt->execute([':guru' => $idGuru]);
        return $stmt->fetchAll();
    }

    /**
     * $data: judul, deskripsi, mapel, kelas, topik, id_latihan (?int),
     *        file_video / thumbnail / durasi (null = pertahankan nilai lama saat update).
     */
    public function simpanVideo(?int $idVideo, int $idGuru, array $data, string $status, bool $hanyaBilaMenunggu = false): int
    {
        if (!in_array($status, ['DRAF', 'MENUNGGU'], true)) {
            throw new InvalidArgumentException('Status simpan tidak valid.');
        }

        if ($idVideo === null) {
            $this->db->prepare(
                'INSERT INTO video_belajar
                    (id_guru, id_latihan_pendamping, judul_video, deskripsi, file_video, thumbnail_video,
                     mata_pelajaran, kelas, topik, durasi_menit, status_konten)
                 VALUES (:guru, :lat, :judul, :desk, :file, :thumb, :mapel, :kelas, :topik, :durasi, :status)'
            )->execute([
                ':guru' => $idGuru, ':lat' => $data['id_latihan'], ':judul' => $data['judul'],
                ':desk' => $data['deskripsi'], ':file' => $data['file_video'] ?? '',
                ':thumb' => $data['thumbnail'] ?? null, ':mapel' => $data['mapel'], ':kelas' => $data['kelas'],
                ':topik' => $data['topik'], ':durasi' => $data['durasi'] ?? 0, ':status' => $status,
            ]);
            return (int) $this->db->lastInsertId();
        }

        $this->db->beginTransaction();
        try {
            $cek = $this->db->prepare(
                'SELECT status_konten FROM video_belajar WHERE id_video = :id AND id_guru = :guru FOR UPDATE'
            );
            $cek->execute([':id' => $idVideo, ':guru' => $idGuru]);
            $statusLama = $cek->fetchColumn();
            if ($statusLama === false) {
                throw new RuntimeException('Video tidak ditemukan.');
            }
            if ($hanyaBilaMenunggu && $statusLama !== 'MENUNGGU') {
                throw new RuntimeException('Admin sudah memutuskan video ini sebelum perubahanmu tersimpan. Muat ulang halaman untuk melihat statusnya.');
            }

            $set = ['judul_video = :judul', 'deskripsi = :desk', 'mata_pelajaran = :mapel', 'kelas = :kelas',
                    'topik = :topik', 'id_latihan_pendamping = :lat', 'status_konten = :status'];
            $param = [
                ':judul' => $data['judul'], ':desk' => $data['deskripsi'], ':mapel' => $data['mapel'],
                ':kelas' => $data['kelas'], ':topik' => $data['topik'], ':lat' => $data['id_latihan'],
                ':status' => $status, ':id' => $idVideo, ':guru' => $idGuru,
            ];
            if (($data['file_video'] ?? null) !== null) {
                $set[] = 'file_video = :file';
                $param[':file'] = $data['file_video'];
            }
            if (($data['thumbnail'] ?? null) !== null) {
                $set[] = 'thumbnail_video = :thumb';
                $param[':thumb'] = $data['thumbnail'];
            }
            if (($data['durasi'] ?? null) !== null) {
                $set[] = 'durasi_menit = :durasi';
                $param[':durasi'] = $data['durasi'];
            }
            if ($status === 'MENUNGGU') {
                $set[] = 'catatan_admin = NULL';
            }

            $this->db->prepare(
                'UPDATE video_belajar SET ' . implode(', ', $set) . ' WHERE id_video = :id AND id_guru = :guru'
            )->execute($param);

            $this->db->commit();
            return $idVideo;
        } catch (Throwable $err) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $err;
        }
    }
    // ===================== MURID =====================

    /** Daftar mata pelajaran & kelas dari konten yang sudah TERBIT (untuk filter). */
    public function opsiFilterTerbit(): array
    {
        $baris = $this->db->query(
            "SELECT mata_pelajaran, kelas FROM latihan_soal WHERE status_konten = 'TERBIT'
             UNION
             SELECT mata_pelajaran, kelas FROM video_belajar WHERE status_konten = 'TERBIT'
             ORDER BY mata_pelajaran, kelas"
        )->fetchAll();
        $kelas = array_values(array_unique(array_column($baris, 'kelas')));
        sort($kelas, SORT_NATURAL);
        return [
            'mapel' => array_values(array_unique(array_column($baris, 'mata_pelajaran'))),
            'kelas' => $kelas,
        ];
    }

    /** $alias dan $kolomJudul hanya berasal dari kode, bukan dari input pengguna. */
    private function filterMurid(string $alias, string $kolomJudul, array $filter): array
    {
        $kondisi = ["{$alias}.status_konten = 'TERBIT'"];
        $param   = [];
        if (($filter['q'] ?? '') !== '') {
            // Cari di judul, topik, mata pelajaran, dan nama guru (kueri harus bergabung dengan pengguna g).
            // Placeholder dibuat unik karena PDO native prepare tidak mengizinkan nama ganda.
            $kondisi[] = "({$alias}.{$kolomJudul} LIKE :q1 OR {$alias}.topik LIKE :q2"
                       . " OR {$alias}.mata_pelajaran LIKE :q3 OR g.nama_lengkap LIKE :q4)";
            $kata = '%' . addcslashes($filter['q'], '%_\\') . '%';
            $param[':q1'] = $kata;
            $param[':q2'] = $kata;
            $param[':q3'] = $kata;
            $param[':q4'] = $kata;
        }
        if (($filter['mapel'] ?? '') !== '') {
            $kondisi[] = "{$alias}.mata_pelajaran = :mapel";
            $param[':mapel'] = $filter['mapel'];
        }
        if (($filter['kelas'] ?? '') !== '') {
            $kondisi[] = "{$alias}.kelas = :kelas";
            $param[':kelas'] = $filter['kelas'];
        }
        return [$kondisi, $param];
    }

    private function ikat(PDOStatement $stmt, array $param): void
    {
        foreach ($param as $kunci => $nilai) {
            $stmt->bindValue($kunci, $nilai, is_int($nilai) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }
    }

    public function daftarLatihanTerbit(int $idMurid, array $filter, int $batas = 50): array
    {
        [$kondisi, $param] = $this->filterMurid('l', 'judul_latihan', $filter);
        $kondisi[] = 'EXISTS (SELECT 1 FROM butir_soal x WHERE x.id_latihan = l.id_latihan)';
        $param[':murid'] = $idMurid;
        $param[':batas'] = $batas;

        $stmt = $this->db->prepare(
            'SELECT l.id_latihan, l.judul_latihan, l.mata_pelajaran, l.kelas, l.topik, l.durasi_menit,
                    g.nama_lengkap AS nama_guru,
                    (SELECT COUNT(*) FROM butir_soal b WHERE b.id_latihan = l.id_latihan) AS jumlah_soal,
                    (SELECT MAX(r.skor) FROM riwayat_latihan_murid r
                      WHERE r.id_latihan = l.id_latihan AND r.id_murid = :murid) AS skor_terbaik
             FROM latihan_soal l
             JOIN pengguna g ON g.id_pengguna = l.id_guru
             WHERE ' . implode(' AND ', $kondisi) . '
             ORDER BY l.dibuat_pada DESC, l.id_latihan DESC
             LIMIT :batas'
        );
        $this->ikat($stmt, $param);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function daftarVideoTerbit(array $filter, int $batas = 50): array
    {
        [$kondisi, $param] = $this->filterMurid('v', 'judul_video', $filter);
        $kondisi[] = "v.file_video <> ''";
        $param[':batas'] = $batas;

        $stmt = $this->db->prepare(
            'SELECT v.id_video, v.judul_video, v.file_video, v.thumbnail_video, v.mata_pelajaran, v.kelas, v.topik,
                    v.durasi_menit, g.nama_lengkap AS nama_guru
             FROM video_belajar v
             JOIN pengguna g ON g.id_pengguna = v.id_guru
             WHERE ' . implode(' AND ', $kondisi) . '
             ORDER BY v.dibuat_pada DESC, v.id_video DESC
             LIMIT :batas'
        );
        $this->ikat($stmt, $param);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function latihanTerbit(int $id): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT l.*, g.nama_lengkap AS nama_guru,
                    (SELECT COUNT(*) FROM butir_soal b WHERE b.id_latihan = l.id_latihan) AS jumlah_soal
             FROM latihan_soal l JOIN pengguna g ON g.id_pengguna = l.id_guru
             WHERE l.id_latihan = :id AND l.status_konten = 'TERBIT' LIMIT 1"
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    /** Soal untuk dikerjakan: sengaja TANPA kunci jawaban dan pembahasan. */
    public function butirSoalTanpaKunci(int $idLatihan): array
    {
        $stmt = $this->db->prepare(
            'SELECT id_soal, urutan_soal, pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d
             FROM butir_soal WHERE id_latihan = :id ORDER BY urutan_soal ASC, id_soal ASC'
        );
        $stmt->execute([':id' => $idLatihan]);
        return $stmt->fetchAll();
    }

    public function videoTerbit(int $id): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT v.*, g.nama_lengkap AS nama_guru,
                    lp.id_latihan AS id_pendamping, lp.judul_latihan AS judul_pendamping
             FROM video_belajar v
             JOIN pengguna g ON g.id_pengguna = v.id_guru
             LEFT JOIN latihan_soal lp ON lp.id_latihan = v.id_latihan_pendamping AND lp.status_konten = 'TERBIT'
             WHERE v.id_video = :id AND v.status_konten = 'TERBIT' AND v.file_video <> '' LIMIT 1"
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function simpanRiwayat(int $idMurid, int $idLatihan, float $skor, int $benar, int $total): int
    {
        $this->db->prepare(
            'INSERT INTO riwayat_latihan_murid (id_murid, id_latihan, skor, jumlah_benar, total_soal)
             VALUES (:murid, :latihan, :skor, :benar, :total)'
        )->execute([
            ':murid' => $idMurid, ':latihan' => $idLatihan, ':skor' => $skor, ':benar' => $benar, ':total' => $total,
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function riwayatMurid(int $idMurid, int $batas = 5): array
    {
        $stmt = $this->db->prepare(
            'SELECT r.id_riwayat, r.skor, r.jumlah_benar, r.total_soal, r.selesai_pada, l.judul_latihan
             FROM riwayat_latihan_murid r JOIN latihan_soal l ON l.id_latihan = r.id_latihan
             WHERE r.id_murid = :id ORDER BY r.selesai_pada DESC, r.id_riwayat DESC LIMIT :batas'
        );
        $stmt->bindValue(':id', $idMurid, PDO::PARAM_INT);
        $stmt->bindValue(':batas', $batas, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function riwayatById(int $idRiwayat, int $idMurid): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT r.*, l.judul_latihan, l.mata_pelajaran, l.kelas
             FROM riwayat_latihan_murid r JOIN latihan_soal l ON l.id_latihan = r.id_latihan
             WHERE r.id_riwayat = :id AND r.id_murid = :murid LIMIT 1'
        );
        $stmt->execute([':id' => $idRiwayat, ':murid' => $idMurid]);
        return $stmt->fetch() ?: null;
    }

    public function ringkasanMurid(int $idMurid): array
    {
        $stmt = $this->db->prepare(
            'SELECT COUNT(DISTINCT id_latihan) AS latihan_selesai, COALESCE(AVG(skor), 0) AS rata_skor
             FROM riwayat_latihan_murid WHERE id_murid = :id'
        );
        $stmt->execute([':id' => $idMurid]);
        $b = $stmt->fetch();
        return ['latihan_selesai' => (int) $b['latihan_selesai'], 'rata_skor' => (float) $b['rata_skor']];
    }

    /** Tanggal (Y-m-d) yang punya aktivitas latihan, terbaru lebih dulu; dasar hitungan streak. */
    public function tanggalAktivitas(int $idMurid): array
    {
        $stmt = $this->db->prepare(
            'SELECT DISTINCT DATE(selesai_pada) AS tgl FROM riwayat_latihan_murid
             WHERE id_murid = :id ORDER BY tgl DESC LIMIT 400'
        );
        $stmt->execute([':id' => $idMurid]);
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
}