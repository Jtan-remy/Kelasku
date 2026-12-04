<?php
$statusSaatIni = $latihan['status_konten'] ?? 'DRAF';
$ketStatus = ['DRAF' => 'Draf', 'REVISI' => 'Perlu revisi', 'MENUNGGU' => 'Menunggu tinjauan admin', 'TERBIT' => 'Terbit'];
$aksiUrl   = BASE_URL . '/guru/buat-latihan' . ($latihan ? '/' . (int) $latihan['id_latihan'] : '');
$inputKelas = 'field';

// Markup satu panel soal (dipakai untuk soal yang sudah ada dan untuk <template>)
$panelSoal = function (array $s) use ($inputKelas): void { ?>
    <div class="panel-soal hidden">
        <div class="flex items-center justify-between gap-2">
            <h3 class="font-semibold">Soal <span class="no-soal">01</span>
                <span class="text-xs font-normal text-muted">Pilihan ganda</span></h3>
            <button type="button" class="btn-pratinjau-soal btn btn-outline btn-sm">Pratinjau soal</button>
        </div>

        <label class="label mt-4">Pertanyaan</label>
        <textarea data-f="pertanyaan" rows="3" maxlength="2000" class="<?= $inputKelas ?>"><?= e($s['pertanyaan']) ?></textarea>

        <p class="text-sm font-semibold mt-4">Pilihan jawaban
            <span class="text-xs font-normal text-muted">pilih lingkaran untuk menentukan kunci</span></p>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 mt-2">
            <?php foreach (['A' => 'opsi_a', 'B' => 'opsi_b', 'C' => 'opsi_c', 'D' => 'opsi_d'] as $huruf => $kolom): ?>
                <div class="flex items-center gap-2 text-sm">
                    <input type="radio" class="radio-kunci accent-primary-600" value="<?= $huruf ?>" aria-label="Jadikan <?= $huruf ?> kunci jawaban">
                    <span class="font-semibold"><?= $huruf ?>.</span>
                    <input type="text" data-f="<?= $kolom ?>" maxlength="255" value="<?= e($s[$kolom]) ?>" class="<?= $inputKelas ?>">
                </div>
            <?php endforeach; ?>
        </div>
        <input type="hidden" data-f="kunci" value="<?= e($s['kunci']) ?>">

        <label class="label mt-4">Pembahasan</label>
        <textarea data-f="pembahasan" rows="3" maxlength="2000" class="<?= $inputKelas ?>"><?= e($s['pembahasan']) ?></textarea>

        <div class="flex items-center justify-between mt-4 pt-3 border-t border-line text-sm">
            <span>Kunci jawaban: <strong class="teks-kunci">A</strong></span>
            <button type="button" class="btn-hapus-soal btn btn-outline btn-sm">Hapus soal</button>
        </div>
    </div>
<?php };

