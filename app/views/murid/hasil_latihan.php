<?php
/** Variabel: $riwayat, $tinjauan (array|null) */
$skor  = (int) round((float) $riwayat['skor']);
$benar = (int) $riwayat['jumlah_benar'];
$total = (int) $riwayat['total_soal'];
$pesan = $skor >= 80 ? 'Kerja bagus! Pertahankan ya.' : ($skor >= 60 ? 'Lumayan. Terus berlatih agar makin mantap.' : 'Jangan menyerah. Pelajari pembahasannya lalu coba lagi.');
$keliling = 2 * M_PI * 52;
$warnaCincin = $skor >= 80 ? '#2d74bd' : ($skor >= 60 ? '#4d96de' : '#e49859');
ob_start();
?>
<div class="grid grid-cols-1 lg:grid-cols-[22rem_minmax(0,1fr)] gap-6 items-start">

    <aside class="space-y-4 lg:sticky lg:top-24">
        <section class="card p-7 text-center">
            <p class="text-sm text-muted"><?= e($riwayat['mata_pelajaran']) ?> &bull; Kelas <?= e($riwayat['kelas']) ?></p>
            <h1 class="font-display text-xl font-bold mt-1 leading-snug"><?= e($riwayat['judul_latihan']) ?></h1>

            <div class="relative mx-auto w-40 h-40 mt-6">
                <svg viewBox="0 0 120 120" class="w-full h-full -rotate-90" aria-hidden="true">
                    <circle cx="60" cy="60" r="52" fill="none" stroke="#e8f0f4" stroke-width="11"/>
                    <circle cx="60" cy="60" r="52" fill="none" stroke="<?= e($warnaCincin) ?>" stroke-width="11" stroke-linecap="round"
                            stroke-dasharray="<?= round($keliling * $skor / 100, 2) ?> <?= round($keliling, 2) ?>"/>
                </svg>
                <div class="absolute inset-0 flex flex-col items-center justify-center">
                    <span class="font-display text-5xl font-bold leading-none"><?= $skor ?></span>
                    <span class="text-xs text-muted mt-1">dari 100</span>
                </div>
            </div>
            <p class="font-semibold mt-5"><?= $benar ?> dari <?= $total ?> soal benar</p>
            <p class="text-sm text-muted mt-1"><?= e($pesan) ?></p>

            <div class="grid grid-cols-2 gap-3 mt-6">
                <a href="<?= e(BASE_URL . '/murid/belajar') ?>" class="btn btn-outline">Kembali belajar</a>
                <a href="<?= e(BASE_URL . '/murid/kerjakan-latihan/' . (int) $riwayat['id_latihan']) ?>" class="btn btn-primary">Kerjakan lagi</a>
            </div>
        </section>
    </aside>

    <div class="min-w-0">
        <?php if ($tinjauan): ?>
            <h2 class="font-display text-2xl font-bold mb-4">Pembahasan</h2>
            <div class="space-y-4">
                <?php foreach ($tinjauan as $i => $t): ?>
                    <?php $status = $t['jawaban'] === '' ? 'Tidak dijawab' : ($t['jawaban'] === $t['kunci'] ? 'Benar' : 'Salah'); ?>
                    <article class="card p-5 sm:p-6">
                        <div class="flex items-center justify-between gap-3">
                            <span class="text-sm font-semibold text-muted">Soal <?= $i + 1 ?></span>
                            <span class="badge <?= $status === 'Benar' ? 'badge-solid' : ($status === 'Salah' ? 'badge-tiger' : 'badge-mute') ?>"><?= e($status) ?></span>
                        </div>
                        <p class="font-display text-lg font-bold leading-snug mt-2 whitespace-pre-line"><?= e($t['pertanyaan']) ?></p>
                        <ul class="mt-4 space-y-2 text-sm">
                            <?php foreach ($t['opsi'] as $huruf => $teks): ?>
                                <?php
                                $kunci = $huruf === $t['kunci'];
                                $pilihan = $huruf === $t['jawaban'];
                                $kelasOpsi = $kunci ? 'border-primary-600 bg-primary-50' : ($pilihan ? 'border-tiger bg-tiger-100/60' : 'border-line');
                                ?>
                                <li class="flex items-start justify-between gap-3 rounded-xl border px-4 py-2.5 <?= $kelasOpsi ?>">
                                    <span><span class="font-semibold"><?= e($huruf) ?>.</span> <?= e($teks) ?></span>
                                    <span class="shrink-0 text-xs font-semibold <?= $kunci ? 'text-primary-700' : 'text-tiger-600' ?>">
                                        <?= $kunci ? 'Kunci' : '' ?><?= $kunci && $pilihan ? ' &bull; ' : '' ?><?= $pilihan ? 'Jawabanmu' : '' ?>
                                    </span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                        <div class="mt-4 rounded-xl bg-sea-50 border border-line p-4">
                            <p class="text-xs font-semibold text-primary-700">Pembahasan</p>
                            <p class="text-sm mt-1 whitespace-pre-line leading-relaxed"><?= e($t['pembahasan'] !== '' ? $t['pembahasan'] : 'Belum ada pembahasan.') ?></p>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty">Pembahasan hanya ditampilkan tepat setelah kamu menyelesaikan latihan. Kerjakan lagi untuk melihatnya.</div>
        <?php endif; ?>
    </div>
</div>
<?php
$konten = ob_get_clean();
require APP_PATH . '/views/layouts/murid.php';
