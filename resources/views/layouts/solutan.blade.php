<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>@yield('judul', 'Solutan: Sahabat Petani Indonesia')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700;9..144,800&family=JetBrains+Mono:wght@500;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
</head>
<body class="solutan-body">
<header class="site-header">
    <div class="wrap nav-bar">
        <a class="brand" href="{{ route('beranda') }}">
            <span class="brand-mark" aria-hidden="true">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#cdecd6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 19C5 10 10 5 20 4c0 10-5 15-13 14M5 19l8-8"/></svg>
            </span>
            <span class="brand-text">
                <strong>Solutan</strong>
                <small>Sahabat Petani Indonesia</small>
            </span>
        </a>

        {{-- Menu Desktop (> 960px) --}}
        <nav class="nav-desktop" aria-label="Menu utama">
            <ul class="nav-links">
                <li><a href="#deteksi">Deteksi Penyakit</a></li>
                <li><a href="#mantri">Mantri Tani</a></li>
                <li><a href="#toko">Toko Tani</a></li>
                <li><a href="#kalkulator-pupuk">Kalkulator Pupuk</a></li>
                <li><a href="#harga">Harga Pasar</a></li>
            </ul>
        </nav>

        <div class="nav-actions">
            <button class="icon-btn" id="btnTemaSolutan" type="button" onclick="window.gantiTemaSolutan()" aria-label="Ganti tema terang atau malam" title="Ganti tema terang atau malam">
                <svg style="pointer-events:none" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/></svg>
            </button>

            @if ($penggunaAktif ?? null)
                <a class="btn-sol btn-sol-primary btn-sol-sm" href="{{ $penggunaAktif->peran === 'admin' ? route('admin.beranda') : ($penggunaAktif->peran === 'ahli' ? route('mantri.beranda') : route('petani.profil')) }}">
                    {{ \Illuminate\Support\Str::limit($penggunaAktif->nama, 12) }}
                </a>
            @else
                <a class="btn-sol btn-sol-primary btn-sol-sm" href="{{ route('masuk') }}">Masuk</a>
            @endif

            {{-- Tombol Titik 3 khusus HP --}}
            <button
                class="icon-btn mobile-menu-btn"
                id="btnMenuMobile"
                type="button"
                onclick="window.bukaMenuSolutan()"
                aria-expanded="false"
                aria-controls="sheetFiturMobile"
                aria-label="Buka pilihan fitur Solutan">
                <svg style="pointer-events:none" width="22" height="22" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <circle cx="12" cy="5" r="2"/>
                    <circle cx="12" cy="12" r="2"/>
                    <circle cx="12" cy="19" r="2"/>
                </svg>
            </button>
        </div>
    </div>
</header>

{{-- Pop-up Bottom Sheet Fitur (Setengah Layar dari Bawah HP) --}}
<div class="sheet-backdrop" id="sheetBackdrop" onclick="window.tutupMenuSolutan()" aria-hidden="true"></div>

<section id="sheetFiturMobile" class="bottom-sheet" role="dialog" aria-modal="true" aria-label="Pilihan fitur Solutan">
    <div class="sheet-handle" aria-hidden="true"></div>
    <div class="sheet-head">
        <strong class="font-display">Pilih Fitur Solutan</strong>
        <button class="sheet-close" id="btnTutupSheet" type="button" onclick="window.tutupMenuSolutan()" aria-label="Tutup pilihan fitur">✕</button>
    </div>

    <div class="sheet-grid">
        <a class="sheet-item" href="#deteksi" onclick="window.tutupMenuSolutan()">
            <span class="sheet-ico ico-hijau" aria-hidden="true">
                <svg viewBox="0 0 24 24"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
            </span>
            <div>
                <strong>Deteksi Penyakit</strong>
                <span>Kirim foto daun</span>
            </div>
        </a>
        <a class="sheet-item" href="#mantri" onclick="window.tutupMenuSolutan()">
            <span class="sheet-ico ico-emas" aria-hidden="true">
                <svg viewBox="0 0 24 24"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
            </span>
            <div>
                <strong>Mantri Tani</strong>
                <span>Tanya ahli aktif</span>
            </div>
        </a>
        <a class="sheet-item" href="#toko" onclick="window.tutupMenuSolutan()">
            <span class="sheet-ico ico-terakota" aria-hidden="true">
                <svg viewBox="0 0 24 24"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
            </span>
            <div>
                <strong>Toko Pertanian</strong>
                <span>Benih &amp; pupuk COD</span>
            </div>
        </a>
        <a class="sheet-item" href="#kalkulator-pupuk" onclick="window.tutupMenuSolutan()">
            <span class="sheet-ico ico-biru" aria-hidden="true">
                <svg viewBox="0 0 24 24"><rect x="4" y="2" width="16" height="20" rx="2"/><line x1="8" y1="6" x2="16" y2="6"/><line x1="8" y1="12" x2="10" y2="12"/><line x1="14" y1="12" x2="16" y2="12"/><line x1="8" y1="16" x2="10" y2="16"/><line x1="14" y1="16" x2="16" y2="16"/></svg>
            </span>
            <div>
                <strong>Kalkulator Pupuk</strong>
                <span>Hitung dosis lahan</span>
            </div>
        </a>
        <a class="sheet-item" href="#harga" onclick="window.tutupMenuSolutan()">
            <span class="sheet-ico ico-hijau" aria-hidden="true">
                <svg viewBox="0 0 24 24"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></svg>
            </span>
            <div>
                <strong>Harga Pasar</strong>
                <span>Update 07.00 WIB</span>
            </div>
        </a>
        <a class="sheet-item" href="#ensiklopedi" onclick="window.tutupMenuSolutan()">
            <span class="sheet-ico ico-emas" aria-hidden="true">
                <svg viewBox="0 0 24 24"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
            </span>
            <div>
                <strong>Ensiklopedi</strong>
                <span>200+ panduan hama</span>
            </div>
        </a>
    </div>
</section>

<main id="utama">
    @yield('konten')
</main>

<a class="floating-help" href="#mantri" aria-label="Bantuan Tani Cepat">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><path d="M21 12a8 8 0 0 1-11.6 7.1L3 21l1.9-5.4A8 8 0 1 1 21 12Z"/></svg>
    <span>Bantuan Tani Cepat</span>
</a>

<script>
window.gantiTemaSolutan = function () {
    var sedangGelap = document.documentElement.getAttribute('data-theme') === 'dark';
    var temaBaru = sedangGelap ? 'light' : 'dark';
    document.documentElement.setAttribute('data-theme', temaBaru);
    try { localStorage.setItem('solutan-theme', temaBaru); } catch (e) {}
};

window.bukaMenuSolutan = function () {
    var bd = document.getElementById('sheetBackdrop');
    var sh = document.getElementById('sheetFiturMobile');
    var bt = document.getElementById('btnMenuMobile');
    if (bd) bd.classList.add('is-open');
    if (sh) sh.classList.add('is-open');
    if (bt) bt.setAttribute('aria-expanded', 'true');
};

window.tutupMenuSolutan = function () {
    var bd = document.getElementById('sheetBackdrop');
    var sh = document.getElementById('sheetFiturMobile');
    var bt = document.getElementById('btnMenuMobile');
    if (bd) bd.classList.remove('is-open');
    if (sh) sh.classList.remove('is-open');
    if (bt) bt.setAttribute('aria-expanded', 'false');
};

try {
    if (localStorage.getItem('solutan-theme') === 'dark') {
        document.documentElement.setAttribute('data-theme', 'dark');
    }
} catch (e) {}

document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') window.tutupMenuSolutan();
});
</script>
</body>
</html>