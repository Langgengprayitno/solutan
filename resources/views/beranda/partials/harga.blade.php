@php
    $dataHarga = $daftarKomoditas->map(fn($k) => [
        'kode' => $k->kode,
        'nama' => $k->nama,
        'pasar' => $k->hargaTerbaru->nama_pasar ?? 'Pasar induk',
        'harga' => $k->hargaTerbaru->harga_per_kg ?? 0,
        'persen' => $k->hargaTerbaru->persen_perubahan ?? 0,
        'arah' => $k->hargaTerbaru->arah_harga ?? 'tetap',
    ])->values();
@endphp

<section class="act" id="harga"
    x-data="{
        list: @js($dataHarga),
        pilih: 'gkp',
        bobot: 500,
        satuan: 'kg',
        get aktifItem() { return this.list.find(i => i.kode === this.pilih) || this.list[0] || { harga: 0, nama: '' }; },
        get totalKg() { const b = Math.max(0, Number(this.bobot) || 0); return this.satuan === 'kw' ? b * 100 : b; },
        get estimasi() { return this.totalKg * (this.aktifItem.harga || 0); }
    }">
    <div class="wrap">
        <div class="harvest-banner reveal-item">
            <img src="{{ asset('images/solutan/harvest.jpg') }}" alt="Hasil panen komoditas pertanian Indonesia">
            <div class="harvest-scrim" aria-hidden="true"></div>
            <div style="position:relative;z-index:2;padding:clamp(22px,4vw,40px);color:#fcfaf3;max-width:60ch;">
                <h2 class="font-display" style="margin:0 0 8px;font-size:clamp(1.85rem,3.6vw,2.85rem);line-height:1.08;">Harga komoditas hari ini sebelum melepas panen</h2>
                <p style="margin:0;color:#d7e5db;">Harga rata-rata pasar induk diperbarui 07.00 WIB. Klik komoditas untuk langsung menghitung estimasi hasil panen.</p>
            </div>
        </div>

        <div class="grid-2" style="align-items:start;">
            <div class="sol-card reveal-item" style="padding:0;overflow:hidden;">
                <div style="display:flex;justify-content:space-between;padding:18px 22px;background:var(--surface-alt);border-bottom:1px solid var(--line);">
                    <strong class="font-display" style="font-size:1.2rem;">Papan Harga Komoditas</strong>
                    <span class="font-mono-num" style="font-size:0.84rem;color:var(--ink-soft);">07.00 WIB</span>
                </div>
                <div>
                    <template x-for="item in list" :key="item.kode">
                        <div class="price-row" :class="{ 'aktif': pilih === item.kode }" @click="pilih = item.kode">
                            <div>
                                <div style="font-weight:700;" x-text="item.nama"></div>
                                <small style="color:var(--ink-soft);" x-text="item.pasar"></small>
                            </div>
                            <strong class="font-mono-num" style="font-size:1.15rem;" x-text="'Rp' + Number(item.harga).toLocaleString('id-ID') + '/kg'"></strong>
                            <span class="chg-pill"
                                :class="item.arah === 'naik' ? 'chg-naik' : (item.arah === 'turun' ? 'chg-turun' : 'chg-tetap')"
                                x-text="item.arah === 'naik' ? '▲ Naik ' + Math.abs(item.persen) + '%' : (item.arah === 'turun' ? '▼ Turun ' + Math.abs(item.persen) + '%' : '● Tetap')">
                            </span>
                        </div>
                    </template>
                </div>
            </div>

            <aside class="dark-panel reveal-item">
                <h3 class="font-display" style="margin:0 0 6px;font-size:1.35rem;">Hitung estimasi panen</h3>
                <p style="margin:0 0 18px;font-size:0.92rem;color:#c5d9cb;">Pegangan harga rata-rata pasar induk 07.00 WIB sebelum bernegosiasi dengan pengepul.</p>

                <div style="margin-bottom:14px;">
                    <label for="calcComm" style="display:block;font-size:0.86rem;font-weight:700;margin-bottom:6px;">Komoditas</label>
                    <select class="dark-input" id="calcComm" x-model="pilih">
                        <template x-for="item in list" :key="item.kode">
                            <option :value="item.kode" x-text="item.nama"></option>
                        </template>
                    </select>
                </div>

                <div style="margin-bottom:16px;">
                    <label for="calcBobot" style="display:block;font-size:0.86rem;font-weight:700;margin-bottom:6px;">Perkiraan bobot panen</label>
                    <div style="display:grid;grid-template-columns:1fr auto;gap:8px;">
                        <input class="dark-input" id="calcBobot" type="number" min="1" x-model="bobot">
                        <div style="display:flex;gap:4px;">
                            <button type="button" class="kabar-tab" :class="{ 'aktif': satuan === 'kg' }" @click="satuan = 'kg'">kg</button>
                            <button type="button" class="kabar-tab" :class="{ 'aktif': satuan === 'kw' }" @click="satuan = 'kw'">kuintal</button>
                        </div>
                    </div>
                </div>

                <div style="padding-top:16px;border-top:1px solid rgba(246,243,234,0.2);">
                    <small style="color:#c5d9cb;" x-text="totalKg.toLocaleString('id-ID') + ' kg × Rp' + Number(aktifItem.harga).toLocaleString('id-ID') + '/kg'"></small>
                    <strong class="font-mono-num" style="display:block;font-size:1.9rem;color:#f3c65d;margin:4px 0;" x-text="'Rp' + Math.round(estimasi).toLocaleString('id-ID')"></strong>
                </div>
            </aside>
        </div>
    </div>
</section>