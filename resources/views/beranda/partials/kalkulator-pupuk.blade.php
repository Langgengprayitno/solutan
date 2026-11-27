@php
    $dataPupuk = $panduanPupuk->keyBy('kode_tanaman')->map(fn($p) => [
        'nama' => $p->jenis_tanaman,
        'organik' => $p->dosis_organik_kg_ha,
        'urea' => $p->dosis_urea_kg_ha,
        'npk' => $p->dosis_npk_kg_ha,
        'tahap' => $p->tahap_pemberian ?? [],
        'catatan' => $p->catatan_ahli,
    ]);
    $kodeAwal = $panduanPupuk->first()->kode_tanaman ?? 'padi';
@endphp

<section class="act act-surface" id="kalkulator-pupuk"
    x-data="{
        panduan: @js($dataPupuk),
        tanaman: '{{ $kodeAwal }}',
        luas: 2500,
        satuan: 'm2',
        get ha() {
            const v = Math.max(0, Number(this.luas) || 0);
            if (this.satuan === 'ha') return v;
            if (this.satuan === 'bahu') return v * 0.7;
            return v / 10000;
        },
        fmtKg(val) {
            return (val < 10 ? val.toFixed(1).replace('.', ',') : Math.round(val).toLocaleString('id-ID')) + ' kg';
        }
    }">
    <div class="wrap">
        <div class="reveal-item" style="margin-bottom:28px;">
            <h2 class="act-title">Kalkulator dosis pupuk sesuai luas lahan Anda</h2>
            <p class="act-sub">Hitung kebutuhan pupuk organik, Urea, dan NPK berdasarkan luas sawah atau ladang Anda dalam m², hektare, atau bahu.</p>
        </div>

        <div class="grid-2" style="align-items:start;">
            <div class="dark-panel reveal-item">
                <h3 class="font-display" style="margin:0 0 14px;font-size:1.35rem;">Atur tanaman dan luas lahan</h3>
                <div style="margin-bottom:14px;">
                    <label for="pupukCrop" style="display:block;font-size:0.86rem;font-weight:700;margin-bottom:6px;">Jenis tanaman</label>
                    <select class="dark-input" id="pupukCrop" x-model="tanaman">
                        @foreach ($panduanPupuk as $item)
                            <option value="{{ $item->kode_tanaman }}">{{ $item->jenis_tanaman }}</option>
                        @endforeach
                    </select>
                </div>

                <div style="margin-bottom:14px;">
                    <label for="pupukArea" style="display:block;font-size:0.86rem;font-weight:700;margin-bottom:6px;">Luas lahan</label>
                    <div style="display:grid;grid-template-columns:1fr auto;gap:8px;">
                        <input class="dark-input" id="pupukArea" type="number" min="1" step="any" x-model="luas">
                        <div style="display:flex;gap:4px;">
                            <button type="button" class="kabar-tab" :class="{ 'aktif': satuan === 'm2' }" @click="satuan = 'm2'; luas = 2500">m²</button>
                            <button type="button" class="kabar-tab" :class="{ 'aktif': satuan === 'ha' }" @click="satuan = 'ha'; luas = 0.5">ha</button>
                            <button type="button" class="kabar-tab" :class="{ 'aktif': satuan === 'bahu' }" @click="satuan = 'bahu'; luas = 1">bahu</button>
                        </div>
                    </div>
                </div>
                <p style="margin:0;font-size:0.84rem;color:#c5d9cb;">Acuan 1 ha = 10.000 m² · 1 bahu ≈ 7.000 m².</p>
            </div>

            <div class="sol-card-canvas reveal-item">
                <div style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:8px;padding-bottom:12px;border-bottom:1px solid var(--line);">
                    <strong class="font-display" style="font-size:1.25rem;" x-text="'Rekomendasi: ' + (panduan[tanaman]?.nama ?? '')"></strong>
                    <span class="font-mono-num" style="color:var(--brand);font-weight:700;" x-text="ha.toFixed(2).replace('.', ',') + ' hektare'"></span>
                </div>

                <div class="grid-3">
                    <div class="sol-card" style="padding:14px;">
                        <small style="color:var(--ink-soft);font-weight:700;">Pupuk Organik</small>
                        <strong class="font-mono-num" style="font-size:1.35rem;" x-text="fmtKg((panduan[tanaman]?.organik ?? 0) * ha)"></strong>
                    </div>
                    <div class="sol-card" style="padding:14px;">
                        <small style="color:var(--ink-soft);font-weight:700;">Pupuk Urea</small>
                        <strong class="font-mono-num" style="font-size:1.35rem;" x-text="fmtKg((panduan[tanaman]?.urea ?? 0) * ha)"></strong>
                    </div>
                    <div class="sol-card" style="padding:14px;">
                        <small style="color:var(--ink-soft);font-weight:700;">Pupuk NPK</small>
                        <strong class="font-mono-num" style="font-size:1.35rem;" x-text="fmtKg((panduan[tanaman]?.npk ?? 0) * ha)"></strong>
                    </div>
                </div>

                <ul style="margin:4px 0 0;padding-left:18px;color:var(--ink-soft);font-size:0.92rem;">
                    <template x-for="(t, i) in (panduan[tanaman]?.tahap ?? [])" :key="i">
                        <li x-text="t" style="margin-bottom:4px;"></li>
                    </template>
                </ul>
            </div>
        </div>
    </div>
</section>