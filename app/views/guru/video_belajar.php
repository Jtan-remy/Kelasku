<?php
/**
 * Variabel: $video, $nilai, $galat, $sedangDitinjau, $sumberLama, $q, $daftarVideo, $daftarLatihan,
 *           $maksVideoMb, $csrf
 */
$statusSaatIni = $video['status_konten'] ?? 'DRAF';
$labelStatus   = ['DRAF' => 'Draf', 'MENUNGGU' => 'Menunggu', 'REVISI' => 'Perlu revisi', 'TERBIT' => 'Terbit'];
$aksiUrl       = BASE_URL . '/guru/video-belajar' . ($video ? '/' . (int) $video['id_video'] : '');
$modeAwal      = $video ? $nilai['sumber'] : '';

// Pratinjau awal: video yang sedang diubah (jika ada)
$sumberPemutar = $sumberLama ?? KontenModel::sumberVideo('');
$posterPemutar = $video ? KontenModel::posterVideo($video) : '';
$judulPemutar  = $video['judul_video'] ?? 'Pratinjau video';
$tinggiMaks    = '60vh';

ob_start();
?>
<div class="max-w-7xl space-y-5">
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
            <h1 class="font-display text-2xl sm:text-3xl font-bold">Video belajar</h1>
            <p class="text-sm text-muted mt-1">Unggah berkas atau tempel tautan video. Pratinjau mengikuti rasio asli videonya.</p>
        </div>
        <?php if ($video): ?>
            <a href="<?= e(BASE_URL . '/guru/video-belajar') ?>" class="btn btn-outline"><?= ikon('tambah', 'w-4 h-4') ?> Video baru</a>
        <?php endif; ?>
    </div>

    <?php if ($galat): ?>
        <div class="alert alert-err" role="alert"><?= ikon('info', 'w-5 h-5 shrink-0 mt-px') ?><span><?= e($galat) ?></span></div>
    <?php endif; ?>
    <?php if ($statusSaatIni === 'REVISI' && !empty($video['catatan_admin'])): ?>
        <div class="alert alert-info"><?= ikon('info', 'w-5 h-5 shrink-0 mt-px') ?>
            <div><p class="font-semibold">Catatan dari admin</p><p class="mt-1 whitespace-pre-line"><?= e($video['catatan_admin']) ?></p></div></div>
    <?php endif; ?>
    <?php if ($statusSaatIni === 'TERBIT'): ?>
        <div class="alert alert-info"><?= ikon('info', 'w-5 h-5 shrink-0 mt-px') ?><span>Video ini sudah terbit. Menyimpan perubahan mengembalikannya ke tahap draf atau tinjauan, dan murid tidak dapat menontonnya sampai disetujui kembali.</span></div>
    <?php endif; ?>
    <?php if ($sedangDitinjau): ?>
        <div class="alert alert-info"><?= ikon('info', 'w-5 h-5 shrink-0 mt-px') ?><span>Video ini sedang menunggu tinjauan admin, tetapi masih bisa kamu ubah. Klik <strong>Simpan perubahan</strong> agar admin meninjau versi terbaru, atau <strong>Tarik ke draf</strong> untuk mengeditnya dulu.</span></div>
    <?php endif; ?>

    <div class="grid grid-cols-1 xl:grid-cols-[minmax(0,1fr)_minmax(0,1fr)] gap-5 items-start">

        <!-- ============ Formulir ============ -->
        <form method="POST" action="<?= e($aksiUrl) ?>" enctype="multipart/form-data" id="formVideo" class="card p-5 space-y-5">
            <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">

            <div class="flex items-center justify-between gap-3">
                <h2 class="font-display text-lg font-bold"><?= $video ? 'Ubah video' : 'Tambah video baru' ?></h2>
                <?php if ($video): ?><?= lencana($statusSaatIni, $labelStatus[$statusSaatIni] ?? $statusSaatIni) ?><?php endif; ?>
            </div>

            <!-- Sumber video -->
            <fieldset>
                <legend class="label">Sumber video</legend>
                <div class="grid grid-cols-2 gap-2">
                    <?php foreach (['berkas' => ['Unggah berkas', 'unggah'], 'tautan' => ['Tempel tautan', 'tautan']] as $v => [$lbl, $ik]): ?>
                        <label class="cursor-pointer">
                            <input type="radio" name="sumber_video" value="<?= e($v) ?>" class="peer sr-only" <?= $nilai['sumber'] === $v ? 'checked' : '' ?>>
                            <span class="flex items-center justify-center gap-2 rounded-xl border border-line-strong bg-white px-3 py-2.5 text-sm font-semibold text-muted transition
                                         peer-checked:border-primary-600 peer-checked:bg-primary-50 peer-checked:text-primary-700 peer-focus-visible:ring-2 peer-focus-visible:ring-primary-400">
                                <?= ikon($ik, 'w-4 h-4') ?><?= e($lbl) ?>
                            </span>
                        </label>
                    <?php endforeach; ?>
                </div>

                <div id="panelBerkas" class="mt-3">
                    <label for="fileVideo" class="label">Berkas video (.mp4 / .webm, maks. <?= (int) $maksVideoMb ?> MB)</label>
                    <input type="file" id="fileVideo" name="file_video" accept="video/mp4,video/webm,.mp4,.webm"
                           class="field file:mr-3 file:rounded-lg file:border-0 file:bg-primary-50 file:px-3 file:py-1.5 file:text-sm file:font-semibold file:text-primary-700">
                    <?php if ($video && ($sumberLama['jenis'] ?? '') === 'berkas'): ?>
                        <p class="hint">Berkas saat ini dipertahankan bila kamu tidak memilih berkas baru.</p>
                    <?php endif; ?>
                    <p id="infoBerkas" class="hint" aria-live="polite"></p>
                </div>

                <div id="panelTautan" class="mt-3 hidden">
                    <label for="tautanVideo" class="label">Tautan video</label>
                    <input type="url" id="tautanVideo" name="tautan_video" maxlength="255" inputmode="url" autocomplete="off"
                           value="<?= e($nilai['tautan']) ?>" placeholder="https://www.youtube.com/watch?v=..." class="field">
                    <p class="hint">Didukung: YouTube, Vimeo, Google Drive (akses &ldquo;siapa saja yang memiliki tautan&rdquo;), atau tautan langsung .mp4 / .webm.</p>
                    <p id="infoTautan" class="hint font-semibold" aria-live="polite"></p>
                </div>
            </fieldset>

            <div>
                <label for="judul" class="label">Judul video</label>
                <input type="text" id="judul" name="judul" required maxlength="150" value="<?= e($nilai['judul']) ?>" class="field">
            </div>

            <div>
                <label for="deskripsi" class="label">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" rows="3" maxlength="5000" class="field"><?= e($nilai['deskripsi']) ?></textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div>
                    <label for="mapel" class="label">Mata pelajaran</label>
                    <input type="text" id="mapel" name="mapel" required maxlength="60" list="listMapel" value="<?= e($nilai['mapel']) ?>" class="field">
                    <datalist id="listMapel">
                        <?php foreach (['Matematika', 'Fisika', 'Kimia', 'Biologi', 'Bahasa Indonesia', 'Bahasa Inggris'] as $m): ?><option value="<?= e($m) ?>"><?php endforeach; ?>
                    </datalist>
                </div>
                <div>
                    <label for="kelas" class="label">Kelas</label>
                    <input type="text" id="kelas" name="kelas" required maxlength="20" list="listKelas" value="<?= e($nilai['kelas']) ?>" class="field">
                    <datalist id="listKelas">
                        <?php foreach (['7', '8', '9', '10', '11', '12'] as $k): ?><option value="<?= e($k) ?>"><?php endforeach; ?>
                    </datalist>
                </div>
                <div>
                    <label for="topik" class="label">Topik</label>
                    <input type="text" id="topik" name="topik" required maxlength="80" value="<?= e($nilai['topik']) ?>" class="field">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="durasiMenit" class="label">Durasi (menit)</label>
                    <input type="number" id="durasiMenit" name="durasi_menit" min="0" max="1000"
                           value="<?= $nilai['durasi'] !== null ? (int) $nilai['durasi'] : '' ?>" placeholder="Otomatis untuk berkas" class="field">
                    <p class="hint">Terisi otomatis dari berkas; untuk tautan, isi manual (opsional).</p>
                </div>
                <div>
                    <label for="idLatihan" class="label">Latihan pendamping</label>
                    <select id="idLatihan" name="id_latihan_pendamping" class="field">
                        <option value="">Tanpa latihan pendamping</option>
                        <?php foreach ($daftarLatihan as $l): ?>
                            <option value="<?= (int) $l['id_latihan'] ?>" <?= (int) ($nilai['id_latihan'] ?? 0) === (int) $l['id_latihan'] ? 'selected' : '' ?>>
                                <?= e($l['judul_latihan']) ?><?= $l['status_konten'] !== 'TERBIT' ? ' (' . e(strtolower($labelStatus[$l['status_konten']] ?? $l['status_konten'])) . ')' : '' ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div>
                <label for="thumbnail" class="label">Thumbnail <span class="font-normal text-muted">(opsional, JPG/PNG maks. 2 MB)</span></label>
                <input type="file" id="thumbnail" name="thumbnail" accept="image/jpeg,image/png,.jpg,.jpeg,.png"
                       class="field file:mr-3 file:rounded-lg file:border-0 file:bg-primary-50 file:px-3 file:py-1.5 file:text-sm file:font-semibold file:text-primary-700">
                <p class="hint">Untuk tautan YouTube, thumbnail diambil otomatis bila kosong.</p>
            </div>

            <div class="flex flex-wrap items-center justify-end gap-2 pt-1 border-t border-line">
                <?php if ($sedangDitinjau): ?>
                    <button type="submit" name="aksi" value="draf" class="aksi-simpan btn btn-outline mt-4" title="Keluarkan dari antrean tinjauan dan jadikan draf">Tarik ke draf</button>
                    <button type="submit" name="aksi" value="simpan" class="aksi-simpan btn btn-primary mt-4">Simpan perubahan</button>
                <?php else: ?>
                    <button type="submit" name="aksi" value="draf" class="aksi-simpan btn btn-outline mt-4">Simpan draf</button>
                    <button type="submit" name="aksi" value="ajukan" class="aksi-simpan btn btn-primary mt-4">Ajukan ke admin</button>
                <?php endif; ?>
            </div>
        </form>

        <!-- ============ Pratinjau ============ -->
        <div class="space-y-5 xl:sticky xl:top-20">
            <section class="card p-5">
                <div class="flex items-center justify-between gap-3 mb-3">
                    <h2 class="font-display text-lg font-bold">Pratinjau</h2>
                    <span class="chip">Mengikuti rasio asli</span>
                </div>
                <div id="stagePratinjau" data-mode-awal="<?= e($modeAwal) ?>"><?php require APP_PATH . '/views/partials/pemutar_video.php'; ?></div>
            </section>
        </div>
    </div>

    <!-- ============ Daftar video guru ============ -->
    <section class="card p-5">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
            <h2 class="font-display text-lg font-bold">Video saya <span class="text-sm font-normal text-muted">(<?= count($daftarVideo) ?>)</span></h2>
            <form method="GET" action="<?= e(BASE_URL . '/guru/video-belajar') ?>" class="flex gap-2">
                <input type="search" name="q" value="<?= e($q) ?>" maxlength="100" placeholder="Cari judul video..." class="field !w-56">
                <button type="submit" class="btn btn-outline"><?= ikon('cari', 'w-4 h-4') ?> Cari</button>
            </form>
        </div>

        <?php if (!$daftarVideo): ?>
            <p class="empty"><?= $q !== '' ? 'Tidak ada video yang cocok dengan pencarian.' : 'Belum ada video. Tambahkan video pertamamu lewat formulir di atas.' ?></p>
        <?php else: ?>
            <ul class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 2xl:grid-cols-4 gap-4">
                <?php foreach ($daftarVideo as $v): ?>
                    <?php
                        $poster = KontenModel::posterVideo($v);
                        $sumber = KontenModel::sumberVideo($v['file_video']);
                        $aktif  = $video && (int) $video['id_video'] === (int) $v['id_video'];
                    ?>
                    <li class="rounded-2xl border overflow-hidden bg-white <?= $aktif ? 'border-primary-600 ring-2 ring-primary-400/40' : 'border-line' ?>">
                        <a href="<?= e(BASE_URL . '/guru/video-belajar/' . (int) $v['id_video']) ?>" class="block">
                            <div class="aspect-video bg-gradient-to-br from-sea-100 to-primary-100 flex items-center justify-center text-primary-600 relative">
                                <?php if ($poster !== ''): ?>
                                    <img src="<?= e($poster) ?>" alt="" loading="lazy" class="absolute inset-0 w-full h-full object-cover">
                                <?php else: ?>
                                    <?= ikon('putar', 'w-10 h-10 opacity-70') ?>
                                <?php endif; ?>
                            </div>
                            <div class="p-3">
                                <p class="font-semibold text-sm leading-snug line-clamp-2"><?= e($v['judul_video']) ?></p>
                                <div class="mt-2 flex flex-wrap items-center gap-1.5">
                                    <?= lencana($v['status_konten'], $labelStatus[$v['status_konten']] ?? $v['status_konten']) ?>
                                    <?php if ($sumber['label'] !== ''): ?><span class="chip"><?= e($sumber['label']) ?></span><?php endif; ?>
                                    <?php if ((int) $v['durasi_menit'] > 0): ?><span class="chip"><?= (int) $v['durasi_menit'] ?> mnt</span><?php endif; ?>
                                </div>
                            </div>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>
