<?php
class GuruController extends Controller
{
    private const PER_HALAMAN     = 5;
    private const MAKS_SOAL       = 50;
    private const MAKS_VIDEO_BYTE = 524288000; // 500 MB (megabyte)
    private const MAKS_THUMB_BYTE = 2097152;   // 2 MB (megabyte)
    private const STATUS_VALID    = ['DRAF', 'MENUNGGU', 'REVISI', 'TERBIT'];

    private array $guru;

    public function __construct()
    {
        $this->guru = $this->wajibPeran('guru');
    }

    public function index(): void
    {
        $this->redirect('guru/latihan-soal');
    }

    // ================= 04 - DAFTAR LATIHAN SOAL =================
    public function latihanSoal(): void
    {
        $model  = $this->model('KontenModel');
        $idGuru = (int) $this->guru['id'];

        $status = $this->ambil($_GET, 'status');
        $filter = [
            'q'      => mb_substr($this->ambil($_GET, 'q'), 0, 100),
            'kelas'  => mb_substr($this->ambil($_GET, 'kelas'), 0, 20),
            'status' => in_array($status, self::STATUS_VALID, true) ? $status : '',
        ];

        $total         = $model->hitungLatihanGuru($idGuru, $filter);
        $jumlahHalaman = max(1, (int) ceil($total / self::PER_HALAMAN));
        $halaman       = min($jumlahHalaman, max(1, (int) $this->ambil($_GET, 'halaman')));

        $this->view('guru/latihan_soal', $this->dataHalaman(
            'latihan', 'Latihan soal saya', 'Guru / Latihan soal',
            [
                'ringkasan'     => $model->ringkasanGuru($idGuru),
                'daftar'        => $model->daftarLatihanGuru($idGuru, $filter, self::PER_HALAMAN, ($halaman - 1) * self::PER_HALAMAN),
                'daftarKelas'   => $model->kelasLatihanGuru($idGuru),
                'filter'        => $filter,
                'total'         => $total,
                'halaman'       => $halaman,
                'jumlahHalaman' => $jumlahHalaman,
                'perHalaman'    => self::PER_HALAMAN,
            ]
        ));
    }

