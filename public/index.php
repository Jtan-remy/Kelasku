<?php
declare(strict_types=1);

define('ROOT_PATH', dirname(__DIR__));
define('APP_PATH', ROOT_PATH . '/app');
define('APP_DEBUG', true); // ubah ke false saat produksi

// Base URL otomatis (contoh: /KelasKU/public atau kosong jika DocumentRoot = public)
define('BASE_URL', rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/'));

// Sesi aman
session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'secure'   => !empty($_SERVER['HTTPS']),
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

header('X-Frame-Options: SAMEORIGIN');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');

require_once APP_PATH . '/core/Controller.php';

spl_autoload_register(function (string $kelas): void {
    foreach (['config', 'core', 'models', 'controllers'] as $folder) {
        $file = APP_PATH . "/{$folder}/{$kelas}.php";
        if (is_file($file)) {
            require_once $file;
            return;
        }
    }
});

function tampilkan404(): never
{
    http_response_code(404);
    $judulHalaman = 'Halaman tidak ditemukan';
    ?>
<!DOCTYPE html>
<html lang="id">
<head><?php require APP_PATH . '/views/layouts/head.php'; ?></head>
<body class="antialiased min-h-screen bg-paper text-ink flex items-center justify-center p-6">
    <main class="text-center max-w-md">
        <div class="flex justify-center"><?= logoKubah('w-16 h-16') ?></div>
        <p class="font-display text-7xl font-bold text-primary-600 mt-4">404</p>
        <h1 class="font-display text-2xl font-bold mt-2">Halaman tidak ditemukan</h1>
        <p class="text-muted mt-2">Alamat yang kamu buka tidak ada atau sudah dipindahkan.</p>
        <a href="<?= e(BASE_URL . '/') ?>" class="btn btn-primary mt-6">Kembali ke beranda</a>
    </main>
</body>
</html>
<?php
    exit;
}

// "kelola-pengguna" -> "kelolaPengguna"
function kebabKeCamel(string $teks): string
{
    return lcfirst(str_replace(' ', '', ucwords(str_replace('-', ' ', $teks))));
}

try {
    $url     = trim((string) ($_GET['url'] ?? ''), '/');
    $segmen  = $url === '' ? [] : explode('/', $url);

    foreach ($segmen as $s) {
        if (!preg_match('/^[a-zA-Z0-9\-_]+$/', $s)) {
            tampilkan404();
        }
    }

    $namaController = $segmen[0] ?? 'auth';
    $namaMethod     = $segmen[1] ?? ($namaController === 'auth' ? 'login' : 'index');
    $parameter      = array_slice($segmen, 2);

    $kelasController = ucfirst(strtolower($namaController)) . 'Controller';
    $method          = kebabKeCamel($namaMethod);

    // Controller tidak ada: 404 biasa (jangan membocorkan path server)
    if (!class_exists($kelasController)) {
        tampilkan404();
    }

    if (!method_exists($kelasController, $method)) {
        tampilkan404();
    }

    // Hanya method public milik controller itu sendiri (bukan warisan Controller dasar)
    $refleksi = new ReflectionMethod($kelasController, $method);
    if (!$refleksi->isPublic()
        || $refleksi->getDeclaringClass()->getName() === 'Controller'
        || $refleksi->isConstructor()
        || count($parameter) < $refleksi->getNumberOfRequiredParameters()
        || count($parameter) > $refleksi->getNumberOfParameters()) {
        tampilkan404();
    }

    $controller = new $kelasController();
    $refleksi->invokeArgs($controller, $parameter);
} catch (Throwable $err) {
    error_log($err->getMessage());
    http_response_code(500);
    echo APP_DEBUG
        ? '<pre>' . htmlspecialchars($err->getMessage() . "\n" . $err->getTraceAsString(), ENT_QUOTES) . '</pre>'
        : 'Terjadi kesalahan pada server.';
}