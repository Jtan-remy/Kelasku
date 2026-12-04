<?php
/** Variabel: $video, $sumber, $poster */
$judulPemutar  = $video['judul_video'];
$sumberPemutar = $sumber;
$posterPemutar = $poster;
$tinggiMaks    = '74vh';
ob_start();
?>
<div class="space-y-6">
    <a href="<?= e(BASE_URL . '/murid/belajar?tab=video') ?>" class="inline-flex items-center gap-1 text-sm font-semibold text-primary-700 hover:underline"><?= ikon('kiri', 'w-4 h-4') ?> Kembali ke video</a>

    <div class="grid grid-cols-1 xl:grid-cols-[minmax(0,1fr)_22rem] gap-6 items-start">
        <div class="min-w-0">
            <?php if ($sumber['jenis'] === 'kosong'): ?>
                <p class="alert alert-err">Video ini belum dapat diputar. Silakan hubungi guru pembuatnya.</p>
            <?php else: ?>
                <?php require APP_PATH . '/views/partials/pemutar_video.php'; ?>
            <?php endif; ?>
        </div>

        <aside class="space-y-5">
            <section class="card p-5">
                <div class="flex flex-wrap gap-1.5">
                    <span class="badge <?= e(warnaMapel($video['mata_pelajaran'])) ?>"><?= e($video['mata_pelajaran']) ?></span>
                    <span class="chip">Kelas <?= e($video['kelas']) ?></span>
                    <?php if ((int) $video['durasi_menit'] > 0): ?><span class="chip"><?= (int) $video['durasi_menit'] ?> menit</span><?php endif; ?>
                </div>
                <h1 class="font-display text-2xl font-bold mt-3 leading-tight"><?= e($video['judul_video']) ?></h1>
                <p class="text-sm text-muted mt-1"><?= e($video['topik']) ?> &bull; oleh <?= e($video['nama_guru']) ?></p>
                <?php if (!empty($video['deskripsi'])): ?>
                    <p class="text-sm mt-4 whitespace-pre-line leading-relaxed"><?= e($video['deskripsi']) ?></p>
                <?php endif; ?>
            </section>

            <?php if (!empty($video['id_pendamping'])): ?>
                <section class="card p-5 border-primary-300 bg-primary-50/50">
                    <p class="text-xs font-semibold text-primary-700">Latihan pendamping</p>
                    <p class="font-display font-bold mt-1"><?= e($video['judul_pendamping']) ?></p>
                    <a href="<?= e(BASE_URL . '/murid/kerjakan-latihan/' . (int) $video['id_pendamping']) ?>" class="btn btn-primary btn-block mt-4">Kerjakan sekarang <?= ikon('kanan', 'w-4 h-4') ?></a>
                </section>
            <?php endif; ?>
        </aside>
    </div>
</div>
<?php
$konten = ob_get_clean();
require APP_PATH . '/views/layouts/murid.php';
