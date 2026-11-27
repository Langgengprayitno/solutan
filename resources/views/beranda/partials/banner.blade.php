@php
    $slidesData = $pengumuman->map(fn($p) => [
        'label' => $p->label_promo,
        'judul' => $p->judul,
        'deskripsi' => $p->deskripsi,
        'tombol' => $p->teks_tombol,
        'tujuan' => $p->tujuan_tombol,
    ])->values();
    $gkp = $daftarKomoditas->firstWhere('kode', 'gkp');
    $cabai = $daftarKomoditas->firstWhere('kode', 'cabai');
@endphp

<section class="hero-stage" id="awal" data-sc-act="hero"
    x-data="{
        slides: @js($slidesData),
        idx: 0,
        jeda: false,
        timer: null,
        init() {
            if (this.slides.length > 1) {
                this.timer = setInterval(() => {
                    if (!this.jeda) this.idx = (this.idx + 1) % this.slides.length;
                }, 5500);
            }
        }
    }"
    @mouseenter="jeda = true" @mouseleave="jeda = false">
    <div class="hero-plane-bg" aria-hidden="true">
        <img src="{{ asset('images/solutan/hero.jpg') }}" alt="">
    </div>
    <div class="hero-scrim" aria-hidden="true"></div>

    <div class="wrap hero-plane-mid">
        <div class="hero-grid">
            <div>
                <div style="display:flex;flex-wrap:wrap;align-items:center;gap:8px;margin-bottom:20px;">
                    <template x-for="(s, i) in slides" :key="i">
                        <button type="button" class="kabar-tab" :class="{ 'aktif': idx === i }" @click="idx = i" x-text="s.label"></button>
                    </template>
                    <button type="button" class="kabar-tab" @click="jeda = !jeda" x-text="jeda ? 'Lanjut' : 'Jeda'"></button>
                </div>

                <h1 class="hero-headline" x-text="slides[idx]?.judul ?? 'Solutan Sahabat Petani Indonesia'"></h1>
                <p class="hero-copy" x-text="slides[idx]?.deskripsi ?? ''"></p>

                <div style="display:flex;flex-wrap:wrap;gap:12px;">
                    <a class="btn-sol btn-sol-gold" :href="slides[idx]?.tujuan ?? '#toko'" x-text="slides[idx]?.tombol ?? 'Lihat Layanan'"></a>
                    <a class="btn-sol btn-sol-light" href="#deteksi">Deteksi penyakit lewat foto</a>
                </div>
            </div>

            <aside class="hero-field-card">
                <div style="display:flex;justify-content:space-between;font-size:0.84rem;font-weight:700;color:#c9dec9;padding-bottom:12px;border-bottom:1px solid rgba(246,243,234,0.18);">
                    <span>● {{ $jumlahAhliOnline }} Mantri Tani aktif</span>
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

    <div class="hero-ribbon">
        <div class="wrap ribbon-inner">
            <span>Pembaruan pasar induk <strong class="font-mono-num">07.00 WIB</strong></span>
            <span>Tulisan besar · Tombol jelas · Hemat kuota</span>
        </div>
    </div>
</section>