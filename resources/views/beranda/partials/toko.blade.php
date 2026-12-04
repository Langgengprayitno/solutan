@php
    $daftarProduk = $produk ?? $daftarProduk ?? $produkToko ?? collect();
    $jumlahKeranjang = array_sum(session('keranjang_solutan', []));
@endphp

<section id="toko-tani" class="max-w-6xl mx-auto px-4 sm:px-6 py-12 sm:py-16">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
        <div>
            <p class="text-xs font-semibold uppercase tracking-widest text-amber-700">Bayar di Tempat (COD)</p>
            <h2 class="font-serif text-3xl sm:text-4xl text-emerald-950 mt-1">Toko Pertanian Solutan</h2>
            <p class="text-stone-600 mt-2 max-w-2xl">
                Benih bersertifikat, pupuk organik, dan perlindungan tanaman asli diantar langsung ke alamat desa Anda.
            </p>
        </div>

        <a href="{{ route('keranjang.index') }}"
           class="inline-flex items-center justify-center gap-2 min-h-12 px-5 py-2.5 rounded-xl bg-amber-400 hover:bg-amber-500 text-emerald-950 font-bold text-sm transition shrink-0">
            <span>Lihat Keranjang COD</span>
            @if ($jumlahKeranjang > 0)
                <span class="px-2 py-0.5 rounded-full bg-emerald-950 text-white text-xs">{{ $jumlahKeranjang }}</span>
            @endif
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse ($daftarProduk as $item)
            @php
                $hargaAkhir = method_exists($item, 'hargaSetelahDiskon')
                    ? (int) $item->hargaSetelahDiskon()
                    : (int) $item->harga;
                $adaDiskon = ($item->persen_diskon ?? 0) > 0 && $hargaAkhir < $item->harga;
            @endphp

            <article class="bg-white rounded-2xl border border-stone-200 p-5 flex flex-col justify-between shadow-xs hover:shadow-md transition">
                <div>
                    <div class="flex items-center justify-between gap-2 mb-3">
                        <span class="px-2.5 py-1 rounded-lg bg-stone-100 text-stone-700 text-xs font-semibold">
                            {{ $item->kategori->nama ?? 'Sarana Tani' }}
                        </span>
                        <div class="flex items-center gap-1.5">
                            @if ($item->produk_subsidi)
                                <span class="px-2 py-0.5 rounded-md bg-emerald-100 text-emerald-900 text-[11px] font-bold">Subsidi</span>
                            @endif
                            @if ($item->bisa_cod)
                                <span class="px-2 py-0.5 rounded-md bg-amber-100 text-amber-900 text-[11px] font-bold">COD</span>
                            @endif
                        </div>
                    </div>

                    <h3 class="font-serif text-xl text-emerald-950">{{ $item->nama }}</h3>
                    <p class="text-sm text-stone-600 mt-1.5 line-clamp-2">{{ $item->deskripsi }}</p>

                    <div class="mt-4">
                        @if ($adaDiskon)
                            <div class="flex items-center gap-2">
                                <span class="text-xs text-stone-400 line-through">Rp{{ number_format($item->harga, 0, ',', '.') }}</span>
                                <span class="px-1.5 py-0.5 rounded bg-red-100 text-red-700 text-[11px] font-bold">-{{ $item->persen_diskon }}%</span>
                            </div>
                        @endif
                        <p class="text-2xl font-bold text-emerald-950 mt-0.5">
                            Rp{{ number_format($hargaAkhir, 0, ',', '.') }}
                        </p>
                        <p class="text-xs text-stone-500 mt-1">
                            Stok tersedia: <strong class="{{ $item->stok > 0 ? 'text-stone-800' : 'text-red-600' }}">{{ $item->stok }}</strong>
                        </p>
                    </div>
                </div>

                <form action="{{ route('keranjang.tambah', $item) }}" method="POST" class="mt-5">
                    @csrf
                    <button type="submit" @disabled($item->stok < 1)
                            class="w-full min-h-12 rounded-xl bg-emerald-900 hover:bg-emerald-800 disabled:bg-stone-300 disabled:cursor-not-allowed text-white font-semibold text-sm px-4 py-2.5 transition cursor-pointer">
                        {{ $item->stok > 0 ? '+ Tambah ke Keranjang COD' : 'Stok Habis' }}
                    </button>
                </form>
            </article>
        @empty
            <div class="col-span-full bg-white rounded-2xl border border-stone-200 p-8 text-center text-stone-500 text-sm">
                Belum ada produk aktif di Toko Pertanian.
            </div>
        @endforelse
    </div>
</section>