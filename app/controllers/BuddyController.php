<?php
class BuddyController extends Controller
{
    private const PER_HALAMAN  = 10;
    private const MAKS_JADWAL  = 21;
    private const HARI         = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
    private const STATUS_FILTER = ['MENUNGGU', 'DITERIMA', 'SELESAI', 'DITOLAK', 'SEMUA'];

    /** Kunci = nilai topik pada permintaan murid; nilai = label di profil Study Buddy. */
    private const TOPIK = [
        'Kesulitan materi' => 'Kesulitan memahami materi',
        'Jadwal belajar'   => 'Menyusun jadwal belajar',
        'Motivasi'         => 'Motivasi dan konsistensi',
        'Persiapan ujian'  => 'Persiapan ujian',
        'Diskusi tugas'    => 'Diskusi tugas',
    ];

    private array $buddy;

    public function __construct()
    {
        $this->buddy = $this->wajibPeran('study_buddy');
    }

    public function index(): void
    {
        $this->redirect('buddy/permintaan');
    }

    // ================= 07 - DAFTAR PERMINTAAN =================
    public function permintaan(): void
    {
        $idBuddy = (int) $this->buddy['id'];
        $model   = $this->model('PendampinganModel');

        $status = $this->ambil($_GET, 'status');
        $topik  = $this->ambil($_GET, 'topik');
        $filter = [
            'q'      => mb_substr($this->ambil($_GET, 'q'), 0, 100),
            'status' => in_array($status, self::STATUS_FILTER, true) ? $status : '',
            'topik'  => array_key_exists($topik, self::TOPIK) ? $topik : '',
        ];
        $urut = $this->ambil($_GET, 'urut') === 'terbaru' ? 'terbaru' : 'terdekat';

        $total         = $model->hitungDaftarBuddy($idBuddy, $filter);
        $jumlahHalaman = max(1, (int) ceil($total / self::PER_HALAMAN));
        $halaman       = min($jumlahHalaman, max(1, (int) $this->ambil($_GET, 'halaman')));

        $profil   = $model->profilBuddy($idBuddy);
        $perTopik = $model->hitungPerTopik($idBuddy, $filter);
        $ditawarkan = $this->normalisasiTopik($profil['topik_pendampingan'] ?? '');

        // Tab topik: yang ditawarkan, yang punya permintaan, dan yang sedang dipilih
        $tabTopik = array_values(array_filter(
            array_keys(self::TOPIK),
            fn(string $k): bool => in_array($k, $ditawarkan, true) || ($perTopik[$k] ?? 0) > 0 || $filter['topik'] === $k
        ));

        $this->view('buddy/permintaan', $this->dataHalaman(
            'permintaan', 'Permintaan pendampingan', 'Study Buddy / Permintaan',
            [
                'tersedia'      => ($profil['status_layanan'] ?? 'TERSEDIA') === 'TERSEDIA',
                'statistik'     => $model->hitungPerStatusBuddy($idBuddy),
                'daftar'        => $model->daftarBuddy($idBuddy, $filter, $urut, self::PER_HALAMAN, ($halaman - 1) * self::PER_HALAMAN),
                'filter'        => $filter,
                'urut'          => $urut,
                'perTopik'      => $perTopik,
                'tabTopik'      => $tabTopik,
                'totalSemuaTopik' => array_sum($perTopik),
                'total'         => $total,
                'halaman'       => $halaman,
                'jumlahHalaman' => $jumlahHalaman,
            ]
        ));
    }

    // ================= 08 - DETAIL PENDAMPINGAN =================
    public function detailPendampingan(string $id = ''): void
    {
        $idBuddy = (int) $this->buddy['id'];
        $model   = $this->model('PendampinganModel');

        $detail = ctype_digit($id) ? $model->detailBuddy((int) $id, $idBuddy) : null;
        if ($detail === null) {
            tampilkan404();
        }

        $profil = $model->profilBuddy($idBuddy) ?? [];

        $this->view('buddy/detail_pendampingan', $this->dataHalaman(
            'permintaan', 'Detail pendampingan', 'Study Buddy / Permintaan / Detail',
            [
                'detail'    => $detail,
                'kode'      => 'SB ' . str_pad((string) $detail['id_permintaan'], 3, '0', STR_PAD_LEFT),
                'durasi'    => $this->hitungDurasi((string) $detail['slot_waktu']),
                'linkWa'    => $this->urlAman($profil['link_whatsapp'] ?? null, ['wa.me', 'api.whatsapp.com']),
                'linkMeet'  => $this->urlAman($profil['link_google_meet'] ?? null, ['meet.google.com']),
            ]
        ));
    }

