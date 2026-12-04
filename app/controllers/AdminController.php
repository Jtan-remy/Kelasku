<?php
class AdminController extends Controller
{
    private const PER_HALAMAN = 10;

    private array $admin;

    public function __construct()
    {
        $this->admin = $this->wajibPeran('admin');
    }

    public function index(): void
    {
        $this->redirect('admin/ringkasan');
    }

    // ================= 01 - RINGKASAN =================
    public function ringkasan(): void
    {
        $konten   = $this->model('KontenModel');
        $perPeran = $this->model('PenggunaModel')->hitungPerPeran();

        $this->view('admin/ringkasan', $this->dataHalaman(
            'ringkasan', 'Ringkasan platform', 'Administrasi / Ringkasan',
            [
                'ringkasan'     => $konten->ringkasan(),
                'perPeran'      => $perPeran,
                'totalPengguna' => array_sum($perPeran),
                'pendampingan'  => $this->model('PendampinganModel')->hitungPerStatus(),
                'antreanBaru'   => $konten->antreanTinjauan('semua', 3, true),
                'struktur'      => $konten->strukturPembelajaran(),
            ]
        ));
    }

    // ================= 02 - KELOLA PENGGUNA =================
    public function kelolaPengguna(): void
    {
        $model = $this->model('PenggunaModel');

        $peran  = $this->ambil($_GET, 'peran');
        $status = $this->ambil($_GET, 'status');
        $filter = [
            'q'      => mb_substr($this->ambil($_GET, 'q'), 0, 100),
            'peran'  => in_array($peran, PenggunaModel::PERAN_VALID, true) ? $peran : '',
            'status' => in_array($status, PenggunaModel::STATUS_VALID, true) ? $status : '',
        ];

        $total         = $model->hitungFilter($filter);
        $jumlahHalaman = max(1, (int) ceil($total / self::PER_HALAMAN));
        $halaman       = min($jumlahHalaman, max(1, (int) $this->ambil($_GET, 'halaman')));
        $daftar        = $model->daftarFilter($filter, self::PER_HALAMAN, ($halaman - 1) * self::PER_HALAMAN);

        $this->view('admin/kelola_pengguna', $this->dataHalaman(
            'pengguna', 'Kelola pengguna', 'Administrasi / Kelola pengguna',
            [
                'daftar'        => $daftar,
                'filter'        => $filter,
                'perPeran'      => $model->hitungPerPeran(),
                'total'         => $total,
                'halaman'       => $halaman,
                'jumlahHalaman' => $jumlahHalaman,
                'perHalaman'    => self::PER_HALAMAN,
            ]
        ));
    }

    public function tambahPengguna(): void
    {
        $this->wajibPostCsrf('admin/kelola-pengguna');

        $nama     = trim($this->ambil($_POST, 'nama'));
        $email    = strtolower(trim($this->ambil($_POST, 'email')));
        $password = $this->ambil($_POST, 'password');
        $peran    = $this->ambil($_POST, 'role');
        $status   = $this->ambil($_POST, 'status');

        $galat = null;
        if (mb_strlen($nama) < 2 || mb_strlen($nama) > 100) {
            $galat = 'Nama harus 2-100 karakter.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 120) {
            $galat = 'Format email tidak valid.';
        } elseif (strlen($password) < 8 || strlen($password) > 72) {
            $galat = 'Password harus 8-72 karakter.';
        } elseif (!in_array($peran, PenggunaModel::PERAN_VALID, true)) {
            $galat = 'Role tidak valid.';
        } elseif (!in_array($status, PenggunaModel::STATUS_VALID, true)) {
            $galat = 'Status tidak valid.';
        }

        $model = $this->model('PenggunaModel');
        if ($galat === null && $model->emailTerdaftar($email)) {
            $galat = 'Email sudah terdaftar.';
        }

        if ($galat === null) {
            try {
                $model->daftar($nama, $email, password_hash($password, PASSWORD_DEFAULT), $peran, $status);
            } catch (PDOException $err) {
                if (($err->errorInfo[1] ?? 0) !== 1062) { // 1062 = entri duplikat
                    throw $err;
                }
                $galat = 'Email sudah terdaftar.';
            }
        }

        $galat === null
            ? $this->setFlash('sukses', "Pengguna {$nama} berhasil ditambahkan.")
            : $this->setFlash('error', $galat);
        $this->redirect('admin/kelola-pengguna');
    }

