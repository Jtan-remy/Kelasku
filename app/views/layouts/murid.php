<?php
/**
 * Layout Murid - desktop dulu: navbar atas lebar penuh, konten maks 1280px.
 * Layar kecil memakai menu bawah. Variabel: $pengguna, $csrf, $menuAktif, $judulHalaman, $konten,
 *   $tanpaNav (opsional, true = mode fokus: sembunyikan menu), $flashSukses, $flashError (opsional)
 */
$tanpaNav = $tanpaNav ?? false;
$menu = [
    'beranda'   => ['Beranda',      'murid/beranda',     'beranda'],
    'belajar'   => ['Belajar',      'murid/belajar',     'belajar'],
    'buddy'     => ['Study Buddy',  'murid/study-buddy', 'buddy'],
    'langganan' => ['Langganan',    'murid/langganan',   'langganan'],
    'profil'    => ['Profil',       'murid/profil',      'profil'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <?php require __DIR__ . '/head.php'; ?>
</head>
<body class="antialiased bg-paper text-ink min-h-screen <?= $tanpaNav ? '' : 'pb-20 md:pb-0' ?>">

<header class="sticky top-0 z-40 bg-white/90 backdrop-blur border-b border-line pt-[env(safe-area-inset-top)]">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 h-16 flex items-center gap-6">
        <a href="<?= e(BASE_URL . '/murid/beranda') ?>" class="flex items-center gap-2.5 shrink-0">
            <?= logoKubah('w-9 h-9') ?>
            <span class="font-display text-xl font-bold text-ink">KelasKU</span>
        </a>

        <?php if (!$tanpaNav): ?>
            <nav class="hidden md:flex items-center gap-1 flex-1" aria-label="Menu utama">
                <?php foreach ($menu as $kunci => [$label, $rute, $ikonMenu]): ?>
                    <?php $aktif = $kunci === $menuAktif; ?>
                    <a href="<?= e(BASE_URL . '/' . $rute) ?>" <?= $aktif ? 'aria-current="page"' : '' ?>
                       class="relative px-3.5 py-2 rounded-lg text-sm font-semibold transition <?= $aktif ? 'text-primary-700 bg-primary-50' : 'text-muted hover:text-ink hover:bg-mist' ?>">
                        <?= e($label) ?>
                        <?php if ($aktif): ?><span class="absolute left-3.5 right-3.5 -bottom-[13px] h-[3px] rounded-t bg-tiger"></span><?php endif; ?>
                    </a>
                <?php endforeach; ?>
            </nav>
            <div class="ml-auto md:ml-0 flex items-center gap-3">
                <a href="<?= e(BASE_URL . '/murid/profil') ?>" class="flex items-center gap-2.5 rounded-xl pr-2 hover:bg-mist" title="Profil saya">
                    <span class="arch-sm w-8 h-9 bg-primary-400 text-white text-sm font-display font-bold flex items-end justify-center pb-0.5"><?= e(inisial($pengguna['nama'])) ?></span>
                    <span class="hidden lg:block text-sm font-semibold max-w-[10rem] truncate"><?= e($pengguna['nama']) ?></span>
                </a>
                <form method="POST" action="<?= e(BASE_URL . '/auth/logout') ?>" class="hidden md:block">
                    <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
                    <button type="submit" class="btn btn-outline btn-sm"><?= ikon('keluar', 'w-4 h-4') ?> Keluar</button>
                </form>
            </div>
        <?php else: ?>
            <span class="ml-auto text-xs font-semibold text-muted">Mode fokus</span>
        <?php endif; ?>
    </div>
</header>

<main class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-6 lg:py-8">
    <?php if (!empty($flashSukses)): ?>
        <div class="alert alert-ok mb-5" role="status"><?= ikon('centang', 'w-5 h-5 shrink-0 mt-px') ?><span><?= e($flashSukses) ?></span></div>
    <?php endif; ?>
    <?php if (!empty($flashError)): ?>
        <div class="alert alert-err mb-5" role="alert"><?= ikon('info', 'w-5 h-5 shrink-0 mt-px') ?><span><?= e($flashError) ?></span></div>
    <?php endif; ?>

    <?= $konten /* sudah di-escape di tiap view */ ?>
</main>

<?php if (!$tanpaNav): ?>
    <nav class="md:hidden fixed bottom-0 inset-x-0 z-40 bg-white border-t border-line" aria-label="Menu bawah">
        <ul class="grid grid-cols-5 pb-[env(safe-area-inset-bottom)]">
            <?php foreach ($menu as $kunci => [$label, $rute, $ikonMenu]): ?>
                <?php $aktif = $kunci === $menuAktif; ?>
                <li>
                    <a href="<?= e(BASE_URL . '/' . $rute) ?>" <?= $aktif ? 'aria-current="page"' : '' ?>
                       class="flex flex-col items-center gap-0.5 py-2 text-[10.5px] font-semibold <?= $aktif ? 'text-primary-700' : 'text-muted' ?>">
                        <?= ikon($ikonMenu, 'w-6 h-6', $aktif ? '2.1' : '1.6') ?>
                        <?= e($label) ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </nav>
<?php endif; ?>
</body>
</html>