    // ================= 05 - EDITOR LATIHAN SOAL =================
    /**
     * Aksi formulir:
     *   draf   : simpan sebagai draf (dari status MENUNGGU = tarik kembali dari tinjauan)
     *   ajukan : ajukan ke admin (status MENUNGGU)
     *   simpan : simpan perubahan saat latihan sedang MENUNGGU; tetap di antrean tinjauan
     */
    public function buatLatihan(string $id = ''): void
    {
        $model  = $this->model('KontenModel');
        $idGuru = (int) $this->guru['id'];

        $latihan = null;
        $butir   = [];
        if ($id !== '') {
            $latihan = ctype_digit($id) ? $model->latihanMilikGuru((int) $id, $idGuru) : null;
            if ($latihan === null) {
                tampilkan404();
            }
            $butir = $model->butirSoal((int) $id);
        }

        $tujuan         = 'guru/buat-latihan' . ($latihan ? '/' . (int) $latihan['id_latihan'] : '');
        $sedangDitinjau = $latihan !== null && $latihan['status_konten'] === 'MENUNGGU';

        $nilai = $latihan ? [
            'judul'  => $latihan['judul_latihan'],
            'mapel'  => $latihan['mata_pelajaran'],
            'kelas'  => $latihan['kelas'],
            'topik'  => $latihan['topik'],
            'durasi' => (int) $latihan['durasi_menit'],
            'soal'   => array_map(fn(array $b): array => [
                'pertanyaan' => (string) $b['pertanyaan'],
                'opsi_a' => (string) $b['opsi_a'], 'opsi_b' => (string) $b['opsi_b'],
                'opsi_c' => (string) $b['opsi_c'], 'opsi_d' => (string) $b['opsi_d'],
                'kunci' => $b['kunci_jawaban'], 'pembahasan' => (string) $b['pembahasan'],
            ], $butir),
        ] : ['judul' => '', 'mapel' => '', 'kelas' => '', 'topik' => '', 'durasi' => 30, 'soal' => []];

        $galat = null;

        if ($this->isPost()) {
            if (!$this->csrfValid()) {
                $this->setFlash('error', 'Sesi formulir kedaluwarsa. Silakan coba lagi.');
                $this->redirect($tujuan);
            }

            $aksi = $this->ambil($_POST, 'aksi');
            if ($aksi === 'simpan' && !$sedangDitinjau) {
                $this->setFlash('error', 'Latihan ini sudah tidak berstatus Menunggu, jadi perubahan tidak disimpan. Muat ulang halaman.');
                $this->redirect($tujuan);
            }

            $nilai = $this->bacaFormLatihan();
            $galat = $this->validasiLatihan($nilai, $aksi);

            if ($galat === null) {
                try {
                    $idSimpan = $model->simpanLatihan(
                        $latihan ? (int) $latihan['id_latihan'] : null,
                        $idGuru, $nilai, in_array($aksi, ['ajukan', 'simpan'], true) ? 'MENUNGGU' : 'DRAF',
                        $nilai['soal'], $aksi === 'simpan'
                    );

                    if ($aksi === 'ajukan') {
                        $this->setFlash('sukses', 'Latihan diajukan ke admin untuk ditinjau.');
                        $this->redirect('guru/latihan-soal');
                    }
                    $this->setFlash('sukses', match (true) {
                        $aksi === 'simpan'  => 'Perubahan tersimpan. Admin akan meninjau versi terbaru.',
                        $sedangDitinjau     => 'Latihan ditarik dari antrean tinjauan dan disimpan sebagai draf.',
                        default             => 'Draf latihan berhasil disimpan.',
                    });
                    $this->redirect('guru/buat-latihan/' . $idSimpan);
                } catch (RuntimeException $err) {
                    // Isian guru tetap ditampilkan agar tidak hilang
                    $galat = $err->getMessage();
                }
            }
        }

        if (!$nilai['soal']) {
            $nilai['soal'] = [$this->soalKosong()];
        }

        $this->view('guru/editor_latihan', $this->dataHalaman(
            'latihan', $latihan ? 'Ubah latihan soal' : 'Buat latihan soal', 'Guru / Latihan soal / Editor',
            [
                'latihan'        => $latihan,
                'nilai'          => $nilai,
                'galat'          => $galat,
                'sedangDitinjau' => $sedangDitinjau,
                'maksSoal'       => self::MAKS_SOAL,
                'soalKosong'     => $this->soalKosong(),
            ]
        ));
    }

