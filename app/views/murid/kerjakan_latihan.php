<?php
/** Variabel: $latihan, $soal, $csrf. Layout mode fokus ($tanpaNav = true dari controller). */
$jumlah = count($soal);
ob_start();
?>
<form method="POST" id="formKuis" action="<?= e(BASE_URL . '/murid/kerjakan-latihan/' . (int) $latihan['id_latihan']) ?>">
    <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">

    <!-- Pengantar -->
    <section id="intro" class="max-w-2xl mx-auto space-y-5">
        <a href="<?= e(BASE_URL . '/murid/belajar') ?>" class="inline-flex items-center gap-1 text-sm font-semibold text-primary-700 hover:underline"><?= ikon('kiri', 'w-4 h-4') ?> Kembali</a>
        <div class="card p-7 sm:p-9">
            <div class="flex items-start gap-4">
                <span class="arch w-14 h-16 shrink-0 flex items-end justify-center pb-2 <?= e(warnaMapel($latihan['mata_pelajaran'])) ?>"><?= ikon('latihan', 'w-7 h-7') ?></span>
                <div>
                    <p class="text-sm text-muted"><?= e($latihan['mata_pelajaran']) ?> &bull; Kelas <?= e($latihan['kelas']) ?></p>
                    <h1 class="font-display text-2xl sm:text-3xl font-bold leading-tight mt-0.5"><?= e($latihan['judul_latihan']) ?></h1>
                    <p class="text-sm text-muted mt-1"><?= e($latihan['topik']) ?> &bull; oleh <?= e($latihan['nama_guru']) ?></p>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3 mt-7 text-center">
                <div class="rounded-2xl bg-sea-50 border border-line py-4"><p class="font-display text-3xl font-bold text-primary-700"><?= $jumlah ?></p><p class="text-xs text-muted">Soal</p></div>
                <div class="rounded-2xl bg-sea-50 border border-line py-4"><p class="font-display text-3xl font-bold text-primary-700"><?= (int) $latihan['durasi_menit'] ?></p><p class="text-xs text-muted">Menit</p></div>
            </div>
            <ul class="mt-6 text-sm text-muted space-y-1.5 list-disc pl-5">
                <li>Pilih satu jawaban untuk setiap soal. Di komputer, tekan huruf A sampai D untuk memilih cepat.</li>
                <li>Waktu mulai berjalan setelah kamu menekan Mulai.</li>
                <li>Nilai dan pembahasan tampil setelah kamu selesai.</li>
            </ul>
            <button type="button" id="tombolMulai" class="btn btn-primary btn-block py-3 mt-7 text-base">Mulai mengerjakan</button>
        </div>
    </section>

    <!-- Kuis -->
    <section id="kuis" class="hidden">
        <div class="grid grid-cols-1 lg:grid-cols-[minmax(0,1fr)_20rem] gap-6 items-start">

            <div class="card p-6 sm:p-8">
                <div class="flex items-center justify-between gap-3 text-sm">
                    <span class="font-semibold text-primary-700">Soal <strong id="noSoal">1</strong> dari <?= $jumlah ?></span>
                    <span class="text-muted truncate"><?= e($latihan['judul_latihan']) ?></span>
                </div>
                <div class="h-2 rounded-full bg-mist mt-3 overflow-hidden"><div id="batangProgres" class="h-full rounded-full bg-primary-400 transition-all" style="width:0%"></div></div>

                <?php foreach ($soal as $s): ?>
                    <div class="soal hidden">
                        <p class="font-display text-xl sm:text-2xl font-bold leading-snug whitespace-pre-line mt-7"><?= e($s['pertanyaan']) ?></p>
                        <div class="mt-6 space-y-3">
                            <?php foreach (['A' => 'opsi_a', 'B' => 'opsi_b', 'C' => 'opsi_c', 'D' => 'opsi_d'] as $huruf => $kolom): ?>
                                <label class="opsi flex items-center gap-4 rounded-2xl border border-line-strong bg-white px-4 py-3.5 cursor-pointer transition hover:border-primary-300 hover:bg-sea-50">
                                    <input type="radio" name="jawaban[<?= (int) $s['id_soal'] ?>]" value="<?= $huruf ?>" class="sr-only">
                                    <span class="huruf w-9 h-9 shrink-0 rounded-full border border-line-strong flex items-center justify-center text-sm font-bold text-muted"><?= $huruf ?></span>
                                    <span class="text-[15px]"><?= e($s[$kolom]) ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>

                <div class="flex items-center justify-between gap-3 mt-8 pt-5 border-t border-line">
                    <button type="button" id="tombolSebelumnya" class="btn btn-outline"><?= ikon('kiri', 'w-4 h-4') ?> Sebelumnya</button>
                    <button type="button" id="tombolBerikutnya" class="btn btn-primary">Berikutnya <?= ikon('kanan', 'w-4 h-4') ?></button>
                    <button type="submit" id="tombolSelesai" class="hidden btn btn-accent">Selesai &amp; kirim</button>
                </div>
            </div>

            <aside class="space-y-4 lg:sticky lg:top-24">
                <div class="card p-5 text-center">
                    <p class="text-xs font-semibold text-muted">Sisa waktu</p>
                    <p id="sisaWaktu" class="font-display text-4xl font-bold tabular-nums text-primary-700 mt-1" role="timer">--:--</p>
                </div>
                <div class="card p-5">
                    <p class="text-sm font-semibold mb-3">Navigasi soal</p>
                    <div id="navigasi" class="grid grid-cols-5 gap-2"></div>
                    <p class="hint mt-3"><span class="inline-block w-2.5 h-2.5 rounded-sm bg-primary-100 border border-primary-300 align-middle"></span> sudah dijawab &nbsp; <span class="inline-block w-2.5 h-2.5 rounded-sm bg-white border border-line-strong align-middle"></span> belum</p>
                    <button type="submit" id="tombolKirim" class="btn btn-outline btn-block mt-4">Kirim jawaban</button>
                </div>
            </aside>
        </div>
    </section>
