<?php
$angka = fn($n) => number_format((int) $n, 0, ',', '.');
$bulan = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
$tgl   = fn($t) => date('j', strtotime((string) $t)) . ' ' . $bulan[(int) date('n', strtotime((string) $t))] . ' ' . date('Y', strtotime((string) $t));
$labelStatus = ['MENUNGGU' => 'Menunggu', 'DITERIMA' => 'Diterima', 'SELESAI' => 'Selesai', 'DITOLAK' => 'Ditolak'];
$urlDaftar = fn(array $ubah = []) => e(BASE_URL . '/buddy/permintaan?' . http_build_query(
    array_filter(array_merge($filter, ['urut' => $urut], $ubah), fn($v) => $v !== '' && $v !== null)
));
$inputKelas = 'field';
$ketStatus  = $filter['status'] === '' ? 'permintaan aktif' : ($filter['status'] === 'SEMUA' ? 'permintaan (semua status)' : 'permintaan berstatus ' . strtolower($labelStatus[$filter['status']] ?? ''));
ob_start();
?>
<div class="max-w-6xl space-y-4">
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
            <h1 class="font-display text-2xl sm:text-3xl font-bold">Permintaan pendampingan</h1>
            <p class="text-sm text-muted mt-1">Bantu pengguna belajar melalui layanan eksternal yang sudah kamu atur.</p>
        </div>
        <a href="<?= e(BASE_URL . '/buddy/profil-layanan') ?>" title="Ubah di Profil &amp; layanan"
           class="text-xs font-semibold border rounded-full px-3 py-1.5 <?= $tersedia ? 'bg-primary-600 text-white border-primary-600' : 'bg-white text-muted border-line' ?>">
            <?= $tersedia ? 'Tersedia' : 'Tidak tersedia' ?>
        </a>
    </div>

    <!-- Statistik -->
    <section class="grid grid-cols-3 gap-4">
        <?php foreach (['MENUNGGU' => 'Menunggu', 'DITERIMA' => 'Diterima', 'SELESAI' => 'Selesai'] as $k => $label): ?>
            <div class="card p-4">
                <p class="text-xs text-muted"><?= e($label) ?></p>
                <p class="font-display text-3xl font-bold mt-1"><?= $angka($statistik[$k]) ?></p>
            </div>
        <?php endforeach; ?>
    </section>

    <!-- Topik pendampingan -->
    <div>
        <p class="text-sm font-semibold mb-2">Topik pendampingan</p>
        <div class="flex flex-wrap gap-2 text-sm">
            <a href="<?= $urlDaftar(['topik' => '', 'halaman' => null]) ?>"
               class="rounded-md px-3 py-1.5 border <?= $filter['topik'] === '' ? 'bg-primary-600 text-white border-primary-600' : 'bg-white border-line hover:bg-sea-50' ?>">
                Semua (<?= $angka($totalSemuaTopik) ?>)
            </a>
            <?php foreach ($tabTopik as $t): ?>
                <a href="<?= $urlDaftar(['topik' => $t, 'halaman' => null]) ?>"
                   class="rounded-md px-3 py-1.5 border <?= $filter['topik'] === $t ? 'bg-primary-600 text-white border-primary-600' : 'bg-white border-line hover:bg-sea-50' ?>">
                    <?= e($t) ?> (<?= $angka($perTopik[$t] ?? 0) ?>)
                </a>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Filter -->
    <form method="GET" action="<?= e(BASE_URL . '/buddy/permintaan') ?>" class="grid grid-cols-1 sm:grid-cols-[1fr_auto_auto_auto] gap-2">
        <?php if ($filter['topik'] !== ''): ?><input type="hidden" name="topik" value="<?= e($filter['topik']) ?>"><?php endif; ?>
        <input type="text" name="q" value="<?= e($filter['q']) ?>" maxlength="100" placeholder="Cari nama pengguna..." class="<?= $inputKelas ?>">
        <select name="status" class="<?= $inputKelas ?>">
            <option value="" <?= $filter['status'] === '' ? 'selected' : '' ?>>Status: Aktif</option>
            <?php foreach ($labelStatus as $v => $l): ?>
                <option value="<?= e($v) ?>" <?= $filter['status'] === $v ? 'selected' : '' ?>>Status: <?= e($l) ?></option>
            <?php endforeach; ?>
            <option value="SEMUA" <?= $filter['status'] === 'SEMUA' ? 'selected' : '' ?>>Status: Semua</option>
        </select>
        <select name="urut" class="<?= $inputKelas ?>">
            <option value="terdekat" <?= $urut === 'terdekat' ? 'selected' : '' ?>>Jadwal: Terdekat</option>
            <option value="terbaru"  <?= $urut === 'terbaru'  ? 'selected' : '' ?>>Jadwal: Terbaru masuk</option>
        </select>
        <button type="submit" class="btn btn-outline">Terapkan</button>
    </form>

    <!-- Tabel -->
    <div class="card overflow-x-auto">
        <table class="tbl">
            <thead>
                <tr>
                    <th>Pengguna</th>
                    <th>Topik</th>
                    <th>Jadwal</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!$daftar): ?>
                    <tr><td colspan="5" class="px-4 py-8 text-center text-muted">Tidak ada permintaan yang cocok.</td></tr>
                <?php endif; ?>
                <?php foreach ($daftar as $p): ?>
                    <?php $urlDetail = e(BASE_URL . '/buddy/detail-pendampingan/' . (int) $p['id_permintaan']); ?>
                    <tr>
                        <td class="px-4 py-3 font-semibold"><a href="<?= $urlDetail ?>" class="hover:underline"><?= e($p['nama_murid']) ?></a></td>
                        <td class="px-4 py-3"><?= e($p['topik_pendampingan']) ?></td>
                        <td class="px-4 py-3 text-muted"><?= e($tgl($p['tanggal_pendampingan'])) ?> &bull; <?= e($p['slot_waktu']) ?></td>
                        <td class="px-4 py-3">
                            <?= lencana($p['status'], $labelStatus[$p['status']] ?? $p['status']) ?>
                        </td>
                        <td class="px-4 py-3">
                            <?php if ($p['status'] === 'MENUNGGU'): ?>
                                <div class="flex items-center gap-2">
                                    <form method="POST" action="<?= e(BASE_URL . '/buddy/ubah-status/' . (int) $p['id_permintaan']) ?>">
                                        <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
                                        <input type="hidden" name="aksi" value="terima">
                                        <button type="submit" class="btn btn-primary btn-sm">Terima</button>
                                    </form>
                                    <form method="POST" action="<?= e(BASE_URL . '/buddy/ubah-status/' . (int) $p['id_permintaan']) ?>"
                                          onsubmit="return confirm('Tolak permintaan ini?');">
                                        <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
                                        <input type="hidden" name="aksi" value="tolak">
                                        <button type="submit" class="btn btn-outline btn-sm">Tolak</button>
                                    </form>
                                </div>
                            <?php else: ?>
                                <a href="<?= $urlDetail ?>" class="btn btn-ghost btn-sm">Lihat detail</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="flex flex-wrap items-center justify-between gap-2 border-t border-line px-4 py-3 text-xs text-muted">
            <span>Menampilkan <?= $angka($total) ?> <?= e($ketStatus) ?> &bull; <?= $angka($statistik['SELESAI']) ?> pendampingan selesai di riwayat</span>
            <div class="flex flex-wrap items-center gap-2">
                <?php if ($jumlahHalaman > 1): ?>
                    <?php if ($halaman > 1): ?>
                        <a href="<?= $urlDaftar(['halaman' => $halaman - 1]) ?>" class="btn btn-outline btn-sm">Sebelumnya</a>
                    <?php endif; ?>
                    <?php if ($halaman < $jumlahHalaman): ?>
                        <a href="<?= $urlDaftar(['halaman' => $halaman + 1]) ?>" class="btn btn-outline btn-sm">Berikutnya</a>
                    <?php endif; ?>
                <?php endif; ?>
                <a href="<?= $urlDaftar(['status' => 'SELESAI', 'topik' => '', 'halaman' => null]) ?>" class="btn btn-outline btn-sm">Lihat riwayat</a>
            </div>
        </div>
    </div>

    <p class="text-xs text-muted">Topik digunakan untuk mengarahkan pendampingan belajar, bukan untuk memberi diagnosis.</p>
</div>
<?php
$konten = ob_get_clean();
require APP_PATH . '/views/layouts/sidebar.php';