    // ================= 06 - VIDEO BELAJAR =================
    /**
     * Sumber video: berkas unggahan atau tautan (YouTube / Vimeo / Google Drive / .mp4 .webm https).
     * Aksi: draf | ajukan | simpan (simpan = ubah saat berstatus MENUNGGU, tetap di antrean).
     */
    public function videoBelajar(string $id = ''): void
    {
        $model  = $this->model('KontenModel');
        $idGuru = (int) $this->guru['id'];

        $video = null;
        if ($id !== '') {
            $video = ctype_digit($id) ? $model->videoMilikGuru((int) $id, $idGuru) : null;
            if ($video === null) {
                tampilkan404();
            }
        }

        $tujuan         = 'guru/video-belajar' . ($video ? '/' . (int) $video['id_video'] : '');
        $sedangDitinjau = $video !== null && $video['status_konten'] === 'MENUNGGU';
        $dirVideo       = ROOT_PATH . '/public/uploads/videos';
        $dirThumb       = ROOT_PATH . '/public/uploads/thumbnails';
        $lamaTautan     = $video !== null && KontenModel::adalahTautan($video['file_video']);
        $lamaBerkas     = $video !== null && $video['file_video'] !== '' && !$lamaTautan;

        $nilai = $video ? [
            'judul' => $video['judul_video'], 'deskripsi' => (string) $video['deskripsi'],
            'mapel' => $video['mata_pelajaran'], 'kelas' => $video['kelas'], 'topik' => $video['topik'],
            'id_latihan' => $video['id_latihan_pendamping'] !== null ? (int) $video['id_latihan_pendamping'] : null,
            'durasi' => (int) $video['durasi_menit'] > 0 ? (int) $video['durasi_menit'] : null,
            'sumber' => $lamaTautan ? 'tautan' : 'berkas',
            'tautan' => $lamaTautan ? (string) $video['file_video'] : '',
        ] : [
            'judul' => '', 'deskripsi' => '', 'mapel' => '', 'kelas' => '', 'topik' => '',
            'id_latihan' => null, 'durasi' => null, 'sumber' => 'berkas', 'tautan' => '',
        ];

        $galat = null;

        if ($this->isPost()) {
            // Jika ukuran kiriman melebihi post_max_size, PHP mengosongkan $_POST dan $_FILES
            if (empty($_POST) && empty($_FILES) && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
                $this->setFlash('error', 'Ukuran unggahan melebihi batas server. Naikkan post_max_size dan upload_max_filesize di php.ini, lalu restart Apache. Atau gunakan tautan video.');
                $this->redirect($tujuan);
            }
            if (!$this->csrfValid()) {
                $this->setFlash('error', 'Sesi formulir kedaluwarsa. Silakan coba lagi.');
                $this->redirect($tujuan);
            }

            $aksi = $this->ambil($_POST, 'aksi');
            if ($aksi === 'simpan' && !$sedangDitinjau) {
                $this->setFlash('error', 'Video ini sudah tidak berstatus Menunggu, jadi perubahan tidak disimpan. Muat ulang halaman.');
                $this->redirect($tujuan);
            }

            $nilai = $this->bacaFormVideo();
            $adaUnggahan = ($_FILES['file_video']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;
            $galat = $this->validasiVideo($nilai, $aksi, $lamaBerkas || $adaUnggahan);

            if ($galat === null && $nilai['id_latihan'] !== null
                && $model->latihanMilikGuru($nilai['id_latihan'], $idGuru) === null) {
                $galat = 'Latihan pendamping tidak valid.';
            }

            $baruVideo = null;
            $baruThumb = null;
            if ($galat === null && $nilai['sumber'] === 'berkas') {
                [$baruVideo, $galat] = $this->simpanUnggahan(
                    'file_video', ['mp4', 'webm'], ['video/mp4', 'video/webm'], self::MAKS_VIDEO_BYTE, $dirVideo, 'Video'
                );
            }
            if ($galat === null) {
                [$baruThumb, $galat] = $this->simpanUnggahan(
                    'thumbnail', ['jpg', 'jpeg', 'png'], ['image/jpeg', 'image/png'], self::MAKS_THUMB_BYTE, $dirThumb, 'Thumbnail'
                );
                if ($galat !== null && $baruVideo !== null) {
                    $this->hapusBerkas($dirVideo, $baruVideo);
                }
            }

            if ($galat === null) {
                // Nilai kolom file_video yang baru: tautan (mode tautan) atau nama berkas unggahan; null = pertahankan
                $nilaiSumber = $nilai['sumber'] === 'tautan'
                    ? ($nilai['tautan'] !== '' ? $nilai['tautan'] : null)
                    : $baruVideo;

                try {
                    $idSimpan = $model->simpanVideo(
                        $video ? (int) $video['id_video'] : null, $idGuru,
                        [
                            'judul' => $nilai['judul'], 'deskripsi' => $nilai['deskripsi'], 'mapel' => $nilai['mapel'],
                            'kelas' => $nilai['kelas'], 'topik' => $nilai['topik'], 'id_latihan' => $nilai['id_latihan'],
                            'file_video' => $nilaiSumber,
                            'thumbnail'  => $baruThumb,
                            'durasi'     => $nilai['durasi'],
                        ],
                        in_array($aksi, ['ajukan', 'simpan'], true) ? 'MENUNGGU' : 'DRAF',
                        $aksi === 'simpan'
                    );

                    // Hapus berkas lama yang sudah digantikan (hanya berkas di server, bukan tautan)
                    if ($video !== null) {
                        if ($nilaiSumber !== null && $lamaBerkas) { $this->hapusBerkas($dirVideo, $video['file_video']); }
                        if ($baruThumb !== null && !empty($video['thumbnail_video'])) { $this->hapusBerkas($dirThumb, $video['thumbnail_video']); }
                    }

                    $this->setFlash('sukses', match (true) {
                        $aksi === 'ajukan' => 'Video diajukan ke admin untuk ditinjau.',
                        $aksi === 'simpan' => 'Perubahan tersimpan. Admin akan meninjau versi terbaru.',
                        $sedangDitinjau    => 'Video ditarik dari antrean tinjauan dan disimpan sebagai draf.',
                        default            => 'Draf video berhasil disimpan.',
                    });
                    $this->redirect('guru/video-belajar/' . $idSimpan);
                } catch (Throwable $err) {
                    // Simpan gagal: buang berkas yang baru terunggah agar tidak menjadi sampah
                    if ($baruVideo !== null) { $this->hapusBerkas($dirVideo, $baruVideo); }
                    if ($baruThumb !== null) { $this->hapusBerkas($dirThumb, $baruThumb); }
                    if (!($err instanceof RuntimeException)) {
                        throw $err;
                    }
                    $galat = $err->getMessage();
                }
            }
        }

        $q = mb_substr($this->ambil($_GET, 'q'), 0, 100);

        $this->view('guru/video_belajar', $this->dataHalaman(
            'video', 'Video belajar', 'Guru / Video belajar',
            [
                'video'          => $video,
                'nilai'          => $nilai,
                'galat'          => $galat,
                'sedangDitinjau' => $sedangDitinjau,
                'sumberLama'     => $video ? KontenModel::sumberVideo($video['file_video']) : null,
                'q'              => $q,
                'daftarVideo'    => $model->daftarVideoGuru($idGuru, $q),
                'daftarLatihan'  => $model->daftarLatihanPendamping($idGuru),
                'maksVideoMb'    => (int) (self::MAKS_VIDEO_BYTE / 1048576),
            ]
        ));
    }

    // ================= Pembantu: umum =================
    private function dataHalaman(string $menu, string $judul, string $breadcrumb, array $tambahan = []): array
    {
        return array_merge([
            'pengguna'     => $this->guru,
            'csrf'         => $this->csrfToken(),
            'menuAktif'    => $menu,
            'judulHalaman' => $judul,
            'breadcrumb'   => $breadcrumb,
            'flashSukses'  => $this->getFlash('sukses'),
            'flashError'   => $this->getFlash('error'),
        ], $tambahan);
    }

    private function ambil(array $sumber, string $kunci): string
    {
        $nilai = $sumber[$kunci] ?? '';
        return is_string($nilai) ? $nilai : '';
    }

    // ================= Pembantu: latihan soal =================
    private function soalKosong(): array
    {
        return ['pertanyaan' => '', 'opsi_a' => '', 'opsi_b' => '', 'opsi_c' => '', 'opsi_d' => '', 'kunci' => 'A', 'pembahasan' => ''];
    }

    private function bacaFormLatihan(): array
    {
        $durasi = $this->ambil($_POST, 'durasi');
        $soal   = [];
        $mentah = $_POST['soal'] ?? [];

        if (is_array($mentah)) {
            foreach (array_slice($mentah, 0, self::MAKS_SOAL) as $s) {
                if (!is_array($s)) {
                    continue;
                }
                $kunci = strtoupper($this->ambil($s, 'kunci'));
                $item = [
                    'pertanyaan' => mb_substr(trim($this->ambil($s, 'pertanyaan')), 0, 2000),
                    'opsi_a'     => mb_substr(trim($this->ambil($s, 'opsi_a')), 0, 255),
                    'opsi_b'     => mb_substr(trim($this->ambil($s, 'opsi_b')), 0, 255),
                    'opsi_c'     => mb_substr(trim($this->ambil($s, 'opsi_c')), 0, 255),
                    'opsi_d'     => mb_substr(trim($this->ambil($s, 'opsi_d')), 0, 255),
                    'kunci'      => in_array($kunci, ['A', 'B', 'C', 'D'], true) ? $kunci : 'A',
                    'pembahasan' => mb_substr(trim($this->ambil($s, 'pembahasan')), 0, 2000),
                ];
                // Soal yang seluruh isinya kosong diabaikan
                $kosong = true;
                foreach (['pertanyaan', 'opsi_a', 'opsi_b', 'opsi_c', 'opsi_d', 'pembahasan'] as $k) {
                    if ($item[$k] !== '') { $kosong = false; break; }
                }
                if (!$kosong) {
                    $soal[] = $item;
                }
            }
        }

        return [
            'judul'  => trim($this->ambil($_POST, 'judul')),
            'mapel'  => trim($this->ambil($_POST, 'mapel')),
            'kelas'  => trim($this->ambil($_POST, 'kelas')),
            'topik'  => trim($this->ambil($_POST, 'topik')),
            'durasi' => ctype_digit($durasi) ? (int) $durasi : 0,
            'soal'   => $soal,
        ];
    }

    private function validasiLatihan(array $n, string $aksi): ?string
    {
        if (!in_array($aksi, ['draf', 'ajukan', 'simpan'], true)) {
            return 'Aksi tidak dikenal.';
        }
        $batas = [
            'judul' => ['Judul latihan', 150], 'mapel' => ['Mata pelajaran', 60],
            'kelas' => ['Kelas', 20],          'topik' => ['Topik', 80],
        ];
        foreach ($batas as $kunci => [$label, $maks]) {
            if ($n[$kunci] === '') {
                return "{$label} wajib diisi.";
            }
            if (mb_strlen($n[$kunci]) > $maks) {
                return "{$label} maksimal {$maks} karakter.";
            }
        }
        if ($n['durasi'] < 1 || $n['durasi'] > 300) {
            return 'Durasi harus antara 1 sampai 300 menit.';
        }
        if ($aksi !== 'draf') { // ajukan / simpan (sedang ditinjau): isi harus lengkap
            if (!$n['soal']) {
                return 'Tambahkan minimal 1 soal sebelum diajukan ke admin.';
            }
            foreach ($n['soal'] as $i => $s) {
                foreach (['pertanyaan', 'opsi_a', 'opsi_b', 'opsi_c', 'opsi_d', 'pembahasan'] as $k) {
                    if ($s[$k] === '') {
                        return 'Soal ' . ($i + 1) . ' belum lengkap: isi pertanyaan, keempat pilihan, dan pembahasan.';
                    }
                }
            }
        }
        return null;
    }

    // ================= Pembantu: video belajar =================
    private function bacaFormVideo(): array
    {
        $lat    = $this->ambil($_POST, 'id_latihan_pendamping');
        $durasi = $this->ambil($_POST, 'durasi_menit');
        return [
            'judul'      => trim($this->ambil($_POST, 'judul')),
            'deskripsi'  => mb_substr(trim($this->ambil($_POST, 'deskripsi')), 0, 5000),
            'mapel'      => trim($this->ambil($_POST, 'mapel')),
            'kelas'      => trim($this->ambil($_POST, 'kelas')),
            'topik'      => trim($this->ambil($_POST, 'topik')),
            'id_latihan' => ctype_digit($lat) ? (int) $lat : null,
            'durasi'     => ctype_digit($durasi) && $durasi !== '' ? min(1000, (int) $durasi) : null,
            'sumber'     => $this->ambil($_POST, 'sumber_video') === 'tautan' ? 'tautan' : 'berkas',
            'tautan'     => mb_substr(trim($this->ambil($_POST, 'tautan_video')), 0, 600),
        ];
    }

    private function validasiVideo(array $n, string $aksi, bool $adaBerkas): ?string
    {
        if (!in_array($aksi, ['draf', 'ajukan', 'simpan'], true)) {
            return 'Aksi tidak dikenal.';
        }
        $batas = [
            'judul' => ['Judul video', 150], 'mapel' => ['Mata pelajaran', 60],
            'kelas' => ['Kelas', 20],        'topik' => ['Topik', 80],
        ];
        foreach ($batas as $kunci => [$label, $maks]) {
            if ($n[$kunci] === '') {
                return "{$label} wajib diisi.";
            }
            if (mb_strlen($n[$kunci]) > $maks) {
                return "{$label} maksimal {$maks} karakter.";
            }
        }

        $lengkap = $aksi !== 'draf'; // ajukan / simpan (sedang ditinjau): isi harus lengkap
        if ($n['sumber'] === 'tautan') {
            if ($n['tautan'] !== '' && KontenModel::kenaliTautanVideo($n['tautan']) === null) {
                return 'Tautan video tidak dikenali. Gunakan tautan https dari YouTube, Vimeo, Google Drive, atau berkas langsung .mp4 / .webm (maks. ' . KontenModel::MAKS_TAUTAN . ' karakter).';
            }
            if ($lengkap && $n['tautan'] === '') {
                return 'Tempel tautan video sebelum diajukan ke admin.';
            }
        } elseif ($lengkap && !$adaBerkas) {
            return 'Unggah berkas video (atau pilih sumber tautan) sebelum diajukan ke admin.';
        }
        if ($lengkap && $n['deskripsi'] === '') {
            return 'Deskripsi wajib diisi sebelum diajukan ke admin.';
        }
        return null;
    }

    /** @return array{0: ?string, 1: ?string} [nama berkas baru atau null, pesan galat atau null] */
    private function simpanUnggahan(string $field, array $ekstensi, array $mimeBoleh, int $maksByte, string $folder, string $label): array
    {
        $f = $_FILES[$field] ?? null;
        if (!is_array($f) || ($f['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return [null, null];
        }
        if (!is_int($f['error']) || !is_string($f['name'] ?? null) || !is_string($f['tmp_name'] ?? null)) {
            return [null, "{$label}: unggahan tidak valid."];
        }
        if ($f['error'] !== UPLOAD_ERR_OK) {
            $pesan = match ($f['error']) {
                UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'melebihi batas server (naikkan upload_max_filesize di php.ini)',
                UPLOAD_ERR_PARTIAL                         => 'terunggah sebagian, silakan coba lagi',
                default                                    => 'gagal diunggah',
            };
            return [null, "{$label} {$pesan}."];
        }
        if ($f['size'] > $maksByte) {
            return [null, "{$label} melebihi ukuran maksimum " . (int) ($maksByte / 1048576) . ' MB.'];
        }

        $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $ekstensi, true)) {
            return [null, "{$label}: ekstensi harus " . implode(', ', $ekstensi) . '.'];
        }
        // Periksa tipe isi sebenarnya, bukan hanya nama berkas
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
        if (!in_array($mime, $mimeBoleh, true)) {
            return [null, "{$label}: isi berkas tidak sesuai format yang diizinkan."];
        }
        if (!is_dir($folder) && !mkdir($folder, 0775, true) && !is_dir($folder)) {
            return [null, 'Folder penyimpanan tidak dapat dibuat.'];
        }

        $nama = bin2hex(random_bytes(16)) . '.' . ($ext === 'jpeg' ? 'jpg' : $ext);
        if (!move_uploaded_file($f['tmp_name'], $folder . '/' . $nama)) {
            return [null, "{$label} gagal disimpan di server."];
        }
        return [$nama, null];
    }

    private function hapusBerkas(string $folder, string $nama): void
    {
        $path = $folder . '/' . basename($nama);
        if (is_file($path)) {
            @unlink($path);
        }
    }
}