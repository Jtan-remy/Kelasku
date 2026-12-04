<?php
/** Variabel: $tab, $filter, $opsi, $daftarLatihan, $daftarVideo */
$adaFilter = $filter['q'] !== '' || $filter['mapel'] !== '' || $filter['kelas'] !== '';
ob_start();
?>
<div class="space-y-6">
    <header class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <h1 class="font-display text-3xl font-bold">Belajar</h1>
            <p class="text-muted mt-1">Latihan soal dan video dari guru. Hasil langsung berubah saat kamu mengetik atau mengganti filter.</p>
        </div>
    </header>

    <!-- Filter realtime -->
    <form method="GET" action="<?= e(BASE_URL . '/murid/belajar') ?>" id="formBelajar" class="card p-4 sm:p-5 space-y-4" role="search">
        <div class="grid grid-cols-1 lg:grid-cols-[auto_1fr_13rem_10rem_auto] gap-3 items-center">
            <!-- Tab: latihan / video -->
            <fieldset class="flex rounded-xl bg-mist p-1 w-fit">
                <legend class="sr-only">Jenis materi</legend>
                <?php foreach (['latihan' => 'Latihan soal', 'video' => 'Video belajar'] as $nilai => $label): ?>
                    <label class="cursor-pointer">
                        <input type="radio" name="tab" value="<?= e($nilai) ?>" class="peer sr-only" <?= $tab === $nilai ? 'checked' : '' ?>>
                        <span class="block rounded-lg px-4 py-2 text-sm font-semibold text-muted transition peer-checked:bg-white peer-checked:text-primary-700 peer-checked:shadow-sm peer-focus-visible:ring-2 peer-focus-visible:ring-primary-400"><?= e($label) ?></span>
                    </label>
                <?php endforeach; ?>
            </fieldset>

            <div class="relative">
                <label for="cariBelajar" class="sr-only">Cari</label>
                <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-muted pointer-events-none"><?= ikon('cari', 'w-5 h-5') ?></span>
                <input type="search" id="cariBelajar" name="q" value="<?= e($filter['q']) ?>" maxlength="100" autocomplete="off"
                       placeholder="Cari judul, topik, atau nama guru..." class="field !pl-11"
                       data-live-search data-live-mode="list" data-live-form="formBelajar"
                       data-live-url="<?= e(BASE_URL . '/murid/belajar') ?>" data-live-target="hasilBelajar" data-live-history="1">
            </div>

            <select name="mapel" class="field" aria-label="Mata pelajaran">
                <option value="">Semua mapel</option>
                <?php foreach ($opsi['mapel'] as $m): ?><option value="<?= e($m) ?>" <?= $filter['mapel'] === $m ? 'selected' : '' ?>><?= e($m) ?></option><?php endforeach; ?>
            </select>
            <select name="kelas" class="field" aria-label="Kelas">
                <option value="">Semua kelas</option>
                <?php foreach ($opsi['kelas'] as $k): ?><option value="<?= e($k) ?>" <?= $filter['kelas'] === $k ? 'selected' : '' ?>>Kelas <?= e($k) ?></option><?php endforeach; ?>
            </select>

            <a href="<?= e(BASE_URL . '/murid/belajar?tab=' . $tab) ?>" id="aturUlang" class="btn btn-ghost <?= $adaFilter ? '' : 'invisible' ?>">Atur ulang</a>
        </div>
        <noscript><button type="submit" class="btn btn-primary">Cari</button></noscript>
    </form>

    <div id="hasilBelajar" aria-live="polite"><?php require APP_PATH . '/views/murid/partials/daftar_belajar.php'; ?></div>
</div>

<script>
// Tombol "Atur ulang" ikut tampil/hilang sesuai isi filter, dan mengosongkan isian tanpa memuat ulang halaman
(function () {
    var form = document.getElementById('formBelajar');
    var reset = document.getElementById('aturUlang');
    if (!form || !reset) { return; }
    function perbarui() {
        var ada = form.q.value.trim() !== '' || form.mapel.value !== '' || form.kelas.value !== '';
        reset.classList.toggle('invisible', !ada);
    }
    form.addEventListener('input', perbarui);
    form.addEventListener('change', perbarui);
    reset.addEventListener('click', function (e) {
        e.preventDefault();
        form.q.value = ''; form.mapel.value = ''; form.kelas.value = '';
        perbarui();
        form.q.dispatchEvent(new Event('input', { bubbles: true }));
    });
})();
</script>
<?php
$konten = ob_get_clean();
require APP_PATH . '/views/layouts/murid.php';
