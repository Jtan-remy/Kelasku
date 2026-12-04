<?php
$angka = fn($n) => number_format((int) $n, 0, ',', '.');
$tanggal = fn($t) => date('j M Y', strtotime((string) $t));
$aktif = $pendampingan['MENUNGGU'] + $pendampingan['DITERIMA'];
$maks  = max(1, ...array_values($pendampingan));
ob_start();
?>
<div class="max-w-6xl space-y-5">
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
            <h1 class="font-display text-2xl sm:text-3xl font-bold">Ringkasan platform</h1>
            <p class="text-sm text-muted mt-1">Pantau pengguna, konten belajar, dan aktivitas pendampingan dalam satu tempat.</p>
        </div>
        <span class="text-xs border border-line bg-white rounded-md px-3 py-1.5">Periode: Semua waktu</span>
    </div>

    <!-- Kartu statistik -->
    <section class="grid grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="card p-4">
            <p class="text-xs text-muted">Total pengguna</p>
            <p class="font-display text-3xl font-bold mt-1"><?= $angka($totalPengguna) ?></p>
            <p class="text-xs text-muted mt-1">
                <?= $angka($perPeran['murid']) ?> siswa &bull; <?= $angka($perPeran['guru']) ?> guru &bull;
                <?= $angka($perPeran['study_buddy']) ?> buddy &bull; <?= $angka($perPeran['admin']) ?> admin
            </p>
        </div>
        <div class="card p-4">
            <p class="text-xs text-muted">Konten menunggu</p>
            <p class="font-display text-3xl font-bold mt-1"><?= $angka($ringkasan['menunggu_total']) ?></p>
            <p class="text-xs text-muted mt-1"><?= $angka($ringkasan['latihan_menunggu']) ?> latihan soal &bull; <?= $angka($ringkasan['video_menunggu']) ?> video belajar</p>
        </div>
        <div class="card p-4">
            <p class="text-xs text-muted">Konten terbit</p>
            <p class="font-display text-3xl font-bold mt-1"><?= $angka($ringkasan['terbit_total']) ?></p>
            <p class="text-xs text-muted mt-1"><?= $angka($ringkasan['latihan_terbit']) ?> latihan soal &bull; <?= $angka($ringkasan['video_terbit']) ?> video</p>
        </div>
        <div class="card p-4">
            <p class="text-xs text-muted">Pendampingan aktif</p>
            <p class="font-display text-3xl font-bold mt-1"><?= $angka($aktif) ?></p>
            <p class="text-xs text-muted mt-1">Ringkasan status, tanpa isi percakapan</p>
        </div>
    </section>

    <!-- Perlu ditinjau + aktivitas pendampingan -->
    <section class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        <div class="lg:col-span-2 card p-4">
            <h2 class="font-semibold">Perlu ditinjau</h2>
            <p class="text-xs text-muted mb-3">Konten terbaru dari guru</p>

            <?php if (!$antreanBaru): ?>
                <p class="empty">Tidak ada konten yang menunggu tinjauan.</p>
            <?php endif; ?>
            <ul class="space-y-2">
                <?php foreach ($antreanBaru as $k): ?>
                    <li class="flex items-center justify-between gap-3 border border-line rounded-lg px-3 py-2.5">
                        <div class="min-w-0">
                            <p class="text-sm font-semibold truncate"><?= $k['jenis'] === 'latihan' ? 'Latihan' : 'Video' ?> <?= e($k['judul']) ?></p>
                            <p class="text-xs text-muted truncate"><?= e($k['nama_guru']) ?> &bull; <?= e($k['mata_pelajaran']) ?> kelas <?= e($k['kelas']) ?> &bull; diajukan <?= e($tanggal($k['diajukan'])) ?></p>
                        </div>
                        <a href="<?= e(BASE_URL . '/admin/tinjau-konten/' . $k['jenis'] . '/' . $k['id']) ?>"
                           class="shrink-0 btn btn-outline btn-sm">Tinjau</a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>

        <div class="card p-4">
            <h2 class="font-semibold">Aktivitas pendampingan</h2>
            <p class="text-xs text-muted mb-3">Berdasarkan status permintaan</p>
            <div class="space-y-3">
                <?php foreach (['MENUNGGU' => 'Menunggu', 'DITERIMA' => 'Diterima', 'SELESAI' => 'Selesai'] as $kunci => $label): ?>
                    <?php $n = $pendampingan[$kunci]; $lebar = (int) round($n / $maks * 100); ?>
                    <div>
                        <div class="flex justify-between text-xs mb-1"><span><?= e($label) ?></span><span class="font-semibold"><?= $angka($n) ?></span></div>
                        <div class="h-2 rounded bg-mist"><div class="h-2 rounded bg-primary-600" style="width: <?= $lebar ?>%"></div></div>
                    </div>
                <?php endforeach; ?>
            </div>
            <p class="text-xs text-muted mt-4">Isi diskusi tidak ditampilkan kepada admin.</p>
        </div>
    </section>

    <!-- Struktur pembelajaran + catatan akses -->
    <section class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        <div class="lg:col-span-2 card p-4">
            <h2 class="font-semibold">Struktur pembelajaran</h2>
            <p class="text-xs text-muted mb-3">Kelola pengelompokan materi agar soal dan video tetap terhubung.</p>
            <div class="flex flex-wrap gap-2">
                <span class="text-xs border border-line rounded-md px-3 py-1.5 bg-sea-50">Mata pelajaran (<?= $angka($struktur['mapel']) ?>)</span>
                <span class="text-xs border border-line rounded-md px-3 py-1.5 bg-sea-50">Kelas (<?= $angka($struktur['kelas']) ?>)</span>
                <span class="text-xs border border-line rounded-md px-3 py-1.5 bg-sea-50">Topik belajar (<?= $angka($struktur['topik']) ?>)</span>
            </div>
        </div>
        <div class="card p-4">
            <h2 class="font-semibold">Catatan akses</h2>
            <p class="text-xs text-muted mt-2 leading-relaxed">Admin mengelola akun dan publikasi konten. Percakapan Study Buddy berlangsung di layanan eksternal.</p>
        </div>
    </section>
</div>
<?php
$konten = ob_get_clean();
require APP_PATH . '/views/layouts/sidebar.php';