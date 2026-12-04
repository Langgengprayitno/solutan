@php
    $daftarMantri = $daftarAhli ?? $ahliAktif ?? $mantriTani ?? collect();
@endphp

<section id="mantri-tani" class="bg-emerald-950 text-white py-12 sm:py-16">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
            <div>
                <p class="text-xs font-semibold uppercase tracking-widest text-amber-300">Pendampingan Langsung</p>
                <h2 class="font-serif text-3xl sm:text-4xl mt-1">Mantri Tani Aktif Hari Ini</h2>
                <p class="text-emerald-100/80 mt-2 max-w-2xl">
                    Pilih Mantri Tani sesuai komoditas lahan Anda untuk tanya dosis pupuk, obat hama, atau penanganan darurat.
                </p>
            </div>
            <a href="{{ route('konsultasi.index') }}"
               class="inline-flex items-center justify-center min-h-12 px-6 py-3 rounded-xl bg-amber-400 hover:bg-amber-300 text-emerald-950 font-bold text-sm transition shrink-0">
                Yuk Tanya Sekarang &rarr;
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            @forelse ($daftarMantri as $ahli)
                @php
                    $profil = $ahli->profilAhli ?? null;
                    $online = (bool) ($profil->sedang_online ?? true);
                @endphp
                <div class="bg-white/10 backdrop-blur border border-white/15 rounded-2xl p-5 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-3">
                            <span class="inline-flex items-center gap-1.5 text-xs font-semibold {{ $online ? 'text-emerald-300' : 'text-stone-300' }}">
                                <span class="w-2 h-2 rounded-full {{ $online ? 'bg-emerald-400' : 'bg-stone-400' }}"></span>
                                {{ $online ? 'Online Sekarang' : 'Siap Membalas' }}
                            </span>
                            <span class="text-xs text-amber-200">
                                &plusmn; {{ $profil->rata_rata_balas_menit ?? 5 }} menit
                            </span>
                        </div>

                        <h3 class="font-serif text-xl text-white">{{ $ahli->nama }}</h3>
                        <p class="text-xs font-semibold text-amber-300 mt-1">
                            {{ $profil->spesialisasi ?? 'Ahli Pertanian Lapangan' }}
                        </p>
                        @if (! empty($profil->deskripsi))
                            <p class="text-sm text-emerald-100/80 mt-3 leading-relaxed">
                                {{ $profil->deskripsi }}
                            </p>
                        @endif
                    </div>

                    <div class="mt-5 pt-4 border-t border-white/10">
                        <a href="{{ route('konsultasi.index', ['ahli_id' => $ahli->id]) }}"
                           class="inline-flex items-center justify-center w-full min-h-11 rounded-xl bg-white hover:bg-amber-300 text-emerald-950 font-semibold text-sm px-4 py-2.5 transition">
                            Tanya {{ $ahli->nama }}
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-white/10 rounded-2xl p-6 text-center text-emerald-100 text-sm">
                    Mantri Tani sedang bersiap. Anda tetap dapat mengirim pertanyaan melalui halaman <a href="{{ route('konsultasi.index') }}" class="underline font-semibold text-amber-300">Tanya Ahli</a>.
                </div>
            @endforelse
        </div>
    </div>
</section>