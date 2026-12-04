<?php
$bulan   = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
$tanggal = fn($t) => date('j', strtotime((string) $t)) . ' ' . $bulan[(int) date('n', strtotime((string) $t))] . ' ' . date('Y', strtotime((string) $t));
$sufiksFilter = $jenisFilter !== 'semua' ? '?jenis=' . urlencode($jenisFilter) : '';
$adalah = fn($j) => $j === 'latihan' ? 'Latihan soal' : 'Video belajar';
$jumlahButir = count($butir);
ob_start();
?>
<div class="max-w-6xl space-y-4">
    <div>
        <div class="flex flex-wrap items-baseline gap-3 mt-1">
            <h1 class="font-display text-2xl sm:text-3xl font-bold">Tinjau konten</h1>
            <span class="badge badge-tiger"><?= (int) $totalMenunggu ?> menunggu</span>
        </div>
        <p class="text-sm text-muted mt-1">Periksa kelengkapan materi sebelum konten dapat dilihat siswa.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-[320px_1fr] gap-4 items-start">

        <!-- Antrean konten -->
        <section class="card p-4">
            <div class="flex items-center justify-between gap-2 mb-3">
                <h2 class="font-display text-lg font-bold">Antrean konten</h2>
                <form method="GET" action="<?= e(BASE_URL . '/admin/tinjau-konten') ?>">
                    <select name="jenis" onchange="this.form.submit()" class="field !w-auto !py-1.5 !text-xs">
                        <option value="semua"   <?= $jenisFilter === 'semua'   ? 'selected' : '' ?>>Jenis: Semua</option>
                        <option value="latihan" <?= $jenisFilter === 'latihan' ? 'selected' : '' ?>>Jenis: Latihan</option>
                        <option value="video"   <?= $jenisFilter === 'video'   ? 'selected' : '' ?>>Jenis: Video</option>
                    </select>
                </form>
            </div>

            <?php if (!$antrean): ?>
                <p class="empty">Antrean kosong.</p>
            <?php endif; ?>
            <ul class="space-y-2">
                <?php foreach ($antrean as $k): ?>
                    <?php $dipilih = $terpilih && $terpilih['jenis'] === $k['jenis'] && (int) $terpilih['id'] === $k['id']; ?>
                    <li>
                        <a href="<?= e(BASE_URL . '/admin/tinjau-konten/' . $k['jenis'] . '/' . $k['id'] . $sufiksFilter) ?>"
                           class="block rounded-lg border px-3 py-2.5 <?= $dipilih ? 'border-primary-600 bg-sea-50' : 'border-line hover:bg-sea-50' ?>">
                            <p class="text-sm font-semibold"><?= e($k['judul']) ?></p>
                            <p class="text-xs text-muted mt-0.5">
                                <?= $k['jenis'] === 'latihan' ? 'Latihan' : 'Video' ?> <?= e($k['nama_guru']) ?> &bull;
                                <?= (int) $k['ukuran'] ?> <?= $k['jenis'] === 'latihan' ? 'soal' : 'menit' ?>
                            </p>
                            <p class="text-xs text-muted/70 mt-0.5">Diajukan <?= e($tanggal($k['diajukan'])) ?></p>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>

        <!-- Panel detail -->
        <section class="card p-5">
            <?php if (!$terpilih): ?>
                <p class="empty my-8">Tidak ada konten yang menunggu tinjauan.</p>
            <?php else: ?>
                <div class="flex flex-wrap items-start justify-between gap-2">
                    <h2 class="font-display text-2xl font-bold"><?= e($terpilih['judul']) ?></h2>
                    <?= lencana('MENUNGGU', 'Menunggu') ?>
                </div>
                <p class="text-xs text-muted mt-1">
                    <?= e($adalah($terpilih['jenis'])) ?> / <?= e($terpilih['mata_pelajaran']) ?> / Kelas <?= e($terpilih['kelas']) ?> / <?= e($terpilih['topik']) ?>
                </p>
                <p class="text-xs text-muted mt-1">
                    Pembuat: <?= e($terpilih['nama_guru']) ?> &bull;
                    <?php if ($terpilih['jenis'] === 'latihan'): ?>
                        <?= (int) $terpilih['jumlah_soal'] ?> soal &bull; Durasi: <?= (int) $terpilih['durasi_menit'] ?> menit
                    <?php else: ?>
                        <?= (int) $terpilih['durasi_menit'] ?> menit
                    <?php endif; ?>
                </p>

                <!-- Pratinjau -->
                <div class="mt-4 border border-line rounded-lg p-4 bg-sea-50">
                    <?php if ($terpilih['jenis'] === 'latihan'): ?>
                        <?php if (!$butir): ?>
                            <p class="text-sm text-muted">Latihan ini belum memiliki soal.</p>
                        <?php else: ?>
                            <div class="flex items-center justify-between mb-3">
                                <p class="text-xs font-semibold">Pratinjau soal <span id="nomorSoal">1</span> dari <?= $jumlahButir ?></p>
                                <div class="flex gap-2">
                                    <button type="button" id="soalSebelumnya" class="btn btn-outline btn-sm !px-2.5">&larr;</button>
                                    <button type="button" id="soalBerikutnya" class="btn btn-outline btn-sm !px-2.5">&rarr;</button>
                                </div>
                            </div>
                            <?php foreach ($butir as $i => $b): ?>
                                <div class="soal <?= $i > 0 ? 'hidden' : '' ?>">
                                    <p class="font-semibold text-sm whitespace-pre-line"><?= e($b['pertanyaan']) ?></p>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 mt-3 text-sm">
                                        <?php foreach (['A' => 'opsi_a', 'B' => 'opsi_b', 'C' => 'opsi_c', 'D' => 'opsi_d'] as $huruf => $kolom): ?>
                                            <div class="bg-white rounded-lg px-3 py-2 border <?= $b['kunci_jawaban'] === $huruf ? 'border-primary-600 font-semibold' : 'border-line' ?>">
                                                <?= $huruf ?>. <?= e($b[$kolom]) ?>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                    <div class="mt-3 bg-white border border-line rounded-lg p-3 text-sm">
                                        <p class="font-semibold">Kunci jawaban: <?= e($b['kunci_jawaban']) ?></p>
                                        <p class="text-muted mt-1 whitespace-pre-line"><?= e($b['pembahasan'] ?: 'Pembahasan belum diisi.') ?></p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    <?php else: ?>
                        <?php
                        $sumberPemutar = KontenModel::sumberVideo((string) $terpilih['file_video']);
                        $posterPemutar = KontenModel::posterVideo($terpilih);
                        $judulPemutar  = (string) $terpilih['judul'];
                        $tinggiMaks    = '60vh';
                        require APP_PATH . '/views/partials/pemutar_video.php';
                        ?>
                        <p class="text-sm text-muted mt-3 whitespace-pre-line"><?= e($terpilih['deskripsi'] ?: 'Deskripsi belum diisi.') ?></p>
                    <?php endif; ?>
                </div>

                <!-- Form keputusan -->
                <form method="POST" id="formKeputusan"
                      action="<?= e(BASE_URL . '/admin/putuskan-konten/' . $terpilih['jenis'] . '/' . (int) $terpilih['id']) ?>" class="mt-5">
                    <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
                    <input type="hidden" name="versi" value="<?= e((string) $terpilih['versi']) ?>">

                    <h3 class="text-sm font-semibold">Pemeriksaan kelengkapan</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 mt-2">
                        <?php foreach ($pemeriksaan as $i => $p): ?>
                            <label class="flex items-center gap-2 text-sm border border-line rounded-lg px-3 py-2 cursor-pointer">
                                <input type="checkbox" name="periksa[]" value="<?= (int) $i ?>" class="periksa accent-primary-600" <?= $p['lulus'] ? 'checked' : '' ?>>
                                <span><?= e($p['label']) ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>

                    <h3 class="text-sm font-semibold mt-4">Catatan untuk guru</h3>
                    <textarea name="catatan" id="catatan" rows="3" maxlength="2000" placeholder="Tulis alasan jika konten perlu direvisi..."
                              class="mt-2 field"></textarea>

                    <div class="flex flex-wrap items-center justify-between gap-3 mt-3">
                        <p class="text-xs text-muted">Konten yang disetujui akan berstatus Terbit. Revisi dikembalikan kepada guru.</p>
                        <div class="flex gap-2">
                            <button type="submit" name="aksi" value="revisi" id="tombolRevisi"
                                    class="btn btn-outline">Minta revisi</button>
                            <button type="submit" name="aksi" value="setujui" id="tombolSetujui"
                                    class="btn btn-primary disabled:opacity-40 disabled:cursor-not-allowed">Setujui &amp; terbitkan</button>
                        </div>
                    </div>
                </form>
            <?php endif; ?>
        </section>
    </div>
