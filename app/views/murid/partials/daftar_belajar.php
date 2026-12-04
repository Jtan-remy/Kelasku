<?php
/**
 * Potongan daftar hasil Belajar (dipakai halaman penuh dan pencarian realtime).
 * Variabel: $tab ('latihan'|'video'), $filter, $daftarLatihan, $daftarVideo
 */
$jumlah = $tab === 'latihan' ? count($daftarLatihan) : count($daftarVideo);
$adaFilter = ($filter['q'] ?? '') !== '' || ($filter['mapel'] ?? '') !== '' || ($filter['kelas'] ?? '') !== '';
?>
<p class="text-sm text-muted mb-4" role="status">
    <strong class="text-ink"><?= (int) $jumlah ?></strong> <?= $tab === 'latihan' ? 'latihan soal' : 'video belajar' ?> ditemukan<?= ($filter['q'] ?? '') !== '' ? ' untuk &ldquo;' . e($filter['q']) . '&rdquo;' : '' ?>
</p>

<?php if ($jumlah === 0): ?>
    <div class="empty">
        <?= ikon('cari', 'w-8 h-8 mx-auto mb-2 text-primary-400') ?>
        <p class="font-semibold text-ink">Belum ada yang cocok</p>
        <p class="mt-1"><?= $adaFilter ? 'Coba kata kunci lain atau longgarkan filter mata pelajaran dan kelas.' : 'Konten akan muncul di sini setelah diterbitkan oleh guru.' ?></p>
    </div>

<?php elseif ($tab === 'latihan'): ?>
    <ul class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
        <?php foreach ($daftarLatihan as $l): ?>
            <li class="card p-5 flex flex-col hover:border-primary-300 hover:shadow-md transition">
                <div class="flex items-start gap-3">
                    <span class="arch w-12 h-14 shrink-0 flex items-end justify-center pb-2 <?= e(warnaMapel($l['mata_pelajaran'])) ?>"><?= ikon('latihan', 'w-6 h-6') ?></span>
                    <div class="min-w-0">
                        <h3 class="font-display font-bold leading-snug"><?= e($l['judul_latihan']) ?></h3>
                        <p class="text-xs text-muted mt-1"><?= e($l['mata_pelajaran']) ?> &bull; Kelas <?= e($l['kelas']) ?> &bull; <?= e($l['topik']) ?></p>
                    </div>
                </div>
                <div class="mt-4 flex flex-wrap items-center gap-1.5 text-xs">
                    <span class="chip"><?= (int) $l['jumlah_soal'] ?> soal</span>
                    <span class="chip"><?= (int) $l['durasi_menit'] ?> menit</span>
                    <?php if ($l['skor_terbaik'] !== null): ?><span class="badge badge-sky">Skor terbaik <?= (int) round((float) $l['skor_terbaik']) ?></span><?php endif; ?>
                </div>
                <div class="flex-1"></div>
                <div class="mt-5 pt-4 border-t border-line flex items-center justify-between gap-3">
                    <span class="text-xs text-muted truncate">Oleh <?= e($l['nama_guru']) ?></span>
                    <a href="<?= e(BASE_URL . '/murid/kerjakan-latihan/' . (int) $l['id_latihan']) ?>" class="btn btn-primary btn-sm shrink-0">
                        <?= $l['skor_terbaik'] !== null ? 'Ulangi' : 'Kerjakan' ?> <?= ikon('kanan', 'w-4 h-4') ?>
                    </a>
                </div>
            </li>
        <?php endforeach; ?>
    </ul>

<?php else: ?>
    <ul class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
        <?php foreach ($daftarVideo as $v): ?>
            <?php $poster = KontenModel::posterVideo($v); ?>
            <li class="card overflow-hidden flex flex-col hover:border-primary-300 hover:shadow-md transition">
                <a href="<?= e(BASE_URL . '/murid/video/' . (int) $v['id_video']) ?>" class="relative aspect-video bg-gradient-to-br from-sea-100 to-primary-200 text-primary-600 flex items-center justify-center">
                    <?php if ($poster !== ''): ?>
                        <img src="<?= e($poster) ?>" alt="" loading="lazy" class="absolute inset-0 w-full h-full object-cover">
                    <?php endif; ?>
                    <span class="relative w-12 h-12 rounded-full bg-white/90 text-primary-700 flex items-center justify-center shadow"><?= ikon('putar', 'w-5 h-5 ml-0.5') ?></span>
                    <?php if ((int) $v['durasi_menit'] > 0): ?>
                        <span class="absolute bottom-2 right-2 rounded-md bg-ink/80 text-white text-[11px] font-semibold px-2 py-0.5"><?= (int) $v['durasi_menit'] ?> mnt</span>
                    <?php endif; ?>
                </a>
                <div class="p-4 flex flex-col flex-1">
                    <h3 class="font-display font-bold leading-snug"><?= e($v['judul_video']) ?></h3>
                    <p class="text-xs text-muted mt-1"><?= e($v['mata_pelajaran']) ?> &bull; Kelas <?= e($v['kelas']) ?> &bull; <?= e($v['topik']) ?></p>
                    <div class="mt-auto pt-4 flex items-center justify-between gap-3">
                        <span class="text-xs text-muted truncate">Oleh <?= e($v['nama_guru']) ?></span>
                        <a href="<?= e(BASE_URL . '/murid/video/' . (int) $v['id_video']) ?>" class="btn btn-outline btn-sm shrink-0">Tonton</a>
                    </div>
                </div>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
