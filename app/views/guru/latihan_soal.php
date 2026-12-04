<?php
$angka = fn($n) => number_format((int) $n, 0, ',', '.');
$labelStatus = ['DRAF' => 'Draf', 'MENUNGGU' => 'Menunggu', 'REVISI' => 'Perlu revisi', 'TERBIT' => 'Terbit'];
$labelAksi = ['DRAF' => 'Lanjut edit', 'MENUNGGU' => 'Lihat / Ubah', 'REVISI' => 'Revisi', 'TERBIT' => 'Lihat / Edit'];
$urlDaftar = fn(array $ubah = []) => e(BASE_URL . '/guru/latihan-soal?' . http_build_query(
    array_filter(array_merge($filter, $ubah), fn($v) => $v !== '' && $v !== null)
));
$mulai = $total === 0 ? 0 : ($halaman - 1) * $perHalaman + 1;
$akhir = min($total, $halaman * $perHalaman);
$inputKelas = 'field';
ob_start();
?>
<div class="max-w-6xl space-y-4">
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
            <h1 class="font-display text-2xl sm:text-3xl font-bold">Latihan soal saya</h1>
            <p class="text-sm text-muted mt-1">Buat paket latihan lengkap dengan kunci jawaban dan pembahasan.</p>
        </div>
        <a href="<?= e(BASE_URL . '/guru/buat-latihan') ?>" class="btn btn-primary">+ Buat latihan</a>
    </div>

    <!-- Kartu statistik -->
    <section class="grid grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="card p-4">
            <p class="text-xs text-muted">Total latihan</p>
            <p class="font-display text-3xl font-bold mt-1"><?= $angka($ringkasan['total']) ?></p>
        </div>
        <div class="card p-4">
            <p class="text-xs text-muted">Draf / revisi</p>
            <p class="font-display text-3xl font-bold mt-1"><?= $angka($ringkasan['draf_revisi']) ?></p>
        </div>
        <div class="card p-4">
            <p class="text-xs text-muted">Menunggu tinjauan</p>
            <p class="font-display text-3xl font-bold mt-1"><?= $angka($ringkasan['menunggu']) ?></p>
        </div>
        <div class="card p-4">
            <p class="text-xs text-muted">Terbit</p>
            <p class="font-display text-3xl font-bold mt-1"><?= $angka($ringkasan['terbit']) ?></p>
        </div>
    </section>

    <!-- Filter -->
    <form method="GET" action="<?= e(BASE_URL . '/guru/latihan-soal') ?>" class="grid grid-cols-1 sm:grid-cols-[1fr_auto_auto_auto] gap-2">
        <input type="text" name="q" value="<?= e($filter['q']) ?>" maxlength="100" placeholder="Cari judul latihan..." class="<?= $inputKelas ?>">
        <select name="kelas" class="<?= $inputKelas ?>">
            <option value="">Kelas: Semua</option>
            <?php foreach ($daftarKelas as $k): ?>
                <option value="<?= e($k) ?>" <?= $filter['kelas'] === $k ? 'selected' : '' ?>>Kelas: <?= e($k) ?></option>
            <?php endforeach; ?>
        </select>
        <select name="status" class="<?= $inputKelas ?>">
            <option value="">Status: Semua</option>
            <?php foreach ($labelStatus as $v => $l): ?>
                <option value="<?= e($v) ?>" <?= $filter['status'] === $v ? 'selected' : '' ?>>Status: <?= e($l) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-outline">Terapkan</button>
    </form>

    <!-- Tabel -->
    <div class="card overflow-x-auto">
        <table class="tbl">
            <thead>
                <tr>
                    <th>Judul latihan</th>
                    <th>Kelas / Topik</th>
                    <th>Soal</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!$daftar): ?>
                    <tr><td colspan="5" class="px-4 py-8 text-center text-muted">Belum ada latihan. Klik "+ Buat latihan" untuk memulai.</td></tr>
                <?php endif; ?>
                <?php foreach ($daftar as $l): ?>
                    <tr>
                        <td class="px-4 py-3 font-semibold">
                            <?= e($l['judul_latihan']) ?>
                            <?php if ($l['status_konten'] === 'REVISI' && !empty($l['catatan_admin'])): ?>
                                <p class="text-xs font-normal text-muted mt-0.5 truncate max-w-xs" title="<?= e($l['catatan_admin']) ?>">Catatan admin: <?= e($l['catatan_admin']) ?></p>
                            <?php endif; ?>
                        </td>
                        <td class="px-4 py-3 text-muted"><?= e($l['kelas']) ?> / <?= e($l['topik']) ?></td>
                        <td class="px-4 py-3"><?= (int) $l['jumlah_soal'] ?> soal</td>
                        <td class="px-4 py-3">
                            <?= lencana($l['status_konten'], $labelStatus[$l['status_konten']] ?? $l['status_konten']) ?>
                        </td>
                        <td class="px-4 py-3">
                            <a href="<?= e(BASE_URL . '/guru/buat-latihan/' . (int) $l['id_latihan']) ?>" class="btn btn-ghost btn-sm">
                                <?= e($labelAksi[$l['status_konten']] ?? 'Lihat') ?>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="flex flex-wrap items-center justify-between gap-2 border-t border-line px-4 py-3 text-xs text-muted">
            <span>Menampilkan <?= $angka($mulai) ?>&ndash;<?= $angka($akhir) ?> dari <?= $angka($total) ?> latihan</span>
            <div class="flex gap-2">
                <?php if ($halaman > 1): ?>
                    <a href="<?= $urlDaftar(['halaman' => $halaman - 1]) ?>" class="btn btn-outline btn-sm">Sebelumnya</a>
                <?php else: ?>
                    <span class="btn btn-outline btn-sm opacity-50 pointer-events-none">Sebelumnya</span>
                <?php endif; ?>
                <?php if ($halaman < $jumlahHalaman): ?>
                    <a href="<?= $urlDaftar(['halaman' => $halaman + 1]) ?>" class="btn btn-outline btn-sm">Berikutnya</a>
                <?php else: ?>
                    <span class="btn btn-outline btn-sm opacity-50 pointer-events-none">Berikutnya</span>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <p class="text-xs text-muted">Hubungkan latihan dan video lewat mata pelajaran, kelas, serta topik yang sama.</p>
</div>
<?php
$konten = ob_get_clean();
require APP_PATH . '/views/layouts/sidebar.php';