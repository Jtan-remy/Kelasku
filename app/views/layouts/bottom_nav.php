<?php
/**
 * Layout mobile-first untuk Murid: satu kolom kartu + bottom navigation (menu bawah).
 * Variabel: $pengguna, $csrf, $menuAktif, $judulHalaman, $konten,
 *           $tanpaNav (opsional, true = sembunyikan menu bawah), $flashSukses, $flashError (opsional)
 */
$tanpaNav = $tanpaNav ?? false;
$menu = [
    'beranda' => ['Beranda', 'murid/beranda', '<path d="M3 11l9-8 9 8v10a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1V11z"/>'],
    'belajar' => ['Belajar', 'murid/belajar', '<path d="M4 4h16v14H6a2 2 0 0 0-2 2V4z"/><path d="M8 8h8M8 12h5"/>'],
    'buddy'   => ['Study Buddy', 'murid/study-buddy', '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c.6-3.5 3.2-5.5 6.5-5.5s5.9 2 6.5 5.5"/><path d="M16 4.8a3.5 3.5 0 0 1 0 6.4M18 14.8c1.9.7 3.2 2.4 3.5 5.2"/>'],
    'profil'  => ['Profil', 'murid/profil', '<circle cx="12" cy="8" r="4"/><path d="M4 21c.8-4.2 4-6.5 8-6.5s7.2 2.3 8 6.5"/>'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title><?= e($judulHalaman) ?> - KelasKU</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#E5E7EB] text-[#1F2937] antialiased">
<div class="mx-auto max-w-md min-h-screen bg-[#F8F9FA] pb-28 shadow-sm">
    <main class="px-4 pt-5">
        <?php if (!empty($flashSukses)): ?>
            <div class="mb-4 text-sm border border-[#1F2937] bg-white rounded-xl px-4 py-2.5" role="status"><?= e($flashSukses) ?></div>
        <?php endif; ?>
        <?php if (!empty($flashError)): ?>
            <div class="mb-4 text-sm border border-red-200 bg-red-50 text-red-700 rounded-xl px-4 py-2.5" role="alert"><?= e($flashError) ?></div>
        <?php endif; ?>

        <?= $konten /* sudah di-escape di tiap view */ ?>
    </main>
</div>

<?php if (!$tanpaNav): ?>
    <nav class="fixed bottom-0 inset-x-0 z-40 bg-white border-t border-[#E5E7EB]" aria-label="Menu utama">
        <ul class="mx-auto max-w-md grid grid-cols-4 pb-[env(safe-area-inset-bottom)]">
            <?php foreach ($menu as $kunci => [$label, $rute, $ikon]): ?>
                <?php $aktif = $kunci === $menuAktif; ?>
                <li>
                    <a href="<?= e(BASE_URL . '/' . $rute) ?>" <?= $aktif ? 'aria-current="page"' : '' ?>
                       class="flex flex-col items-center gap-0.5 py-2.5 text-[11px] <?= $aktif ? 'text-[#1F2937] font-bold border-t-2 border-[#1F2937] -mt-px' : 'text-gray-400' ?>">
                        <svg viewBox="0 0 24 24" class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="<?= $aktif ? '2.2' : '1.7' ?>" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><?= $ikon ?></svg>
                        <?= e($label) ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </nav>
<?php endif; ?>
</body>
</html>