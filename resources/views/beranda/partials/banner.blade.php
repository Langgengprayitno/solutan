@php
    $slidesData = $pengumuman->map(fn($p) => [
        'label' => $p->label_promo,
        'judul' => $p->judul,
        'deskripsi' => $p->deskripsi,
        'tombol' => $p->teks_tombol,
        'tujuan' => $p->tujuan_tombol,
    ])->values();
    $awal = $slidesData->first() ?? [
        'label' => 'Promo musim tanam',
        'judul' => 'Diskon hingga 35% untuk benih unggul dan pupuk organik',
        'deskripsi' => 'Dapatkan benih bersertifikat tahan hama dan pupuk penyubur langsung ke desa Anda.',
        'tombol' => 'Belanja pupuk dan benih',
        'tujuan' => '#toko',
    ];
    $gkp = $daftarKomoditas->firstWhere('kode', 'gkp');
    $cabai = $daftarKomoditas->firstWhere('kode', 'cabai');
    $bawang = $daftarKomoditas->firstWhere('kode', 'bawang');
@endphp

<section class="hero-stage" id="awal" data-sc-act="hero">
    <div class="hero-plane-bg hero-kenburns" aria-hidden="true">
        <img src="{{ asset('images/solutan/hero.jpg') }}" alt="">
    </div>
    <div class="hero-scrim" aria-hidden="true"></div>

    <div class="wrap hero-plane-mid">
        <div class="hero-grid">
            <div>
                <div style="display:flex;flex-wrap:wrap;align-items:center;gap:8px;margin-bottom:20px;" id="bannerTabs">
                    @foreach ($slidesData as $i => $s)
                        <button type="button" class="kabar-tab {{ $i === 0 ? 'aktif' : '' }}" data-slide-idx="{{ $i }}" onclick="window.pilihSlideSolutan({{ $i }})">{{ $s['label'] }}</button>
                    @endforeach
                    <button type="button" class="kabar-tab" id="btnJedaBanner" onclick="window.toggleJedaSolutan()">❚❚ Jeda</button>
                    <button type="button" class="kabar-tab" id="btnMusikBanner" onclick="window.toggleMusikSolutan()" aria-pressed="false">♫ Musik Sawah</button>
                </div>
                <audio id="musikBannerSolutan" src="{{ asset('audio/solutan-pagi.mp3') }}" preload="auto" loop></audio>

                <div class="hero-slide-box" id="heroSlideBox">
                    <h1 class="hero-headline" id="heroJudul">{{ $awal['judul'] }}</h1>
                    <p class="hero-copy" id="heroDesk">{{ $awal['deskripsi'] }}</p>

                    <div style="display:flex;flex-wrap:wrap;gap:12px;">
                        <a class="btn-sol btn-sol-gold" id="heroCta" href="{{ $awal['tujuan'] }}">{{ $awal['tombol'] }}</a>
                        <a class="btn-sol btn-sol-light" href="#deteksi">Deteksi penyakit lewat foto</a>
                    </div>
                </div>

                <div class="banner-progress-track" aria-hidden="true">
                    <div class="banner-progress-fill" id="heroProgressFill" style="width: 0%;"></div>
                </div>
            </div>

            <aside class="hero-field-card">
                <div style="display:flex;justify-content:space-between;font-size:0.84rem;font-weight:700;color:#c9dec9;padding-bottom:12px;border-bottom:1px solid rgba(246,243,234,0.18);">
                    <span><span class="live-pulse"></span> {{ $jumlahAhliOnline }} Mantri Tani aktif</span>
                    <span>07.00 WIB</span>
                </div>
                <ul style="list-style:none;margin:14px 0 0;padding:0;display:grid;gap:10px;font-size:0.94rem;">
                    @if ($gkp?->hargaTerbaru)
                        <li style="display:flex;justify-content:space-between;">
                            <span style="color:#cfe0d4;">Gabah kering panen</span>
                            <strong class="font-mono-num">Rp{{ number_format($gkp->hargaTerbaru->harga_per_kg, 0, ',', '.') }}/kg</strong>
                        </li>
                    @endif
                    @if ($cabai?->hargaTerbaru)
                        <li style="display:flex;justify-content:space-between;">
                            <span style="color:#cfe0d4;">Cabai rawit merah</span>
                            <strong class="font-mono-num">Rp{{ number_format($cabai->hargaTerbaru->harga_per_kg, 0, ',', '.') }}/kg</strong>
                        </li>
                    @endif
                    <li style="display:flex;justify-content:space-between;">
                        <span style="color:#cfe0d4;">Rata-rata balasan ahli</span>
                        <strong class="font-mono-num">5 menit</strong>
                    </li>
                </ul>
                <div style="margin-top:14px;padding-top:12px;border-top:1px solid rgba(246,243,234,0.18);font-size:0.84rem;color:#e6c675;font-weight:600;">
                    Bisa bayar di tempat (COD) langsung ke alamat petani
                </div>
            </aside>
        </div>
    </div>

    <div class="hero-ribbon" aria-label="Kabar harga pasar berjalan">
        <div class="ticker-viewport">
            <div class="ticker-track">
                @for ($loopTick = 0; $loopTick < 2; $loopTick++)
                    <div class="ticker-group" @if ($loopTick === 1) aria-hidden="true" @endif>
                        <span>Pembaruan pasar induk <strong class="font-mono-num">07.00 WIB</strong></span>
                        <span>•</span>
                        @if ($gkp?->hargaTerbaru)
                            <span>Gabah Kering Panen <strong class="font-mono-num">Rp{{ number_format($gkp->hargaTerbaru->harga_per_kg, 0, ',', '.') }}/kg</strong></span>
                            <span>•</span>
                        @endif
                        @if ($cabai?->hargaTerbaru)
                            <span>Cabai Rawit Merah <strong class="font-mono-num">Rp{{ number_format($cabai->hargaTerbaru->harga_per_kg, 0, ',', '.') }}/kg</strong></span>
                            <span>•</span>
                        @endif
                        @if ($bawang?->hargaTerbaru)
                            <span>Bawang Merah Brebes <strong class="font-mono-num">Rp{{ number_format($bawang->hargaTerbaru->harga_per_kg, 0, ',', '.') }}/kg</strong></span>
                            <span>•</span>
                        @endif
                        <span>{{ $jumlahAhliOnline }} Mantri Tani aktif siap balas ± 5 menit</span>
                        <span>•</span>
                        <span>Toko Pertanian bisa bayar di tempat (COD)</span>
                        <span>•</span>
                    </div>
                @endfor
            </div>
        </div>
    </div>
