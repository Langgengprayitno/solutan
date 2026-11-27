<section class="act" id="toko" x-data="{ kat: 'semua' }">
    <div class="wrap">
        <div class="grid-2" style="align-items:end;margin-bottom:28px;">
            <div class="reveal-item">
                <h2 class="act-title">Toko pertanian terpercaya langsung ke alamat petani</h2>
                <p class="act-sub">Benih unggul bersertifikat, pupuk organik, pestisida terdaftar, dan alsintan bergaransi. Bisa bayar di tempat (COD) dengan garansi keaslian 100%.</p>
            </div>
            <div class="reveal-item" style="border-radius:22px;overflow:hidden;position:relative;aspect-ratio:16/10;">
                <img src="{{ asset('images/solutan/shop.jpg') }}" alt="Benih dan pupuk pertanian Solutan" style="width:100%;height:100%;object-fit:cover;">
                <span style="position:absolute;left:14px;bottom:14px;background:rgba(19,52,34,0.88);color:#fcfaf3;padding:8px 14px;border-radius:10px;font-size:0.85rem;font-weight:700;">Promo musim tanam: diskon hingga 35% · COD</span>
            </div>
        </div>

        <div style="display:flex;flex-wrap:wrap;gap:8px;margin-bottom:18px;">
            <button type="button" class="filter-pill" :class="{ 'aktif': kat === 'semua' }" @click="kat = 'semua'">Semua kebutuhan</button>
            @foreach ($kategoriProduk as $k)
                <button type="button" class="filter-pill" :class="{ 'aktif': kat === '{{ $k->slug }}' }" @click="kat = '{{ $k->slug }}'">{{ $k->nama }}</button>
            @endforeach
        </div>

        <div class="catalog-rail">
            @foreach ($daftarProduk as $produk)
                <article class="sol-card" x-show="kat === 'semua' || kat === '{{ $produk->kategori->slug ?? '' }}'">
                    <div style="display:flex;justify-content:space-between;font-size:0.8rem;font-weight:700;">
                        <span style="color:var(--ink-soft);">{{ $produk->kategori->nama ?? 'Toko Tani' }}</span>
                        @if ($produk->persen_diskon > 0)
                            <span class="font-mono-num" style="color:var(--terracotta);">Diskon {{ $produk->persen_diskon }}%</span>
                        @endif
                    </div>
                    <h3 class="font-display" style="margin:0;font-size:1.18rem;">{{ $produk->nama }}</h3>
                    <p style="margin:0;color:var(--ink-soft);font-size:0.92rem;flex:1;">{{ $produk->deskripsi }}</p>
                    <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;padding-top:12px;border-top:1px solid var(--line);">
                        <strong class="font-mono-num" style="font-size:1.05rem;">Rp{{ number_format($produk->hargaSetelahDiskon(), 0, ',', '.') }}</strong>
                        <a class="btn-sol btn-sol-primary btn-sol-sm" href="{{ $penggunaAktif ? route('petani.profil') : route('masuk') }}">Pesan COD</a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>