    public function ubahStatusPengguna(): void
    {
        $this->wajibPostCsrf('admin/kelola-pengguna');

        $id     = filter_var($_POST['id_pengguna'] ?? null, FILTER_VALIDATE_INT);
        $status = $this->ambil($_POST, 'status');
        $model  = $this->model('PenggunaModel');

        if ($id === false || !in_array($status, PenggunaModel::STATUS_VALID, true)) {
            $this->setFlash('error', 'Data permintaan tidak valid.');
        } elseif ($id === (int) $this->admin['id']) {
            $this->setFlash('error', 'Anda tidak dapat mengubah status akun Anda sendiri.');
        } elseif (($target = $model->cariById($id)) === null) {
            $this->setFlash('error', 'Pengguna tidak ditemukan.');
        } else {
            $model->ubahStatus($id, $status);
            $this->setFlash('sukses', "Status {$target['nama_lengkap']} diubah menjadi {$status}.");
        }
        $this->redirect('admin/kelola-pengguna');
    }

    // ================= 03 - TINJAU KONTEN =================
    public function tinjauKonten(string $tipe = '', string $id = ''): void
    {
        $jenisFilter = $this->ambil($_GET, 'jenis');
        if (!in_array($jenisFilter, ['latihan', 'video'], true)) {
            $jenisFilter = 'semua';
        }

        $konten  = $this->model('KontenModel');
        $antrean = $konten->antreanTinjauan($jenisFilter);

        $terpilih = null;
        if (in_array($tipe, KontenModel::JENIS_VALID, true) && ctype_digit($id)) {
            $terpilih = $konten->detailMenunggu($tipe, (int) $id);
        }
        if ($terpilih === null && $antrean) {
            $terpilih = $konten->detailMenunggu($antrean[0]['jenis'], $antrean[0]['id']);
        }

        $butir = ($terpilih && $terpilih['jenis'] === 'latihan') ? $konten->butirSoal((int) $terpilih['id']) : [];

        $this->view('admin/tinjau_konten', $this->dataHalaman(
            'konten', 'Tinjau konten', 'Administrasi / Tinjau konten',
            [
                'antrean'      => $antrean,
                'jenisFilter'  => $jenisFilter,
                'terpilih'     => $terpilih,
                'butir'        => $butir,
                'pemeriksaan'  => $terpilih ? $this->susunPemeriksaan($terpilih, $butir) : [],
                'totalMenunggu' => $konten->ringkasan()['menunggu_total'],
            ]
        ));
    }

    public function putuskanKonten(string $tipe = '', string $id = ''): void
    {
        $kembali = 'admin/tinjau-konten';
        $this->wajibPostCsrf($kembali);

        if (!in_array($tipe, KontenModel::JENIS_VALID, true) || !ctype_digit($id)) {
            $this->setFlash('error', 'Konten tidak valid.');
            $this->redirect($kembali);
        }
        $detailUrl = "{$kembali}/{$tipe}/{$id}";

        $aksi    = $this->ambil($_POST, 'aksi');
        $catatan = mb_substr(trim($this->ambil($_POST, 'catatan')), 0, 2000);

        if ($aksi === 'revisi') {
            if ($catatan === '') {
                $this->setFlash('error', 'Tulis catatan untuk guru sebelum meminta revisi.');
                $this->redirect($detailUrl);
            }
            $status = 'REVISI';
        } elseif ($aksi === 'setujui') {
            $periksa = $_POST['periksa'] ?? [];
            if (!is_array($periksa) || count(array_unique($periksa)) < 4) {
                $this->setFlash('error', 'Semua poin pemeriksaan kelengkapan harus dicentang sebelum menerbitkan.');
                $this->redirect($detailUrl);
            }
            $status = 'TERBIT';
        } else {
            $this->setFlash('error', 'Aksi tidak dikenal.');
            $this->redirect($detailUrl);
        }

        // Sidik jari versi yang dilihat admin: bila guru mengubah isi sesudahnya, keputusan ditolak
        $versi = $this->ambil($_POST, 'versi');
        if ($versi === '') {
            $this->setFlash('error', 'Data tinjauan tidak lengkap. Muat ulang halaman lalu coba lagi.');
            $this->redirect($detailUrl);
        }

        $hasil = $this->model('KontenModel')->putuskan(
            $tipe, (int) $id, $status, $catatan !== '' ? $catatan : null, (int) $this->admin['id'], $versi
        );

        switch ($hasil) {
            case KontenModel::PUTUSAN_OK:
                $this->setFlash('sukses', $status === 'TERBIT' ? 'Konten disetujui dan diterbitkan.' : 'Permintaan revisi dikirim ke guru.');
                $this->redirect($kembali);
            case KontenModel::PUTUSAN_BERUBAH:
                $this->setFlash('error', 'Guru baru saja mengubah konten ini. Periksa kembali versi terbaru sebelum memutuskan.');
                $this->redirect($detailUrl);
            default:
                $this->setFlash('error', 'Konten sudah diputuskan sebelumnya, ditarik guru, atau tidak ditemukan.');
                $this->redirect($kembali);
        }
    }

