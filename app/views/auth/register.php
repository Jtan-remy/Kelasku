<?php
/** Variabel: $csrf, $old, $errors */
$judulHalaman = 'Daftar';
$roleDipilih = $old['role'] ?? 'murid';
$pilihanRole = [
    'murid'       => ['Murid',       'Belajar lewat video, latihan soal, dan Study Buddy.',  'belajar'],
    'guru'        => ['Guru',        'Membuat latihan soal dan video untuk murid.',          'latihan'],
    'study_buddy' => ['Study Buddy', 'Mendampingi murid menyusun strategi belajar.',          'buddy'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <?php require APP_PATH . '/views/layouts/head.php'; ?>
</head>
<body class="antialiased min-h-screen bg-paper text-ink">
<div class="min-h-screen lg:grid lg:grid-cols-[1.05fr_1fr]">

    <aside class="auth-hero hidden lg:flex flex-col justify-between p-10 xl:p-14 text-white relative overflow-hidden">
        <a href="<?= e(BASE_URL . '/auth/login') ?>" class="flex items-center gap-2.5 w-fit">
            <span class="bg-white rounded-xl p-1.5"><?= logoKubah('w-8 h-8') ?></span>
            <span class="font-display text-2xl font-bold">KelasKU</span>
        </a>
        <div class="flex justify-center py-6"><?php require __DIR__ . '/_ilustrasi.php'; ?></div>
        <div class="max-w-md">
            <h2 class="font-display text-3xl xl:text-4xl font-bold leading-tight">Satu akun, satu tempat untuk belajar dan mengajar.</h2>
            <p class="mt-3 text-white/85 text-sm leading-relaxed">Murid bisa langsung masuk. Guru dan Study Buddy diverifikasi admin lebih dulu supaya kualitas konten dan pendampingan terjaga.</p>
        </div>
    </aside>

    <main class="flex items-center justify-center px-5 py-10 sm:px-10">
        <div class="w-full max-w-md">
            <a href="<?= e(BASE_URL . '/auth/login') ?>" class="lg:hidden flex items-center gap-2.5 mb-8 w-fit">
                <?= logoKubah('w-9 h-9') ?><span class="font-display text-2xl font-bold">KelasKU</span>
            </a>

            <h1 class="font-display text-3xl font-bold">Buat akun baru</h1>
            <p class="text-muted mt-1.5">Isi data di bawah untuk bergabung dengan KelasKU.</p>

            <?php if (!empty($errors['umum'])): ?>
                <div class="alert alert-err mt-6" role="alert"><?= ikon('info', 'w-5 h-5 shrink-0 mt-px') ?><span><?= e($errors['umum']) ?></span></div>
            <?php endif; ?>

            <form method="POST" action="<?= e(BASE_URL . '/auth/register') ?>" class="mt-7 space-y-5" id="formRegister" data-lock>
                <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">

                <div>
                    <label for="nama" class="label">Nama lengkap</label>
                    <input type="text" id="nama" name="nama" required maxlength="100" autocomplete="name"
                           value="<?= e($old['nama'] ?? '') ?>" placeholder="Nama lengkap"
                           class="field <?= !empty($errors['nama']) ? 'field-error' : '' ?>">
                    <?php if (!empty($errors['nama'])): ?><p class="text-xs text-red-700 mt-1"><?= e($errors['nama']) ?></p><?php endif; ?>
                </div>

                <div>
                    <label for="email" class="label">Email</label>
                    <input type="email" id="email" name="email" required maxlength="120" autocomplete="email"
                           value="<?= e($old['email'] ?? '') ?>" placeholder="nama@email.com"
                           class="field <?= !empty($errors['email']) ? 'field-error' : '' ?>">
                    <?php if (!empty($errors['email'])): ?><p class="text-xs text-red-700 mt-1"><?= e($errors['email']) ?></p><?php endif; ?>
                </div>

                <div>
                    <label for="password" class="label">Password</label>
                    <div class="pw-wrap">
                        <input type="password" id="password" name="password" required minlength="8" maxlength="72"
                               placeholder="Minimal 8 karakter" autocomplete="new-password"
                               class="field <?= !empty($errors['password']) ? 'field-error' : '' ?>">
                        <button type="button" class="pw-toggle" data-toggle-password aria-controls="password" aria-pressed="false" aria-label="Tampilkan password">
                            <span class="ico-on"><?= ikon('mata', 'w-5 h-5') ?></span>
                            <span class="ico-off"><?= ikon('mata-coret', 'w-5 h-5') ?></span>
                        </button>
                    </div>
                    <?php if (!empty($errors['password'])): ?><p class="text-xs text-red-700 mt-1"><?= e($errors['password']) ?></p>
                    <?php else: ?><p class="hint">Gunakan 8-72 karakter. Klik ikon mata untuk memeriksa ketikanmu.</p><?php endif; ?>
                </div>

                <fieldset>
                    <legend class="label">Daftar sebagai</legend>
                    <div class="grid gap-2.5">
                        <?php foreach ($pilihanRole as $nilai => [$nama, $ket, $ikonRole]): ?>
                            <label class="cursor-pointer">
                                <input type="radio" name="role" value="<?= e($nilai) ?>" required class="peer sr-only" <?= $roleDipilih === $nilai ? 'checked' : '' ?>>
                                <span class="flex items-center gap-3 rounded-xl border border-line-strong bg-white px-4 py-3 transition peer-checked:border-primary-600 peer-checked:bg-primary-50 peer-checked:ring-2 peer-checked:ring-primary-400/40 peer-focus-visible:ring-2 peer-focus-visible:ring-primary-400">
                                    <span class="w-9 h-9 shrink-0 rounded-lg bg-sea-100 text-primary-700 flex items-center justify-center"><?= ikon($ikonRole, 'w-5 h-5') ?></span>
                                    <span>
                                        <span class="block text-sm font-semibold"><?= e($nama) ?></span>
                                        <span class="block text-xs text-muted"><?= e($ket) ?></span>
                                    </span>
                                </span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                    <?php if (!empty($errors['role'])): ?><p class="text-xs text-red-700 mt-1"><?= e($errors['role']) ?></p><?php endif; ?>
                    <p class="hint">Akun guru dan Study Buddy perlu diverifikasi admin sebelum bisa masuk.</p>
                </fieldset>

                <button type="submit" class="btn btn-primary btn-block py-3" data-lock-text="Memproses...">Buat akun</button>
            </form>

            <p class="text-center text-sm text-muted mt-6">
                Sudah punya akun?
                <a href="<?= e(BASE_URL . '/auth/login') ?>" class="font-semibold text-primary-700 hover:underline">Masuk</a>
            </p>
        </div>
    </main>
</div>
</body>
</html>