</div>

<?php if ($terpilih): ?>
<script>
(function () {
    // Pager pratinjau soal
    var soal = document.querySelectorAll('.soal');
    var idx = 0;
    var nomor = document.getElementById('nomorSoal');
    var sebelum = document.getElementById('soalSebelumnya');
    var sesudah = document.getElementById('soalBerikutnya');
    function tampil() {
        soal.forEach(function (el, i) { el.classList.toggle('hidden', i !== idx); });
        if (nomor) nomor.textContent = idx + 1;
        if (sebelum) sebelum.disabled = idx === 0;
        if (sesudah) sesudah.disabled = idx >= soal.length - 1;
    }
    if (soal.length) {
        sebelum.addEventListener('click', function () { if (idx > 0) { idx--; tampil(); } });
        sesudah.addEventListener('click', function () { if (idx < soal.length - 1) { idx++; tampil(); } });
        tampil();
    }

    // Tombol setujui aktif hanya bila 4 poin dicentang; revisi wajib bercatatan
    var centang = document.querySelectorAll('.periksa');
    var setujui = document.getElementById('tombolSetujui');
    function periksaSemua() {
        setujui.disabled = !Array.prototype.every.call(centang, function (c) { return c.checked; });
    }
    centang.forEach(function (c) { c.addEventListener('change', periksaSemua); });
    periksaSemua();

    document.getElementById('formKeputusan').addEventListener('submit', function (e) {
        var pemicu = e.submitter;
        var catatan = document.getElementById('catatan');
        if (pemicu && pemicu.value === 'revisi' && catatan.value.trim() === '') {
            e.preventDefault();
            catatan.focus();
            catatan.classList.add('ring-2', 'ring-red-400');
        }
    });
})();
</script>
<?php endif; ?>
<?php
$konten = ob_get_clean();
require APP_PATH . '/views/layouts/sidebar.php';