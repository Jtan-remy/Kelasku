<?php
/** Variabel: $paket, $metode (nama => info), $aktif, $csrf */
$kelompok = [
    'va'      => ['Transfer Virtual Account', 'Nomor VA dibuat otomatis setelah kamu memilih.'],
    'ewallet' => ['Dompet digital', 'Bayar lewat aplikasi dompet digital favoritmu.'],
    'qris'    => ['QRIS', 'Satu kode untuk semua aplikasi pembayaran.'],
];
ob_start();
?>
<div class="max-w-5xl mx-auto space-y-6">
    <a href="<?= e(BASE_URL . '/murid/langganan') ?>" class="inline-flex items-center gap-1 text-sm font-semibold text-primary-700 hover:underline"><?= ikon('kiri', 'w-4 h-4') ?> Kembali ke paket</a>
    <header>
        <h1 class="font-display text-3xl font-bold">Checkout</h1>
        <p class="text-muted mt-1">Pilih metode pembayaran, lalu lanjutkan untuk melihat instruksinya.</p>
    </header>

    <form method="POST" action="<?= e(BASE_URL . '/murid/checkout/' . (int) $paket['id_paket']) ?>" class="grid grid-cols-1 lg:grid-cols-[minmax(0,1fr)_21rem] gap-6 items-start" data-lock>
        <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">

        <div class="space-y-5">
            <?php foreach ($kelompok as $jenis => [$judul, $ket]): ?>
                <fieldset class="card p-5">
                    <legend class="sr-only"><?= e($judul) ?></legend>
                    <h2 class="font-display text-lg font-bold"><?= e($judul) ?></h2>
                    <p class="text-xs text-muted mb-3"><?= e($ket) ?></p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <?php foreach ($metode as $nama => $info): ?>
                            <?php if ($info['jenis'] !== $jenis) { continue; } ?>
                            <label class="cursor-pointer">
                                <input type="radio" name="metode" value="<?= e($nama) ?>" required class="peer sr-only">
                                <span class="flex items-center gap-3 rounded-xl border border-line-strong bg-white px-4 py-3 text-sm font-semibold transition hover:border-primary-300
                                             peer-checked:border-primary-600 peer-checked:bg-primary-50 peer-checked:ring-2 peer-checked:ring-primary-400/40 peer-focus-visible:ring-2 peer-focus-visible:ring-primary-400">
                                    <span class="w-9 h-9 shrink-0 rounded-lg bg-sea-100 text-primary-700 flex items-center justify-center"><?= ikon('langganan', 'w-5 h-5') ?></span>
                                    <?= e($nama) ?>
                                </span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </fieldset>
            <?php endforeach; ?>
        </div>

        <aside class="card p-6 lg:sticky lg:top-24">
            <h2 class="font-display text-lg font-bold">Ringkasan pesanan</h2>
            <dl class="mt-4 space-y-3 text-sm">
                <div class="flex justify-between gap-4"><dt class="text-muted">Paket</dt><dd class="font-semibold text-right"><?= e($paket['nama_paket']) ?></dd></div>
                <div class="flex justify-between gap-4"><dt class="text-muted">Masa aktif</dt><dd class="font-semibold"><?= (int) $paket['durasi_hari'] ?> hari</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-muted">Sesi Study Buddy</dt><dd class="font-semibold"><?= (int) $paket['batas_pendampingan_mingguan'] ?> / minggu</dd></div>
                <?php if ($aktif['berbayar']): ?>
                    <div class="alert alert-info !text-xs"><?= ikon('info', 'w-4 h-4 shrink-0 mt-px') ?><span>Kamu masih punya <?= e($aktif['paket']['nama_paket']) ?> sampai <?= e(tanggalId($aktif['berlaku_hingga'])) ?>. Paket dengan kuota terbesar yang akan dipakai.</span></div>
                <?php endif; ?>
            </dl>
            <div class="border-t border-line mt-5 pt-5 flex items-baseline justify-between">
                <span class="text-sm text-muted">Total</span>
                <span class="font-display text-3xl font-bold text-primary-700"><?= e(rupiah($paket['harga'])) ?></span>
            </div>
            <button type="submit" class="btn btn-primary btn-block py-3 mt-5" data-lock-text="Memproses...">Lanjut ke pembayaran</button>
            <p class="hint text-center">Kamu belum dikenai biaya sampai menyelesaikan langkah berikutnya.</p>
        </aside>
    </form>
</div>
<?php
$konten = ob_get_clean();
require APP_PATH . '/views/layouts/murid.php';
