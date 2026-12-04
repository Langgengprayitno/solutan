@extends('layouts.solutan')

@section('judul', 'Keranjang COD & Riwayat Pesanan — Solutan')

@section('konten')
<section class="max-w-6xl mx-auto px-4 sm:px-6 py-8 sm:py-12">
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-8">
        <div>
            <p class="text-xs font-semibold uppercase tracking-widest text-amber-700">Toko Pertanian COD</p>
            <h1 class="font-serif text-3xl sm:text-4xl text-emerald-950 mt-1">Keranjang & Pesanan Anda</h1>
            <p class="text-stone-600 mt-1">Bayar di tempat (COD) saat pupuk, benih, atau pestisida tiba di alamat Anda.</p>
        </div>
        <a href="{{ route('beranda') }}#toko-tani"
           class="inline-flex items-center justify-center min-h-11 px-4 py-2.5 rounded-xl border border-emerald-800/20 bg-white text-emerald-900 font-medium hover:bg-emerald-50">
            + Tambah Produk Lain
        </a>
    </div>

    @if (session('sukses'))
        <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-sm">
            {{ session('sukses') }}
        </div>
    @endif
    @if (session('galat'))
        <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm">
            {{ session('galat') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        {{-- Daftar Item Keranjang --}}
        <div class="lg:col-span-7 space-y-4">
            <h2 class="font-serif text-xl text-emerald-950">Isi Keranjang COD</h2>

            @forelse ($itemKeranjang as $baris)
                <div class="bg-white rounded-2xl border border-stone-200 p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <h3 class="font-semibold text-stone-900 text-base">{{ $baris['produk']->nama }}</h3>
                        <p class="text-sm text-emerald-900 font-semibold mt-0.5">
                            Rp{{ number_format($baris['harga_satuan'], 0, ',', '.') }}
                            <span class="text-xs font-normal text-stone-500">&middot; Stok tersedia: {{ $baris['produk']->stok }}</span>
                        </p>
                        <p class="text-xs text-stone-500 mt-1">
                            Subtotal: <strong class="text-stone-800">Rp{{ number_format($baris['subtotal'], 0, ',', '.') }}</strong>
                        </p>
                    </div>

                    <div class="flex items-center gap-2">
                        <form action="{{ route('keranjang.ubah', $baris['produk']) }}" method="POST">
                            @csrf
                            <input type="hidden" name="aksi" value="kurang">
                            <button type="submit" class="w-11 h-11 rounded-xl border border-stone-300 bg-stone-50 font-bold text-lg text-stone-800 cursor-pointer">−</button>
                        </form>

                        <span class="w-10 text-center font-semibold text-base">{{ $baris['jumlah'] }}</span>

                        <form action="{{ route('keranjang.ubah', $baris['produk']) }}" method="POST">
                            @csrf
                            <input type="hidden" name="aksi" value="tambah">
                            <button type="submit" class="w-11 h-11 rounded-xl border border-stone-300 bg-stone-50 font-bold text-lg text-stone-800 cursor-pointer">+</button>
                        </form>

                        <form action="{{ route('keranjang.ubah', $baris['produk']) }}" method="POST">
                            @csrf
                            <input type="hidden" name="aksi" value="hapus">
                            <button type="submit" class="min-h-11 px-3 rounded-xl text-xs font-semibold text-red-700 hover:bg-red-50 cursor-pointer">Hapus</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-2xl border border-stone-200 p-8 text-center">
                    <p class="text-stone-700 font-medium">Keranjang COD Anda masih kosong.</p>
                    <a href="{{ route('beranda') }}#toko-tani"
                       class="inline-flex items-center justify-center min-h-11 mt-4 px-5 py-2.5 rounded-xl bg-emerald-900 text-white text-sm font-semibold">
                        Lihat Produk Toko Tani
                    </a>
                </div>
            @endforelse
        </div>

        {{-- Ringkasan & Form Checkout COD --}}
        <div class="lg:col-span-5 bg-white rounded-2xl border border-stone-200 p-5 sm:p-6 shadow-sm">
            <h2 class="font-serif text-xl text-emerald-950 mb-4">Konfirmasi Pesanan COD</h2>

            <div class="space-y-2 text-sm border-b border-stone-200 pb-4 mb-4">
                <div class="flex justify-between text-stone-600">
                    <span>Total Belanja</span>
                    <span>Rp{{ number_format($totalBelanja, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between text-stone-600">
                    <span>Ongkir Kurir Desa</span>
                    <span class="text-emerald-800 font-semibold">Gratis</span>
                </div>
                <div class="flex justify-between text-base font-bold text-emerald-950 pt-2">
                    <span>Bayar di Tempat (COD)</span>
                    <span>Rp{{ number_format($totalBelanja + $ongkir, 0, ',', '.') }}</span>
                </div>
            </div>

            <form action="{{ route('keranjang.checkout') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label for="alamat_kirim" class="block text-sm font-medium text-stone-800 mb-1.5">Alamat Pengiriman Lengkap</label>
                    <textarea id="alamat_kirim" name="alamat_kirim" rows="3" required
                              placeholder="Tulis dusun, RT/RW, desa, kecamatan, dan patokan rumah/sawah..."
                              class="w-full text-base rounded-xl border border-stone-300 bg-stone-50 p-3 text-stone-900 focus:border-emerald-700 focus:bg-white focus:outline-none">{{ old('alamat_kirim', $alamatBawaan) }}</textarea>
                    @error('alamat_kirim')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="catatan" class="block text-sm font-medium text-stone-800 mb-1.5">Catatan untuk Kurir (Opsional)</label>
                    <input id="catatan" name="catatan" type="text" value="{{ old('catatan') }}"
                           placeholder="Contoh: Antar sore setelah jam 15.00 WIB"
                           class="w-full min-h-12 text-base rounded-xl border border-stone-300 bg-stone-50 px-3.5 py-2.5 text-stone-900 focus:border-emerald-700 focus:bg-white focus:outline-none">
                </div>

                <button type="submit" @disabled(empty($itemKeranjang))
                        class="w-full min-h-12 rounded-xl bg-amber-500 hover:bg-amber-600 disabled:bg-stone-300 disabled:cursor-not-allowed text-emerald-950 font-bold text-base px-5 py-3 transition cursor-pointer">
                    Buat Pesanan COD Sekarang
                </button>
            </form>
        </div>
    </div>

    {{-- Riwayat Pesanan Petani --}}
    <div class="mt-12">
        <h2 class="font-serif text-2xl text-emerald-950 mb-4">Riwayat Pesanan COD Anda</h2>

        <div class="space-y-4">
            @forelse ($riwayatPesanan as $pesanan)
                @php
                    $badgeStatus = match($pesanan->status) {
                        'selesai' => 'bg-emerald-100 text-emerald-900',
                        'dikirim' => 'bg-sky-100 text-sky-900',
                        'diproses' => 'bg-indigo-100 text-indigo-900',
                        'dibatalkan' => 'bg-red-100 text-red-800',
                        default => 'bg-amber-100 text-amber-900',
                    };
                @endphp
                <div class="bg-white rounded-2xl border border-stone-200 p-4 sm:p-5">
                    <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-stone-100">
                        <div>
                            <span class="font-mono font-bold text-sm text-emerald-950">{{ $pesanan->kode_pesanan }}</span>
                            <span class="text-xs text-stone-500 ml-2">{{ $pesanan->created_at->format('d M Y, H:i') }} WIB</span>
                        </div>
                        <span class="px-2.5 py-1 rounded-lg text-xs font-semibold {{ $badgeStatus }}">
                            {{ ucwords(str_replace('_', ' ', $pesanan->status)) }}
                        </span>
                    </div>

                    <ul class="mt-3 space-y-1.5 text-sm text-stone-700">
                        @foreach ($pesanan->detail as $detail)
                            <li class="flex justify-between gap-2">
                                <span>{{ $detail->produk->nama ?? 'Produk' }} &times; {{ $detail->jumlah }}</span>
                                <span class="font-medium">Rp{{ number_format($detail->subtotal, 0, ',', '.') }}</span>
                            </li>
                        @endforeach
                    </ul>

                    <div class="mt-3 pt-3 border-t border-stone-100 flex flex-wrap items-center justify-between gap-2 text-sm">
                        <span class="text-xs text-stone-500">Kirim ke: {{ $pesanan->alamat_kirim }}</span>
                        <span class="font-bold text-emerald-950">Total COD: Rp{{ number_format($pesanan->total_bayar, 0, ',', '.') }}</span>
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-2xl border border-stone-200 p-6 text-center text-sm text-stone-500">
                    Belum ada riwayat pesanan COD.
                </div>
            @endforelse
        </div>

        <div class="mt-4">
            {{ $riwayatPesanan->links() }}
        </div>
    </div>
</section>
@endsection