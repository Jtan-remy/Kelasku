<?php
/**
 * Bagian <head> bersama untuk semua halaman.
 * Variabel: $judulHalaman (string)
 */
?>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
<meta name="theme-color" content="#2d74bd">
<title><?= e($judulHalaman ?? 'KelasKU') ?> - KelasKU</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,700;12..96,800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<script>
    tailwind.config = {
        theme: {
            extend: {
                colors: {
                    ink: { DEFAULT: '#2b2a12', soft: '#49461a' },
                    muted: '#6b684a',
                    paper: '#f4f8fa',
                    line: { DEFAULT: '#dbe6ec', strong: '#b9ccd6' },
                    mist: '#e8f0f4',
                    primary: { 50: '#eef5fd', 100: '#dbeafa', 200: '#bcd8f5', 300: '#68b2ee', 400: '#4d96de', 500: '#3a85cf', 600: '#2d74bd', 700: '#235c96' },
                    sea: { DEFAULT: '#9dc1d1', 50: '#f1f7fa', 100: '#e2eef4', 200: '#c9dfe9' },
                    tiger: { DEFAULT: '#e49859', 100: '#fbeadb', 600: '#c07434' },
                    penny: { DEFAULT: '#937944', 100: '#f3ecdb' },
                    olive: '#49461a'
                },
                fontFamily: {
                    sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    display: ['"Bricolage Grotesque"', '"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif']
                }
            }
        }
    };
</script>
<link rel="stylesheet" href="<?= e(aset('assets/css/app.css')) ?>">
<script src="<?= e(aset('assets/js/app.js')) ?>" defer></script>
