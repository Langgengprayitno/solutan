<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('judul', 'Solutan — Sahabat Petani Indonesia')</title>

    @vite(['resources/css/app.css'])

    {{-- Alpine.js via CDN agar stabil di HP lewat VS Code Port Forwarding --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
</head>
<body class="bg-[#f6f3eb] text-stone-900 antialiased selection:bg-emerald-800 selection:text-white">
    @php
        $jumlahKeranjang = array_sum(session('keranjang_solutan', []));
    @endphp

    {{-- Header Utama --}}
    <header class="sticky top-0 z-40 bg-[#f6f3eb]/95 backdrop-blur border-b border-stone-200/80">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 sm:h-20 flex items-center justify-between gap-3">
            {{-- Logo Brand --}}
            <a href="{{ route('beranda') }}" class="flex items-center gap-2.5 shrink-0">
                <span class="w-10 h-10 rounded-xl bg-emerald-950 text-amber-300 flex items-center justify-center shadow-xs">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21c4.5-3 7-7.5 7-12a7 7 0 0 0-7-7C7.5 2 5 6.5 5 11c0 4.5 2.5 9 7 10Z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21V9"/>
                    </svg>
                </span>
                <span class="leading-tight">
                    <span class="block font-serif text-lg sm:text-xl font-bold text-emerald-950">Solutan</span>
                    <span class="hidden sm:block text-[11px] font-medium text-amber-800">Sahabat Petani Indonesia</span>
                </span>
            </a>

            {{-- Navigasi Desktop --}}
            <nav class="hidden lg:flex items-center gap-5 text-sm font-medium text-stone-700">
                <a href="{{ route('beranda') }}#deteksi-penyakit" class="hover:text-emerald-900 transition">Deteksi Penyakit</a>
                <a href="{{ route('konsultasi.index') }}" class="hover:text-emerald-900 transition">Mantri Tani</a>
                <a href="{{ route('beranda') }}#toko-tani" class="hover:text-emerald-900 transition">Toko Tani</a>
                <a href="{{ route('beranda') }}#kalkulator-pupuk" class="hover:text-emerald-900 transition">Kalkulator Pupuk</a>
                <a href="{{ route('beranda') }}#harga-pasar" class="hover:text-emerald-900 transition">Harga Pasar</a>
                <a href="{{ route('ensiklopedi.index') }}" class="hover:text-emerald-900 transition">Ensiklopedi</a>
            </nav>

            {{-- Tombol Aksi Kanan --}}
            <div class="flex items-center gap-2">
                {{-- Tombol Keranjang COD --}}
                <a href="{{ route('keranjang.index') }}"
                   aria-label="Keranjang COD"
                   class="relative inline-flex items-center justify-center min-w-11 h-11 px-2.5 rounded-xl border border-stone-300 bg-white text-emerald-950 hover:bg-emerald-50 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2 9m12-9l2 9m-9-4h4"/>
                    </svg>
                    @if ($jumlahKeranjang > 0)
                        <span class="absolute -top-1.5 -right-1.5 min-w-5 h-5 px-1 rounded-full bg-amber-500 text-emerald-950 text-[11px] font-bold flex items-center justify-center">
                            {{ $jumlahKeranjang }}
                        </span>
                    @endif
                </a>

                {{-- Tombol Akun / Masuk --}}
                @auth
                    <a href="{{ route('profil.tampil') }}"
                       class="inline-flex items-center justify-center min-h-11 px-3.5 sm:px-4 rounded-xl bg-emerald-950 text-white text-sm font-semibold hover:bg-emerald-900 transition">
                        <span class="max-w-24 sm:max-w-36 truncate">{{ auth()->user()->nama }}</span>
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="inline-flex items-center justify-center min-h-11 px-4 rounded-xl bg-emerald-950 text-white text-sm font-semibold hover:bg-emerald-900 transition">
                        Masuk
                    </a>
                @endauth

                {{-- Tombol Titik 3 (Bottom Sheet Menu) --}}
                <button type="button"
                        onclick="window.bukaMenuSolutan()"
                        aria-label="Buka daftar fitur Solutan"
                        class="inline-flex items-center justify-center w-11 h-11 rounded-xl border border-stone-300 bg-white text-stone-800 hover:bg-stone-100 transition cursor-pointer">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <circle cx="12" cy="5" r="2"/>
                        <circle cx="12" cy="12" r="2"/>
                        <circle cx="12" cy="19" r="2"/>
                    </svg>
                </button>
            </div>
        </div>
    </header>

    {{-- Notifikasi Global (Khususnya saat tambah keranjang COD dari Beranda) --}}
    @if (session('sukses') && request()->routeIs('beranda'))
        <div class="max-w-6xl mx-auto px-4 sm:px-6 pt-4">
            <div class="p-4 rounded-2xl bg-emerald-900 text-white flex flex-col sm:flex-row sm:items-center justify-between gap-3 shadow-sm">
                <p class="text-sm font-medium">{{ session('sukses') }}</p>
                <a href="{{ route('keranjang.index') }}"
                   class="inline-flex items-center justify-center min-h-10 px-4 py-2 rounded-xl bg-amber-400 text-emerald-950 text-xs font-bold shrink-0">
                    Lihat Keranjang COD ({{ $jumlahKeranjang }})
                </a>
            </div>
        </div>
    @endif

    @if (session('galat') && request()->routeIs('beranda'))
        <div class="max-w-6xl mx-auto px-4 sm:px-6 pt-4">
            <div class="p-4 rounded-2xl bg-red-50 border border-red-200 text-red-800 text-sm">
                {{ session('galat') }}
            </div>
        </div>
    @endif

    {{-- Konten Utama --}}
    <main class="min-h-[70vh]">
        @yield('konten')
    </main>

    {{-- Bottom Sheet Menu Fitur (Setengah Layar dari Bawah — Tersembunyi Secara Default) --}}
    <div id="solutan-menu-overlay"
         onclick="if (event.target === this) window.tutupMenuSolutan()"
         style="display: none;"
         class="fixed inset-0 z-50 bg-black/50 backdrop-blur-xs flex items-end justify-center">
        <div id="solutan-menu-sheet"
             class="w-full max-w-xl bg-[#faf8f3] rounded-t-3xl border-t border-stone-200 p-5 pb-7 shadow-2xl max-h-[65vh] overflow-y-auto">
            <div class="w-12 h-1.5 bg-stone-300 rounded-full mx-auto mb-4"></div>

            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="font-serif text-xl font-bold text-emerald-950">Pilih Fitur Solutan</h2>
                    <p class="text-xs text-stone-500">Akses cepat layanan tani harian</p>
                </div>
                <button type="button"
                        onclick="window.tutupMenuSolutan()"
                        aria-label="Tutup menu"
                        class="w-11 h-11 rounded-xl border border-stone-300 bg-white text-stone-800 flex items-center justify-center text-xl font-bold cursor-pointer">
                    &times;
                </button>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <a href="{{ route('beranda') }}#deteksi-penyakit" onclick="window.tutupMenuSolutan()"
                   class="p-3.5 rounded-2xl border border-stone-200 bg-white hover:border-emerald-700/40 transition">
                    <span class="block text-sm font-bold text-emerald-950">Deteksi Penyakit</span>
                    <span class="block text-xs text-stone-500 mt-0.5">Kirim foto daun & gejala</span>
                </a>

                <a href="{{ route('konsultasi.index') }}" onclick="window.tutupMenuSolutan()"
                   class="p-3.5 rounded-2xl border border-stone-200 bg-white hover:border-emerald-700/40 transition">
                    <span class="block text-sm font-bold text-emerald-950">Mantri Tani Aktif</span>
                    <span class="block text-xs text-stone-500 mt-0.5">Tanya langsung ke ahli</span>
                </a>

                <a href="{{ route('keranjang.index') }}" onclick="window.tutupMenuSolutan()"
                   class="p-3.5 rounded-2xl border border-amber-300 bg-amber-50/70 hover:border-amber-500 transition">
                    <span class="flex items-center justify-between text-sm font-bold text-emerald-950">
                        <span>Keranjang COD</span>
                        @if ($jumlahKeranjang > 0)
                            <span class="px-2 py-0.5 rounded-full bg-amber-500 text-emerald-950 text-[11px]">{{ $jumlahKeranjang }}</span>
                        @endif
                    </span>
                    <span class="block text-xs text-stone-600 mt-0.5">Checkout & riwayat pesanan</span>
                </a>

                <a href="{{ route('beranda') }}#toko-tani" onclick="window.tutupMenuSolutan()"
                   class="p-3.5 rounded-2xl border border-stone-200 bg-white hover:border-emerald-700/40 transition">
                    <span class="block text-sm font-bold text-emerald-950">Toko Pertanian</span>
                    <span class="block text-xs text-stone-500 mt-0.5">Benih, pupuk & obat COD</span>
                </a>

                <a href="{{ route('beranda') }}#kalkulator-pupuk" onclick="window.tutupMenuSolutan()"
                   class="p-3.5 rounded-2xl border border-stone-200 bg-white hover:border-emerald-700/40 transition">
                    <span class="block text-sm font-bold text-emerald-950">Kalkulator Pupuk</span>
                    <span class="block text-xs text-stone-500 mt-0.5">Takaran sesuai luas lahan</span>
                </a>

                <a href="{{ route('beranda') }}#harga-pasar" onclick="window.tutupMenuSolutan()"
                   class="p-3.5 rounded-2xl border border-stone-200 bg-white hover:border-emerald-700/40 transition">
                    <span class="block text-sm font-bold text-emerald-950">Harga Komoditas</span>
                    <span class="block text-xs text-stone-500 mt-0.5">Update 07.00 WIB</span>
                </a>

                <a href="{{ route('ensiklopedi.index') }}" onclick="window.tutupMenuSolutan()"
                   class="p-3.5 rounded-2xl border border-stone-200 bg-white hover:border-emerald-700/40 transition">
                    <span class="block text-sm font-bold text-emerald-950">Ensiklopedi Hama</span>
                    <span class="block text-xs text-stone-500 mt-0.5">Cari gejala & obat awal</span>
                </a>

                @auth
                    <a href="{{ route('profil.tampil') }}" onclick="window.tutupMenuSolutan()"
                       class="p-3.5 rounded-2xl border border-stone-200 bg-white hover:border-emerald-700/40 transition">
                        <span class="block text-sm font-bold text-emerald-950">Profil Petani</span>
                        <span class="block text-xs text-stone-500 mt-0.5">Atur alamat kirim COD</span>
                    </a>
                @else
                    <a href="{{ route('login') }}" onclick="window.tutupMenuSolutan()"
                       class="p-3.5 rounded-2xl border border-emerald-900 bg-emerald-950 text-white transition">
                        <span class="block text-sm font-bold">Masuk / Daftar</span>
                        <span class="block text-xs text-emerald-200 mt-0.5">Akses chat & pesanan COD</span>
                    </a>
                @endauth
            </div>
        </div>
    </div>

    {{-- Tombol Melayang Bantuan Tani Cepat --}}
    <a href="{{ route('konsultasi.index') }}"
       aria-label="Bantuan Tani Cepat"
       class="fixed bottom-5 right-5 z-30 inline-flex items-center gap-2 min-h-12 px-4 sm:px-5 rounded-full bg-emerald-800 hover:bg-emerald-900 text-white font-semibold text-sm shadow-lg transition">
        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h8M8 14h5m-9 6 1.5-4.5A8 8 0 1 1 20 12a8 8 0 0 1-11.5 7.2L4 20Z"/>
        </svg>
        <span class="hidden sm:inline">Bantuan Tani Cepat</span>
    </a>

    {{-- Kontrol Vanilla JS Bottom Sheet --}}
    <script>
        window.bukaMenuSolutan = function () {
            var overlay = document.getElementById('solutan-menu-overlay');
            if (overlay) {
                overlay.style.display = 'flex';
                document.body.style.overflow = 'hidden';
            }
        };

        window.tutupMenuSolutan = function () {
            var overlay = document.getElementById('solutan-menu-overlay');
            if (overlay) {
                overlay.style.display = 'none';
                document.body.style.overflow = '';
            }
        };

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                window.tutupMenuSolutan();
            }
        });
    </script>

    @stack('skrip')
</body>
</html>