<?php
$status = $detail['status'];
$hariId  = [1 => 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
$bulanId = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
$tglPanjang = function (string $t, bool $denganHari) use ($hariId, $bulanId): string {
    $ts = strtotime($t);
    $teks = (int) date('j', $ts) . ' ' . $bulanId[(int) date('n', $ts)] . ' ' . date('Y', $ts);
    return $denganHari ? $hariId[(int) date('N', $ts)] . ', ' . $teks : $teks;
};

$labelStatus = ['MENUNGGU' => 'Menunggu', 'DITERIMA' => 'Diterima', 'SELESAI' => 'Selesai', 'DITOLAK' => 'Ditolak'];
$pesanStatus = [
    'MENUNGGU' => 'Permintaan menunggu keputusan Anda. Baca pesan pengguna, lalu terima atau tolak.',
    'DITERIMA' => 'Permintaan diterima. Hubungi pengguna untuk mengonfirmasi sesi di layanan eksternal.',
    'SELESAI'  => 'Pendampingan ini sudah selesai.',
    'DITOLAK'  => 'Permintaan ini tidak dilanjutkan.',
];
$langkahSaatIni = ['MENUNGGU' => 1, 'DITERIMA' => 2, 'SELESAI' => 3, 'DITOLAK' => 1][$status] ?? 1;
$labelLangkah   = [1 => 'Permintaan masuk', 2 => 'Diterima / hubungi pengguna', 3 => 'Tandai selesai secara manual'];
$aksiUrl = e(BASE_URL . '/buddy/ubah-status/' . (int) $detail['id_permintaan']);
$kelasMurid = !empty($detail['jenjang_kelas']) ? 'Kelas ' . $detail['jenjang_kelas'] . ' &bull; ' : '';
ob_start();
?>
<div class="max-w-6xl space-y-4">
    <div>
        <div class="flex flex-wrap items-center gap-3 mt-1">
            <h1 class="font-display text-2xl sm:text-3xl font-bold">Detail pendampingan</h1>
            <?= lencana($status, $labelStatus[$status] ?? $status) ?>
        </div>
        <p class="text-sm text-muted mt-1"><?= e($pesanStatus[$status] ?? '') ?></p>
        <a href="<?= e(BASE_URL . '/buddy/permintaan') ?>" class="inline-block text-xs underline mt-2">&larr; Kembali ke permintaan</a>
    </div>

    <!-- Stepper 3 tahap -->
    <ol class="grid grid-cols-1 sm:grid-cols-3 gap-2 text-sm">
        <?php foreach ($labelLangkah as $no => $label): ?>
            <li class="rounded-lg border px-4 py-2.5 <?= $no <= $langkahSaatIni ? 'bg-primary-600 text-white border-primary-600' : 'bg-white text-muted border-line' ?>">
                <span class="font-bold mr-2"><?= str_pad((string) $no, 2, '0', STR_PAD_LEFT) ?></span><?= e($label) ?>
            </li>
        <?php endforeach; ?>
    </ol>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 items-start">
        <!-- Informasi permintaan -->
        <section class="lg:col-span-2 card p-5">
            <h2 class="font-display text-lg font-bold mb-3">Informasi permintaan</h2>
            <p class="text-lg font-bold"><?= e($detail['nama_murid']) ?></p>
            <p class="text-xs text-muted mt-0.5"><?= $kelasMurid ?>Permintaan <?= e($kode) ?> &bull; Masuk <?= e($tglPanjang($detail['dibuat_pada'], false)) ?></p>

            <p class="text-xs font-semibold mt-4 mb-1">Topik pendampingan</p>
            <span class="inline-block text-sm border border-line bg-sea-50 rounded-md px-3 py-1"><?= e($detail['topik_pendampingan']) ?></span>

            <p class="text-xs font-semibold mt-4 mb-1">Pesan dari pengguna</p>
            <div class="text-sm border border-line bg-sea-50 rounded-lg p-3 whitespace-pre-line"><?= e($detail['pesan_murid']) ?></div>
        </section>

        <!-- Jadwal & penghubung -->
        <section class="card p-5">
            <h2 class="font-display text-lg font-bold mb-3">Jadwal &amp; penghubung</h2>
            <p class="font-bold"><?= e($tglPanjang($detail['tanggal_pendampingan'], true)) ?></p>
            <p class="text-sm text-muted mt-0.5"><?= e($detail['slot_waktu']) ?><?= $durasi ? ' &bull; ' . (int) $durasi . ' menit' : '' ?></p>

            <div class="mt-4 space-y-2">
                <?php foreach ([['WhatsApp', $linkWa], ['Google Meet', $linkMeet]] as [$nama, $url]): ?>
                    <?php if ($status === 'DITERIMA' && $url): ?>
                        <a href="<?= e($url) ?>" target="_blank" rel="noopener noreferrer"
                           class="btn btn-primary btn-block"><?= e($nama) ?> &#8599;</a>
                    <?php else: ?>
                        <span class="btn btn-outline btn-block opacity-60 cursor-not-allowed"
                              title="<?= $status === 'DITERIMA' ? 'Tautan belum diatur di Profil &amp; layanan' : 'Tersedia setelah permintaan diterima' ?>"><?= e($nama) ?> &#8599;</span>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
            <?php if ($status === 'DITERIMA' && (!$linkWa || !$linkMeet)): ?>
                <p class="text-xs text-muted mt-2">Sebagian tautan belum diatur. <a href="<?= e(BASE_URL . '/buddy/profil-layanan') ?>" class="underline">Atur di Profil &amp; layanan</a>.</p>
            <?php endif; ?>
            <p class="text-xs text-muted mt-3">Membuka layanan di luar aplikasi.</p>
            <p class="text-xs text-muted">Percakapan tidak disimpan di platform ini.</p>
        </section>
    </div>

    <!-- Tindak lanjut -->
    <section class="card p-5">
        <h2 class="font-semibold mb-1">Tindak lanjut</h2>

        <?php if ($status === 'MENUNGGU'): ?>
            <p class="text-sm text-muted">Terima permintaan ini jika jadwalnya cocok. Setelah diterima, hubungi pengguna lewat layanan eksternal.</p>
            <div class="flex flex-wrap gap-2 mt-4">
                <form method="POST" action="<?= $aksiUrl ?>" onsubmit="return confirm('Tolak permintaan ini?');">
                    <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
                    <input type="hidden" name="aksi" value="tolak">
                    <button type="submit" class="btn btn-outline">Tolak</button>
                </form>
                <form method="POST" action="<?= $aksiUrl ?>">
                    <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
                    <input type="hidden" name="aksi" value="terima">
                    <button type="submit" class="btn btn-primary">Terima</button>
                </form>
            </div>

        <?php elseif ($status === 'DITERIMA'): ?>
            <p class="text-sm text-muted">Tandai selesai setelah sesi pendampingan benar-benar berlangsung.</p>
            <p class="text-sm text-muted">Jika jadwal berubah, sepakati kembali melalui layanan eksternal.</p>
            <form method="POST" action="<?= $aksiUrl ?>" class="mt-4">
                <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
                <label for="catatan" class="label">Catatan tindak lanjut <span class="font-normal text-muted">(opsional)</span></label>
                <textarea id="catatan" name="catatan" rows="3" maxlength="2000"
                          placeholder="Contoh: kesepakatan jadwal belajar, materi yang perlu diulang..."
                          class="field"><?= e($detail['catatan_tindak_lanjut']) ?></textarea>
                <div class="flex flex-wrap justify-end gap-2 mt-3">
                    <button type="submit" name="aksi" value="batalkan" onclick="return confirm('Batalkan pendampingan ini?');"
                            class="btn btn-outline">Batalkan pendampingan</button>
                    <button type="submit" name="aksi" value="selesai"
                            class="btn btn-primary">Tandai selesai</button>
                </div>
            </form>

        <?php else: ?>
            <?php if (!empty($detail['catatan_tindak_lanjut'])): ?>
                <p class="text-xs font-semibold mt-2 mb-1">Catatan tindak lanjut</p>
                <div class="text-sm border border-line bg-sea-50 rounded-lg p-3 whitespace-pre-line"><?= e($detail['catatan_tindak_lanjut']) ?></div>
            <?php else: ?>
                <p class="text-sm text-muted">Tidak ada tindak lanjut lagi untuk permintaan ini.</p>
            <?php endif; ?>
        <?php endif; ?>
    </section>

    <p class="text-xs text-muted">
        Batas layanan: pendampingan akademik dan kebiasaan belajar, bukan konsultasi psikologi.
        Jika pengguna membutuhkan bantuan profesional, arahkan ke pihak yang sesuai; jangan memberikan diagnosis.
    </p>
</div>
<?php
$konten = ob_get_clean();
require APP_PATH . '/views/layouts/sidebar.php';