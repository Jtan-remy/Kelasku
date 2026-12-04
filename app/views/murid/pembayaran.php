<?php
/** Variabel: $transaksi, $jenisBayar, $nomorVa, $simulasi, $csrf */
$status = $transaksi['status_pembayaran'];
$aksiUrl = e(BASE_URL . '/murid/selesaikan-pembayaran/' . (int) $transaksi['id_transaksi']);
$langkah = [
    'va'      => ['Buka aplikasi mobile banking atau ATM ' . $transaksi['metode_pembayaran'] . '.', 'Pilih menu transfer / pembayaran Virtual Account.', 'Masukkan nomor VA di atas dan pastikan nominalnya sesuai.', 'Konfirmasi pembayaran, lalu kembali ke halaman ini.'],
    'ewallet' => ['Buka aplikasi ' . $transaksi['metode_pembayaran'] . ' di ponselmu.', 'Pilih menu bayar dan masukkan nomor tagihan di atas.', 'Periksa nominal, lalu konfirmasi dengan PIN.', 'Kembali ke halaman ini untuk melihat status.'],
    'qris'    => ['Buka aplikasi pembayaran yang mendukung QRIS.', 'Pindai kode QR di atas.', 'Periksa nominal, lalu konfirmasi pembayaran.', 'Kembali ke halaman ini untuk melihat status.'],
][$jenisBayar] ?? [];
$labelStatus = ['MENUNGGU' => 'Menunggu pembayaran', 'BERHASIL' => 'Pembayaran berhasil', 'GAGAL' => 'Dibatalkan'];
ob_start();
?>
<div class="max-w-3xl mx-auto space-y-6">
    <a href="<?= e(BASE_URL . '/murid/langganan') ?>" class="inline-flex items-center gap-1 text-sm font-semibold text-primary-700 hover:underline"><?= ikon('kiri', 'w-4 h-4') ?> Kembali ke langganan</a>

    <div class="card p-7 sm:p-9">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <p class="text-sm text-muted">Tagihan #<?= str_pad((string) (int) $transaksi['id_transaksi'], 5, '0', STR_PAD_LEFT) ?></p>
                <h1 class="font-display text-3xl font-bold mt-0.5"><?= e($transaksi['nama_paket']) ?></h1>
            </div>
            <?= lencana($status, $labelStatus[$status] ?? $status) ?>
        </div>

        <div class="mt-6 rounded-2xl bg-sea-50 border border-line p-5 flex flex-wrap items-center justify-between gap-3">
            <span class="text-sm text-muted">Total pembayaran</span>
            <span class="font-display text-4xl font-bold text-primary-700"><?= e(rupiah($transaksi['nominal'])) ?></span>
        </div>

        <?php if ($status === 'MENUNGGU'): ?>
            <h2 class="font-display text-lg font-bold mt-8"><?= e($transaksi['metode_pembayaran']) ?></h2>

            <?php if ($jenisBayar === 'qris'): ?>
                <div class="mt-4 flex flex-col items-center gap-2">
                    <svg viewBox="0 0 21 21" class="w-44 h-44 rounded-xl border border-line bg-white p-3" shape-rendering="crispEdges" role="img" aria-label="Kode QR contoh">
                        <?php
                        // Pola contoh deterministik (bukan QRIS sungguhan)
                        mt_srand((int) $transaksi['id_transaksi']);
                        for ($y = 0; $y < 21; $y++) {
                            for ($x = 0; $x < 21; $x++) {
                                $penanda = ($x < 7 && $y < 7) || ($x > 13 && $y < 7) || ($x < 7 && $y > 13);
                                $isi = $penanda ? (($x % 6 === 0 || $y % 6 === 0 || ($x % 6 > 1 && $x % 6 < 5 && $y % 6 > 1 && $y % 6 < 5)) ? 1 : 0) : (mt_rand(0, 100) > 52 ? 1 : 0);
                                if ($isi) { echo '<rect x="' . $x . '" y="' . $y . '" width="1" height="1" fill="#2b2a12"/>'; }
                            }
                        }
                        ?>
                    </svg>
                    <p class="hint">Kode QR contoh untuk simulasi.</p>
                </div>
            <?php else: ?>
                <div class="mt-4 rounded-2xl border border-dashed border-primary-400 bg-primary-50/50 p-5">
                    <p class="text-xs text-muted"><?= $jenisBayar === 'va' ? 'Nomor Virtual Account' : 'Nomor tagihan' ?></p>
                    <p class="font-display text-3xl font-bold tracking-wider tabular-nums mt-1 break-all" id="nomorBayar"><?= e($nomorVa) ?></p>
                    <button type="button" class="btn btn-outline btn-sm mt-3" id="salinNomor" data-nomor="<?= e($nomorVa) ?>">Salin nomor</button>
                </div>
            <?php endif; ?>

            <ol class="mt-6 space-y-2.5 text-sm">
                <?php foreach ($langkah as $i => $l): ?>
                    <li class="flex gap-3"><span class="w-6 h-6 shrink-0 rounded-full bg-primary-100 text-primary-700 text-xs font-bold flex items-center justify-center"><?= $i + 1 ?></span><span class="pt-0.5"><?= e($l) ?></span></li>
                <?php endforeach; ?>
            </ol>

            <?php if ($simulasi): ?>
                <div class="alert alert-info mt-7"><?= ikon('info', 'w-5 h-5 shrink-0 mt-px') ?><span><strong>Mode simulasi.</strong> Belum terhubung ke payment gateway, jadi tidak ada uang sungguhan yang berpindah. Tekan tombol di bawah untuk menyelesaikan pembayaran dan mengaktifkan paket.</span></div>
                <div class="mt-5 flex flex-wrap gap-3">
                    <form method="POST" action="<?= $aksiUrl ?>" data-lock class="flex-1 min-w-[14rem]">
                        <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
                        <input type="hidden" name="aksi" value="bayar">
                        <button type="submit" class="btn btn-primary btn-block py-3" data-lock-text="Memproses...">Simulasikan pembayaran berhasil</button>
                    </form>
                    <form method="POST" action="<?= $aksiUrl ?>" onsubmit="return confirm('Batalkan pembayaran ini?');">
                        <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
                        <input type="hidden" name="aksi" value="batal">
                        <button type="submit" class="btn btn-outline py-3">Batalkan</button>
                    </form>
                </div>
            <?php else: ?>
                <p class="hint mt-6">Status akan diperbarui otomatis setelah pembayaran terkonfirmasi.</p>
                <form method="POST" action="<?= $aksiUrl ?>" onsubmit="return confirm('Batalkan pembayaran ini?');" class="mt-4">
                    <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
                    <input type="hidden" name="aksi" value="batal">
                    <button type="submit" class="btn btn-outline">Batalkan pembayaran</button>
                </form>
            <?php endif; ?>

        <?php elseif ($status === 'BERHASIL'): ?>
            <div class="alert alert-ok mt-7"><?= ikon('centang', 'w-5 h-5 shrink-0 mt-px') ?><span>Pembayaran diterima<?= $transaksi['dibayar_pada'] ? ' pada ' . e(tanggalId($transaksi['dibayar_pada'])) : '' ?>. Paketmu aktif selama <?= (int) $transaksi['durasi_hari'] ?> hari.</span></div>
            <a href="<?= e(BASE_URL . '/murid/study-buddy') ?>" class="btn btn-primary mt-5">Atur sesi Study Buddy</a>
        <?php else: ?>
            <div class="alert alert-err mt-7"><?= ikon('info', 'w-5 h-5 shrink-0 mt-px') ?><span>Pembayaran ini dibatalkan dan tidak dikenai biaya. Kamu bisa membuat pesanan baru kapan saja.</span></div>
            <a href="<?= e(BASE_URL . '/murid/checkout/' . (int) $transaksi['id_paket']) ?>" class="btn btn-primary mt-5">Pesan lagi</a>
        <?php endif; ?>
    </div>
</div>

<script>
(function () {
    var tombol = document.getElementById('salinNomor');
    if (!tombol) { return; }
    tombol.addEventListener('click', function () {
        var nomor = tombol.getAttribute('data-nomor');
        var selesai = function () { tombol.textContent = 'Tersalin'; setTimeout(function () { tombol.textContent = 'Salin nomor'; }, 1800); };
        if (navigator.clipboard && navigator.clipboard.writeText) { navigator.clipboard.writeText(nomor).then(selesai); }
        else { var r = document.createRange(); r.selectNodeContents(document.getElementById('nomorBayar')); var s = window.getSelection(); s.removeAllRanges(); s.addRange(r); selesai(); }
    });
})();
</script>
<?php
$konten = ob_get_clean();
require APP_PATH . '/views/layouts/murid.php';
