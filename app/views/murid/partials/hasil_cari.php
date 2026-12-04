<?php
/** Dropdown hasil pencarian cepat. Variabel: $q, $latihan, $video */
$semuaUrl = BASE_URL . '/murid/belajar?' . http_build_query(['q' => $q]);
?>
<?php if (!$latihan && !$video): ?>
    <div class="p-5 text-center text-sm text-muted">
        Tidak ada hasil untuk &ldquo;<strong class="text-ink"><?= e($q) ?></strong>&rdquo;.
        <p class="mt-1 text-xs">Coba nama mata pelajaran, topik, atau nama guru.</p>
    </div>
<?php else: ?>
    <div class="p-2">
        <?php if ($latihan): ?>
            <p class="px-3 pt-2 pb-1 text-xs font-semibold text-muted">Latihan soal</p>
            <ul>
                <?php foreach ($latihan as $l): ?>
                    <li>
                        <a href="<?= e(BASE_URL . '/murid/kerjakan-latihan/' . (int) $l['id_latihan']) ?>" class="flex items-center gap-3 rounded-xl px-3 py-2.5 hover:bg-primary-50 focus:bg-primary-50 focus:outline-none">
                            <span class="arch-sm w-8 h-9 shrink-0 flex items-end justify-center pb-1 <?= e(warnaMapel($l['mata_pelajaran'])) ?>"><?= ikon('latihan', 'w-4 h-4') ?></span>
                            <span class="min-w-0">
                                <span class="block text-sm font-semibold truncate"><?= e($l['judul_latihan']) ?></span>
                                <span class="block text-xs text-muted truncate"><?= e($l['mata_pelajaran']) ?> &bull; Kelas <?= e($l['kelas']) ?> &bull; <?= (int) $l['jumlah_soal'] ?> soal</span>
                            </span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
        <?php if ($video): ?>
            <p class="px-3 pt-3 pb-1 text-xs font-semibold text-muted">Video belajar</p>
            <ul>
                <?php foreach ($video as $v): ?>
                    <li>
                        <a href="<?= e(BASE_URL . '/murid/video/' . (int) $v['id_video']) ?>" class="flex items-center gap-3 rounded-xl px-3 py-2.5 hover:bg-primary-50 focus:bg-primary-50 focus:outline-none">
                            <span class="arch-sm w-8 h-9 shrink-0 flex items-end justify-center pb-1 bg-tiger-100 text-tiger-600"><?= ikon('video', 'w-4 h-4') ?></span>
                            <span class="min-w-0">
                                <span class="block text-sm font-semibold truncate"><?= e($v['judul_video']) ?></span>
                                <span class="block text-xs text-muted truncate"><?= e($v['mata_pelajaran']) ?> &bull; Kelas <?= e($v['kelas']) ?> &bull; <?= e($v['nama_guru']) ?></span>
                            </span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
    <a href="<?= e($semuaUrl) ?>" class="block border-t border-line px-5 py-3 text-sm font-semibold text-primary-700 hover:bg-sea-50 rounded-b-2xl">Lihat semua hasil <?= ikon('kanan', 'w-4 h-4 inline -mt-0.5') ?></a>
<?php endif; ?>
