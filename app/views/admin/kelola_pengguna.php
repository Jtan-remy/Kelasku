<?php
$angka = fn($n) => number_format((int) $n, 0, ',', '.');
$labelPeran  = ['murid' => 'Siswa', 'guru' => 'Guru', 'study_buddy' => 'Study Buddy', 'admin' => 'Admin'];
$labelStatus = ['AKTIF' => 'Aktif', 'MENUNGGU' => 'Menunggu verifikasi', 'NONAKTIF' => 'Nonaktif'];
// Membuat URL daftar dengan filter yang dipertahankan
$urlDaftar = fn(array $ubah = []) => e(BASE_URL . '/admin/kelola-pengguna?' . http_build_query(
    array_filter(array_merge($filter, $ubah), fn($v) => $v !== '' && $v !== null)
));
$mulai = $total === 0 ? 0 : ($halaman - 1) * $perHalaman + 1;
$akhir = min($total, $halaman * $perHalaman);
$tab = [
    ''            => 'Semua (' . $angka(array_sum($perPeran)) . ')',
    'murid'       => 'Siswa (' . $angka($perPeran['murid']) . ')',
    'guru'        => 'Guru (' . $angka($perPeran['guru']) . ')',
    'study_buddy' => 'Study Buddy (' . $angka($perPeran['study_buddy']) . ')',
    'admin'       => 'Admin (' . $angka($perPeran['admin']) . ')',
];
$inputKelas = 'field';
ob_start();
?>
<div class="max-w-6xl space-y-4">
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
            <h1 class="font-display text-2xl sm:text-3xl font-bold">Kelola pengguna</h1>
            <p class="text-sm text-muted mt-1">Kelola akses siswa, guru, dan Study Buddy.</p>
        </div>
        <button type="button" id="bukaTambah" class="btn btn-primary">+ Tambah pengguna</button>
    </div>

    <!-- Filter -->
    <form method="GET" action="<?= e(BASE_URL . '/admin/kelola-pengguna') ?>" class="grid grid-cols-1 sm:grid-cols-[1fr_auto_auto_auto] gap-2">
        <input type="text" name="q" value="<?= e($filter['q']) ?>" placeholder="Cari nama atau email..." maxlength="100" class="<?= $inputKelas ?>">
        <select name="peran" class="<?= $inputKelas ?>">
            <option value="">Peran: Semua</option>
            <?php foreach ($labelPeran as $v => $l): ?>
                <option value="<?= e($v) ?>" <?= $filter['peran'] === $v ? 'selected' : '' ?>>Peran: <?= e($l) ?></option>
            <?php endforeach; ?>
        </select>
        <select name="status" class="<?= $inputKelas ?>">
            <option value="">Status: Semua</option>
            <?php foreach ($labelStatus as $v => $l): ?>
                <option value="<?= e($v) ?>" <?= $filter['status'] === $v ? 'selected' : '' ?>>Status: <?= e($l) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-outline">Terapkan</button>
    </form>

    <!-- Tab peran -->
    <div class="flex flex-wrap gap-2 text-sm">
        <?php foreach ($tab as $nilai => $label): ?>
            <?php $aktif = $filter['peran'] === $nilai; ?>
            <a href="<?= $urlDaftar(['peran' => $nilai, 'halaman' => null]) ?>"
               class="rounded-md px-3 py-1.5 border <?= $aktif ? 'bg-primary-600 text-white border-primary-600' : 'bg-white border-line hover:bg-sea-50' ?>">
                <?= e($label) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <!-- Tabel -->
    <div class="card overflow-x-auto">
        <table class="tbl">
            <thead>
                <tr>
                    <th>Nama pengguna</th>
                    <th>Email</th>
                    <th>Peran</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!$daftar): ?>
                    <tr><td colspan="5" class="px-4 py-8 text-center text-muted">Tidak ada pengguna yang cocok dengan filter.</td></tr>
                <?php endif; ?>
                <?php foreach ($daftar as $p): ?>
                    <?php $diriSendiri = (int) $p['id_pengguna'] === (int) $pengguna['id']; ?>
                    <tr>
                        <td class="px-4 py-3 font-semibold"><?= e($p['nama_lengkap']) ?><?= $diriSendiri ? ' <span class="text-xs font-normal text-muted">(Anda)</span>' : '' ?></td>
                        <td class="px-4 py-3 text-muted"><?= e($p['email']) ?></td>
                        <td class="px-4 py-3"><?= e($labelPeran[$p['peran']] ?? $p['peran']) ?></td>
                        <td class="px-4 py-3">
                            <?= lencana($p['status_akun'], $labelStatus[$p['status_akun']] ?? $p['status_akun']) ?>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2">
                                <?php if ($p['status_akun'] === 'MENUNGGU' && !$diriSendiri): ?>
                                    <form method="POST" action="<?= e(BASE_URL . '/admin/ubah-status-pengguna') ?>">
                                        <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
                                        <input type="hidden" name="id_pengguna" value="<?= (int) $p['id_pengguna'] ?>">
                                        <input type="hidden" name="status" value="AKTIF">
                                        <button type="submit" class="btn btn-primary btn-sm">Verifikasi</button>
                                    </form>
                                <?php endif; ?>
                                <button type="button" class="btn-edit text-xs font-semibold underline"
                                        data-id="<?= (int) $p['id_pengguna'] ?>"
                                        data-nama="<?= e($p['nama_lengkap']) ?>"
                                        data-email="<?= e($p['email']) ?>"
                                        data-peran="<?= e($labelPeran[$p['peran']] ?? $p['peran']) ?>"
                                        data-status="<?= e($p['status_akun']) ?>"
                                        data-dibuat="<?= e(date('d-m-Y', strtotime($p['dibuat_pada']))) ?>"
                                        data-diri="<?= $diriSendiri ? '1' : '0' ?>">Lihat / Edit</button>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="flex flex-wrap items-center justify-between gap-2 border-t border-line px-4 py-3 text-xs text-muted">
            <span>Menampilkan <?= $angka($mulai) ?>&ndash;<?= $angka($akhir) ?> dari <?= $angka($total) ?> pengguna</span>
            <div class="flex gap-2">
                <?php if ($halaman > 1): ?>
                    <a href="<?= $urlDaftar(['halaman' => $halaman - 1]) ?>" class="btn btn-outline btn-sm">Sebelumnya</a>
                <?php else: ?>
                    <span class="btn btn-outline btn-sm opacity-50 pointer-events-none">Sebelumnya</span>
                <?php endif; ?>
                <?php if ($halaman < $jumlahHalaman): ?>
                    <a href="<?= $urlDaftar(['halaman' => $halaman + 1]) ?>" class="btn btn-outline btn-sm">Berikutnya</a>
                <?php else: ?>
                    <span class="btn btn-outline btn-sm opacity-50 pointer-events-none">Berikutnya</span>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="card p-4">
        <h2 class="font-semibold text-sm">Hak akses berdasarkan peran</h2>
        <p class="text-xs text-muted mt-1">Siswa: belajar &bull; Guru: membuat konten &bull; Study Buddy: pendampingan &bull; Admin: pengelolaan platform</p>
    </div>
