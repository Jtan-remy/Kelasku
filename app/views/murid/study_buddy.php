<?php
/** Variabel: $daftarBuddy, $jsonData, $paket, $kuotaDipakai, $kuotaBatas, $permintaan, $tglMin, $tglMaks, $csrf */
$labelStatus = ['MENUNGGU' => 'Menunggu konfirmasi', 'DITERIMA' => 'Diterima', 'SELESAI' => 'Selesai', 'DITOLAK' => 'Tidak dilanjutkan'];
$sisaKuota = max(0, $kuotaBatas - $kuotaDipakai);
$persenKuota = $kuotaBatas > 0 ? min(100, (int) round($kuotaDipakai / $kuotaBatas * 100)) : 100;
ob_start();
?>
<div class="space-y-6">
    <header>
        <h1 class="font-display text-3xl font-bold">Study Buddy</h1>
        <p class="text-muted mt-1">Teman diskusi dan pendamping belajar. Bukan layanan psikologi atau penanganan darurat.</p>
    </header>

    <div class="grid grid-cols-1 lg:grid-cols-[minmax(0,26rem)_minmax(0,1fr)] xl:grid-cols-[minmax(0,30rem)_minmax(0,1fr)] gap-6 items-start">

        <!-- Form permintaan -->
        <section class="card p-6 lg:sticky lg:top-24">
            <h2 class="font-display text-xl font-bold mb-4">Ajukan pendampingan</h2>

            <?php if (!$daftarBuddy): ?>
                <p class="empty">Belum ada Study Buddy yang tersedia saat ini. Coba lagi nanti.</p>
            <?php else: ?>
                <form method="POST" action="<?= e(BASE_URL . '/murid/ajukan-pendampingan') ?>" class="space-y-4" id="formBuddy">
                    <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">

                    <div>
                        <label for="buddy" class="label">Study Buddy</label>
                        <select id="buddy" name="buddy" required class="field">
                            <option value="">Pilih Study Buddy</option>
                            <?php foreach ($daftarBuddy as $idb => $b): ?><option value="<?= (int) $idb ?>"><?= e($b['nama']) ?></option><?php endforeach; ?>
                        </select>
                        <p id="infoBuddy" class="hint"></p>
                    </div>
                    <div>
                        <label for="topik" class="label">Topik pendampingan</label>
                        <select id="topik" name="topik" required class="field" disabled><option value="">Pilih Study Buddy dahulu</option></select>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="tanggal" class="label">Tanggal</label>
                            <input type="date" id="tanggal" name="tanggal" required min="<?= e($tglMin) ?>" max="<?= e($tglMaks) ?>" class="field">
                        </div>
                        <div>
                            <label for="slot" class="label">Waktu</label>
                            <select id="slot" name="slot" required class="field" disabled><option value="">Pilih tanggal</option></select>
                        </div>
                    </div>
                    <div>
                        <label for="pesan" class="label">Ceritakan kebutuhanmu</label>
                        <textarea id="pesan" name="pesan" rows="4" required minlength="10" maxlength="1000" placeholder="Contoh: aku kesulitan membagi waktu antara tugas sekolah dan persiapan ujian." class="field"></textarea>
                    </div>
                    <button type="submit" id="tombolKirim" class="btn btn-primary btn-block py-3">Kirim permintaan</button>
                    <p class="hint">Tanggal dapat dipilih mulai besok. Sesi berlangsung 30 menit lewat layanan eksternal (WhatsApp atau Google Meet).</p>
                </form>
            <?php endif; ?>
        </section>

        <div class="space-y-6 min-w-0">
            <!-- Kuota -->
            <section class="card p-6">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <p class="text-sm text-muted">Kuota pendampingan minggu ini</p>
                        <p class="font-display text-4xl font-bold mt-1 text-primary-700"><?= $sisaKuota ?> <span class="text-base font-normal font-sans text-muted">sisa dari <?= (int) $kuotaBatas ?></span></p>
                    </div>
                    <div class="text-right">
                        <span class="badge badge-gold"><?= e($paket['paket']['nama_paket']) ?></span>
                        <?php if (!$paket['berbayar']): ?><p class="mt-2"><a href="<?= e(BASE_URL . '/murid/langganan') ?>" class="text-sm font-semibold text-primary-700 hover:underline">Tambah kuota</a></p><?php endif; ?>
                    </div>
                </div>
                <?php if ($kuotaBatas > 0): ?>
                    <div class="h-2.5 rounded-full bg-mist mt-4 overflow-hidden"><div class="h-full rounded-full <?= $persenKuota >= 100 ? 'bg-tiger' : 'bg-primary-400' ?>" style="width: <?= $persenKuota ?>%"></div></div>
                <?php endif; ?>
            </section>

            <!-- Permintaan saya -->
            <section>
                <h2 class="font-display text-xl font-bold mb-4">Permintaan saya</h2>
                <?php if (!$permintaan): ?>
                    <p class="empty">Belum ada permintaan. Isi formulir di samping untuk memulai.</p>
                <?php endif; ?>
                <div class="space-y-3">
                    <?php foreach ($permintaan as $p): ?>
                        <article class="card p-5">
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex items-center gap-3 min-w-0">
                                    <span class="arch-sm w-10 h-11 shrink-0 bg-primary-100 text-primary-700 font-display font-bold flex items-end justify-center pb-1"><?= e(inisial($p['nama_buddy'])) ?></span>
                                    <div class="min-w-0">
                                        <p class="font-semibold truncate"><?= e($p['nama_buddy']) ?></p>
                                        <p class="text-xs text-muted"><?= e($p['topik_pendampingan']) ?></p>
                                    </div>
                                </div>
                                <?= lencana($p['status'], $labelStatus[$p['status']] ?? $p['status']) ?>
                            </div>
                            <p class="text-sm mt-3 flex items-center gap-2"><?= ikon('kalender', 'w-4 h-4 text-primary-600') ?><?= e(tanggalId($p['tanggal_pendampingan'])) ?> &bull; <?= e($p['slot_waktu']) ?></p>

                            <?php if ($p['status'] === 'DITERIMA'): ?>
                                <?php if ($p['wa'] || $p['meet']): ?>
                                    <div class="grid grid-cols-2 gap-2 mt-4 max-w-sm">
                                        <?php foreach ([['WhatsApp', $p['wa']], ['Google Meet', $p['meet']]] as [$nama, $url]): ?>
                                            <?php if ($url): ?>
                                                <a href="<?= e($url) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary btn-sm"><?= e($nama) ?> &#8599;</a>
                                            <?php else: ?>
                                                <span class="btn btn-outline btn-sm opacity-60 cursor-not-allowed"><?= e($nama) ?> belum diatur</span>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    </div>
                                    <p class="hint">Membuka layanan di luar aplikasi. Percakapan tidak disimpan di platform ini.</p>
                                <?php else: ?>
                                    <p class="hint">Study Buddy akan menghubungimu untuk mengonfirmasi sesi.</p>
                                <?php endif; ?>
                            <?php endif; ?>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>

            <p class="alert alert-info"><?= ikon('info', 'w-5 h-5 shrink-0 mt-px') ?><span>Jika kamu merasa sangat tertekan atau membutuhkan bantuan profesional, hubungi guru BK (Bimbingan Konseling), psikolog, atau layanan darurat. Study Buddy tidak memberikan diagnosis.</span></p>
        </div>
    </div>
