<?php
/** Variabel: $paketAktif, $daftarPaket, $menunggu (id_paket => id_transaksi), $transaksi, $kuotaDipakai, $kuotaBatas, $csrf */
$idAktif   = (int) $paketAktif['paket']['id_paket'];
$berbayar  = (bool) $paketAktif['berbayar'];
$sisaKuota = max(0, $kuotaBatas - $kuotaDipakai);
// Hanya satu paket berbayar yang diberi sorotan: yang kuota pendampingannya paling besar
$idUnggulan = 0;
$kuotaTerbesar = 0;
foreach ($daftarPaket as $p) {
    if ((float) $p['harga'] > 0 && (int) $p['batas_pendampingan_mingguan'] > $kuotaTerbesar) {
        $kuotaTerbesar = (int) $p['batas_pendampingan_mingguan'];
        $idUnggulan = (int) $p['id_paket'];
    }
}
$labelBayar = ['MENUNGGU' => 'Menunggu pembayaran', 'BERHASIL' => 'Berhasil', 'GAGAL' => 'Gagal / dibatalkan'];
$manfaat = fn(array $p): array => array_filter([
    'Pendampingan Study Buddy hingga ' . (int) $p['batas_pendampingan_mingguan'] . ' sesi per minggu',
    'Akses semua latihan soal dan video belajar',
    (float) $p['harga'] > 0 ? 'Berlaku ' . (int) $p['durasi_hari'] . ' hari sejak pembayaran' : 'Aktif otomatis untuk semua murid',
    (float) $p['harga'] > 0 ? 'Kuota sesi lebih besar untuk persiapan ujian' : null,
]);
ob_start();
?>
<div class="space-y-8">
    <header class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <h1 class="font-display text-3xl font-bold">Langganan</h1>
            <p class="text-muted mt-1">Pilih paket yang sesuai dengan kebutuhan belajarmu. Pembayaran bisa dibatalkan sebelum diselesaikan.</p>
        </div>
    </header>

    <!-- Paket aktif -->
    <section class="rounded-3xl bg-olive text-[#f3efdc] p-6 sm:p-8 relative overflow-hidden">
        <span class="absolute -right-10 -top-10 w-44 h-44 rounded-full bg-tiger/25" aria-hidden="true"></span>
        <span class="absolute right-16 -bottom-16 w-40 h-40 rounded-full bg-primary-400/25" aria-hidden="true"></span>
        <div class="relative grid grid-cols-1 md:grid-cols-[1fr_auto] gap-6 items-center">
            <div>
                <p class="text-xs font-semibold text-tiger flex items-center gap-1.5"><?= ikon('bintang', 'w-4 h-4') ?> Paket aktifmu</p>
                <p class="font-display text-3xl font-bold text-white mt-1"><?= e($paketAktif['paket']['nama_paket']) ?></p>
                <p class="text-sm mt-1 text-[#e9e4c8]">
                    <?= $berbayar && $paketAktif['berlaku_hingga'] ? 'Berlaku hingga ' . e(tanggalId($paketAktif['berlaku_hingga'])) . '.' : 'Paket dasar tanpa batas waktu.' ?>
                </p>
            </div>
            <div class="rounded-2xl bg-white/10 px-6 py-4 min-w-[15rem]">
                <p class="text-xs text-[#e9e4c8]">Kuota sesi minggu ini</p>
                <p class="font-display text-3xl font-bold text-white"><?= $sisaKuota ?> <span class="text-sm font-normal font-sans text-[#e9e4c8]">sisa dari <?= (int) $kuotaBatas ?></span></p>
                <?php if ($kuotaBatas > 0): ?>
                    <div class="h-2 rounded-full bg-white/15 mt-2 overflow-hidden"><div class="h-full rounded-full bg-tiger" style="width: <?= min(100, (int) round($kuotaDipakai / $kuotaBatas * 100)) ?>%"></div></div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Daftar paket -->
    <section>
        <h2 class="font-display text-2xl font-bold mb-5">Pilih paket</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5 items-stretch">
            <?php foreach ($daftarPaket as $p): ?>
                <?php
                $aktif  = (int) $p['id_paket'] === $idAktif;
                $gratis = (float) $p['harga'] <= 0;
                $lanjut = $menunggu[(int) $p['id_paket']] ?? null;
                $unggulan = (int) $p['id_paket'] === $idUnggulan;
                ?>
                <article class="relative flex flex-col rounded-3xl p-7 <?= $unggulan ? 'bg-white border-2 border-primary-400 shadow-lg shadow-primary-600/10' : 'card' ?>">
                    <?php if ($unggulan): ?><span class="absolute -top-3 left-7 badge badge-solid"><?= ikon('bintang', 'w-3.5 h-3.5') ?> Paling lengkap</span><?php endif; ?>
                    <div class="flex items-start justify-between gap-3">
                        <h3 class="font-display text-xl font-bold"><?= e($p['nama_paket']) ?></h3>
                        <?php if ($aktif): ?><span class="badge badge-sky">Paket aktif</span><?php endif; ?>
                    </div>
                    <p class="mt-4 flex items-baseline gap-1.5">
                        <span class="font-display text-4xl font-bold <?= $gratis ? '' : 'text-primary-700' ?>"><?= $gratis ? 'Gratis' : e(rupiah($p['harga'])) ?></span>
                        <?php if (!$gratis): ?><span class="text-sm text-muted">/ <?= (int) $p['durasi_hari'] ?> hari</span><?php endif; ?>
                    </p>
                    <ul class="mt-5 space-y-2.5 text-sm flex-1">
                        <?php foreach ($manfaat($p) as $m): ?>
                            <li class="flex items-start gap-2.5"><span class="mt-0.5 w-5 h-5 shrink-0 rounded-full bg-primary-100 text-primary-700 flex items-center justify-center"><?= ikon('centang', 'w-3.5 h-3.5', '2.4') ?></span><?= e($m) ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <div class="mt-7">
                        <?php if ($gratis): ?>
                            <span class="btn btn-outline btn-block opacity-70 cursor-default"><?= $aktif ? 'Sedang dipakai' : 'Paket dasar' ?></span>
                        <?php elseif ($aktif && $berbayar): ?>
                            <span class="btn btn-outline btn-block opacity-70 cursor-default">Aktif sampai <?= e(tanggalId($paketAktif['berlaku_hingga'], false)) ?></span>
                        <?php elseif ($lanjut): ?>
                            <a href="<?= e(BASE_URL . '/murid/pembayaran/' . (int) $lanjut) ?>" class="btn btn-accent btn-block">Lanjutkan pembayaran</a>
                        <?php else: ?>
                            <a href="<?= e(BASE_URL . '/murid/checkout/' . (int) $p['id_paket']) ?>" class="btn btn-primary btn-block py-3">Pilih paket ini</a>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Riwayat -->
    <section>
        <h2 class="font-display text-2xl font-bold mb-4">Riwayat pembayaran</h2>
        <?php if (!$transaksi): ?>
            <p class="empty">Belum ada transaksi. Pembayaranmu akan tercatat di sini.</p>
        <?php else: ?>
            <div class="card overflow-x-auto">
                <table class="tbl">
                    <thead><tr><th>Paket</th><th>Metode</th><th>Nominal</th><th>Tanggal bayar</th><th>Status</th><th></th></tr></thead>
                    <tbody>
                        <?php foreach ($transaksi as $t): ?>
                            <tr>
                                <td class="font-semibold"><?= e($t['nama_paket']) ?></td>
                                <td class="text-muted"><?= e($t['metode_pembayaran']) ?></td>
                                <td><?= e(rupiah($t['nominal'])) ?></td>
                                <td class="text-muted"><?= $t['dibayar_pada'] ? e(tanggalId($t['dibayar_pada'])) : '-' ?></td>
                                <td><?= lencana($t['status_pembayaran'], $labelBayar[$t['status_pembayaran']] ?? $t['status_pembayaran']) ?></td>
                                <td class="text-right"><?php if ($t['status_pembayaran'] === 'MENUNGGU'): ?><a href="<?= e(BASE_URL . '/murid/pembayaran/' . (int) $t['id_transaksi']) ?>" class="btn btn-ghost btn-sm">Lanjutkan</a><?php endif; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</div>
<?php
$konten = ob_get_clean();
require APP_PATH . '/views/layouts/murid.php';
