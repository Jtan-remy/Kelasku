<?php
class MuridController extends Controller
{
    private const HARI_ID            = [1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu', 7 => 'Minggu'];
    private const DURASI_SESI_MENIT  = 30;
    private const MAKS_HARI_KE_DEPAN = 30;

    private array $murid;

    public function __construct()
    {
        $this->murid = $this->wajibPeran('murid');
    }

    public function index(): void
    {
        $this->redirect('murid/beranda');
    }

    // ================= BERANDA =================
    public function beranda(): void
    {
        $id     = (int) $this->murid['id'];
        $konten = $this->model('KontenModel');
        $kosong = ['q' => '', 'mapel' => '', 'kelas' => ''];

        $profil = $this->model('PenggunaModel')->profilMurid($id) ?? [
            'nama_lengkap' => $this->murid['nama'], 'jenjang_kelas' => '', 'universitas_tujuan' => null,
        ];

        // Pendampingan aktif terdekat (menunggu / diterima, belum lewat)
        $berikutnya = null;
        $hariIni = date('Y-m-d');
        foreach ($this->model('PendampinganModel')->daftarPermintaanMurid($id, 20) as $p) {
            if (in_array($p['status'], ['MENUNGGU', 'DITERIMA'], true) && $p['tanggal_pendampingan'] >= $hariIni
                && ($berikutnya === null || $p['tanggal_pendampingan'] < $berikutnya['tanggal_pendampingan'])) {
                $berikutnya = $p;
            }
        }

        $this->view('murid/beranda', $this->dataHalaman('beranda', 'Beranda', [
            'profil'       => $profil,
            'streak'       => $this->hitungStreak($konten->tanggalAktivitas($id)),
            'ringkasan'    => $konten->ringkasanMurid($id),
            'mapel'        => $konten->opsiFilterTerbit()['mapel'],
            'latihanBaru'  => $konten->daftarLatihanTerbit($id, $kosong, 3),
            'videoBaru'    => $konten->daftarVideoTerbit($kosong, 3),
            'berikutnya'   => $berikutnya,
            'paketAktif'   => $this->model('LanggananModel')->paketAktifMurid($id),
        ]));
    }

    // ================= BELAJAR (latihan & video) =================
    public function belajar(): void
    {
        $id     = (int) $this->murid['id'];
        $konten = $this->model('KontenModel');

        $tab    = $this->ambil($_GET, 'tab') === 'video' ? 'video' : 'latihan';
        $filter = [
            'q'     => mb_substr($this->ambil($_GET, 'q'), 0, 100),
            'mapel' => mb_substr($this->ambil($_GET, 'mapel'), 0, 60),
            'kelas' => mb_substr($this->ambil($_GET, 'kelas'), 0, 20),
        ];

        $data = [
            'tab'           => $tab,
            'filter'        => $filter,
            'opsi'          => $konten->opsiFilterTerbit(),
            'daftarLatihan' => $tab === 'latihan' ? $konten->daftarLatihanTerbit($id, $filter) : [],
            'daftarVideo'   => $tab === 'video' ? $konten->daftarVideoTerbit($filter) : [],
        ];

        // Pencarian realtime: kirim hanya potongan daftar (tanpa layout dan tanpa mengambil flash)
        if ($this->permintaanAjax()) {
            $this->kirimPotongan();
            $this->view('murid/partials/daftar_belajar', $data);
            return;
        }

        $this->view('murid/belajar', $this->dataHalaman('belajar', 'Belajar', $data));
    }

    /** Hasil pencarian ringkas (dropdown realtime di Beranda): maks. 5 latihan dan 5 video. */
    public function cari(): void
    {
        $id = (int) $this->murid['id'];
        $q  = mb_substr(trim($this->ambil($_GET, 'q')), 0, 100);

        $latihan = $video = [];
        if ($q !== '') {
            $konten  = $this->model('KontenModel');
            $filter  = ['q' => $q, 'mapel' => '', 'kelas' => ''];
            $latihan = $konten->daftarLatihanTerbit($id, $filter, 5);
            $video   = $konten->daftarVideoTerbit($filter, 5);
        }
        $this->kirimPotongan();
        $this->view('murid/partials/hasil_cari', ['q' => $q, 'latihan' => $latihan, 'video' => $video]);
    }

    public function video(string $id = ''): void
    {
        $video = ctype_digit($id) ? $this->model('KontenModel')->videoTerbit((int) $id) : null;
        if ($video === null) {
            tampilkan404();
        }
        $this->view('murid/video', $this->dataHalaman('belajar', $video['judul_video'], [
            'video'  => $video,
            'sumber' => KontenModel::sumberVideo($video['file_video']),
            'poster' => KontenModel::posterVideo($video),
        ]));
    }

    // ================= KERJAKAN LATIHAN =================
    public function kerjakanLatihan(string $id = ''): void
    {
        $konten  = $this->model('KontenModel');
        $latihan = ctype_digit($id) ? $konten->latihanTerbit((int) $id) : null;
        if ($latihan === null) {
            tampilkan404();
        }

        if ($this->isPost()) {
            $this->nilaiLatihan($latihan);
            return;
        }

        $soal = $konten->butirSoalTanpaKunci((int) $latihan['id_latihan']);
        if (!$soal) {
            $this->setFlash('error', 'Latihan ini belum memiliki soal.');
            $this->redirect('murid/belajar');
        }

        $this->view('murid/kerjakan_latihan', $this->dataHalaman('belajar', $latihan['judul_latihan'], [
            'latihan' => $latihan,
            'soal'    => $soal,
            'tanpaNav' => true,
        ]));
    }

    private function nilaiLatihan(array $latihan): void
    {
        $idLatihan = (int) $latihan['id_latihan'];
        $tujuan    = 'murid/kerjakan-latihan/' . $idLatihan;

        if (!$this->csrfValid()) {
            $this->setFlash('error', 'Sesi formulir kedaluwarsa. Silakan coba lagi.');
            $this->redirect($tujuan);
        }

        $idMurid = (int) $this->murid['id'];
        $konten  = $this->model('KontenModel');
        $butir   = $konten->butirSoal($idLatihan); // dengan kunci: hanya dipakai di server
        $total   = count($butir);
        if ($total === 0) {
            $this->setFlash('error', 'Latihan ini belum memiliki soal.');
            $this->redirect('murid/belajar');
        }

        $mentah  = $_POST['jawaban'] ?? [];
        $jawaban = [];
        $benar   = 0;
        foreach ($butir as $b) {
            $j = '';
            if (is_array($mentah) && isset($mentah[$b['id_soal']]) && is_string($mentah[$b['id_soal']])) {
                $j = strtoupper($mentah[$b['id_soal']]);
            }
            $j = in_array($j, ['A', 'B', 'C', 'D'], true) ? $j : '';
            $jawaban[$b['id_soal']] = $j;
            if ($j === $b['kunci_jawaban']) {
                $benar++;
            }
        }

        $skor      = round($benar / $total * 100, 2);
        $idRiwayat = $konten->simpanRiwayat($idMurid, $idLatihan, $skor, $benar, $total);

        // Sinkronkan kolom streak_belajar dengan hitungan terbaru
        $this->model('PenggunaModel')->setStreakMurid($idMurid, $this->hitungStreak($konten->tanggalAktivitas($idMurid)));

        // Jawaban disimpan sementara di sesi agar halaman hasil dapat menampilkan pembahasan
        $_SESSION['_hasil_latihan'] = ['id' => $idRiwayat, 'jawaban' => $jawaban];
        $this->redirect('murid/hasil-latihan/' . $idRiwayat);
    }

    public function hasilLatihan(string $id = ''): void
    {
        $idMurid = (int) $this->murid['id'];
        $konten  = $this->model('KontenModel');

        $riwayat = ctype_digit($id) ? $konten->riwayatById((int) $id, $idMurid) : null;
        if ($riwayat === null) {
            tampilkan404();
        }

        $tinjauan  = null;
        $tersimpan = $_SESSION['_hasil_latihan'] ?? null;
        if (is_array($tersimpan) && (int) ($tersimpan['id'] ?? 0) === (int) $id) {
            $tinjauan = [];
            foreach ($konten->butirSoal((int) $riwayat['id_latihan']) as $b) {
                $tinjauan[] = [
                    'pertanyaan' => $b['pertanyaan'],
                    'opsi'       => ['A' => $b['opsi_a'], 'B' => $b['opsi_b'], 'C' => $b['opsi_c'], 'D' => $b['opsi_d']],
                    'kunci'      => $b['kunci_jawaban'],
                    'jawaban'    => $tersimpan['jawaban'][$b['id_soal']] ?? '',
                    'pembahasan' => (string) $b['pembahasan'],
                ];
            }
        }

        $this->view('murid/hasil_latihan', $this->dataHalaman('belajar', 'Hasil latihan', [
            'riwayat'  => $riwayat,
            'tinjauan' => $tinjauan,
        ]));
    }

    // ================= STUDY BUDDY =================
    public function studyBuddy(): void
    {
        $id   = (int) $this->murid['id'];
        $pend = $this->model('PendampinganModel');

        $semuaBuddy = $pend->daftarBuddyTersedia();
        $ids        = array_map(fn(array $b): int => (int) $b['id_pengguna'], $semuaBuddy);
        $jadwal     = $pend->jadwalAktifBuddy($ids);
        $besok      = new DateTimeImmutable('tomorrow');
        $terpakai   = $pend->slotTerpakai($ids, $besok->format('Y-m-d'));

        // Hanya Study Buddy yang punya topik dan slot yang dapat dipilih
        $dataJs = [];
        foreach ($semuaBuddy as $b) {
            $idb   = (int) $b['id_pengguna'];
            $topik = PendampinganModel::normalisasiTopik($b['topik_pendampingan']);
            $slot  = [];
            foreach (self::HARI_ID as $hari) {
                $s = $this->buatSlot($jadwal[$idb][$hari] ?? []);
                if ($s) {
                    $slot[$hari] = $s;
                }
            }
            if ($topik && $slot) {
                $dataJs[$idb] = [
                    'nama' => $b['nama_tampilan'], 'perkenalan' => (string) $b['perkenalan_singkat'],
                    'topik' => $topik, 'slot' => $slot, 'terpakai' => (object) ($terpakai[$idb] ?? []),
                ];
            }
        }

        $old = $this->getFlash('old_buddy', []);
        $paket = $this->model('LanggananModel')->paketAktifMurid($id);
        [$awal, $akhir] = $this->rentangMinggu(new DateTimeImmutable('today'));

        $permintaan = $pend->daftarPermintaanMurid($id);
        foreach ($permintaan as &$p) {
            $diterima = $p['status'] === 'DITERIMA';
            $p['wa']   = $diterima ? $this->urlAman($p['link_whatsapp'], ['wa.me', 'api.whatsapp.com']) : null;
            $p['meet'] = $diterima ? $this->urlAman($p['link_google_meet'], ['meet.google.com']) : null;
            unset($p['link_whatsapp'], $p['link_google_meet']);
        }
        unset($p);

        $this->view('murid/study_buddy', $this->dataHalaman('buddy', 'Study Buddy', [
            'daftarBuddy' => $dataJs,
            'jsonData'    => json_encode(
                ['buddy' => (object) $dataJs, 'old' => (object) $old],
                JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
            ),
            'paket'       => $paket,
            'kuotaDipakai' => $pend->hitungPermintaanRentang($id, $awal, $akhir),
            'kuotaBatas'  => (int) $paket['paket']['batas_pendampingan_mingguan'],
            'permintaan'  => $permintaan,
            'tglMin'      => $besok->format('Y-m-d'),
            'tglMaks'     => $besok->modify('+' . (self::MAKS_HARI_KE_DEPAN - 1) . ' days')->format('Y-m-d'),
        ]));
    }

    public function ajukanPendampingan(): void
    {
        $tujuan = 'murid/study-buddy';
        if (!$this->isPost() || !$this->csrfValid()) {
            $this->setFlash('error', 'Permintaan tidak valid atau sesi formulir kedaluwarsa.');
            $this->redirect($tujuan);
        }

        $idMurid = (int) $this->murid['id'];
        $pend    = $this->model('PendampinganModel');

        $old = [
            'buddy'   => $this->ambil($_POST, 'buddy'),
            'topik'   => $this->ambil($_POST, 'topik'),
            'tanggal' => $this->ambil($_POST, 'tanggal'),
            'slot'    => $this->ambil($_POST, 'slot'),
            'pesan'   => mb_substr(trim($this->ambil($_POST, 'pesan')), 0, 1000),
        ];
        $idBuddy = ctype_digit($old['buddy']) ? (int) $old['buddy'] : 0;

        $buddy = null;
        foreach ($pend->daftarBuddyTersedia() as $b) {
            if ((int) $b['id_pengguna'] === $idBuddy) {
                $buddy = $b;
            }
        }

        $galat = null;
        $tgl   = DateTimeImmutable::createFromFormat('!Y-m-d', $old['tanggal']);
        $besok = new DateTimeImmutable('tomorrow');
        $maks  = $besok->modify('+' . (self::MAKS_HARI_KE_DEPAN - 1) . ' days');

        if ($buddy === null) {
            $galat = 'Study Buddy tidak tersedia.';
        } elseif (!in_array($old['topik'], PendampinganModel::normalisasiTopik($buddy['topik_pendampingan']), true)) {
            $galat = 'Topik tersebut tidak ditawarkan oleh Study Buddy ini.';
        } elseif (!$tgl || $tgl->format('Y-m-d') !== $old['tanggal'] || $tgl < $besok || $tgl > $maks) {
            $galat = 'Pilih tanggal mulai besok sampai ' . self::MAKS_HARI_KE_DEPAN . ' hari ke depan.';
        } else {
            $hari    = self::HARI_ID[(int) $tgl->format('N')];
            $jadwal  = $pend->jadwalAktifBuddy([$idBuddy]);
            $slotAda = $this->buatSlot($jadwal[$idBuddy][$hari] ?? []);

            if (!in_array($old['slot'], $slotAda, true)) {
                $galat = "Waktu yang dipilih tidak tersedia pada hari {$hari}.";
            } elseif (mb_strlen($old['pesan']) < 10) {
                $galat = 'Ceritakan kebutuhanmu dengan minimal 10 karakter.';
            } else {
                $paket = $this->model('LanggananModel')->paketAktifMurid($idMurid);
                [$awal, $akhir] = $this->rentangMinggu($tgl);
                $batas = (int) $paket['paket']['batas_pendampingan_mingguan'];
                if ($pend->hitungPermintaanRentang($idMurid, $awal, $akhir) >= $batas) {
                    $galat = "Kuota pendampingan pada minggu tersebut sudah habis (maksimal {$batas} per minggu untuk {$paket['paket']['nama_paket']}).";
                }
            }
        }

        if ($galat === null) {
            try {
                $pend->buatPermintaan($idMurid, $idBuddy, $old['topik'], $old['tanggal'], $old['slot'], $old['pesan']);
            } catch (RuntimeException $err) {
                $galat = $err->getMessage();
            }
        }

        if ($galat !== null) {
            $this->setFlash('error', $galat);
            $this->setFlash('old_buddy', $old);
            $this->redirect($tujuan);
        }
        $this->setFlash('sukses', 'Permintaan terkirim. Tunggu konfirmasi dari Study Buddy.');
        $this->redirect($tujuan);
    }

    // ================= PROFIL & LANGGANAN =================
    public function profil(): void
    {
        $id     = (int) $this->murid['id'];
        $konten = $this->model('KontenModel');
        $lang   = $this->model('LanggananModel');

        $profil = $this->model('PenggunaModel')->profilMurid($id) ?? [
            'nama_lengkap' => $this->murid['nama'], 'email' => $this->murid['email'],
            'jenjang_kelas' => '', 'universitas_tujuan' => null,
        ];

        $this->view('murid/profil', $this->dataHalaman('profil', 'Profil', [
            'profil'      => $profil,
            'streak'      => $this->hitungStreak($konten->tanggalAktivitas($id)),
            'ringkasan'   => $konten->ringkasanMurid($id),
            'paketAktif'  => $lang->paketAktifMurid($id),
            'riwayat'     => $konten->riwayatMurid($id, 5),
        ]));
    }

    public function ubahProfil(): void
    {
        if (!$this->isPost() || !$this->csrfValid()) {
            $this->setFlash('error', 'Permintaan tidak valid atau sesi formulir kedaluwarsa.');
            $this->redirect('murid/profil');
        }
        $jenjang = trim($this->ambil($_POST, 'jenjang_kelas'));
        $univ    = trim($this->ambil($_POST, 'universitas_tujuan'));

        if ($jenjang === '' || mb_strlen($jenjang) > 30) {
            $this->setFlash('error', 'Jenjang kelas wajib diisi (maksimal 30 karakter).');
        } elseif (mb_strlen($univ) > 100) {
            $this->setFlash('error', 'Universitas tujuan maksimal 100 karakter.');
        } else {
            $this->model('PenggunaModel')->ubahProfilMurid((int) $this->murid['id'], $jenjang, $univ !== '' ? $univ : null);
            $this->setFlash('sukses', 'Profil berhasil diperbarui.');
        }
        $this->redirect('murid/profil');
    }

    // ================= LANGGANAN =================
    /**
     * Pembayaran masih SIMULASI (tanpa payment gateway): murid memilih metode, lalu menekan tombol
     * "Simulasikan pembayaran berhasil". Untuk produksi, ganti konfirmasiPembayaran() dengan
     * callback/webhook dari gateway (mis. Midtrans atau Xendit) dan matikan konstanta ini.
     */
    private const PEMBAYARAN_SIMULASI = true;

    public function langganan(): void
    {
        $id   = (int) $this->murid['id'];
        $lang = $this->model('LanggananModel');
        $pend = $this->model('PendampinganModel');

        $paketAktif = $lang->paketAktifMurid($id);
        [$awal, $akhir] = $this->rentangMinggu(new DateTimeImmutable('today'));

        $menunggu = [];
        foreach ($lang->daftarPaket() as $p) {
            if ((float) $p['harga'] > 0 && ($t = $lang->transaksiMenungguPaket($id, (int) $p['id_paket'])) !== null) {
                $menunggu[(int) $p['id_paket']] = (int) $t['id_transaksi'];
            }
        }

        $this->view('murid/langganan', $this->dataHalaman('langganan', 'Langganan', [
            'paketAktif'   => $paketAktif,
            'daftarPaket'  => $lang->daftarPaket(),
            'menunggu'     => $menunggu,
            'transaksi'    => $lang->riwayatTransaksi($id, 10),
            'kuotaDipakai' => $pend->hitungPermintaanRentang($id, $awal, $akhir),
            'kuotaBatas'   => (int) $paketAktif['paket']['batas_pendampingan_mingguan'],
        ]));
    }

    public function checkout(string $idPaket = ''): void
    {
        $id   = (int) $this->murid['id'];
        $lang = $this->model('LanggananModel');

        $paket = ctype_digit($idPaket) ? $lang->paketById((int) $idPaket) : null;
        if ($paket === null) {
            tampilkan404();
        }
        $tujuan = 'murid/langganan';
        if ((float) $paket['harga'] <= 0) {
            $this->setFlash('error', 'Paket gratis tidak perlu dibeli. Paket ini sudah aktif untuk akunmu.');
            $this->redirect($tujuan);
        }

        $aktif = $lang->paketAktifMurid($id);
        if ($aktif['berbayar'] && (int) $aktif['paket']['id_paket'] === (int) $paket['id_paket']) {
            $this->setFlash('error', 'Paket ini masih aktif sampai ' . tanggalId($aktif['berlaku_hingga']) . '. Kamu bisa memperpanjang setelah masa aktif berakhir.');
            $this->redirect($tujuan);
        }

        // Sudah ada tagihan yang belum dibayar: lanjutkan, jangan buat tagihan ganda
        $lama = $lang->transaksiMenungguPaket($id, (int) $paket['id_paket']);
        if ($lama !== null) {
            $this->redirect('murid/pembayaran/' . (int) $lama['id_transaksi']);
        }

        if ($this->isPost()) {
            if (!$this->csrfValid()) {
                $this->setFlash('error', 'Sesi formulir kedaluwarsa. Silakan coba lagi.');
                $this->redirect('murid/checkout/' . (int) $paket['id_paket']);
            }
            $metode = $this->ambil($_POST, 'metode');
            if (!isset(LanggananModel::METODE[$metode])) {
                $this->setFlash('error', 'Pilih metode pembayaran terlebih dahulu.');
                $this->redirect('murid/checkout/' . (int) $paket['id_paket']);
            }
            $idTransaksi = $lang->buatTransaksi($id, $paket, $metode);
            $this->redirect('murid/pembayaran/' . $idTransaksi);
        }

        $this->view('murid/checkout', $this->dataHalaman('langganan', 'Checkout', [
            'paket'  => $paket,
            'metode' => LanggananModel::METODE,
            'aktif'  => $aktif,
        ]));
    }

    public function pembayaran(string $idTransaksi = ''): void
    {
        $id = (int) $this->murid['id'];
        $t  = ctype_digit($idTransaksi) ? $this->model('LanggananModel')->transaksiMilik((int) $idTransaksi, $id) : null;
        if ($t === null) {
            tampilkan404();
        }

        $info = LanggananModel::METODE[$t['metode_pembayaran']] ?? ['jenis' => 'va', 'prefiks' => '0000'];
        // Nomor VA simulasi yang selalu sama untuk transaksi yang sama
        $nomorVa = $info['prefiks'] . str_pad((string) $id, 4, '0', STR_PAD_LEFT) . str_pad((string) $t['id_transaksi'], 5, '0', STR_PAD_LEFT);

        $this->view('murid/pembayaran', $this->dataHalaman('langganan', 'Pembayaran', [
            'transaksi' => $t,
            'jenisBayar' => $info['jenis'],
            'nomorVa'   => $nomorVa,
            'simulasi'  => self::PEMBAYARAN_SIMULASI,
        ]));
    }

    /** POST: aksi = bayar (simulasi) | batal. */
    public function selesaikanPembayaran(string $idTransaksi = ''): void
    {
        if (!ctype_digit($idTransaksi)) {
            tampilkan404();
        }
        $tujuan = 'murid/pembayaran/' . $idTransaksi;
        if (!$this->isPost() || !$this->csrfValid()) {
            $this->setFlash('error', 'Permintaan tidak valid atau sesi formulir kedaluwarsa.');
            $this->redirect($tujuan);
        }

        $id   = (int) $this->murid['id'];
        $lang = $this->model('LanggananModel');
        if ($lang->transaksiMilik((int) $idTransaksi, $id) === null) {
            tampilkan404();
        }

        $aksi = $this->ambil($_POST, 'aksi');
        if ($aksi === 'bayar' && self::PEMBAYARAN_SIMULASI) {
            $ok = $lang->tandaiBerhasil((int) $idTransaksi, $id);
            $ok ? $this->setFlash('sukses', 'Pembayaran berhasil. Paketmu sudah aktif, selamat belajar!')
                : $this->setFlash('error', 'Status pembayaran sudah berubah. Periksa riwayat transaksi.');
            $this->redirect('murid/langganan');
        }
        if ($aksi === 'batal') {
            $ok = $lang->batalkan((int) $idTransaksi, $id);
            $ok ? $this->setFlash('sukses', 'Pembayaran dibatalkan.')
                : $this->setFlash('error', 'Pembayaran tidak dapat dibatalkan karena statusnya sudah berubah.');
            $this->redirect('murid/langganan');
        }
        $this->setFlash('error', 'Aksi tidak dikenal.');
        $this->redirect($tujuan);
    }

    // ================= Pembantu =================
    /** true bila diminta lewat fetch() oleh skrip pencarian realtime. */
    private function permintaanAjax(): bool
    {
        return ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'fetch' || $this->ambil($_GET, 'ajax') === '1';
    }

    private function kirimPotongan(): void
    {
        header('Content-Type: text/html; charset=UTF-8');
        header('Cache-Control: no-store');
    }

    private function dataHalaman(string $menu, string $judul, array $tambahan = []): array
    {
        return array_merge([
            'pengguna'     => $this->murid,
            'csrf'         => $this->csrfToken(),
            'menuAktif'    => $menu,
            'judulHalaman' => $judul,
            'flashSukses'  => $this->getFlash('sukses'),
            'flashError'   => $this->getFlash('error'),
        ], $tambahan);
    }

    private function ambil(array $sumber, string $kunci): string
    {
        $nilai = $sumber[$kunci] ?? '';
        return is_string($nilai) ? $nilai : '';
    }

    /** Hari berturut-turut dengan aktivitas; hari ini yang belum belajar tidak memutus streak. */
    private function hitungStreak(array $tanggalDesc): int
    {
        $ada  = array_flip($tanggalDesc);
        $hari = new DateTimeImmutable('today');
        if (!isset($ada[$hari->format('Y-m-d')])) {
            $hari = $hari->modify('-1 day');
        }
        $streak = 0;
        while (isset($ada[$hari->format('Y-m-d')])) {
            $streak++;
            $hari = $hari->modify('-1 day');
        }
        return $streak;
    }

    /** Senin-Minggu pada minggu dari tanggal tersebut. */
    private function rentangMinggu(DateTimeImmutable $tgl): array
    {
        $senin  = $tgl->modify('-' . ((int) $tgl->format('N') - 1) . ' days');
        $minggu = $senin->modify('+6 days');
        return [$senin->format('Y-m-d'), $minggu->format('Y-m-d')];
    }

    /** Memecah jendela waktu (HH:MM:SS) menjadi slot 30 menit berformat "16.00 - 16.30 WIB". */
    private function buatSlot(array $jendela): array
    {
        $hasil = [];
        foreach ($jendela as [$mulai, $selesai]) {
            $awal  = (int) substr($mulai, 0, 2) * 60 + (int) substr($mulai, 3, 2);
            $akhir = (int) substr($selesai, 0, 2) * 60 + (int) substr($selesai, 3, 2);
            for ($t = $awal; $t + self::DURASI_SESI_MENIT <= $akhir; $t += self::DURASI_SESI_MENIT) {
                $hasil[] = sprintf('%02d.%02d - %02d.%02d WIB', intdiv($t, 60), $t % 60,
                    intdiv($t + self::DURASI_SESI_MENIT, 60), ($t + self::DURASI_SESI_MENIT) % 60);
            }
        }
        return array_values(array_unique($hasil));
    }

    /** Hanya tautan https dari host yang diizinkan (mencegah skema berbahaya seperti javascript:). */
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
}