</div>

<?php if ($daftarBuddy): ?>
<script type="application/json" id="dataBuddy"><?= $jsonData ?></script>
<script>
(function () {
    var raw = JSON.parse(document.getElementById('dataBuddy').textContent);
    var data = raw.buddy, old = raw.old || {};
    var NAMA_HARI = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    var selBuddy = document.getElementById('buddy'), selTopik = document.getElementById('topik');
    var inTgl = document.getElementById('tanggal'), selSlot = document.getElementById('slot');
    var info = document.getElementById('infoBuddy');

    function opsi(sel, nilai, teks) {
        var o = document.createElement('option');
        o.value = nilai; o.textContent = teks;
        sel.appendChild(o);
    }

    function isiTopik(pilih) {
        var b = data[selBuddy.value];
        selTopik.innerHTML = '';
        selTopik.disabled = !b;
        opsi(selTopik, '', b ? 'Pilih topik' : 'Pilih Study Buddy dahulu');
        if (b) { b.topik.forEach(function (t) { opsi(selTopik, t, t); }); }
        if (pilih) { selTopik.value = pilih; }
        info.textContent = b ? b.perkenalan : '';
    }

    function isiSlot(pilih) {
        var b = data[selBuddy.value];
        selSlot.innerHTML = '';
        selSlot.disabled = true;
        if (!b || !inTgl.value) { opsi(selSlot, '', 'Pilih tanggal'); return; }
        var p = inTgl.value.split('-');
        var hari = NAMA_HARI[new Date(+p[0], +p[1] - 1, +p[2]).getDay()];
        var terpakai = (b.terpakai && b.terpakai[inTgl.value]) || [];
        var tersedia = (b.slot[hari] || []).filter(function (s) { return terpakai.indexOf(s) === -1; });
        if (!tersedia.length) { opsi(selSlot, '', 'Tidak ada waktu tersedia pada hari ' + hari); return; }
        opsi(selSlot, '', 'Pilih waktu');
        tersedia.forEach(function (s) { opsi(selSlot, s, s); });
        selSlot.disabled = false;
        if (pilih) { selSlot.value = pilih; }
    }

    selBuddy.addEventListener('change', function () { isiTopik(''); isiSlot(''); });
    inTgl.addEventListener('change', function () { isiSlot(''); });

    // Isi ulang pilihan sebelumnya bila permintaan gagal divalidasi
    if (old.buddy && data[old.buddy]) {
        selBuddy.value = old.buddy;
        isiTopik(old.topik || '');
        inTgl.value = old.tanggal || '';
        isiSlot(old.slot || '');
        document.getElementById('pesan').value = old.pesan || '';
    }

    document.getElementById('formBuddy').addEventListener('submit', function () {
        setTimeout(function () { document.getElementById('tombolKirim').disabled = true; }, 0);
    });
})();
</script>
<?php endif; ?>
<?php
$konten = ob_get_clean();
require APP_PATH . '/views/layouts/murid.php';
