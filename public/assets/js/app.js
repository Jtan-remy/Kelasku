/* KelasKU - skrip bersama (tanpa dependensi) */
(function () {
    'use strict';

    // ---------- 1. Tombol mata pada kolom password ----------
    document.querySelectorAll('[data-toggle-password]').forEach(function (tombol) {
        var input = document.getElementById(tombol.getAttribute('aria-controls'));
        if (!input) { return; }
        tombol.addEventListener('click', function () {
            var tampil = input.type === 'password';
            input.type = tampil ? 'text' : 'password';
            tombol.setAttribute('aria-pressed', tampil ? 'true' : 'false');
            tombol.setAttribute('aria-label', tampil ? 'Sembunyikan password' : 'Tampilkan password');
            input.focus({ preventScroll: true });
        });
    });

    // ---------- 2. Cegah klik ganda pada formulir [data-lock] ----------
    document.querySelectorAll('form[data-lock]').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            if (e.defaultPrevented) { return; }
            // Ditunda agar nilai tombol submit tetap ikut terkirim
            setTimeout(function () {
                form.querySelectorAll('button[type="submit"]').forEach(function (b) {
                    b.disabled = true;
                    if (b.dataset.lockText) { b.textContent = b.dataset.lockText; }
                });
            }, 0);
        });
    });

    window.addEventListener('pageshow', function (e) {
        if (!e.persisted) { return; }
        document.querySelectorAll('form[data-lock] button[type="submit"]').forEach(function (b) { b.disabled = false; });
    });

    // ---------- 3. Menu samping pada layar kecil ----------
    document.querySelectorAll('[data-menu-toggle]').forEach(function (tombol) {
        var menu = document.getElementById(tombol.getAttribute('aria-controls'));
        if (!menu) { return; }
        tombol.addEventListener('click', function () {
            var buka = menu.classList.toggle('hidden') === false;
            tombol.setAttribute('aria-expanded', buka ? 'true' : 'false');
        });
    });

    // ---------- 4. Pemutar video adaptif: ikuti rasio asli video ----------
    // Kotak .vp awalnya 1:1; setelah metadata terbaca, --ar diganti dengan lebar/tinggi video sebenarnya.
    function pasangPemutar(kotak, sesudahMetadata) {
        var video = kotak.querySelector('video');
        var stage = kotak.closest ? kotak.closest('.vp-stage') : null;
        var meta = stage ? stage.nextElementSibling : null;
        var info = meta && meta.querySelector ? meta.querySelector('[data-vp-info]') : null;
        if (!video) { return; }
        function sesuaikan() {
            if (video.videoWidth > 0 && video.videoHeight > 0) {
                kotak.style.setProperty('--ar', (video.videoWidth / video.videoHeight).toFixed(4));
                if (info) { info.textContent = '\u00b7 ' + video.videoWidth + ' \u00d7 ' + video.videoHeight + ' px'; }
                if (sesudahMetadata) { sesudahMetadata(video); }
            }
        }
        video.addEventListener('loadedmetadata', sesuaikan);
        if (video.readyState >= 1) { sesuaikan(); }
    }
    document.querySelectorAll('.vp').forEach(function (kotak) { pasangPemutar(kotak); });
    window.KelasKU = window.KelasKU || {};
    window.KelasKU.pasangPemutar = pasangPemutar;

    // ---------- 5. Pencarian realtime ----------
    // Atribut pada <input data-live-search>:
    //   data-live-url    : alamat endpoint yang mengembalikan potongan HTML
    //   data-live-target : id elemen tempat hasil dimasukkan
    //   data-live-form   : (opsional) id <form> yang nilainya ikut dikirim (filter, tab, dll.)
    //   data-live-mode   : "list" (ganti daftar) atau "dropdown" (panel hasil di bawah input)
    //   data-live-history: "1" = perbarui alamat halaman (history.replaceState)
    document.querySelectorAll('[data-live-search]').forEach(function (input) {
        var url = input.dataset.liveUrl;
        var target = document.getElementById(input.dataset.liveTarget);
        var form = input.dataset.liveForm ? document.getElementById(input.dataset.liveForm) : input.form;
        var mode = input.dataset.liveMode === 'dropdown' ? 'dropdown' : 'list';
        var riwayat = input.dataset.liveHistory === '1';
        if (!url || !target) { return; }

        var pewaktu = null, kontrol = null, nomor = 0;

        function parameter() {
            var p = new URLSearchParams();
            if (form) {
                new FormData(form).forEach(function (nilai, kunci) {
                    if (typeof nilai === 'string' && nilai !== '' && kunci !== 'csrf_token') { p.set(kunci, nilai); }
                });
            }
            var q = input.value.trim();
            if (q !== '') { p.set('q', q); } else { p.delete('q'); }
            return p;
        }

        function tutupPanel() { if (mode === 'dropdown') { target.classList.add('hidden'); } }

        function muat() {
            var p = parameter();
            if (mode === 'dropdown' && !p.get('q')) {
                if (kontrol) { kontrol.abort(); }
                tutupPanel();
                return;
            }
            if (kontrol) { kontrol.abort(); }
            kontrol = ('AbortController' in window) ? new AbortController() : null;
            var saya = ++nomor;
            p.set('ajax', '1');
            target.setAttribute('aria-busy', 'true');
            if (mode === 'list') { target.classList.add('live-busy'); }

            fetch(url + '?' + p.toString(), {
                credentials: 'same-origin',
                headers: { 'X-Requested-With': 'fetch', 'Accept': 'text/html' },
                signal: kontrol ? kontrol.signal : undefined
            }).then(function (res) {
                if (res.redirected && res.url.indexOf('/auth/login') !== -1) { window.location.reload(); return null; }
                if (!res.ok) { throw new Error('http ' + res.status); }
                return res.text();
            }).then(function (html) {
                if (html === null || saya !== nomor) { return; }
                target.innerHTML = html; // HTML sudah di-escape di server
                if (mode === 'dropdown') { target.classList.remove('hidden'); }
                if (riwayat && window.history && history.replaceState) {
                    p.delete('ajax');
                    var qs = p.toString();
                    history.replaceState(null, '', window.location.pathname + (qs ? '?' + qs : ''));
                }
            }).catch(function (err) {
                if (err && err.name === 'AbortError') { return; }
                target.innerHTML = '<p class="empty">Pencarian gagal dimuat. Periksa koneksi lalu coba lagi.</p>';
                if (mode === 'dropdown') { target.classList.remove('hidden'); }
            }).then(function () {
                if (saya === nomor) {
                    target.removeAttribute('aria-busy');
                    target.classList.remove('live-busy');
                }
            });
        }

        function tunda() { clearTimeout(pewaktu); pewaktu = setTimeout(muat, 250); }

        input.addEventListener('input', tunda);
        if (form) {
            // Mode daftar: Enter tidak memuat ulang halaman karena hasil sudah realtime.
            // Mode dropdown: Enter tetap membuka halaman hasil lengkap.
            if (mode === 'list') {
                form.addEventListener('submit', function (e) { e.preventDefault(); clearTimeout(pewaktu); muat(); });
            }
            form.querySelectorAll('select, input[type="radio"], input[type="checkbox"]').forEach(function (el) {
                el.addEventListener('change', function () { clearTimeout(pewaktu); muat(); });
            });
        }

        if (mode === 'dropdown') {
            input.addEventListener('focus', function () { if (input.value.trim() !== '' && target.innerHTML.trim() !== '') { target.classList.remove('hidden'); } });
            input.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') { tutupPanel(); }
                if (e.key === 'ArrowDown') {
                    var a = target.querySelector('a');
                    if (a) { e.preventDefault(); a.focus(); }
                }
            });
            target.addEventListener('keydown', function (e) {
                var tautan = Array.prototype.slice.call(target.querySelectorAll('a'));
                var i = tautan.indexOf(document.activeElement);
                if (e.key === 'ArrowDown' && i < tautan.length - 1) { e.preventDefault(); tautan[i + 1].focus(); }
                if (e.key === 'ArrowUp') { e.preventDefault(); if (i > 0) { tautan[i - 1].focus(); } else { input.focus(); } }
                if (e.key === 'Escape') { tutupPanel(); input.focus(); }
            });
            document.addEventListener('click', function (e) {
                if (!target.contains(e.target) && e.target !== input) { tutupPanel(); }
            });
        }
    });
})();