</div>

<!-- Modal: tambah pengguna -->
<div id="modalTambah" class="hidden fixed inset-0 z-50 bg-ink/50 flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white rounded-xl border border-line p-6">
        <h2 class="text-lg font-bold">Tambah pengguna</h2>
        <form method="POST" action="<?= e(BASE_URL . '/admin/tambah-pengguna') ?>" class="mt-4 space-y-3">
            <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
            <div><label class="label" for="tpNama">Nama</label>
                <input id="tpNama" name="nama" type="text" required maxlength="100" class="<?= $inputKelas ?>"></div>
            <div><label class="label" for="tpEmail">Email</label>
                <input id="tpEmail" name="email" type="email" required maxlength="120" class="<?= $inputKelas ?>"></div>
            <div><label class="label" for="tpPass">Password</label>
                <div class="pw-wrap">
                    <input id="tpPass" name="password" type="password" required minlength="8" maxlength="72" autocomplete="new-password" class="<?= $inputKelas ?>">
                    <button type="button" class="pw-toggle" data-toggle-password aria-controls="tpPass" aria-pressed="false" aria-label="Tampilkan password">
                        <span class="ico-on"><?= ikon('mata', 'w-5 h-5') ?></span><span class="ico-off"><?= ikon('mata-coret', 'w-5 h-5') ?></span>
                    </button>
                </div></div>
            <div class="grid grid-cols-2 gap-3">
                <div><label class="label" for="tpRole">Peran</label>
                    <select id="tpRole" name="role" required class="<?= $inputKelas ?>">
                        <?php foreach ($labelPeran as $v => $l): ?><option value="<?= e($v) ?>"><?= e($l) ?></option><?php endforeach; ?>
                    </select></div>
                <div><label class="label" for="tpStatus">Status</label>
                    <select id="tpStatus" name="status" required class="<?= $inputKelas ?>">
                        <?php foreach ($labelStatus as $v => $l): ?><option value="<?= e($v) ?>"><?= e($l) ?></option><?php endforeach; ?>
                    </select></div>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" data-tutup class="btn btn-outline">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: lihat / edit status -->