    // ================= Pembantu =================
    private function dataHalaman(string $menu, string $judul, string $breadcrumb, array $tambahan = []): array
    {
        return array_merge([
            'pengguna'     => $this->admin,
            'csrf'         => $this->csrfToken(),
            'menuAktif'    => $menu,
            'judulHalaman' => $judul,
            'breadcrumb'   => $breadcrumb,
            'flashSukses'  => $this->getFlash('sukses'),
            'flashError'   => $this->getFlash('error'),
        ], $tambahan);
    }

    /** Mengambil nilai string dari $_GET/$_POST (array dari input nakal diabaikan). */
    private function ambil(array $sumber, string $kunci): string
    {
        $nilai = $sumber[$kunci] ?? '';
        return is_string($nilai) ? $nilai : '';
    }

    private function wajibPostCsrf(string $tujuan): void
    {
        if (!$this->isPost() || !$this->csrfValid()) {
            $this->setFlash('error', 'Permintaan tidak valid atau sesi formulir kedaluwarsa.');
            $this->redirect($tujuan);
        }
    }

    /** Hasil pemeriksaan otomatis untuk 4 poin kelengkapan (admin masih bisa mengubahnya). */
    private function susunPemeriksaan(array $konten, array $butir): array
    {
        $kelasTopik = trim((string) $konten['kelas']) !== '' && trim((string) $konten['topik']) !== '';

        if ($konten['jenis'] === 'latihan') {
            $ada = count($butir) > 0;
            $pembahasanLengkap = $ada;
            $terbaca = $ada;
            foreach ($butir as $b) {
                if (trim((string) $b['pembahasan']) === '') {
                    $pembahasanLengkap = false;
                }
                foreach (['pertanyaan', 'opsi_a', 'opsi_b', 'opsi_c', 'opsi_d'] as $kolom) {
                    if (trim((string) $b[$kolom]) === '') {
                        $terbaca = false;
                    }
                }
            }
            return [
                ['label' => 'Kunci jawaban tersedia', 'lulus' => $ada],
                ['label' => 'Pembahasan tersedia',    'lulus' => $pembahasanLengkap],
                ['label' => 'Kelas dan topik sesuai', 'lulus' => $kelasTopik],
                ['label' => 'Konten dapat dibaca',    'lulus' => $terbaca],
            ];
        }

        // Berkas unggahan harus ada di server; tautan harus dikenali (YouTube, Vimeo, Drive, .mp4/.webm)
        $sumber = KontenModel::sumberVideo((string) $konten['file_video']);
        $videoAda = match ($sumber['jenis']) {
            'berkas' => is_file(ROOT_PATH . '/public/uploads/videos/' . basename((string) $konten['file_video'])),
            'kosong' => false,
            default  => true,
        };
        return [
            ['label' => $sumber['jenis'] === 'berkas' || $sumber['jenis'] === 'kosong' ? 'Berkas video tersedia' : 'Tautan video valid', 'lulus' => $videoAda],
            ['label' => 'Deskripsi tersedia',          'lulus' => trim((string) $konten['deskripsi']) !== ''],
            ['label' => 'Kelas dan topik sesuai',      'lulus' => $kelasTopik],
            ['label' => 'Judul dan mapel terisi',      'lulus' => trim((string) $konten['judul']) !== '' && trim((string) $konten['mata_pelajaran']) !== ''],
        ];
    }
}