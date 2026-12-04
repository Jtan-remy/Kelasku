<?php
/** Variabel: $profil, $streak, $ringkasan, $mapel, $latihanBaru, $videoBaru, $berikutnya, $paketAktif */
$namaDepan = explode(' ', trim((string) $profil['nama_lengkap']))[0] ?? '';
$rata = (int) round($ringkasan['rata_skor']);
$labelStatus = ['MENUNGGU' => 'Menunggu konfirmasi', 'DITERIMA' => 'Diterima'];
ob_start();
?>
<div class="space-y-8">

    <!-- Hero + pencarian realtime -->
    <section class="relative rounded-3xl auth-hero text-white">
        <div class="absolute inset-0 overflow-hidden rounded-3xl pointer-events-none" aria-hidden="true">
            <div class="hidden md:block absolute -right-4 -bottom-10 w-[21rem] lg:w-[24rem] opacity-95"><?php require APP_PATH . '/views/auth/_ilustrasi.php'; ?></div>
        </div>
        <div class="relative px-6 py-8 sm:px-10 sm:py-10 lg:py-12 md:max-w-[62%]">
            <p class="inline-flex items-center gap-2 rounded-full bg-white/15 px-3 py-1 text-xs font-semibold">
                <?= ikon('api', 'w-4 h-4 text-tiger') ?> Streak <?= (int) $streak ?> hari
            </p>
            <h1 class="font-display text-3xl sm:text-4xl font-bold mt-4 leading-tight">Halo, <?= e($namaDepan) ?>! Mau belajar apa hari ini?</h1>
            <p class="mt-2 text-white/85 text-sm sm:text-base">Cari latihan soal atau video dari guru, hasilnya muncul saat kamu mengetik.</p>

            <form method="GET" action="<?= e(BASE_URL . '/murid/belajar') ?>" id="formCariBeranda" class="relative mt-6 max-w-xl" role="search">
                <label for="cariBeranda" class="sr-only">Cari latihan atau video</label>
                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-primary-600 pointer-events-none"><?= ikon('cari', 'w-5 h-5') ?></span>
                <input type="search" id="cariBeranda" name="q" maxlength="100" autocomplete="off"
                       placeholder="Cari topik, mata pelajaran, atau nama guru..."
                       data-live-search data-live-mode="dropdown" data-live-url="<?= e(BASE_URL . '/murid/cari') ?>" data-live-target="hasilCariBeranda"
                       class="w-full rounded-2xl border-0 bg-white pl-12 pr-4 py-3.5 text-sm text-ink shadow-lg shadow-primary-700/20 placeholder:text-muted focus:outline-none focus:ring-4 focus:ring-white/40">
                <div id="hasilCariBeranda" class="live-panel hidden text-ink" role="region" aria-label="Hasil pencarian"></div>
            </form>
        </div>
    </section>

    <div class="grid grid-cols-1 xl:grid-cols-[minmax(0,1fr)_21rem] gap-8 items-start">
        <div class="space-y-8 min-w-0">

            <!-- Mata pelajaran -->
            <section>
                <div class="flex items-baseline justify-between mb-4">
                    <h2 class="font-display text-xl font-bold">Mata pelajaran</h2>
                    <a href="<?= e(BASE_URL . '/murid/belajar') ?>" class="text-sm font-semibold text-primary-700 hover:underline">Lihat semua</a>
                </div>
                <?php if (!$mapel): ?>
                    <p class="empty">Belum ada materi yang terbit.</p>
                <?php else: ?>
                    <ul class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                        <?php foreach (array_slice($mapel, 0, 8) as $m): ?>
                            <li>
                                <a href="<?= e(BASE_URL . '/murid/belajar?mapel=' . urlencode($m)) ?>"
                                   class="card flex flex-col items-center gap-3 px-4 py-5 hover:border-primary-300 hover:shadow-md transition">
                                    <span class="arch w-14 h-16 flex items-end justify-center pb-2 font-display text-2xl font-bold <?= e(warnaMapel($m)) ?>"><?= e(inisial($m)) ?></span>
                                    <span class="text-sm font-semibold text-center leading-tight"><?= e($m) ?></span>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </section>

            <!-- Latihan terbaru -->
            <section>
                <div class="flex items-baseline justify-between mb-4">
                    <h2 class="font-display text-xl font-bold">Latihan terbaru</h2>
                    <a href="<?= e(BASE_URL . '/murid/belajar?tab=latihan') ?>" class="text-sm font-semibold text-primary-700 hover:underline">Lihat semua</a>
                </div>
                <?php if (!$latihanBaru): ?>
                    <p class="empty">Belum ada latihan.</p>
                <?php else: ?>
                    <ul class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <?php foreach ($latihanBaru as $l): ?>
                            <li>
                                <a href="<?= e(BASE_URL . '/murid/kerjakan-latihan/' . (int) $l['id_latihan']) ?>" class="card h-full block p-5 hover:border-primary-300 hover:shadow-md transition">
                                    <span class="inline-flex w-10 h-11 arch-sm items-end justify-center pb-1.5 <?= e(warnaMapel($l['mata_pelajaran'])) ?>"><?= ikon('latihan', 'w-5 h-5') ?></span>
                                    <p class="font-display font-bold leading-snug mt-3"><?= e($l['judul_latihan']) ?></p>
                                    <p class="text-xs text-muted mt-1"><?= e($l['mata_pelajaran']) ?> &bull; Kelas <?= e($l['kelas']) ?></p>
                                    <p class="text-xs text-muted mt-3"><?= (int) $l['jumlah_soal'] ?> soal &bull; <?= (int) $l['durasi_menit'] ?> menit</p>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </section>

            <!-- Video terbaru -->
            <section>
                <div class="flex items-baseline justify-between mb-4">
                    <h2 class="font-display text-xl font-bold">Video belajar</h2>
                    <a href="<?= e(BASE_URL . '/murid/belajar?tab=video') ?>" class="text-sm font-semibold text-primary-700 hover:underline">Lihat semua</a>
                </div>
                <?php if (!$videoBaru): ?>
                    <p class="empty">Belum ada video.</p>
                <?php else: ?>
                    <ul class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <?php foreach ($videoBaru as $v): ?>
                            <?php $poster = KontenModel::posterVideo($v); ?>
                            <li>
                                <a href="<?= e(BASE_URL . '/murid/video/' . (int) $v['id_video']) ?>" class="card h-full block overflow-hidden hover:border-primary-300 hover:shadow-md transition">
                                    <div class="relative aspect-video bg-gradient-to-br from-sea-100 to-primary-200 flex items-center justify-center">
                                        <?php if ($poster !== ''): ?><img src="<?= e($poster) ?>" alt="" loading="lazy" class="absolute inset-0 w-full h-full object-cover"><?php endif; ?>
                                        <span class="relative w-11 h-11 rounded-full bg-white/90 text-primary-700 flex items-center justify-center shadow"><?= ikon('putar', 'w-5 h-5 ml-0.5') ?></span>
                                    </div>
                                    <div class="p-4">
                                        <p class="font-display font-bold leading-snug"><?= e($v['judul_video']) ?></p>
                                        <p class="text-xs text-muted mt-1"><?= e($v['nama_guru']) ?> &bull; <?= e($v['mata_pelajaran']) ?><?= (int) $v['durasi_menit'] > 0 ? ' &bull; ' . (int) $v['durasi_menit'] . ' mnt' : '' ?></p>
                                    </div>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </section>
        </div>

        <!-- Kolom samping -->
        <aside class="space-y-5 xl:sticky xl:top-24">
            <section class="card p-5">
                <h2 class="font-display text-lg font-bold mb-4">Ringkasan belajar</h2>
                <dl class="grid grid-cols-3 text-center divide-x divide-line">
                    <div><dd class="font-display text-3xl font-bold text-primary-700"><?= (int) $ringkasan['latihan_selesai'] ?></dd><dt class="text-[11px] text-muted mt-0.5">Latihan selesai</dt></div>
                    <div><dd class="font-display text-3xl font-bold text-primary-700"><?= $ringkasan['latihan_selesai'] > 0 ? $rata : '-' ?></dd><dt class="text-[11px] text-muted mt-0.5">Rata-rata skor</dt></div>
                    <div><dd class="font-display text-3xl font-bold text-tiger-600"><?= (int) $streak ?></dd><dt class="text-[11px] text-muted mt-0.5">Hari beruntun</dt></div>
                </dl>
            </section>

            <section class="card p-5">
                <h2 class="font-display text-lg font-bold mb-3">Pendampingan berikutnya</h2>
                <?php if ($berikutnya): ?>
                    <a href="<?= e(BASE_URL . '/murid/study-buddy') ?>" class="block rounded-xl bg-sea-50 border border-line p-4 hover:border-primary-300">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <p class="font-semibold truncate"><?= e($berikutnya['nama_buddy']) ?></p>
                                <p class="text-xs text-muted mt-0.5"><?= e($berikutnya['topik_pendampingan']) ?></p>
                            </div>
                            <?= lencana($berikutnya['status'], $labelStatus[$berikutnya['status']] ?? $berikutnya['status']) ?>
                        </div>
                        <p class="text-sm mt-3 flex items-center gap-2"><?= ikon('kalender', 'w-4 h-4 text-primary-600') ?><?= e(tanggalId($berikutnya['tanggal_pendampingan'], false)) ?> &bull; <?= e($berikutnya['slot_waktu']) ?></p>
                    </a>
                <?php else: ?>
                    <p class="text-sm text-muted">Belum ada jadwal. Ceritakan kebutuhanmu ke Study Buddy dan atur sesi pertamamu.</p>
                    <a href="<?= e(BASE_URL . '/murid/study-buddy') ?>" class="btn btn-outline btn-sm mt-3">Cari Study Buddy</a>
                <?php endif; ?>
            </section>

            <?php if (!$paketAktif['berbayar']): ?>
                <section class="rounded-2xl p-5 bg-olive text-[#f3efdc] relative overflow-hidden">
                    <span class="absolute -right-5 -top-5 w-24 h-24 rounded-full bg-tiger/30" aria-hidden="true"></span>
                    <p class="relative text-xs font-semibold text-tiger flex items-center gap-1.5"><?= ikon('bintang', 'w-4 h-4') ?> Paket Intensif</p>
                    <p class="relative font-display text-lg font-bold text-white mt-1">Lebih banyak sesi Study Buddy tiap minggu</p>
                    <a href="<?= e(BASE_URL . '/murid/langganan') ?>" class="relative btn btn-accent btn-sm mt-4">Lihat paket</a>
                </section>
            <?php endif; ?>
        </aside>
    </div>
</div>
<?php
$konten = ob_get_clean();
require APP_PATH . '/views/layouts/murid.php';