ob_start();
?>
<div class="max-w-6xl space-y-4">
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
            <h1 class="font-display text-2xl sm:text-3xl font-bold"><?= $latihan ? 'Ubah latihan soal' : 'Buat latihan soal' ?></h1>
            <p class="text-sm text-muted mt-1">Isi identitas latihan, lalu susun soal dan pembahasannya.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <?php if ($sedangDitinjau): ?>
                <button type="submit" form="formLatihan" name="aksi" value="draf" class="aksi-simpan btn btn-outline"
                        title="Keluarkan dari antrean tinjauan dan jadikan draf">Tarik ke draf</button>
                <button type="submit" form="formLatihan" name="aksi" value="simpan" class="aksi-simpan btn btn-primary">Simpan perubahan</button>
            <?php else: ?>
                <button type="submit" form="formLatihan" name="aksi" value="draf" class="aksi-simpan btn btn-outline">Simpan draf</button>
                <button type="submit" form="formLatihan" name="aksi" value="ajukan" class="aksi-simpan btn btn-primary">Ajukan ke admin</button>
            <?php endif; ?>
        </div>
    </div>

    <?php if ($galat): ?>
        <div class="alert alert-err" role="alert"><?= ikon('info', 'w-5 h-5 shrink-0 mt-px') ?><span><?= e($galat) ?></span></div>
    <?php endif; ?>
    <?php if ($statusSaatIni === 'REVISI' && !empty($latihan['catatan_admin'])): ?>
        <div class="alert alert-info"><?= ikon('info', 'w-5 h-5 shrink-0 mt-px') ?>
            <div><p class="font-semibold">Catatan dari admin</p><p class="mt-1 whitespace-pre-line"><?= e($latihan['catatan_admin']) ?></p></div></div>
    <?php endif; ?>
    <?php if ($statusSaatIni === 'TERBIT'): ?>
        <div class="alert alert-info"><?= ikon('info', 'w-5 h-5 shrink-0 mt-px') ?><span>Latihan ini sudah terbit. Menyimpan perubahan akan mengembalikannya ke tahap draf atau tinjauan, dan murid tidak dapat mengaksesnya sampai disetujui kembali.</span></div>
    <?php endif; ?>
    <?php if ($sedangDitinjau): ?>
        <div class="alert alert-info"><?= ikon('info', 'w-5 h-5 shrink-0 mt-px') ?><span>Latihan ini sedang menunggu tinjauan admin, tetapi masih bisa kamu ubah. Klik <strong>Simpan perubahan</strong> agar admin meninjau versi terbaru, atau <strong>Tarik ke draf</strong> untuk mengeditnya dulu sebelum diajukan lagi.</span></div>
    <?php endif; ?>

    <form method="POST" id="formLatihan" action="<?= e($aksiUrl) ?>" class="space-y-4">
        <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">

        <!-- Identitas latihan -->
        <fieldset class="card p-4">
            <legend class="sr-only">Identitas latihan</legend>
            <h2 class="font-display text-lg font-bold mb-3">Identitas latihan</h2>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
                <div class="md:col-span-2">
                    <label for="judul" class="label">Judul latihan</label>
                    <input type="text" id="judul" name="judul" required maxlength="150" value="<?= e($nilai['judul']) ?>" class="<?= $inputKelas ?>">
                </div>
                <div>
                    <label for="mapel" class="label">Mata pelajaran</label>
                    <input type="text" id="mapel" name="mapel" required maxlength="60" list="listMapel" value="<?= e($nilai['mapel']) ?>" class="<?= $inputKelas ?>">
                    <datalist id="listMapel">
                        <?php foreach (['Matematika', 'Fisika', 'Kimia', 'Biologi', 'Bahasa Indonesia', 'Bahasa Inggris'] as $m): ?><option value="<?= e($m) ?>"><?php endforeach; ?>
                    </datalist>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="kelas" class="label">Kelas</label>
                        <input type="text" id="kelas" name="kelas" required maxlength="20" list="listKelas" value="<?= e($nilai['kelas']) ?>" class="<?= $inputKelas ?>">
                        <datalist id="listKelas">
                            <?php foreach (['7', '8', '9', '10', '11', '12'] as $k): ?><option value="<?= e($k) ?>"><?php endforeach; ?>
                        </datalist>
                    </div>
                    <div>
                        <label for="topik" class="label">Topik</label>
                        <input type="text" id="topik" name="topik" required maxlength="80" value="<?= e($nilai['topik']) ?>" class="<?= $inputKelas ?>">
                    </div>
                </div>
            </div>
        </fieldset>

        <div class="grid grid-cols-1 lg:grid-cols-[260px_1fr] gap-4 items-start">
            <!-- Kolom kiri: daftar soal + pengaturan -->
            <div class="space-y-4">
                <section class="card p-4">
                    <h2 class="font-display text-lg font-bold mb-3">Daftar soal</h2>
                    <ul id="daftarSoal" class="space-y-2"></ul>
                    <button type="button" id="tombolTambah" class="mt-3 btn btn-outline btn-sm w-full border-dashed">+ Tambah soal</button>
                </section>

                <fieldset class="card p-4">
                    <legend class="sr-only">Pengaturan latihan</legend>
                    <h2 class="font-display text-lg font-bold mb-3">Pengaturan latihan</h2>
                    <label for="durasi" class="label">Durasi (menit)</label>
                    <input type="number" id="durasi" name="durasi" min="1" max="300" required value="<?= (int) $nilai['durasi'] ?>" class="<?= $inputKelas ?>">
                </fieldset>
            </div>

            <!-- Kolom kanan: editor soal aktif -->
            <fieldset id="areaSoal" class="card p-5 min-w-0">
                <legend class="sr-only">Editor soal</legend>
                <?php foreach ($nilai['soal'] as $s) { $panelSoal($s); } ?>
            </fieldset>
        </div>

        <!-- Bilah status bawah -->
        <div class="flex flex-wrap items-center justify-between gap-3 card px-4 py-3">
            <p class="text-sm text-muted">
                <?= e($ketStatus[$statusSaatIni] ?? 'Draf') ?> &bull; <span id="jumlahSoalInfo">0</span> soal
                <?= in_array($statusSaatIni, ['DRAF', 'REVISI'], true) ? '&bull; Belum diajukan ke admin' : '' ?>
                <?= $sedangDitinjau ? '&bull; Perubahan yang disimpan langsung masuk ke antrean tinjauan' : '' ?>
            </p>
            <button type="button" id="tombolPratinjauSemua" class="btn btn-outline">Pratinjau latihan</button>
        </div>
    </form>
