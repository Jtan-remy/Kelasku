<?php
/**
 * Pemutar video yang mengikuti rasio asli video (tidak ada kotak 16:9 paksa).
 *  - Berkas / tautan langsung: rasio dibaca dari metadata video (skrip app.js), awalnya kotak 1:1.
 *  - YouTube / Vimeo / Drive: memakai rasio penyedia (16:9, atau 9:16 untuk Shorts).
 * Tinggi dibatasi (default 72vh) sehingga video portrait tetap utuh tanpa harus layar penuh.
 *
 * Variabel: $sumberPemutar (hasil KontenModel::sumberVideo), $posterPemutar (string, opsional),
 *           $tinggiMaks (opsional, mis. '72vh'), $judulPemutar (opsional)
 */
$sp         = $sumberPemutar ?? KontenModel::sumberVideo('');
$poster     = (string) ($posterPemutar ?? '');
$tinggiMaks = (string) ($tinggiMaks ?? '72vh');
$judulPlay  = (string) ($judulPemutar ?? 'Video pembelajaran');
$ar         = is_numeric($sp['rasio'] ?? null) ? number_format((float) $sp['rasio'], 4, '.', '') : '1';
?>
<div class="vp-stage">
    <div class="vp" style="--ar: <?= e($ar) ?>; --vp-maxh: <?= e($tinggiMaks) ?>">
        <?php if (in_array($sp['jenis'], ['berkas', 'langsung'], true)): ?>
            <video controls playsinline preload="metadata" title="<?= e($judulPlay) ?>"
                   <?= $poster !== '' ? 'poster="' . e($poster) . '"' : '' ?> src="<?= e($sp['url']) ?>">
                Peramban Anda tidak mendukung pemutar video.
            </video>
        <?php elseif (!empty($sp['embed'])): ?>
            <iframe src="<?= e($sp['embed']) ?>" title="<?= e($judulPlay) ?>" loading="lazy" allowfullscreen
                    allow="accelerometer; clipboard-write; encrypted-media; picture-in-picture; fullscreen"
                    referrerpolicy="strict-origin-when-cross-origin"></iframe>
        <?php else: ?>
            <div class="absolute inset-0 flex flex-col items-center justify-center gap-2 p-6 text-center text-white/80">
                <?= ikon('video', 'w-10 h-10 opacity-80') ?>
                <p class="text-sm">Belum ada video untuk dipratinjau.</p>
            </div>
        <?php endif; ?>
    </div>
</div>
<p class="vp-meta"><span data-vp-label><?= e($sp['label'] ?? '') ?></span> <span data-vp-info></span></p>