</div>

<script>
(function () {
    var MAKS_BYTE = <?= (int) $maksVideoMb ?> * 1048576;
    var stage    = document.getElementById('stagePratinjau');
    var modeAwal = stage.getAttribute('data-mode-awal');
    var awalHtml = stage.innerHTML;
    var radios   = document.querySelectorAll('input[name="sumber_video"]');
    var panelB   = document.getElementById('panelBerkas');
    var panelT   = document.getElementById('panelTautan');
    var fileIn   = document.getElementById('fileVideo');
    var urlIn    = document.getElementById('tautanVideo');
    var infoB    = document.getElementById('infoBerkas');
    var infoT    = document.getElementById('infoTautan');
    var durasi   = document.getElementById('durasiMenit');
    var form     = document.getElementById('formVideo');
    var urlObjek = null;

    function mode() {
        var dipilih = document.querySelector('input[name="sumber_video"]:checked');
        return dipilih ? dipilih.value : 'berkas';
    }

    // Cermin KontenModel::kenaliTautanVideo (validasi sebenarnya tetap di server)
    function kenali(teks) {
        var url, m;
        teks = teks.trim();
        try { url = new URL(teks); } catch (e) { return null; }
        if (url.protocol !== 'https:' || url.username || url.password) { return null; }
        var host = url.hostname.toLowerCase().replace(/^(www|m)\./, '');
        var path = url.pathname, yt = null, shorts = false;
        if (['youtube.com', 'music.youtube.com', 'youtube-nocookie.com'].indexOf(host) > -1) {
            if (path === '/watch') { yt = url.searchParams.get('v'); }
            else if ((m = path.match(/^\/(embed|shorts|live|v)\/([A-Za-z0-9_-]{11})(?:\/|$)/))) { yt = m[2]; shorts = m[1] === 'shorts'; }
        } else if (host === 'youtu.be' && (m = path.match(/^\/([A-Za-z0-9_-]{11})\/?$/))) { yt = m[1]; }
        if (yt !== null) {
            if (!/^[A-Za-z0-9_-]{11}$/.test(yt)) { return null; }
            return { tipe: 'embed', label: 'YouTube', ar: shorts ? 9 / 16 : 16 / 9,
                     src: 'https://www.youtube-nocookie.com/embed/' + yt + '?rel=0&modestbranding=1&playsinline=1' };
        }
        if (host === 'vimeo.com' && (m = path.match(/^\/(\d{5,12})(?:\/([a-f0-9]{6,20}))?\/?$/))) {
            return { tipe: 'embed', label: 'Vimeo', ar: 16 / 9, src: 'https://player.vimeo.com/video/' + m[1] + (m[2] ? '?h=' + m[2] : '') };
        }
        if (host === 'player.vimeo.com' && (m = path.match(/^\/video\/(\d{5,12})\/?$/))) {
            return { tipe: 'embed', label: 'Vimeo', ar: 16 / 9, src: 'https://player.vimeo.com/video/' + m[1] };
        }
        if (host === 'drive.google.com' && (m = path.match(/^\/file\/d\/([A-Za-z0-9_-]{10,})(?:\/|$)/))) {
            return { tipe: 'embed', label: 'Google Drive', ar: 16 / 9, src: 'https://drive.google.com/file/d/' + m[1] + '/preview' };
        }
        if (host.indexOf('.') > -1 && /\.(mp4|webm)$/i.test(path)) {
            return { tipe: 'video', label: 'Tautan video langsung', ar: 1, src: teks };
        }
        return null;
    }

    function ganti(html) { stage.innerHTML = html; }

    function kosong(pesan) {
        ganti('<div class="vp-stage"><div class="vp"><div class="absolute inset-0 flex flex-col items-center justify-center gap-2 p-6 text-center text-white/80">' +
              '<p class="text-sm"></p></div></div></div><p class="vp-meta"><span data-vp-label></span> <span data-vp-info></span></p>');
        stage.querySelector('p.text-sm').textContent = pesan;
    }

    function tampilVideo(src, label, bolehIsiDurasi) {
        ganti('<div class="vp-stage"><div class="vp" style="--ar:1;--vp-maxh:60vh"><video controls playsinline preload="metadata"></video></div></div>' +
              '<p class="vp-meta"><span data-vp-label></span> <span data-vp-info></span></p>');
        stage.querySelector('[data-vp-label]').textContent = label;
        var kotak = stage.querySelector('.vp');
        kotak.querySelector('video').src = src;
        window.KelasKU.pasangPemutar(kotak, function (v) {
            if (bolehIsiDurasi && isFinite(v.duration) && v.duration > 0) {
                durasi.value = Math.max(1, Math.round(v.duration / 60));
            }
        });
    }

    function tampilEmbed(info) {
        ganti('<div class="vp-stage"><div class="vp" style="--vp-maxh:60vh"><iframe loading="lazy" allowfullscreen ' +
              'allow="accelerometer; clipboard-write; encrypted-media; picture-in-picture; fullscreen" ' +
              'referrerpolicy="strict-origin-when-cross-origin"></iframe></div></div>' +
              '<p class="vp-meta"><span data-vp-label></span> <span data-vp-info></span></p>');
        var kotak = stage.querySelector('.vp');
        kotak.style.setProperty('--ar', info.ar.toFixed(4));
        kotak.querySelector('iframe').src = info.src;
        stage.querySelector('[data-vp-label]').textContent = info.label;
    }

    function segarkan() {
        var m = mode();
        panelB.classList.toggle('hidden', m !== 'berkas');
        panelT.classList.toggle('hidden', m !== 'tautan');

        if (urlObjek) { URL.revokeObjectURL(urlObjek); urlObjek = null; }

        if (m === 'berkas') {
            var f = fileIn.files && fileIn.files[0];
            if (f) {
                infoB.textContent = f.name + ' (' + (f.size / 1048576).toFixed(1) + ' MB)' + (f.size > MAKS_BYTE ? ' melebihi batas ukuran.' : '');
                urlObjek = URL.createObjectURL(f);
                tampilVideo(urlObjek, 'Berkas yang akan diunggah', true);
            } else {
                infoB.textContent = '';
                if (modeAwal === 'berkas') { ganti(awalHtml); window.KelasKU.pasangPemutar(stage.querySelector('.vp')); }
                else { kosong('Pilih berkas video untuk melihat pratinjau.'); }
            }
        } else {
            var teks = urlIn.value.trim();
            if (teks === '') {
                infoT.textContent = '';
                if (modeAwal === 'tautan') { ganti(awalHtml); window.KelasKU.pasangPemutar(stage.querySelector('.vp')); }
                else { kosong('Tempel tautan video untuk melihat pratinjau.'); }
                return;
            }
            var info = kenali(teks);
            if (!info) {
                infoT.textContent = 'Tautan belum dikenali. Gunakan tautan https dari YouTube, Vimeo, Google Drive, atau .mp4 / .webm.';
                infoT.style.color = '#8f2a26';
                kosong('Tautan belum dapat dipratinjau.');
                return;
            }
            infoT.textContent = 'Terdeteksi: ' + info.label;
            infoT.style.color = '#235c96';
            if (info.tipe === 'embed') { tampilEmbed(info); } else { tampilVideo(info.src, info.label, false); }
        }
    }

    radios.forEach(function (r) { r.addEventListener('change', segarkan); });
    fileIn.addEventListener('change', segarkan);
    var tunda = null;
    urlIn.addEventListener('input', function () { clearTimeout(tunda); tunda = setTimeout(segarkan, 350); });

    // Keadaan awal: tampilkan panel yang sesuai tanpa menimpa pratinjau dari server
    panelB.classList.toggle('hidden', mode() !== 'berkas');
    panelT.classList.toggle('hidden', mode() !== 'tautan');
    if (mode() === 'tautan' && urlIn.value.trim() !== '' && modeAwal !== 'tautan') { segarkan(); }

    form.addEventListener('submit', function () {
        setTimeout(function () {
            document.querySelectorAll('.aksi-simpan').forEach(function (b) { b.disabled = true; });
        }, 0);
    });
})();
</script>
<?php
$konten = ob_get_clean();
require APP_PATH . '/views/layouts/sidebar.php';
