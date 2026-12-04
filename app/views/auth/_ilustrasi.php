<?php /* Ilustrasi buku terbuka & matahari terbit untuk halaman autentikasi (SVG statis) */ ?>
<svg viewBox="0 0 560 440" xmlns="http://www.w3.org/2000/svg" class="w-full h-auto max-w-[34rem] float-slow" role="img" aria-label="Ilustrasi buku terbuka dan matahari terbit KelasKU">
<defs>
  <pattern id="pRayOrange" width="14" height="14" patternUnits="userSpaceOnUse" patternTransform="rotate(32)">
    <rect width="14" height="14" fill="#ee8d4d"/><rect width="7" height="14" fill="#fbeadb"/>
  </pattern>
  <pattern id="pPageBlue" width="14" height="14" patternUnits="userSpaceOnUse" patternTransform="rotate(-32)">
    <rect width="14" height="14" fill="#9dc1d1"/><rect width="7" height="14" fill="#f4f8fa"/>
  </pattern>
  <linearGradient id="gSun" x1="0" y1="0" x2="0" y2="1">
    <stop offset="0" stop-color="#f7a368"/>
    <stop offset="1" stop-color="#ee8d4d"/>
  </linearGradient>
  <linearGradient id="gNavyCover" x1="0" y1="0" x2="0" y2="1">
    <stop offset="0" stop-color="#242e63"/>
    <stop offset="1" stop-color="#1b224b"/>
  </linearGradient>
  <linearGradient id="gGlow" x1="0" y1="0" x2="0" y2="1">
    <stop offset="0" stop-color="#ee8d4d" stop-opacity="0.28"/>
    <stop offset="1" stop-color="#ee8d4d" stop-opacity="0"/>
  </linearGradient>
</defs>

<!-- Bayangan Bawah -->
<ellipse cx="280" cy="414" rx="245" ry="15" fill="#1b224b" opacity=".22"/>

<!-- Cahaya Latar Matahari -->
<circle cx="280" cy="215" r="165" fill="url(#gGlow)"/>

<!-- 7 Sinar Matahari Utama (Selaras dengan Logo) -->
<polygon points="280,26 268,96 292,96" fill="url(#gSun)"/>
<polygon points="196,46 212,114 234,104" fill="#ee8d4d"/>
<polygon points="364,46 326,104 348,114" fill="#ee8d4d"/>
<polygon points="124,94 166,152 184,136" fill="url(#pRayOrange)"/>
<polygon points="436,94 376,136 394,152" fill="url(#pRayOrange)"/>
<polygon points="74,162 136,204 148,184" fill="#ee8d4d"/>
<polygon points="486,162 412,184 424,204" fill="#ee8d4d"/>

<!-- Busur Matahari Terbit -->
<path d="M168 232 A 114 114 0 0 1 392 232" fill="none" stroke="#ee8d4d" stroke-width="14" stroke-linecap="round"/>
<path d="M188 232 A 94 94 0 0 1 372 232" fill="#fbeadb" opacity=".45"/>

<!-- Huruf K / Monogram Tengah di Atas Buku -->
<path d="M264 176 V232 M298 176 L270 204 L300 232" fill="none" stroke="#1b224b" stroke-width="14" stroke-linecap="round" stroke-linejoin="round"/>

<!-- Sampul Buku Paling Bawah (Navy Gelap) -->
<path d="M280 374 C216 324 126 308 42 308 L26 334 C126 334 218 348 280 390 C342 348 434 334 534 334 L518 308 C434 308 344 324 280 374 Z" fill="url(#gNavyCover)"/>

<!-- Lembar Buku Lapis Kedua (Navy) -->
<path d="M280 348 C222 290 138 268 62 262 L44 288 C136 294 222 318 280 366 C338 318 424 294 516 288 L498 262 C422 268 338 290 280 348 Z" fill="#1b224b"/>

<!-- Lembar Buku Lapis Ketiga (Pola Putih-Biru Lembut untuk Tekstur Halaman) -->
<path d="M280 326 C228 264 152 238 84 228 L66 254 C148 264 226 292 280 344 C334 292 412 264 494 254 L476 228 C408 238 332 264 280 326 Z" fill="url(#pPageBlue)" stroke="#1b224b" stroke-opacity=".18" stroke-width="1.5"/>

<!-- Lembar Buku Paling Atas (Oranye Hangat seperti di Logo) -->
<path d="M280 304 C236 238 166 208 106 196 L86 222 C160 236 234 268 280 324 C326 268 400 236 474 222 L454 196 C394 208 324 238 280 304 Z" fill="url(#gSun)"/>

<!-- Garis Lipatan Tengah Buku -->
<path d="M280 304 V386" stroke="#f4f8fa" stroke-width="3" stroke-linecap="round" opacity=".65"/>

<!-- Punggung / Tangkai Bawah Buku -->
<rect x="268" y="370" width="24" height="42" rx="12" fill="#1b224b"/>

<!-- Elemen Dekoratif Melayang (Bintang / Percikan Belajar) -->
<circle cx="116" cy="64" r="5" fill="#ee8d4d" opacity=".7"/>
<circle cx="448" cy="68" r="6" fill="#1b224b" opacity=".55"/>
<circle cx="66" cy="134" r="4" fill="#1b224b" opacity=".4"/>
<circle cx="496" cy="132" r="4.5" fill="#ee8d4d" opacity=".65"/>
</svg>