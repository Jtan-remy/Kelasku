<?php
/** Variabel: $profil, $streak, $ringkasan, $paketAktif, $riwayat, $csrf */
$rata = $ringkasan['latihan_selesai'] > 0 ? (int) round($ringkasan['rata_skor']) : '-';
ob_start();
?>
<div class="space-y-6">
    <header class="flex flex-wrap items-center gap-5">
        <span class="arch w-20 h-24 shrink-0 bg-primary-400 text-white font-display text-4xl font-bold flex items-end justify-center pb-3"><?= e(inisial($profil['nama_lengkap'])) ?></span>
        <div class="min-w-0">
            <h1 class="font-display text-3xl font-bold truncate"><?= e($profil['nama_lengkap']) ?></h1>
            <p class="text-muted"><?= e($profil['email']) ?></p>
            <p class="text-sm text-muted mt-0.5">
                <?= $profil['jenjang_kelas'] !== '' ? 'Kelas ' . e($profil['jenjang_kelas']) : '' ?>
                <?= !empty($profil['universitas_tujuan']) ? ' &bull; Tujuan: ' . e($profil['universitas_tujuan']) : '' ?>
            </p>
        </div>
    </header>

    <div class="grid grid-cols-1 lg:grid-cols-[minmax(0,26rem)_minmax(0,1fr)] gap-6 items-start">
        <div class="space-y-6">
            <section class="card p-5">
                <dl class="grid grid-cols-3 text-center divide-x divide-line">
                    <div><dd class="font-display text-3xl font-bold text-tiger-600"><?= (int) $streak ?></dd><dt class="text-[11px] text-muted mt-0.5">Hari beruntun</dt></div>
                    <div><dd class="font-display text-3xl font-bold text-primary-700"><?= (int) $ringkasan['latihan_selesai'] ?></dd><dt class="text-[11px] text-muted mt-0.5">Latihan selesai</dt></div>
                    <div><dd class="font-display text-3xl font-bold text-primary-700"><?= e((string) $rata) ?></dd><dt class="text-[11px] text-muted mt-0.5">Rata-rata skor</dt></div>
                </dl>
            </section>

            <section class="card p-6">
                <h2 class="font-display text-lg font-bold mb-4">Data belajar</h2>
                <form method="POST" action="<?= e(BASE_URL . '/murid/ubah-profil') ?>" class="space-y-4" data-lock>
                    <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
                    <div>
                        <label for="jenjang_kelas" class="label">Jenjang kelas</label>
                        <input type="text" id="jenjang_kelas" name="jenjang_kelas" required maxlength="30" list="listJenjang" value="<?= e($profil['jenjang_kelas']) ?>" class="field">
                        <datalist id="listJenjang"><?php foreach (['10 SMA', '11 SMA', '12 SMA'] as $j): ?><option value="<?= e($j) ?>"><?php endforeach; ?></datalist>
                    </div>
                    <div>
                        <label for="universitas_tujuan" class="label">Universitas tujuan <span class="font-normal text-muted">(opsional)</span></label>
                        <input type="text" id="universitas_tujuan" name="universitas_tujuan" maxlength="100" value="<?= e((string) $profil['universitas_tujuan']) ?>" class="field">
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Simpan perubahan</button>
                </form>
            </section>

            <form method="POST" action="<?= e(BASE_URL . '/auth/logout') ?>">
                <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
                <button type="submit" class="btn btn-outline btn-block"><?= ikon('keluar', 'w-4 h-4') ?> Keluar dari akun</button>
            </form>
        </div>

        <div class="space-y-6 min-w-0">
            <!-- Paket aktif -->
            <section class="card p-6 flex flex-wrap items-center justify-between gap-4">
                <div>
                    <p class="text-sm text-muted">Paket langganan</p>
                    <p class="font-display text-2xl font-bold mt-0.5"><?= e($paketAktif['paket']['nama_paket']) ?></p>
                    <p class="text-sm text-muted mt-1">
                        Pendampingan hingga <?= (int) $paketAktif['paket']['batas_pendampingan_mingguan'] ?> kali per minggu<?= $paketAktif['berbayar'] && $paketAktif['berlaku_hingga'] ? ' &bull; berlaku hingga ' . e(tanggalId($paketAktif['berlaku_hingga'])) : '' ?>.
                    </p>
                </div>
                <a href="<?= e(BASE_URL . '/murid/langganan') ?>" class="btn <?= $paketAktif['berbayar'] ? 'btn-outline' : 'btn-accent' ?>"><?= $paketAktif['berbayar'] ? 'Kelola langganan' : 'Lihat paket' ?></a>
            </section>

            <!-- Riwayat latihan -->
            <section>
                <h2 class="font-display text-xl font-bold mb-4">Riwayat latihan</h2>
                <?php if (!$riwayat): ?>
                    <p class="empty">Belum ada latihan yang diselesaikan. <a href="<?= e(BASE_URL . '/murid/belajar') ?>" class="font-semibold text-primary-700 hover:underline">Mulai berlatih</a></p>
                <?php endif; ?>
                <ul class="space-y-3">
                    <?php foreach ($riwayat as $r): ?>
                        <li>
                            <a href="<?= e(BASE_URL . '/murid/hasil-latihan/' . (int) $r['id_riwayat']) ?>" class="card flex items-center justify-between gap-4 px-5 py-4 hover:border-primary-300 hover:shadow-md transition">
                                <span class="min-w-0">
                                    <span class="block font-semibold truncate"><?= e($r['judul_latihan']) ?></span>
                                    <span class="block text-xs text-muted mt-0.5"><?= e(tanggalId($r['selesai_pada'])) ?> &bull; <?= (int) $r['jumlah_benar'] ?>/<?= (int) $r['total_soal'] ?> benar</span>
                                </span>
                                <span class="shrink-0 w-12 h-12 rounded-full bg-primary-50 border-2 border-primary-300 text-primary-700 flex items-center justify-center font-display font-bold"><?= (int) round((float) $r['skor']) ?></span>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </section>
        </div>
    </div>
</div>
<?php
$konten = ob_get_clean();
require APP_PATH . '/views/layouts/murid.php';