</form>

<script>
(function () {
    var DURASI = <?= (int) $latihan['durasi_menit'] ?> * 60;
    var form = document.getElementById('formKuis');
    var intro = document.getElementById('intro');
    var kuis = document.getElementById('kuis');
    var soal = Array.prototype.slice.call(document.querySelectorAll('.soal'));
    var noSoal = document.getElementById('noSoal');
    var batang = document.getElementById('batangProgres');
    var navigasi = document.getElementById('navigasi');
    var sisa = document.getElementById('sisaWaktu');
    var sebelum = document.getElementById('tombolSebelumnya');
    var sesudah = document.getElementById('tombolBerikutnya');
    var selesai = document.getElementById('tombolSelesai');
    var kirim = document.getElementById('tombolKirim');
    var idx = 0, sisaDetik = DURASI, pewaktu = null, otomatis = false, berjalan = false;

    function terjawab(el) { return !!el.querySelector('input:checked'); }

    function gambarNavigasi() {
        navigasi.innerHTML = '';
        soal.forEach(function (el, i) {
            var b = document.createElement('button');
            b.type = 'button';
            b.textContent = i + 1;
            b.setAttribute('aria-label', 'Soal ' + (i + 1) + (terjawab(el) ? ', sudah dijawab' : ', belum dijawab'));
            b.className = 'h-10 rounded-lg border text-sm font-semibold transition ' +
                (i === idx ? 'bg-primary-600 text-white border-primary-600' :
                 terjawab(el) ? 'bg-primary-100 text-primary-700 border-primary-300' : 'bg-white text-muted border-line-strong hover:bg-sea-50');
            b.addEventListener('click', function () { idx = i; tampil(); });
            navigasi.appendChild(b);
        });
        var n = soal.filter(terjawab).length;
        batang.style.width = Math.round(n / soal.length * 100) + '%';
    }

    function tampil() {
        soal.forEach(function (el, i) { el.classList.toggle('hidden', i !== idx); });
        noSoal.textContent = idx + 1;
        sebelum.disabled = idx === 0;
        sesudah.classList.toggle('hidden', idx === soal.length - 1);
        selesai.classList.toggle('hidden', idx !== soal.length - 1);
        gambarNavigasi();
        window.scrollTo(0, 0);
    }

    function format(d) {
        var m = Math.floor(d / 60), s = d % 60;
        return (m < 10 ? '0' : '') + m + ':' + (s < 10 ? '0' : '') + s;
    }

    function mulai() {
        berjalan = true;
        intro.classList.add('hidden');
        kuis.classList.remove('hidden');
        sisa.textContent = format(sisaDetik);
        pewaktu = setInterval(function () {
            sisaDetik--;
            sisa.textContent = format(Math.max(0, sisaDetik));
            if (sisaDetik <= 60) { sisa.classList.remove('text-primary-700'); sisa.classList.add('text-tiger-600'); }
            if (sisaDetik <= 0) { clearInterval(pewaktu); otomatis = true; form.requestSubmit(); }
        }, 1000);
        tampil();
    }

    document.getElementById('tombolMulai').addEventListener('click', mulai);
    sebelum.addEventListener('click', function () { if (idx > 0) { idx--; tampil(); } });
    sesudah.addEventListener('click', function () { if (idx < soal.length - 1) { idx++; tampil(); } });

    // Tandai pilihan terpilih dan perbarui navigasi
    function tandai(radio) {
        radio.closest('.soal').querySelectorAll('.opsi').forEach(function (o) {
            var pilih = o.querySelector('input').checked;
            o.classList.toggle('border-primary-600', pilih);
            o.classList.toggle('bg-primary-50', pilih);
            o.classList.toggle('border-line-strong', !pilih);
            var h = o.querySelector('.huruf');
            h.classList.toggle('bg-primary-600', pilih);
            h.classList.toggle('text-white', pilih);
            h.classList.toggle('border-primary-600', pilih);
            h.classList.toggle('text-muted', !pilih);
        });
        gambarNavigasi();
    }
    document.querySelectorAll('.soal input[type=radio]').forEach(function (r) {
        r.addEventListener('change', function () { tandai(r); });
    });

    // Pintasan papan ketik: huruf A-D memilih jawaban pada soal yang tampil
    document.addEventListener('keydown', function (e) {
        if (!berjalan || e.ctrlKey || e.metaKey || e.altKey) { return; }
        var k = e.key.toUpperCase();
        if (['A', 'B', 'C', 'D'].indexOf(k) === -1) { return; }
        var radio = soal[idx].querySelector('input[value="' + k + '"]');
        if (radio) { radio.checked = true; tandai(radio); }
    });

    form.addEventListener('submit', function (e) {
        if (!otomatis) {
            var kosong = soal.filter(function (el) { return !terjawab(el); }).length;
            if (kosong > 0 && !confirm('Masih ada ' + kosong + ' soal yang belum dijawab. Kirim sekarang?')) {
                e.preventDefault();
                return;
            }
        }
        clearInterval(pewaktu);
        setTimeout(function () { [selesai, kirim, sesudah, sebelum].forEach(function (b) { b.disabled = true; }); }, 0);
    });

    // Cegah hilangnya jawaban karena tidak sengaja menutup tab saat mengerjakan
    window.addEventListener('beforeunload', function (e) {
        if (berjalan && !form.dataset.terkirim && sisaDetik > 0 && soal.some(terjawab)) { e.preventDefault(); e.returnValue = ''; }
    });
    form.addEventListener('submit', function (e) { if (!e.defaultPrevented) { form.dataset.terkirim = '1'; } });
})();
</script>
<?php
$konten = ob_get_clean();
require APP_PATH . '/views/layouts/murid.php';