</div>

<template id="tplSoal"><?php $panelSoal($soalKosong); ?></template>

<!-- Modal pratinjau -->
<div id="modalPratinjau" class="hidden fixed inset-0 z-50 bg-ink/50 flex items-center justify-center p-4">
    <div class="w-full max-w-2xl max-h-[85vh] overflow-y-auto bg-white rounded-2xl border border-line p-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-display text-lg font-bold">Pratinjau</h2>
            <button type="button" id="tutupPratinjau" class="btn btn-outline btn-sm">Tutup</button>
        </div>
        <div id="isiPratinjau"></div>
    </div>
</div>

<script>
(function () {
    var MAKS_SOAL = <?= (int) $maksSoal ?>;
    var area   = document.getElementById('areaSoal');
    var daftar = document.getElementById('daftarSoal');
    var tpl    = document.getElementById('tplSoal');
    var form   = document.getElementById('formLatihan');
    var info   = document.getElementById('jumlahSoalInfo');
    var modal  = document.getElementById('modalPratinjau');
    var aktif = 0, uid = 0;

    function semuaPanel() { return Array.prototype.slice.call(area.querySelectorAll('.panel-soal')); }
    function nilai(p, f) { return p.querySelector('[data-f="' + f + '"]').value.trim(); }
    function pad(n) { return n < 10 ? '0' + n : '' + n; }

    function pasang(p) {
        var hidden = p.querySelector('[data-f="kunci"]');
        var teks   = p.querySelector('.teks-kunci');
        var grup   = 'kunci_ui_' + (uid++);
        p.querySelectorAll('.radio-kunci').forEach(function (r) {
            r.name = grup;
            r.checked = (r.value === hidden.value);
            r.addEventListener('change', function () {
                if (r.checked) { hidden.value = r.value; teks.textContent = r.value; }
            });
        });
        teks.textContent = hidden.value;
        p.querySelector('.btn-hapus-soal').addEventListener('click', function () { hapus(p); });
        p.querySelector('.btn-pratinjau-soal').addEventListener('click', function () { pratinjau([p]); });
        p.querySelectorAll('[data-f]').forEach(function (el) { el.addEventListener('input', hitung); });
    }

    function hitung() {
        var terisi = semuaPanel().filter(function (p) {
            return ['pertanyaan', 'opsi_a', 'opsi_b', 'opsi_c', 'opsi_d', 'pembahasan'].some(function (f) { return nilai(p, f) !== ''; });
        }).length;
        info.textContent = terisi;
    }

    function render() {
        var ps = semuaPanel();
        if (aktif > ps.length - 1) { aktif = ps.length - 1; }
        ps.forEach(function (p, i) {
            p.classList.toggle('hidden', i !== aktif);
            p.querySelector('.no-soal').textContent = pad(i + 1);
            // Penomoran ulang nama field agar urutan soal sesuai tampilan
            p.querySelectorAll('[data-f]').forEach(function (el) {
                el.name = 'soal[' + i + '][' + el.dataset.f + ']';
            });
        });
        daftar.innerHTML = '';
        ps.forEach(function (p, i) {
            var li = document.createElement('li');
            var b  = document.createElement('button');
            b.type = 'button';
            b.className = 'w-full text-left text-sm rounded-md border px-3 py-2 ' +
                (i === aktif ? 'bg-primary-600 text-white border-primary-600' : 'bg-white border-line hover:bg-sea-50');
            b.textContent = pad(i + 1) + '  Soal pilihan ganda';
            b.addEventListener('click', function () { aktif = i; render(); });
            li.appendChild(b);
            daftar.appendChild(li);
        });
        hitung();
    }

    function tambah() {
        if (semuaPanel().length >= MAKS_SOAL) { alert('Maksimal ' + MAKS_SOAL + ' soal per latihan.'); return; }
        var p = tpl.content.firstElementChild.cloneNode(true);
        area.appendChild(p);
        pasang(p);
        aktif = semuaPanel().length - 1;
        render();
        var t = p.querySelector('textarea');
        if (t) { t.focus(); }
    }

    function hapus(p) {
        if (!confirm('Hapus soal ini?')) { return; }
        var ps = semuaPanel();
        if (ps.length === 1) {
            // Selalu sisakan satu panel: kosongkan isinya saja
            p.querySelectorAll('[data-f]').forEach(function (el) { if (el.dataset.f !== 'kunci') { el.value = ''; } });
            p.querySelector('[data-f="kunci"]').value = 'A';
            p.querySelector('.radio-kunci').checked = true;
            p.querySelector('.teks-kunci').textContent = 'A';
        } else {
            var idx = ps.indexOf(p);
            p.remove();
            aktif = Math.max(0, idx - 1);
        }
        render();
    }

    function buat(tag, kelas, teks) {
        var el = document.createElement(tag);
        if (kelas) { el.className = kelas; }
        if (teks !== undefined) { el.textContent = teks; }
        return el;
    }

    function pratinjau(daftarPanel) {
        var isi = document.getElementById('isiPratinjau');
        isi.innerHTML = '';
        var semua = semuaPanel();
        daftarPanel.forEach(function (p) {
            var no = semua.indexOf(p) + 1;
            var kotak = buat('div', 'border border-line rounded-lg p-4 mb-3 bg-sea-50');
            kotak.appendChild(buat('p', 'font-semibold text-sm whitespace-pre-line', no + '. ' + (nilai(p, 'pertanyaan') || '(pertanyaan belum diisi)')));
            var kunci = p.querySelector('[data-f="kunci"]').value;
            var grid = buat('div', 'grid grid-cols-1 sm:grid-cols-2 gap-2 mt-3 text-sm');
            ['A', 'B', 'C', 'D'].forEach(function (h) {
                var o = buat('div', 'bg-white rounded-lg px-3 py-2 border ' + (h === kunci ? 'border-primary-600 font-semibold' : 'border-line'),
                    h + '. ' + (nilai(p, 'opsi_' + h.toLowerCase()) || '-'));
                grid.appendChild(o);
            });
            kotak.appendChild(grid);
            var bahas = buat('div', 'mt-3 bg-white border border-line rounded-lg p-3 text-sm');
            bahas.appendChild(buat('p', 'font-semibold', 'Kunci jawaban: ' + kunci));
            bahas.appendChild(buat('p', 'text-muted mt-1 whitespace-pre-line', nilai(p, 'pembahasan') || 'Pembahasan belum diisi.'));
            kotak.appendChild(bahas);
            isi.appendChild(kotak);
        });
        modal.classList.remove('hidden');
    }

    semuaPanel().forEach(pasang);
    render();

    var tambahBtn = document.getElementById('tombolTambah');
    if (tambahBtn) { tambahBtn.addEventListener('click', tambah); }
    document.getElementById('tombolPratinjauSemua').addEventListener('click', function () { pratinjau(semuaPanel()); });
    document.getElementById('tutupPratinjau').addEventListener('click', function () { modal.classList.add('hidden'); });
    modal.addEventListener('click', function (e) { if (e.target === modal) { modal.classList.add('hidden'); } });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') { modal.classList.add('hidden'); } });

    form.addEventListener('submit', function () {
        render(); // pastikan penomoran nama field terbaru
        setTimeout(function () {
            document.querySelectorAll('.aksi-simpan').forEach(function (b) { b.disabled = true; });
        }, 0);
    });
})();
</script>
<?php
$konten = ob_get_clean();
require APP_PATH . '/views/layouts/sidebar.php';