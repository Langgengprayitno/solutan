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
</head>
<body class="solutan-body" x-data="{
    gelap: false,
    init() {
        try {
            const s = localStorage.getItem('solutan-theme');
            this.gelap = s === 'dark';
            if (this.gelap) document.documentElement.setAttribute('data-theme', 'dark');
        } catch (e) {}
    },
    gantiTema() {
        this.gelap = !this.gelap;
        document.documentElement.setAttribute('data-theme', this.gelap ? 'dark' : 'light');
        try { localStorage.setItem('solutan-theme', this.gelap ? 'dark' : 'light'); } catch (e) {}
    }
}">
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

        <nav aria-label="Menu utama">
            <ul class="nav-links">
                <li><a href="#deteksi">Deteksi Penyakit</a></li>
                <li><a href="#mantri">Mantri Tani</a></li>
                <li><a href="#toko">Toko Tani</a></li>
                <li><a href="#kalkulator-pupuk">Kalkulator Pupuk</a></li>
                <li><a href="#harga">Harga Pasar</a></li>
            </ul>
        </nav>

        <div style="display:flex;align-items:center;gap:8px;flex-shrink:0;">
            <button class="icon-btn" type="button" @click="gantiTema()" aria-label="Ganti tema terang atau malam" title="Ganti tema terang atau malam">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/></svg>
            </button>

            @if ($penggunaAktif ?? null)
                <a class="btn-sol btn-sol-primary btn-sol-sm" href="{{ $penggunaAktif->peran === 'admin' ? route('admin.beranda') : ($penggunaAktif->peran === 'ahli' ? route('mantri.beranda') : route('petani.profil')) }}">
                    {{ $penggunaAktif->nama }}
                </a>
            @else
                <a class="btn-sol btn-sol-primary btn-sol-sm" href="{{ route('masuk') }}">Masuk</a>
            @endif
        </div>
    </div>
</header>

<main id="utama">
    @yield('konten')
</main>

<a class="floating-help" href="#mantri" aria-label="Bantuan Tani Cepat">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><path d="M21 12a8 8 0 0 1-11.6 7.1L3 21l1.9-5.4A8 8 0 1 1 21 12Z"/></svg>
    <span>Bantuan Tani Cepat</span>
</a>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const reveals = document.querySelectorAll('.reveal-item');
    if (prefersReduced) {
        reveals.forEach(el => el.classList.add('is-visible'));
        return;
    }
    const io = new IntersectionObserver((entries) => {
        entries.forEach(e => {
            if (e.isIntersecting) {
                e.target.classList.add('is-visible');
                io.unobserve(e.target);
            }
        });
    }, { threshold: 0.06 });
    reveals.forEach(el => io.observe(el));

    const hero = document.querySelector('[data-sc-act="hero"]');
    if (hero) {
        let ticking = false;
        const onScroll = () => {
            if (ticking) return;
            ticking = true;
            requestAnimationFrame(() => {
                ticking = false;
                const r = hero.getBoundingClientRect();
                const p = Math.max(0, Math.min(1, -r.top / (r.height || 1)));
                hero.style.setProperty('--sc-p', p.toFixed(4));
            });
        };
        window.addEventListener('scroll', onScroll, { passive: true });
    }
});
</script>
</body>
</html>