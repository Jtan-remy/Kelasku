<?php
/**
 * Layout sidebar kiri untuk Admin / Guru / Study Buddy.
 * Variabel: $pengguna, $csrf, $menuAktif, $judulHalaman, $breadcrumb, $konten,
 *           $flashSukses (opsional), $flashError (opsional)
 */
$konfigurasi = [
    'admin' => [
        'panel' => 'Panel admin',
        'menu'  => [
            'ringkasan' => ['Ringkasan',       'admin/ringkasan',       'ringkasan'],
            'pengguna'  => ['Kelola pengguna', 'admin/kelola-pengguna', 'buddy'],
            'konten'    => ['Tinjau konten',   'admin/tinjau-konten',   'tinjau'],
        ],
        'catatan' => 'Admin mengelola akun dan menerbitkan konten dari guru.',
    ],
    'guru' => [
        'panel' => 'Panel guru',
        'menu'  => [
            'latihan' => ['Latihan soal',  'guru/latihan-soal',  'latihan'],
            'video'   => ['Video belajar', 'guru/video-belajar', 'video'],
        ],
        'catatan' => 'Alur publikasi: draf, diajukan ke admin, lalu terbit.',
    ],
    'study_buddy' => [
        'panel' => 'Panel study buddy',
        'menu'  => [
            'permintaan' => ['Permintaan',       'buddy/permintaan',     'permintaan'],
            'profil'     => ['Profil & layanan', 'buddy/profil-layanan', 'profil'],
        ],
        'catatan' => 'Pendamping belajar, bukan layanan psikologi atau penanganan darurat.',
    ],
];
$cfg = $konfigurasi[$pengguna['peran']] ?? $konfigurasi['admin'];
$labelPeran = ['admin' => 'Admin', 'guru' => 'Guru', 'study_buddy' => 'Study Buddy'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <?php require __DIR__ . '/head.php'; ?>
</head>
<body class="antialiased bg-paper text-ink">

<!-- Bilah atas (layar kecil) -->
<header class="md:hidden sticky top-0 z-40 flex items-center justify-between bg-olive text-white px-4 py-3 pt-[max(0.75rem,env(safe-area-inset-top))]">
    <a href="<?= e(BASE_URL . '/') ?>" class="flex items-center gap-2 font-display font-bold text-lg"><?= logoKubah('w-7 h-7') ?>KelasKU</a>
    <button type="button" data-menu-toggle aria-controls="menuSamping" aria-expanded="false" aria-label="Buka menu"
            class="p-2 rounded-lg hover:bg-white/10"><?= ikon('menu', 'w-6 h-6') ?></button>
</header>

<div class="md:flex min-h-screen">

    <!-- Sidebar -->
    <aside id="menuSamping" class="hidden md:flex md:w-64 md:shrink-0 flex-col bg-olive text-[#f3efdc] md:sticky md:top-0 md:h-screen">
        <a href="<?= e(BASE_URL . '/') ?>" class="hidden md:flex items-center gap-2.5 px-6 pt-6 pb-1 text-white">
            <?= logoKubah('w-9 h-9') ?>
            <span class="font-display text-xl font-bold leading-none">KelasKU</span>
        </a>
        <p class="hidden md:block px-6 pb-5 pt-1 text-xs text-[#cfc9a4]"><?= e($cfg['panel']) ?></p>

        <nav class="px-3 pt-3 md:pt-0" aria-label="Menu utama">
            <ul class="space-y-1">
                <?php foreach ($cfg['menu'] as $kunci => [$label, $rute, $ikonMenu]): ?>
                    <?php $aktif = $kunci === $menuAktif; ?>
                    <li>
                        <a href="<?= e(BASE_URL . '/' . $rute) ?>" <?= $aktif ? 'aria-current="page"' : '' ?>
                           class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm transition <?= $aktif ? 'bg-white text-ink font-semibold shadow-sm' : 'text-[#e9e4c8] hover:bg-white/10' ?>">
                            <span class="<?= $aktif ? 'text-primary-600' : 'text-[#e49859]' ?>"><?= ikon($ikonMenu, 'w-5 h-5') ?></span>
                            <?= e($label) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </nav>

        <div class="mt-auto px-4 pb-5 pt-8 space-y-4">
            <p class="text-xs leading-relaxed text-[#cfc9a4] px-1"><?= e($cfg['catatan']) ?></p>
            <div class="flex items-center gap-3 rounded-xl bg-white/10 px-3 py-2.5">
                <span class="arch-sm w-9 h-10 shrink-0 bg-primary-400 text-white font-display font-bold flex items-end justify-center pb-1"><?= e(inisial($pengguna['nama'])) ?></span>
                <span class="min-w-0">
                    <span class="block text-sm font-semibold truncate text-white"><?= e($pengguna['nama']) ?></span>
                    <span class="block text-xs text-[#cfc9a4]"><?= e($labelPeran[$pengguna['peran']] ?? '') ?></span>
                </span>
            </div>
            <form method="POST" action="<?= e(BASE_URL . '/auth/logout') ?>">
                <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
                <button type="submit" class="w-full flex items-center gap-3 text-sm font-semibold rounded-xl px-3 py-2.5 text-[#e9e4c8] hover:bg-white/10">
                    <?= ikon('keluar', 'w-5 h-5') ?> Keluar
                </button>
            </form>
        </div>
    </aside>

    <!-- Area utama -->
    <div class="flex-1 min-w-0 flex flex-col">
        <header class="hidden md:flex items-center justify-between bg-white/80 backdrop-blur border-b border-line px-8 py-3 text-xs text-muted">
            <span><?= e($breadcrumb) ?></span>
            <span class="badge badge-gold"><?= e($labelPeran[$pengguna['peran']] ?? '') ?></span>
        </header>

        <main class="flex-1 p-4 sm:p-6 lg:p-8">
            <?php if (!empty($flashSukses)): ?>
                <div class="alert alert-ok mb-4 max-w-6xl" role="status"><?= ikon('centang', 'w-5 h-5 shrink-0 mt-px') ?><span><?= e($flashSukses) ?></span></div>
            <?php endif; ?>
            <?php if (!empty($flashError)): ?>
                <div class="alert alert-err mb-4 max-w-6xl" role="alert"><?= ikon('info', 'w-5 h-5 shrink-0 mt-px') ?><span><?= e($flashError) ?></span></div>
            <?php endif; ?>

            <?= $konten /* sudah di-escape di tiap view */ ?>
        </main>
    </div>
</div>
</body>
</html>
