<?php
/** Variabel: $csrf, $error, $sukses, $oldEmail */
$judulHalaman = 'Masuk';
$akunDemo = [
    ['Murid',        'alya.putri@email.com'],
    ['Guru',         'arif.pratama@email.com'],
    ['Study Buddy',  'nadia.rahma@email.com'],
    ['Admin',        'admin@kelasku.com'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <?php require APP_PATH . '/views/layouts/head.php'; ?>
</head>
<body class="antialiased min-h-screen bg-paper text-ink">
<div class="min-h-screen lg:grid lg:grid-cols-[1.05fr_1fr]">

    <!-- Panel ilustrasi -->
    <aside class="auth-hero hidden lg:flex flex-col justify-between p-10 xl:p-14 text-white relative overflow-hidden">
        <a href="<?= e(BASE_URL . '/auth/login') ?>" class="flex items-center gap-2.5 w-fit">
            <span class="bg-white rounded-xl p-1.5"><?= logoKubah('w-8 h-8') ?></span>
            <span class="font-display text-2xl font-bold">KelasKU</span>
        </a>
        <div class="flex justify-center py-6"><?php require __DIR__ . '/_ilustrasi.php'; ?></div>
        <div class="max-w-md">
            <h2 class="font-display text-3xl xl:text-4xl font-bold leading-tight">Belajar jadi lebih terarah, dari latihan soal sampai pendampingan.</h2>
            <p class="mt-3 text-white/85 text-sm leading-relaxed">Video dari guru yang sudah ditinjau, latihan dengan pembahasan, dan Study Buddy yang siap menemani rencana belajarmu.</p>
        </div>
    </aside>

    <!-- Formulir -->
    <main class="flex items-center justify-center px-5 py-10 sm:px-10">
        <div class="w-full max-w-md">
            <a href="<?= e(BASE_URL . '/auth/login') ?>" class="lg:hidden flex items-center gap-2.5 mb-8 w-fit">
                <?= logoKubah('w-9 h-9') ?><span class="font-display text-2xl font-bold">KelasKU</span>
            </a>

            <h1 class="font-display text-3xl font-bold">Selamat datang kembali</h1>
            <p class="text-muted mt-1.5">Masuk untuk melanjutkan belajar.</p>

            <?php if (!empty($sukses)): ?>
                <div class="alert alert-ok mt-6" role="status"><?= ikon('centang', 'w-5 h-5 shrink-0 mt-px') ?><span><?= e($sukses) ?></span></div>
            <?php endif; ?>
            <?php if (!empty($error)): ?>
                <div class="alert alert-err mt-6" role="alert"><?= ikon('info', 'w-5 h-5 shrink-0 mt-px') ?><span><?= e($error) ?></span></div>
            <?php endif; ?>

            <form method="POST" action="<?= e(BASE_URL . '/auth/login') ?>" class="mt-7 space-y-5" id="formLogin" data-lock>
                <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">

                <div>
                    <label for="email" class="label">Email</label>
                    <input type="email" id="email" name="email" required maxlength="120" autofocus
                           value="<?= e($oldEmail ?? '') ?>" placeholder="nama@email.com" autocomplete="email" class="field">
                </div>

                <div>
                    <label for="password" class="label">Password</label>
                    <div class="pw-wrap">
                        <input type="password" id="password" name="password" required maxlength="72"
                               placeholder="Masukkan password" autocomplete="current-password" class="field">
                        <button type="button" class="pw-toggle" data-toggle-password aria-controls="password" aria-pressed="false" aria-label="Tampilkan password">
                            <span class="ico-on"><?= ikon('mata', 'w-5 h-5') ?></span>
                            <span class="ico-off"><?= ikon('mata-coret', 'w-5 h-5') ?></span>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-block py-3" data-lock-text="Memproses...">Masuk</button>
            </form>

            <p class="text-center text-sm text-muted mt-6">
                Belum punya akun?
                <a href="<?= e(BASE_URL . '/auth/register') ?>" class="font-semibold text-primary-700 hover:underline">Daftar sekarang</a>
            </p>

            <?php if (defined('APP_DEBUG') && APP_DEBUG): ?>
                <details class="mt-8 card p-4 text-sm">
                    <summary class="cursor-pointer font-semibold">Akun contoh (mode pengembangan)</summary>
                    <p class="text-xs text-muted mt-2">Semua akun contoh memakai password <code class="font-semibold text-ink">password</code>.</p>
                    <ul class="mt-2 space-y-1">
                        <?php foreach ($akunDemo as [$peran, $surel]): ?>
                            <li class="flex justify-between gap-3"><span class="text-muted"><?= e($peran) ?></span><span class="font-medium break-all text-right"><?= e($surel) ?></span></li>
                        <?php endforeach; ?>
                    </ul>
                </details>
            <?php endif; ?>
        </div>
    </main>
</div>
</body>
</html>
