<section class="act" id="deteksi"
    x-data="{
        pos: 52,
        gejala: 'bercak',
        filterTanaman: 'semua',
        previewUrl: null,
        namaFoto: '',
        info: {
            bercak: { judul: 'Bercak Daun Cokelat (Padi)', tag: 'PADI · FASE VEGETATIF', desk: 'Bintik cokelat lonjong bertepi kuning pada daun. Muncul saat kelembapan pagi tinggi.' },
            wereng: { judul: 'Gejala Serangan Wereng Batang', tag: 'PADI · PANGKAL RUMPUN', desk: 'Daun bawah menguning cepat dari ujung disertai serangga kecil di pangkal rumpun.' },
            busuk: { judul: 'Busuk Batang & Pelepah', tag: 'PADI · JELANG BERBUNGA', desk: 'Bercak gelap memanjang di pelepah bawah dekat air sehingga batang mudah rebah.' }
        }
    }">
    <div class="wrap">
        <div class="grid-2" style="align-items:start;">
            <div class="reveal-item">
                <h2 class="act-title">Deteksi penyakit tanaman langsung dari foto daun</h2>
                <p class="act-sub" style="margin-bottom:22px;">Unggah foto daun atau batang sakit untuk pemeriksaan Mantri Tani, atau geser lensa di samping untuk melihat ciri gejala lapangan.</p>

                <div class="sol-card" style="border:2px dashed var(--brand);margin-bottom:18px;">
                    <div style="display:flex;justify-content:space-between;align-items:center;">
                        <strong class="font-display" style="font-size:1.15rem;">Kirim foto tanaman Anda</strong>
                        <span style="font-size:0.84rem;font-weight:700;color:var(--brand);">Siap diproses di Fase 5</span>
                    </div>
                    <input class="light-input" type="file" accept="image/*"
                        @change="
                            const f = $event.target.files[0];
                            if (f) { namaFoto = f.name; previewUrl = URL.createObjectURL(f); }
                        ">
                    <template x-if="previewUrl">
                        <div style="display:flex;align-items:center;gap:12px;">
                            <img :src="previewUrl" alt="Pratinjau foto" style="width:68px;height:52px;object-fit:cover;border-radius:8px;">
                            <span style="font-size:0.88rem;font-weight:600;" x-text="namaFoto + ' siap dikirim ke Mantri Tani'"></span>
                        </div>
                    </template>
                    <a class="btn-sol btn-sol-primary" href="#mantri">Lanjutkan konsultasi ke Mantri Tani</a>
                </div>

                <div style="display:flex;flex-wrap:wrap;gap:8px;margin-bottom:14px;">
                    <button type="button" class="filter-pill" :class="{ 'aktif': gejala === 'bercak' }" @click="gejala = 'bercak'; pos = 38">Bercak daun</button>
                    <button type="button" class="filter-pill" :class="{ 'aktif': gejala === 'wereng' }" @click="gejala = 'wereng'; pos = 52">Serangan wereng</button>
                    <button type="button" class="filter-pill" :class="{ 'aktif': gejala === 'busuk' }" @click="gejala = 'busuk'; pos = 66">Busuk batang</button>
                </div>

                <div class="sol-card" style="border-left:4px solid var(--terracotta);">
                    <div style="display:flex;justify-content:space-between;gap:8px;align-items:baseline;">
                        <strong class="font-display" style="font-size:1.18rem;" x-text="info[gejala].judul"></strong>
                        <span class="font-mono-num" style="font-size:0.76rem;font-weight:700;color:var(--terracotta);" x-text="info[gejala].tag"></span>
                    </div>
                    <p style="margin:0;color:var(--ink-soft);font-size:0.95rem;" x-text="info[gejala].desk"></p>
                </div>
            </div>

            <div class="lens-frame reveal-item">
                <img src="{{ asset('images/solutan/leaf.jpg') }}" alt="Daun padi berembun untuk diagnosa">
                <div class="lens-scan-layer" :style="'clip-path: inset(0 ' + (100 - pos) + '% 0 0)'">
                    <img src="{{ asset('images/solutan/leaf.jpg') }}" alt="">
                    <div class="lens-grid-overlay"></div>
                </div>
                <div style="position:absolute;top:0;bottom:0;width:2px;background:var(--gold);z-index:6;pointer-events:none;" :style="'left:' + pos + '%'"></div>
                <input class="lens-range" type="range" min="12" max="88" x-model="pos" aria-label="Geser Lensa Diagnosa Daun">
            </div>
        </div>

        {{-- Ensiklopedi Penyakit dinamis dari MySQL --}}
        <div style="margin-top:42px;padding-top:28px;border-top:1px solid var(--line);" id="ensiklopedi">
            <div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:12px;margin-bottom:18px;">
                <h3 class="font-display" style="margin:0;font-size:1.42rem;">Ensiklopedi penyakit tanaman (200+ panduan)</h3>
                <div style="display:flex;flex-wrap:wrap;gap:8px;">
                    @foreach (['semua' => 'Semua', 'Padi' => 'Padi', 'Jagung' => 'Jagung', 'Cabai' => 'Cabai'] as $kode => $label)
                        <button type="button" class="filter-pill" :class="{ 'aktif': filterTanaman === '{{ $kode }}' }" @click="filterTanaman = '{{ $kode }}'">{{ $label }}</button>
                    @endforeach
                </div>
            </div>

            <div class="grid-2">
                @foreach ($daftarPenyakit as $p)
                    <article class="sol-card" x-show="filterTanaman === 'semua' || filterTanaman === '{{ $p->jenis_tanaman }}'">
                        <span style="align-self:flex-start;padding:3px 10px;border-radius:999px;background:var(--surface-alt);font-size:0.8rem;font-weight:700;">{{ $p->jenis_tanaman }}</span>
                        <h4 class="font-display" style="margin:0;font-size:1.16rem;">{{ $p->nama_penyakit }}</h4>
                        <p style="margin:0;color:var(--ink-soft);font-size:0.93rem;">{{ $p->ringkasan }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </div>
</section>