    /** POST: aksi = terima | tolak | batalkan | selesai. */
    public function ubahStatus(string $id = ''): void
    {
        if (!ctype_digit($id)) {
            tampilkan404();
        }
        $tujuanDetail = 'buddy/detail-pendampingan/' . $id;
        $tujuanDaftar = 'buddy/permintaan';

        if (!$this->isPost() || !$this->csrfValid()) {
            $this->setFlash('error', 'Permintaan tidak valid atau sesi formulir kedaluwarsa.');
            $this->redirect($tujuanDetail);
        }

        $alur = [
            'terima'   => ['dari' => ['MENUNGGU'], 'ke' => 'DITERIMA', 'kembali' => $tujuanDetail,
                           'pesan' => 'Permintaan diterima. Hubungi pengguna untuk mengonfirmasi sesi di layanan eksternal.'],
            'tolak'    => ['dari' => ['MENUNGGU'], 'ke' => 'DITOLAK', 'kembali' => $tujuanDaftar,
                           'pesan' => 'Permintaan ditolak.'],
            'batalkan' => ['dari' => ['DITERIMA'], 'ke' => 'DITOLAK', 'kembali' => $tujuanDaftar,
                           'pesan' => 'Pendampingan dibatalkan.'],
            'selesai'  => ['dari' => ['DITERIMA'], 'ke' => 'SELESAI', 'kembali' => $tujuanDetail,
                           'pesan' => 'Pendampingan ditandai selesai.'],
        ];
        $aksi = $this->ambil($_POST, 'aksi');
        if (!isset($alur[$aksi])) {
            $this->setFlash('error', 'Aksi tidak dikenal.');
            $this->redirect($tujuanDetail);
        }
        $a = $alur[$aksi];

        $catatan = mb_substr(trim($this->ambil($_POST, 'catatan')), 0, 2000);
        $pakaiCatatan = in_array($aksi, ['selesai', 'batalkan'], true) && $catatan !== '';

        $berhasil = $this->model('PendampinganModel')->ubahStatusBuddy(
            (int) $id, (int) $this->buddy['id'], $a['dari'], $a['ke'], $pakaiCatatan ? $catatan : null
        );

        $berhasil
            ? $this->setFlash('sukses', $a['pesan'])
            : $this->setFlash('error', 'Status permintaan sudah berubah atau permintaan tidak ditemukan.');
        $this->redirect($a['kembali']);
    }

    // ================= 09 - PROFIL & LAYANAN =================
    public function profilLayanan(): void
    {
        $idBuddy = (int) $this->buddy['id'];
        $model   = $this->model('PendampinganModel');
        $tujuan  = 'buddy/profil-layanan';

        $db = $model->profilBuddy($idBuddy) ?? [
            'nama_tampilan' => $this->buddy['nama'], 'perkenalan_singkat' => '', 'status_layanan' => 'TERSEDIA',
            'topik_pendampingan' => '', 'link_whatsapp' => '', 'link_google_meet' => '',
        ];

        $nilai = [
            'nama'       => (string) $db['nama_tampilan'],
            'perkenalan' => (string) $db['perkenalan_singkat'],
            'tersedia'   => $db['status_layanan'] === 'TERSEDIA',
            'topik'      => $this->normalisasiTopik($db['topik_pendampingan'] ?? ''),
            'wa'         => (string) $db['link_whatsapp'],
            'meet'       => (string) $db['link_google_meet'],
            'jadwal'     => array_map(fn(array $j): array => [
                'hari' => $j['hari'], 'mulai' => substr($j['jam_mulai'], 0, 5),
                'selesai' => substr($j['jam_selesai'], 0, 5), 'aktif' => $j['status_slot'] === 'AKTIF',
            ], $model->jadwalBuddy($idBuddy)),
        ];
        $galat = null;

        if ($this->isPost()) {
            if (!$this->csrfValid()) {
                $this->setFlash('error', 'Sesi formulir kedaluwarsa. Silakan coba lagi.');
                $this->redirect($tujuan);
            }
            $nilai = $this->bacaFormProfil();
            $galat = $this->validasiProfil($nilai);

            if ($galat === null) {
                $model->simpanProfilBuddy($idBuddy, [
                    'nama'       => $nilai['nama'],
                    'perkenalan' => $nilai['perkenalan'],
                    'status'     => $nilai['tersedia'] ? 'TERSEDIA' : 'TIDAK_TERSEDIA',
                    'topik'      => $nilai['topik'] ? implode(',', $nilai['topik']) : null,
                    'wa'         => $nilai['wa'] !== '' ? $nilai['wa'] : null,
                    'meet'       => $nilai['meet'] !== '' ? $nilai['meet'] : null,
                ], $nilai['jadwal']);
                $this->setFlash('sukses', 'Profil dan layanan berhasil disimpan.');
                $this->redirect($tujuan);
            }
        }

        $this->view('buddy/profil_layanan', $this->dataHalaman(
            'profil', 'Profil & layanan', 'Study Buddy / Profil & layanan',
            [
                'nilai'      => $nilai,
                'galat'      => $galat,
                'daftarTopik' => self::TOPIK,
                'daftarHari' => self::HARI,
                'maksJadwal' => self::MAKS_JADWAL,
            ]
        ));
    }

