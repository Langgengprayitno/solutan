@extends('layouts.solutan')

@section('judul', 'Ensiklopedi Hama & Penyakit Tanaman — Solutan')

@section('konten')
<section class="max-w-6xl mx-auto px-4 sm:px-6 py-8 sm:py-12">
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-8">
        <div>
            <p class="text-xs font-semibold uppercase tracking-widest text-amber-700">Panduan Lapangan Petani</p>
            <h1 class="font-serif text-3xl sm:text-4xl text-emerald-950 mt-1">Ensiklopedi Penyakit & Hama</h1>
            <p class="text-stone-600 mt-2 max-w-2xl">
                Cari gejala bercak daun, layu, atau serangan hama untuk melihat penanganan awal yang aman sebelum menyebar.
            </p>
        </div>
        <a href="{{ route('konsultasi.index') }}"
           class="inline-flex items-center justify-center min-h-11 px-5 py-2.5 rounded-xl bg-emerald-900 text-white font-semibold hover:bg-emerald-800 transition">
            Tanya Mantri Tani
        </a>
    </div>

    {{-- Form Pencarian & Filter Tanaman --}}
    <form action="{{ route('ensiklopedi.index') }}" method="GET"
          class="bg-white rounded-2xl border border-stone-200 p-4 sm:p-5 mb-8 shadow-sm">
        <div class="grid grid-cols-1 sm:grid-cols-12 gap-3">
            <div class="sm:col-span-6">
                <label for="q" class="sr-only">Cari penyakit atau gejala</label>
                <input id="q" name="q" type="search" value="{{ $kataKunci }}"
                       placeholder="Ketik gejala atau nama penyakit, mis. blas, bercak cokelat, layu..."
                       class="w-full min-h-12 text-base rounded-xl border border-stone-300 bg-stone-50 px-4 py-2.5 text-stone-900 focus:border-emerald-700 focus:bg-white focus:outline-none">
            </div>

            <div class="sm:col-span-4">
                <label for="tanaman" class="sr-only">Filter jenis tanaman</label>
                <select id="tanaman" name="tanaman"
                        class="w-full min-h-12 text-base rounded-xl border border-stone-300 bg-stone-50 px-3.5 py-2.5 text-stone-900 focus:border-emerald-700 focus:bg-white focus:outline-none">
                    <option value="">Semua Tanaman</option>
                    @foreach ($daftarTanaman as $t)
                        <option value="{{ $t }}" @selected($tanamanTerpilih === $t)>{{ $t }}</option>
                    @endforeach
                </select>
            </div>

            <div class="sm:col-span-2 flex gap-2">
                <button type="submit"
                        class="w-full min-h-12 rounded-xl bg-emerald-900 hover:bg-emerald-800 text-white font-semibold text-base px-4 cursor-pointer">
                    Cari
                </button>
                @if ($kataKunci !== '' || $tanamanTerpilih !== '')
                    <a href="{{ route('ensiklopedi.index') }}"
                       class="inline-flex items-center justify-center min-h-12 px-3 rounded-xl border border-stone-300 text-stone-700 text-sm">
                        Reset
                    </a>
                @endif
            </div>
        </div>
    </form>

    {{-- Grid Hasil Ensiklopedi --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse ($daftarPenyakit as $penyakit)
            @php
                $langkahAwal = is_array($penyakit->langkah_awal)
                    ? $penyakit->langkah_awal
                    : (json_decode((string) $penyakit->langkah_awal, true) ?? []);
            @endphp

            <article class="bg-white rounded-2xl border border-stone-200 p-5 flex flex-col justify-between shadow-xs">
                <div>
                    <div class="flex items-center justify-between gap-2 mb-3">
                        <span class="px-2.5 py-1 rounded-lg bg-emerald-100 text-emerald-900 text-xs font-semibold">
                            {{ $penyakit->jenis_tanaman }}
                        </span>
                    </div>

                    <h2 class="font-serif text-xl text-emerald-950">{{ $penyakit->nama_penyakit }}</h2>
                    <p class="text-sm text-stone-600 mt-2">{{ $penyakit->ringkasan }}</p>

                    <div class="mt-4 pt-3 border-t border-stone-100">
                        <p class="text-xs font-semibold uppercase tracking-wide text-stone-500">Ciri Gejala</p>
                        <p class="text-sm text-stone-800 mt-1">{{ $penyakit->gejala }}</p>
                    </div>

                    @if (! empty($langkahAwal))
                        <div class="mt-4 pt-3 border-t border-stone-100">
                            <p class="text-xs font-semibold uppercase tracking-wide text-amber-800">Langkah Awal Penanganan</p>
                            <ol class="mt-1.5 list-decimal list-inside space-y-1 text-sm text-stone-700">
                                @foreach ($langkahAwal as $langkah)
                                    <li>{{ $langkah }}</li>
                                @endforeach
                            </ol>
                        </div>
                    @endif
                </div>

                <div class="mt-5 pt-4 border-t border-stone-100">
                    <a href="{{ route('konsultasi.index', ['tanaman' => $penyakit->jenis_tanaman]) }}"
                       class="inline-flex items-center justify-center w-full min-h-11 rounded-xl bg-stone-100 hover:bg-emerald-900 hover:text-white text-emerald-950 text-sm font-semibold transition">
                        Konsultasikan Gejala Ini ke Mantri &rarr;
                    </a>
                </div>
            </article>
        @empty
            <div class="col-span-full bg-white rounded-2xl border border-stone-200 p-8 text-center">
                <p class="text-stone-800 font-medium">Tidak ditemukan penyakit yang cocok dengan pencarian Anda.</p>
                <p class="text-sm text-stone-500 mt-1">Coba kata kunci lain atau kirim foto daun langsung ke Mantri Tani.</p>
                <a href="{{ route('konsultasi.index') }}"
                   class="inline-flex items-center justify-center min-h-11 mt-4 px-5 py-2.5 rounded-xl bg-emerald-900 text-white text-sm font-semibold">
                    Kirim Foto ke Mantri Tani
                </a>
            </div>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $daftarPenyakit->links() }}
    </div>
</section>
@endsection