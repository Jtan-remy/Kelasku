<?php
$inputKelas = 'field';

// Markup satu baris waktu tersedia (dipakai untuk data yang ada dan untuk <template>)
$barisJadwal = function (array $j) use ($daftarHari, $inputKelas): void { ?>
    <tr class="baris-jadwal">
        <td class="px-3 py-2">
            <select data-f="hari" class="<?= $inputKelas ?>">
                <?php foreach ($daftarHari as $h): ?>
                    <option value="<?= e($h) ?>" <?= $j['hari'] === $h ? 'selected' : '' ?>><?= e($h) ?></option>
                <?php endforeach; ?>
            </select>
        </td>
        <td class="px-3 py-2"><input type="time" data-f="mulai" required value="<?= e($j['mulai']) ?>" class="<?= $inputKelas ?>"></td>
        <td class="px-3 py-2"><input type="time" data-f="selesai" required value="<?= e($j['selesai']) ?>" class="<?= $inputKelas ?>"></td>
        <td class="px-3 py-2">
            <label class="flex items-center gap-1.5 text-sm whitespace-nowrap">
                <input type="checkbox" data-f="aktif" value="1" class="accent-primary-600" <?= $j['aktif'] ? 'checked' : '' ?>> Aktif
            </label>
        </td>
        <td class="px-3 py-2 text-right"><button type="button" class="btn-hapus-baris text-xs border border-line rounded-md px-2.5 py-1.5 hover:bg-sea-50">Hapus</button></td>
    </tr>
<?php };

ob_start();
?>
<div class="max-w-6xl space-y-4">
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
            <h1 class="font-display text-2xl sm:text-3xl font-bold">Profil &amp; layanan</h1>
            <p class="text-sm text-muted mt-1">Tentukan bidang pendampingan, waktu tersedia, dan penghubung layanan eksternal.</p>
        </div>
        <button type="submit" form="formProfil" id="tombolSimpan" class="btn btn-primary">Simpan perubahan</button>
    </div>

    <?php if ($galat): ?>
        <div class="text-sm border border-red-200 bg-red-50 text-red-700 rounded-lg px-4 py-2.5" role="alert"><?= e($galat) ?></div>
    <?php endif; ?>

    <form method="POST" id="formProfil" action="<?= e(BASE_URL . '/buddy/profil-layanan') ?>" class="grid grid-cols-1 lg:grid-cols-2 gap-4 items-start">
        <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">

        <!-- Kolom kiri -->
        <div class="space-y-4">
            <section class="card p-5">
                <h2 class="font-display text-lg font-bold mb-4">Profil Study Buddy</h2>
                <div class="space-y-4">
                    <div>
                        <label for="nama_tampilan" class="label">Nama tampilan</label>
                        <input type="text" id="nama_tampilan" name="nama_tampilan" required minlength="2" maxlength="100" value="<?= e($nilai['nama']) ?>" class="<?= $inputKelas ?>">
                    </div>
                    <div>
                        <label for="perkenalan" class="label">Perkenalan singkat</label>
                        <textarea id="perkenalan" name="perkenalan" rows="3" maxlength="1000" class="<?= $inputKelas ?>"><?= e($nilai['perkenalan']) ?></textarea>
                    </div>
                    <label class="flex items-center gap-2 text-sm">
                        <span class="font-semibold">Status layanan</span>
                        <input type="checkbox" name="tersedia" value="1" class="accent-primary-600" <?= $nilai['tersedia'] ? 'checked' : '' ?>> Tersedia
                    </label>
                </div>
            </section>

            <section class="card p-5">
                <h2 class="font-display text-lg font-bold mb-4">Layanan eksternal</h2>
                <div class="space-y-4">
                    <div>
                        <label for="link_whatsapp" class="label">WhatsApp</label>
                        <input type="url" id="link_whatsapp" name="link_whatsapp" maxlength="255" placeholder="https://wa.me/62812XXXXXXXX" value="<?= e($nilai['wa']) ?>" class="<?= $inputKelas ?>">
                    </div>
                    <div>
                        <label for="link_google_meet" class="label">Google Meet</label>
                        <input type="url" id="link_google_meet" name="link_google_meet" maxlength="255" placeholder="https://meet.google.com/xxx-xxxx-xxx" value="<?= e($nilai['meet']) ?>" class="<?= $inputKelas ?>">
                    </div>
                </div>
                <p class="text-xs text-muted mt-3">Tautan contoh &bull; Ganti dengan tautan layanan aktif.</p>
                <p class="text-xs text-muted">Tautan digunakan setelah permintaan diterima.</p>
                <p class="text-xs text-muted">Platform tidak menyediakan chat atau panggilan internal.</p>
            </section>
        </div>

        <!-- Kolom kanan -->
        <div class="space-y-4">
            <section class="card p-5">
                <h2 class="font-semibold">Topik pendampingan</h2>
                <p class="text-xs text-muted mb-3">Pilih topik yang dapat kamu dampingi.</p>
                <div class="space-y-2">
                    <?php foreach ($daftarTopik as $kunci => $label): ?>
                        <label class="flex items-center gap-2 text-sm border border-line rounded-lg px-3 py-2 cursor-pointer">
                            <input type="checkbox" name="topik[]" value="<?= e($kunci) ?>" class="accent-primary-600" <?= in_array($kunci, $nilai['topik'], true) ? 'checked' : '' ?>>
                            <?= e($label) ?>
                        </label>
                    <?php endforeach; ?>
                </div>
            </section>

            <section class="card p-5">
                <h2 class="font-display text-lg font-bold mb-3">Waktu tersedia</h2>
                <div class="overflow-x-auto">
                    <table class="tbl">
                        <thead>
                            <tr>
                                <th>Hari</th>
                                <th>Mulai</th>
                                <th>Selesai</th>
                                <th>Status</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody id="badanJadwal" class="divide-y divide-line">
                            <?php foreach ($nilai['jadwal'] as $j) { $barisJadwal($j); } ?>
                        </tbody>
                    </table>
                </div>
                <p id="jadwalKosong" class="hidden text-sm text-muted text-center border border-dashed border-line rounded-lg p-4 mt-2">Belum ada waktu tersedia.</p>
                <div class="flex items-center justify-between mt-3">
                    <button type="button" id="tombolTambahJadwal" class="btn btn-outline btn-sm w-full border-dashed">+ Tambah waktu</button>
                </div>
            </section>
        </div>
    </form>

    <p class="text-xs text-muted">Study Buddy adalah pendamping belajar, bukan pengganti guru BK (Bimbingan Konseling), psikolog, atau layanan darurat.</p>
