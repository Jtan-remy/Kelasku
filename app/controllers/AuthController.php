<?php
class AuthController extends Controller
{
    /** Peran yang boleh dipilih saat mendaftar sendiri. Akun admin hanya dibuat oleh admin lain. */
    private const PERAN_PENDAFTARAN = ['murid', 'guru', 'study_buddy'];

    private const HALAMAN_AWAL = [
        'admin'       => 'admin/ringkasan',
        'guru'        => 'guru/latihan-soal',
        'study_buddy' => 'buddy/permintaan',
        'murid'       => 'murid/beranda',
    ];

    public function register(): void
    {
        $this->redirectJikaSudahLogin();

        if ($this->isPost()) {
            $this->prosesRegister();
            return;
        }

        $form = $this->getFlash('form', ['old' => [], 'errors' => []]);
        $this->view('auth/register', [
            'csrf'   => $this->csrfToken(),
            'old'    => $form['old'],
            'errors' => $form['errors'],
        ]);
    }

    public function login(): void
    {
        $this->redirectJikaSudahLogin();

        if ($this->isPost()) {
            $this->prosesLogin();
            return;
        }

        $this->view('auth/login', [
            'csrf'  => $this->csrfToken(),
            'error' => $this->getFlash('error'),
            'sukses' => $this->getFlash('sukses'),
            'oldEmail' => $this->getFlash('old_email', ''),
        ]);
    }

    /** Hanya menerima POST + token CSRF; akses GET diarahkan ke login. */
    public function logout(): void
    {
        if (!$this->isPost() || !$this->csrfValid()) {
            $this->redirect('auth/login');
        }
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
        session_start();
        $this->setFlash('sukses', 'Anda berhasil keluar.');
        $this->redirect('auth/login');
    }

    // ------------------------------------------------------------------

    private function prosesRegister(): void
    {
        if (!$this->csrfValid()) {
            $this->setFlash('form', ['old' => [], 'errors' => ['umum' => 'Sesi formulir kedaluwarsa. Silakan coba lagi.']]);
            $this->redirect('auth/register');
        }

        $nama     = trim((string) ($_POST['nama'] ?? ''));
        $email    = strtolower(trim((string) ($_POST['email'] ?? '')));
        $password = (string) ($_POST['password'] ?? '');
        $peran    = (string) ($_POST['role'] ?? '');

        $errors = [];
        if (mb_strlen($nama) < 2 || mb_strlen($nama) > 100) {
            $errors['nama'] = 'Nama harus 2-100 karakter.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 120) {
            $errors['email'] = 'Format email tidak valid.';
        }
        if (strlen($password) < 8 || strlen($password) > 72) {
            $errors['password'] = 'Password harus 8-72 karakter.';
        }
        if (!in_array($peran, self::PERAN_PENDAFTARAN, true)) {
            $errors['role'] = 'Pilih role yang valid.';
        }

        $model = $this->model('PenggunaModel');

        if (!$errors && $model->emailTerdaftar($email)) {
            $errors['email'] = 'Email sudah terdaftar.';
        }

        if ($errors) {
            $this->setFlash('form', ['old' => ['nama' => $nama, 'email' => $email, 'role' => $peran], 'errors' => $errors]);
            $this->redirect('auth/register');
        }

        try {
            $model->daftar($nama, $email, password_hash($password, PASSWORD_DEFAULT), $peran);
        } catch (PDOException $err) {
            // Kode 1062 = duplikat (race condition pada email UNIQUE)
            if (($err->errorInfo[1] ?? 0) === 1062) {
                $this->setFlash('form', ['old' => ['nama' => $nama, 'email' => $email, 'role' => $peran], 'errors' => ['email' => 'Email sudah terdaftar.']]);
                $this->redirect('auth/register');
            }
            throw $err;
        }

        $pesan = $peran === 'murid'
            ? 'Pendaftaran berhasil. Silakan masuk.'
            : 'Pendaftaran berhasil. Akun Anda menunggu verifikasi admin sebelum bisa digunakan.';
        $this->setFlash('sukses', $pesan);
        $this->redirect('auth/login');
    }

    private function prosesLogin(): void
    {
        if (!$this->csrfValid()) {
            $this->setFlash('error', 'Sesi formulir kedaluwarsa. Silakan coba lagi.');
            $this->redirect('auth/login');
        }

        $email    = strtolower(trim((string) ($_POST['email'] ?? '')));
        $password = (string) ($_POST['password'] ?? '');

        $pengguna = $this->model('PenggunaModel')->cariByEmail($email);

        // Selalu jalankan password_verify agar waktu respons seragam (cegah user enumeration)
        $hash = $pengguna['kata_sandi_hash'] ?? '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';
        $cocok = password_verify($password, $hash);

        if (!$pengguna || !$cocok) {
            $this->setFlash('error', 'Email atau password salah.');
            $this->setFlash('old_email', $email);
            $this->redirect('auth/login');
        }

        if ($pengguna['status_akun'] === 'MENUNGGU') {
            $this->setFlash('error', 'Akun Anda masih menunggu verifikasi admin.');
            $this->setFlash('old_email', $email);
            $this->redirect('auth/login');
        }
        if ($pengguna['status_akun'] === 'NONAKTIF') {
            $this->setFlash('error', 'Akun Anda dinonaktifkan. Hubungi admin.');
            $this->setFlash('old_email', $email);
            $this->redirect('auth/login');
        }

        session_regenerate_id(true);
        $_SESSION['pengguna'] = [
            'id'    => (int) $pengguna['id_pengguna'],
            'nama'  => $pengguna['nama_lengkap'],
            'email' => $pengguna['email'],
            'peran' => $pengguna['peran'],
        ];
        unset($_SESSION['csrf_token']);

        $this->redirect(self::HALAMAN_AWAL[$pengguna['peran']]);
    }

    private function redirectJikaSudahLogin(): void
    {
        $pengguna = $this->penggunaLogin();
        if ($pengguna) {
            $this->redirect(self::HALAMAN_AWAL[$pengguna['peran']] ?? 'auth/login');
        }
    }
}