<div id="modalEdit" class="hidden fixed inset-0 z-50 bg-ink/50 flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white rounded-xl border border-line p-6">
        <h2 class="text-lg font-bold">Detail pengguna</h2>
        <dl class="mt-4 text-sm space-y-2">
            <div class="flex justify-between gap-4"><dt class="text-muted">Nama</dt><dd id="edNama" class="font-semibold text-right"></dd></div>
            <div class="flex justify-between gap-4"><dt class="text-muted">Email</dt><dd id="edEmail" class="text-right break-all"></dd></div>
            <div class="flex justify-between gap-4"><dt class="text-muted">Peran</dt><dd id="edPeran" class="text-right"></dd></div>
            <div class="flex justify-between gap-4"><dt class="text-muted">Terdaftar</dt><dd id="edDibuat" class="text-right"></dd></div>
        </dl>
        <form method="POST" action="<?= e(BASE_URL . '/admin/ubah-status-pengguna') ?>" class="mt-4 space-y-3">
            <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
            <input type="hidden" name="id_pengguna" id="edId">
            <div><label class="label" for="edStatus">Status akun</label>
                <select id="edStatus" name="status" class="<?= $inputKelas ?>">
                    <?php foreach ($labelStatus as $v => $l): ?><option value="<?= e($v) ?>"><?= e($l) ?></option><?php endforeach; ?>
                </select>
                <p id="edCatatanDiri" class="hidden text-xs text-muted mt-1">Status akun Anda sendiri tidak dapat diubah.</p></div>
            <div class="flex justify-end gap-2">
                <button type="button" data-tutup class="btn btn-outline">Tutup</button>
                <button type="submit" id="edSimpan" class="btn btn-primary">Simpan status</button>
            </div>
        </form>
    </div>
</div>

<script>
(function () {
    var modalTambah = document.getElementById('modalTambah');
    var modalEdit   = document.getElementById('modalEdit');
    var buka  = function (m) { m.classList.remove('hidden'); };
    var tutup = function () { modalTambah.classList.add('hidden'); modalEdit.classList.add('hidden'); };

    document.getElementById('bukaTambah').addEventListener('click', function () { buka(modalTambah); });

    document.querySelectorAll('.btn-edit').forEach(function (tombol) {
        tombol.addEventListener('click', function () {
            var d = tombol.dataset;
            document.getElementById('edId').value = d.id;
            document.getElementById('edNama').textContent = d.nama;
            document.getElementById('edEmail').textContent = d.email;
            document.getElementById('edPeran').textContent = d.peran;
            document.getElementById('edDibuat').textContent = d.dibuat;
            var pilih = document.getElementById('edStatus');
            pilih.value = d.status;
            var diri = d.diri === '1';
            pilih.disabled = diri;
            document.getElementById('edSimpan').disabled = diri;
            document.getElementById('edCatatanDiri').classList.toggle('hidden', !diri);
            buka(modalEdit);
        });
    });

    document.querySelectorAll('[data-tutup]').forEach(function (el) { el.addEventListener('click', tutup); });
    [modalTambah, modalEdit].forEach(function (m) {
        m.addEventListener('click', function (e) { if (e.target === m) tutup(); });
    });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') tutup(); });
})();
</script>
<?php
$konten = ob_get_clean();
require APP_PATH . '/views/layouts/sidebar.php';