    // ================= Pembantu =================
    private function dataHalaman(string $menu, string $judul, string $breadcrumb, array $tambahan = []): array
    {
        return array_merge([
            'pengguna'     => $this->buddy,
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

    /** Menerima topik versi pendek maupun label panjang, mengembalikan kunci pendek. */
    private function normalisasiTopik(?string $csv): array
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

    /** Hanya tautan https dari host yang diizinkan; mencegah skema berbahaya seperti javascript:. */
    private function urlAman(?string $url, array $hostBoleh): ?string
    {
        $url = trim((string) $url);
        if ($url === '' || mb_strlen($url) > 255 || !filter_var($url, FILTER_VALIDATE_URL)) {
            return null;
        }
        $bagian = parse_url($url);
        if (!$bagian || ($bagian['scheme'] ?? '') !== 'https' || isset($bagian['user']) || isset($bagian['pass'])) {
            return null;
        }
        return in_array(strtolower($bagian['host'] ?? ''), $hostBoleh, true) ? $url : null;
    }

    /** Menghitung durasi (menit) dari teks seperti "16.00 - 16.30 WIB". */
    private function hitungDurasi(string $slot): ?int
    {
        if (preg_match('/(\d{1,2})[.:](\d{2})\s*[-–—]\s*(\d{1,2})[.:](\d{2})/u', $slot, $m)) {
            $selisih = ((int) $m[3] * 60 + (int) $m[4]) - ((int) $m[1] * 60 + (int) $m[2]);
            return $selisih > 0 ? $selisih : null;
        }
        return null;
    }

    private function bacaFormProfil(): array
    {
        $topikMentah = $_POST['topik'] ?? [];
        $dipilih = [];
        if (is_array($topikMentah)) {
            foreach ($topikMentah as $t) {
                if (is_string($t) && array_key_exists($t, self::TOPIK)) {
                    $dipilih[] = $t;
                }
            }
        }
        // Urutan mengikuti daftar baku, tanpa duplikat
        $topik = array_values(array_filter(array_keys(self::TOPIK), fn(string $k): bool => in_array($k, $dipilih, true)));

        $jadwal = [];
        $mentah = $_POST['jadwal'] ?? [];
        if (is_array($mentah)) {
            foreach (array_slice($mentah, 0, self::MAKS_JADWAL) as $j) {
                if (!is_array($j)) {
                    continue;
                }
                $jadwal[] = [
                    'hari'    => $this->ambil($j, 'hari'),
                    'mulai'   => $this->ambil($j, 'mulai'),
                    'selesai' => $this->ambil($j, 'selesai'),
                    'aktif'   => ($j['aktif'] ?? '') === '1',
                ];
            }
        }

        return [
            'nama'       => trim($this->ambil($_POST, 'nama_tampilan')),
            'perkenalan' => mb_substr(trim($this->ambil($_POST, 'perkenalan')), 0, 1000),
            'tersedia'   => $this->ambil($_POST, 'tersedia') === '1',
            'topik'      => $topik,
            'wa'         => trim($this->ambil($_POST, 'link_whatsapp')),
            'meet'       => trim($this->ambil($_POST, 'link_google_meet')),
            'jadwal'     => $jadwal,
        ];
    }

    private function validasiProfil(array $n): ?string
    {
        if (mb_strlen($n['nama']) < 2 || mb_strlen($n['nama']) > 100) {
            return 'Nama tampilan harus 2-100 karakter.';
        }
        if ($n['wa'] !== '' && $this->urlAman($n['wa'], ['wa.me', 'api.whatsapp.com']) === null) {
            return 'Tautan WhatsApp harus berupa tautan https dari wa.me atau api.whatsapp.com.';
        }
        if ($n['meet'] !== '' && $this->urlAman($n['meet'], ['meet.google.com']) === null) {
            return 'Tautan Google Meet harus berupa tautan https dari meet.google.com.';
        }

        foreach ($n['jadwal'] as $i => $j) {
            $no = $i + 1;
            if (!in_array($j['hari'], self::HARI, true)) {
                return "Waktu tersedia #{$no}: hari tidak valid.";
            }
            foreach (['mulai', 'selesai'] as $k) {
                if (!preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $j[$k])) {
                    return "Waktu tersedia #{$no}: jam {$k} tidak valid.";
                }
            }
            if ($j['mulai'] >= $j['selesai']) {
                return "Waktu tersedia #{$no}: jam mulai harus lebih awal dari jam selesai.";
            }
        }
        // Slot aktif pada hari yang sama tidak boleh saling bertumpuk
        $aktif = array_values(array_filter($n['jadwal'], fn(array $j): bool => $j['aktif']));
        foreach ($aktif as $a => $x) {
            foreach (array_slice($aktif, $a + 1) as $y) {
                if ($x['hari'] === $y['hari'] && $x['mulai'] < $y['selesai'] && $y['mulai'] < $x['selesai']) {
                    return "Waktu tersedia pada hari {$x['hari']} saling bertumpuk.";
                }
            }
        }

        if ($n['tersedia'] && !$n['topik']) {
            return 'Pilih minimal satu topik pendampingan agar layanan dapat ditandai Tersedia.';
        }
        return null;
    }
}