</div>

<template id="tplJadwal"><?php $barisJadwal(['hari' => 'Senin', 'mulai' => '16:00', 'selesai' => '17:00', 'aktif' => true]); ?></template>

<script>
(function () {
    var MAKS = <?= (int) $maksJadwal ?>;
    var badan  = document.getElementById('badanJadwal');
    var tpl    = document.getElementById('tplJadwal');
    var kosong = document.getElementById('jadwalKosong');
    var form   = document.getElementById('formProfil');

    function semuaBaris() { return Array.prototype.slice.call(badan.querySelectorAll('.baris-jadwal')); }

    // Penomoran ulang nama field agar indeks array berurutan
    function nomori() {
        semuaBaris().forEach(function (tr, i) {
            tr.querySelectorAll('[data-f]').forEach(function (el) { el.name = 'jadwal[' + i + '][' + el.dataset.f + ']'; });
        });
        kosong.classList.toggle('hidden', semuaBaris().length > 0);
    }

    function pasang(tr) {
        tr.querySelector('.btn-hapus-baris').addEventListener('click', function () { tr.remove(); nomori(); });
    }

    semuaBaris().forEach(pasang);
    nomori();

    document.getElementById('tombolTambahJadwal').addEventListener('click', function () {
        if (semuaBaris().length >= MAKS) { alert('Maksimal ' + MAKS + ' waktu tersedia.'); return; }
        var tr = tpl.content.firstElementChild.cloneNode(true);
        badan.appendChild(tr);
        pasang(tr);
        nomori();
    });

    form.addEventListener('submit', function () {
        nomori();
        setTimeout(function () { document.getElementById('tombolSimpan').disabled = true; }, 0);
    });
})();
</script>
<?php
$konten = ob_get_clean();
require APP_PATH . '/views/layouts/sidebar.php';