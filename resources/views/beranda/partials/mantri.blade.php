<section class="act act-surface" id="mantri">
    <div class="wrap">
        <div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:flex-end;gap:16px;margin-bottom:28px;" class="reveal-item">
            <div>
                <h2 class="act-title">Mantri Tani dan ahli pertanian aktif hari ini</h2>
                <p class="act-sub">Pilih bidang keahlian sesuai tanaman di lahan Anda. Konsultasi dibalas rata-rata 5 menit.</p>
            </div>
            <span style="padding:8px 16px;border-radius:999px;background:var(--canvas);border:1px solid var(--line);font-weight:700;font-size:0.9rem;color:var(--up);">
                ● {{ $jumlahAhliOnline }} Mantri Tani sedang online
            </span>
        </div>

        <div class="grid-3 reveal-item">
            @foreach ($daftarAhli as $ahli)
                @php
                    $profil = $ahli->profilAhli;
                    $tagList = $profil && $profil->bidang_fokus ? explode(',', $profil->bidang_fokus) : [];
                @endphp
                <article class="sol-card-canvas">
                    <div style="display:flex;align-items:center;gap:12px;">
                        <div style="width:50px;height:50px;border-radius:14px;background:var(--forest);color:#f3e4bc;display:grid;place-items:center;font-family:var(--font-display);font-weight:800;flex-shrink:0;">
                            {{ strtoupper(substr($ahli->nama, 0, 2)) }}
                        </div>
                        <div>
                            <h3 class="font-display" style="margin:0;font-size:1.15rem;line-height:1.2;">{{ $ahli->nama }}</h3>
                            <span style="font-size:0.84rem;color:var(--ink-soft);font-weight:600;">{{ $profil->spesialisasi ?? 'Ahli Pertanian' }}</span>
                        </div>
                    </div>

                    @if (count($tagList) > 0)
                        <div style="display:flex;flex-wrap:wrap;gap:6px;">
                            @foreach ($tagList as $tag)
                                <span style="font-size:0.78rem;font-weight:700;padding:4px 9px;border-radius:8px;background:var(--surface);border:1px solid var(--line);">{{ trim($tag) }}</span>
                            @endforeach
                        </div>
                    @endif

                    <p style="margin:0;font-size:0.93rem;color:var(--ink-soft);flex:1;">{{ $profil->deskripsi ?? '' }}</p>

                    <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;padding-top:12px;border-top:1px solid var(--line);">
                        <span class="font-mono-num" style="font-size:0.82rem;font-weight:700;color:var(--brand);">Balas ± {{ $profil->rata_rata_balas_menit ?? 5 }} menit</span>
                        <a class="btn-sol btn-sol-primary btn-sol-sm" href="{{ $penggunaAktif ? '#deteksi' : route('masuk') }}">Yuk Tanya Sekarang</a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>