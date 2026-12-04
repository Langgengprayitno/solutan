@php
    $daftarEnsiklopedi = $ensiklopedi ?? $daftarPenyakit ?? collect();
@endphp

<section id="deteksi-penyakit" class="max-w-6xl mx-auto px-4 sm:px-6 py-12 sm:py-16">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
        <div>
            <p class="text-xs font-semibold uppercase tracking-widest text-amber-700">Lensa Diagnosa Lapangan</p>
            <h2 class="font-serif text-3xl sm:text-4xl text-emerald-950 mt-1">Deteksi Penyakit Lewat Foto Daun</h2>
            <p class="text-stone-600 mt-2 max-w-2xl">
                Jepret bagian daun atau batang yang bercak, menguning, atau digerogoti hama. Kirim langsung ke Mantri Tani atau cocokkan dengan Ensiklopedi Penyakit.
            </p>
        </div>
        <a href="{{ route('ensiklopedi.index') }}"
           class="inline-flex items-center justify-center min-h-11 px-5 py-2.5 rounded-xl border border-emerald-900/20 bg-white text-emerald-950 font-semibold text-sm hover:bg-emerald-50 transition shrink-0">
            Buka Semua Ensiklopedi &rarr;
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        {{-- Kartu Kirim Foto Cepat --}}
        <div class="lg:col-span-6 bg-white rounded-3xl border border-stone-200 overflow-hidden shadow-sm">
            <div class="relative h-52 sm:h-60 overflow-hidden bg-emerald-950">
                <img src="{{ asset('images/solutan/leaf.jpg') }}"
                     alt="Pemeriksaan daun padi di sawah"
                     class="w-full h-full object-cover opacity-90">
                <div class="absolute inset-0 bg-linear-to-t from-emerald-950/85 via-emerald-950/20 to-transparent"></div>
                <div class="absolute bottom-4 left-4 right-4 text-white">
                    <span class="inline-block px-2.5 py-1 rounded-lg bg-amber-400 text-emerald-950 text-xs font-bold mb-1.5">
                        Respon Cepat &plusmn; 5 Menit
                    </span>
                    <h3 class="font-serif text-xl sm:text-2xl">Kirim Foto Daun ke Mantri Tani</h3>
                </div>
            </div>

            <div class="p-5 sm:p-6">
                @auth
                    <form action="{{ route('konsultasi.simpan') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label for="beranda_tanaman" class="block text-xs font-semibold text-stone-700 mb-1">Jenis Tanaman</label>
                                <select id="beranda_tanaman" name="jenis_tanaman" required
                                        class="w-full min-h-11 text-base rounded-xl border border-stone-300 bg-stone-50 px-3 py-2">
                                    @foreach (['Padi', 'Cabai', 'Bawang Merah', 'Jagung', 'Tomat', 'Lainnya'] as $opsi)
                                        <option value="{{ $opsi }}">{{ $opsi }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="beranda_foto" class="block text-xs font-semibold text-stone-700 mb-1">Foto Daun (Kamera/Galeri)</label>
                                <input id="beranda_foto" name="foto_tanaman" type="file" accept="image/*" capture="environment"
                                       class="w-full min-h-11 text-xs rounded-xl border border-stone-300 bg-stone-50 p-2 file:mr-2 file:rounded-lg file:border-0 file:bg-emerald-900 file:px-2.5 file:py-1.5 file:text-white">
                            </div>
                        </div>

                        <div>
                            <label for="beranda_gejala" class="block text-xs font-semibold text-stone-700 mb-1">Gejala Singkat</label>
                            <textarea id="beranda_gejala" name="ringkasan_gejala" rows="2" required
                                      placeholder="Misal: Daun menguning dari ujung, ada bercak cokelat setelah hujan..."
                                      class="w-full text-base rounded-xl border border-stone-300 bg-stone-50 p-3"></textarea>
                        </div>

                        <button type="submit"
                                class="w-full min-h-12 rounded-xl bg-emerald-900 hover:bg-emerald-800 text-white font-semibold text-base px-5 py-3 transition cursor-pointer">
                            Kirim Foto & Mulai Chat Mantri
                        </button>
                    </form>
                @else
                    <p class="text-sm text-stone-600 mb-4">
                        Masuk menggunakan akun petani Anda untuk mengirim foto daun langsung ke ruang chat Mantri Tani dan menyimpan riwayat diagnosa.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-3">
                        <a href="{{ route('konsultasi.index') }}"
                           class="inline-flex items-center justify-center flex-1 min-h-12 rounded-xl bg-emerald-900 hover:bg-emerald-800 text-white font-semibold text-sm px-5 py-3 transition">
                            Kirim Foto Daun Sekarang
                        </a>
                        <a href="{{ route('ensiklopedi.index') }}"
                           class="inline-flex items-center justify-center min-h-12 rounded-xl border border-stone-300 bg-stone-50 hover:bg-stone-100 text-stone-800 font-semibold text-sm px-4 py-3 transition">
                            Cek Ensiklopedi
                        </a>
                    </div>
                @endauth
            </div>
        </div>

        {{-- Pratinjau Ensiklopedi Penyakit --}}
        <div class="lg:col-span-6 space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="font-serif text-xl text-emerald-950">Panduan Cepat Penyakit Umum</h3>
                <a href="{{ route('ensiklopedi.index') }}" class="text-xs font-semibold text-emerald-800 hover:underline">
                    Cari gejala lain &rarr;
                </a>
            </div>

            @forelse ($daftarEnsiklopedi->take(3) as $item)
                <article class="bg-white rounded-2xl border border-stone-200 p-4 sm:p-5 hover:border-emerald-700/40 transition">
                    <div class="flex items-center justify-between gap-2">
                        <span class="px-2.5 py-0.5 rounded-lg bg-emerald-100 text-emerald-900 text-xs font-semibold">
                            {{ $item->jenis_tanaman }}
                        </span>
                        <a href="{{ route('ensiklopedi.index', ['q' => $item->nama_penyakit]) }}"
                           class="text-xs font-semibold text-amber-800 hover:underline">
                            Lihat langkah awal &rarr;
                        </a>
                    </div>
                    <h4 class="font-serif text-lg text-emerald-950 mt-2">{{ $item->nama_penyakit }}</h4>
                    <p class="text-sm text-stone-600 mt-1 line-clamp-2">{{ $item->ringkasan }}</p>
                </article>
            @empty
                <div class="bg-white rounded-2xl border border-stone-200 p-6 text-sm text-stone-500">
                    Data ensiklopedi sedang disiapkan.
                </div>
            @endforelse
        </div>
    </div>
</section>