<?php
/** Escape output HTML untuk dipakai di View. */
function e(?string $nilai): string
{
    return htmlspecialchars((string) $nilai, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** URL berkas statis di /public, dengan penanda versi agar cache peramban ikut diperbarui. */
function aset(string $path): string
{
    $berkas = ROOT_PATH . '/public/' . ltrim($path, '/');
    return BASE_URL . '/' . ltrim($path, '/') . '?v=' . (is_file($berkas) ? (string) filemtime($berkas) : '0');
}

/** Tanggal berbahasa Indonesia, contoh: "2 Des 2026" (atau tanpa tahun). */
function tanggalId(?string $waktu, bool $denganTahun = true): string
{
    $ts = $waktu !== null && $waktu !== '' ? strtotime($waktu) : false;
    if ($ts === false) {
        return '-';
    }
    $bulan = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    return (int) date('j', $ts) . ' ' . $bulan[(int) date('n', $ts)] . ($denganTahun ? ' ' . date('Y', $ts) : '');
}

/** Format rupiah, contoh: "Rp 99.000". */
function rupiah(float|int|string|null $nilai): string
{
    return 'Rp ' . number_format((float) $nilai, 0, ',', '.');
}

/** Huruf pertama nama (untuk avatar). */
function inisial(?string $nama): string
{
    $nama = trim((string) $nama);
    return $nama === '' ? '?' : mb_strtoupper(mb_substr($nama, 0, 1));
}

/** Kelas warna (latar + teks) yang konsisten untuk satu mata pelajaran. */
function warnaMapel(string $mapel): string
{
    static $set = [
        'bg-primary-100 text-primary-700',
        'bg-tiger-100 text-tiger-600',
        'bg-sea-100 text-[#2d6479]',
        'bg-penny-100 text-penny',
    ];
    return $set[crc32(mb_strtolower($mapel)) % count($set)];
}

/** Lencana status seragam untuk konten, akun, pendampingan, dan pembayaran. */
function lencana(string $status, ?string $label = null): string
{
    static $kelas = [
        'DRAF' => 'badge-mute', 'NONAKTIF' => 'badge-mute', 'DITOLAK' => 'badge-mute', 'GAGAL' => 'badge-mute',
        'MENUNGGU' => 'badge-tiger', 'REVISI' => 'badge-gold',
        'TERBIT' => 'badge-solid', 'AKTIF' => 'badge-solid', 'DITERIMA' => 'badge-solid', 'BERHASIL' => 'badge-solid',
        'SELESAI' => 'badge-sky',
    ];
    return '<span class="badge ' . ($kelas[$status] ?? 'badge-mute') . '">' . e($label ?? ucfirst(strtolower($status))) . '</span>';
}

/** Ikon SVG garis (24x24). Konten statis, aman dicetak langsung. */
function ikon(string $nama, string $kelas = 'w-5 h-5', string $tebal = '1.8'): string
{
    static $daftar = [
        'beranda'   => '<path d="M3 11l9-8 9 8v10a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1V11z"/>',
        'belajar'   => '<path d="M4 4h16v14H6a2 2 0 0 0-2 2V4z"/><path d="M8 8h8M8 12h5"/>',
        'buddy'     => '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c.6-3.5 3.2-5.5 6.5-5.5s5.9 2 6.5 5.5"/><path d="M16 4.8a3.5 3.5 0 0 1 0 6.4M18 14.8c1.9.7 3.2 2.4 3.5 5.2"/>',
        'profil'    => '<circle cx="12" cy="8" r="4"/><path d="M4 21c.8-4.2 4-6.5 8-6.5s7.2 2.3 8 6.5"/>',
        'langganan' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 10h18M7 15h3"/>',
        'latihan'   => '<path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z"/><path d="M14 3v5h5M9 13h6M9 17h4"/>',
        'video'     => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M10 9.5v5l4.5-2.5z"/>',
        'ringkasan' => '<rect x="3" y="3" width="7" height="9" rx="1.5"/><rect x="14" y="3" width="7" height="5" rx="1.5"/><rect x="14" y="12" width="7" height="9" rx="1.5"/><rect x="3" y="16" width="7" height="5" rx="1.5"/>',
        'tinjau'    => '<path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z"/><path d="M8.5 12l2.5 2.5 4.5-5"/>',
        'permintaan'=> '<path d="M3 13l2.5-8h13L21 13v6a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1z"/><path d="M3 13h5l1 2h6l1-2h5"/>',
        'keluar'    => '<path d="M9 21H5a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h4"/><path d="M16 17l5-5-5-5M21 12H9"/>',
        'menu'      => '<path d="M4 6h16M4 12h16M4 18h16"/>',
        'cari'      => '<circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/>',
        'mata'      => '<path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>',
        'mata-coret'=> '<path d="M3 3l18 18"/><path d="M10.6 5.1A10 10 0 0 1 12 5c6.5 0 10 7 10 7a17 17 0 0 1-3.2 4.2M6.6 6.6C3.9 8.3 2 12 2 12s3.5 7 10 7c1.7 0 3.2-.4 4.5-1"/><path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/>',
        'centang'   => '<path d="M5 12.5l4.5 4.5L19 7.5"/>',
        'info'      => '<circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 8h.01"/>',
        'jam'       => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'tambah'    => '<path d="M12 5v14M5 12h14"/>',
        'kanan'     => '<path d="M9 6l6 6-6 6"/>',
        'kiri'      => '<path d="M15 6l-6 6 6 6"/>',
        'tautan'    => '<path d="M10 14a4 4 0 0 0 5.7 0l3-3a4 4 0 0 0-5.7-5.7l-1 1"/><path d="M14 10a4 4 0 0 0-5.7 0l-3 3a4 4 0 0 0 5.7 5.7l1-1"/>',
        'unggah'    => '<path d="M12 16V4M7 9l5-5 5 5"/><path d="M4 16v3a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-3"/>',
        'bintang'   => '<path d="M12 3l2.8 5.7 6.2.9-4.5 4.4 1.1 6.2L12 17.2 6.4 20.2l1.1-6.2L3 9.6l6.2-.9z"/>',
        'api'       => '<path d="M12 3c1 4 5 5.5 5 10a5 5 0 0 1-10 0c0-2 1-3 2-4 0 2 1 3 2 3 0-3-1-5 1-9z"/>',
        'kunci'     => '<rect x="5" y="11" width="14" height="9" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/>',
        'kalender'  => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/>',
        'putar'     => '<path d="M8 5v14l11-7z"/>',
    ];
    if (!isset($daftar[$nama])) {
        return '';
    }
    return '<svg viewBox="0 0 24 24" class="' . htmlspecialchars($kelas, ENT_QUOTES) . '" fill="none" stroke="currentColor" stroke-width="'
        . htmlspecialchars($tebal, ENT_QUOTES) . '" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $daftar[$nama] . '</svg>';
}

/** Logo kubah (kubah bawang bergaya Katedral St. Basil). */
function logoKubah(string $kelas = 'w-8 h-8'): string
{
    return
    $logoSvg = '<svg viewBox="0 0 64 64" width="36" height="36" fill="none" xmlns="http://www.w3.org/2000/svg">'
    // 7 Sinar Matahari Oranye
    . '<polygon points="32,4 30.2,14.5 33.8,14.5" fill="#ee8d4d"/>'
    . '<polygon points="22.5,6.5 24.4,16.8 27.6,15.5" fill="#ee8d4d"/>'
    . '<polygon points="41.5,6.5 36.4,15.5 39.6,16.8" fill="#ee8d4d"/>'
    . '<polygon points="14.2,12.5 19.6,21.4 22.1,19.1" fill="#ee8d4d"/>'
    . '<polygon points="49.8,12.5 41.9,19.1 44.4,21.4" fill="#ee8d4d"/>'
    . '<polygon points="8.2,21 16.3,27.3 17.9,24.4" fill="#ee8d4d"/>'
    . '<polygon points="55.8,21 46.1,24.4 47.7,27.3" fill="#ee8d4d"/>'
    // Busur Matahari Oranye
    . '<path d="M18.6 30.5 A 14.5 14.5 0 0 1 45.4 30.5" stroke="#ee8d4d" stroke-width="2.4" stroke-linecap="round"/>'
    // Huruf K di Tengah (Navy)
    . '<path d="M29.2 27.2 V37.2 M35.2 27.2 L30.2 32.2 L35.5 37.2" stroke="#1b224b" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/>'
    // Lembar Buku Atas (Oranye)
    . '<path d="M32 45.5 C27 36.5 18 32.5 10.5 31.2 L7.2 35.2 C16.5 37.2 26.5 41.8 32 49.5 C37.5 41.8 47.5 37.2 56.8 35.2 L53.5 31.2 C46 32.5 37 36.5 32 45.5 Z" fill="#ee8d4d"/>'
    // Lembar Buku Tengah (Navy)
    . '<path d="M32 51.2 C25.5 42.5 15 39.2 6.5 38.2 L3.8 42.2 C14.5 43.2 25 46.8 32 53.5 C39 46.8 49.5 43.2 60.2 42.2 L57.5 38.2 C49 39.2 38.5 42.5 32 51.2 Z" fill="#1b224b"/>'
    // Lembar Buku Bawah (Navy)
    . '<path d="M32 54.8 C24.5 47.5 13 45.2 3.5 45 L1 48.8 C13 48.8 24.5 50.8 32 56.5 C39.5 50.8 51 48.8 63 48.8 L60.5 45 C51 45.2 39.5 47.5 32 54.8 Z" fill="#1b224b"/>'
    // Tangkai/Punggung Buku Bawah (Navy)
    . '<rect x="30.2" y="54.2" width="3.6" height="6.8" rx="1.8" fill="#1b224b"/>'
    . '</svg>';
}

class Controller
{
    /** Memuat file view dari app/views/{$path}.php */
    protected function view(string $path, array $data = []): void
    {
        $file = APP_PATH . '/views/' . $path . '.php';
        if (!is_file($file)) {
            throw new RuntimeException("View '{$path}' tidak ditemukan.");
        }
        extract($data, EXTR_SKIP);
        require $file;
    }

    /** Memuat dan membuat instance model, contoh: $this->model('PenggunaModel') */
    protected function model(string $namaModel): object
    {
        $file = APP_PATH . '/models/' . $namaModel . '.php';
        if (!preg_match('/^[A-Za-z]+Model$/', $namaModel) || !is_file($file)) {
            throw new RuntimeException("Model '{$namaModel}' tidak ditemukan.");
        }
        require_once $file;
        return new $namaModel();
    }

    protected function url(string $path = ''): string
    {
        return BASE_URL . '/' . ltrim($path, '/');
    }

    protected function redirect(string $url): never
    {
        header('Location: ' . $this->url($url));
        exit;
    }

    protected function isPost(): bool
    {
        return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
    }

    // ---------- CSRF (Cross-Site Request Forgery) ----------
    protected function csrfToken(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    protected function csrfValid(): bool
    {
        $token = $_POST['csrf_token'] ?? '';
        return is_string($token)
            && isset($_SESSION['csrf_token'])
            && hash_equals($_SESSION['csrf_token'], $token);
    }

    // ---------- Flash data (sekali tampil) ----------
    protected function setFlash(string $kunci, mixed $nilai): void
    {
        $_SESSION['_flash'][$kunci] = $nilai;
    }

    protected function getFlash(string $kunci, mixed $default = null): mixed
    {
        $nilai = $_SESSION['_flash'][$kunci] ?? $default;
        unset($_SESSION['_flash'][$kunci]);
        return $nilai;
    }

    // ---------- Sesi & otorisasi peran ----------
    protected function penggunaLogin(): ?array
    {
        return $_SESSION['pengguna'] ?? null;
    }

    /** Dipakai controller peran lain: wajib login dengan salah satu peran yang diizinkan. */
    protected function wajibPeran(string ...$perananDiizinkan): array
    {
        $pengguna = $this->penggunaLogin();
        if ($pengguna === null) {
            $this->redirect('auth/login');
        }
        if (!in_array($pengguna['peran'], $perananDiizinkan, true)) {
            http_response_code(403);
            exit('403 - Anda tidak memiliki akses ke halaman ini.');
        }
        return $pengguna;
    }
}