</section>

<script>
(function () {
    var slides = @json($slidesData);
    if (!slides || slides.length === 0) return;

    var idx = 0;
    var jeda = false;
    var progres = 0;
    var durasi = 4500;

    var elJudul = document.getElementById('heroJudul');
    var elDesk = document.getElementById('heroDesk');
    var elCta = document.getElementById('heroCta');
    var elBox = document.getElementById('heroSlideBox');
    var elFill = document.getElementById('heroProgressFill');
    var elJeda = document.getElementById('btnJedaBanner');
    var tabs = document.querySelectorAll('#bannerTabs [data-slide-idx]');

    window.pilihSlideSolutan = function (n) {
        idx = (n + slides.length) % slides.length;
        progres = 0;
        var s = slides[idx];
        if (elJudul) elJudul.textContent = s.judul;
        if (elDesk) elDesk.textContent = s.deskripsi;
        if (elCta) {
            elCta.textContent = s.tombol;
            elCta.setAttribute('href', s.tujuan || '#toko');
        }
        if (elFill) elFill.style.width = '0%';
        tabs.forEach(function (t, i) {
            t.classList.toggle('aktif', i === idx);
        });
        if (elBox) {
            elBox.classList.remove('hero-slide-anim');
            void elBox.offsetWidth;
            elBox.classList.add('hero-slide-anim');
        }
    };

    window.toggleJedaSolutan = function () {
        jeda = !jeda;
        if (elJeda) elJeda.textContent = jeda ? '▶ Lanjut' : '❚❚ Jeda';
    };

    if (slides.length > 1) {
        setInterval(function () {
            if (jeda) return;
            progres += 100 / (durasi / 100);
            if (elFill) elFill.style.width = Math.min(100, progres) + '%';
            if (progres >= 100) {
                window.pilihSlideSolutan(idx + 1);
            }
        }, 100);
    }
    var audioBanner = document.getElementById('musikBannerSolutan');
    var btnMusik = document.getElementById('btnMusikBanner');
    var heroEl = document.getElementById('awal');
    var dimatikanManual = false;
    var diAreaBanner = true;

    if (audioBanner) audioBanner.volume = 0.35;

    function perbaruiTombolMusik(sedangPutar) {
        if (!btnMusik) return;
        btnMusik.textContent = sedangPutar ? '❚❚ Hentikan Musik' : '♫ Musik Sawah';
        btnMusik.classList.toggle('aktif', sedangPutar);
        btnMusik.setAttribute('aria-pressed', sedangPutar ? 'true' : 'false');
    }

    function cobaPutarMusik() {
        if (!audioBanner || dimatikanManual || !diAreaBanner) return;
        audioBanner.play().then(function () {
            perbaruiTombolMusik(true);
        }).catch(function () {
            // Jika browser memblokir autoplay sebelum sentuhan pertama,
            // langsung putar pada sentuhan/klik pertama di area banner
            var aktifkanSaatSentuh = function () {
                document.removeEventListener('pointerdown', aktifkanSaatSentuh);
                document.removeEventListener('touchstart', aktifkanSaatSentuh);
                if (!dimatikanManual && diAreaBanner) {
                    audioBanner.play().then(function () {
                        perbaruiTombolMusik(true);
                    }).catch(function () {});
                }
            };
            document.addEventListener('pointerdown', aktifkanSaatSentuh, { once: true });
            document.addEventListener('touchstart', aktifkanSaatSentuh, { once: true });
        });
    }

    window.toggleMusikSolutan = function () {
        if (!audioBanner) return;
        if (audioBanner.paused) {
            dimatikanManual = false;
            audioBanner.play().then(function () {
                perbaruiTombolMusik(true);
            }).catch(function () {});
        } else {
            dimatikanManual = true;
            audioBanner.pause();
            perbaruiTombolMusik(false);
        }
    };

    // Berhenti otomatis saat scroll melewati banner, lanjut lagi saat kembali ke banner
    if (heroEl && 'IntersectionObserver' in window) {
        var obsMusik = new IntersectionObserver(function (entries) {
            diAreaBanner = entries[0].isIntersecting;
            if (!audioBanner) return;
            if (!diAreaBanner) {
                if (!audioBanner.paused) {
                    audioBanner.pause();
                    perbaruiTombolMusik(false);
                }
            } else if (!dimatikanManual && audioBanner.paused) {
                cobaPutarMusik();
            }
        }, { threshold: 0.15 });
        obsMusik.observe(heroEl);
    }

    cobaPutarMusik();
})();
</script>