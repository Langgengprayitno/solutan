@extends('layouts.solutan')

@section('judul', 'Tanya Ahli & Konsultasi Daun — Solutan')

@section('konten')
<section class="max-w-6xl mx-auto px-4 sm:px-6 py-8 sm:py-12">
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-8">
        <div>
            <p class="text-xs font-semibold uppercase tracking-widest text-amber-700">Layanan Mantri Tani</p>
            <h1 class="font-serif text-3xl sm:text-4xl text-emerald-950 mt-1">Tanya Ahli Pertanian</h1>
            <p class="text-stone-600 mt-2 max-w-2xl">
                Kirim foto daun atau batang tanaman yang bermasalah. Mantri Tani aktif siap membantu diagnosa dan dosis penanganan.
            </p>
        </div>
        <a href="{{ route('ensiklopedi.index') }}"
           class="inline-flex items-center justify-center min-h-11 px-4 py-2.5 rounded-xl border border-emerald-800/20 bg-white text-emerald-900 font-medium hover:bg-emerald-50 transition">
            Buka Ensiklopedi Penyakit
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
        {{-- Form Konsultasi Baru --}}
        <div class="lg:col-span-5 bg-white rounded-2xl border border-stone-200 p-5 sm:p-6 shadow-sm">
            <h2 class="font-serif text-xl text-emerald-950 mb-1">Kirim Keluhan & Foto Daun</h2>
            <p class="text-sm text-stone-500 mb-5">Foto yang jelas di cahaya pagi membantu diagnosa lebih akurat.</p>

            <form action="{{ route('konsultasi.simpan') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf

                <div>
                    <label for="jenis_tanaman" class="block text-sm font-medium text-stone-800 mb-1.5">Jenis Tanaman</label>
                    <select id="jenis_tanaman" name="jenis_tanaman" required
                            class="w-full min-h-12 text-base rounded-xl border border-stone-300 bg-stone-50 px-3.5 py-2.5 text-stone-900 focus:border-emerald-700 focus:bg-white focus:outline-none">
                        @foreach (['Padi', 'Cabai', 'Bawang Merah', 'Jagung', 'Tomat', 'Kedelai', 'Lainnya'] as $pilihan)
                            <option value="{{ $pilihan }}" @selected(old('jenis_tanaman', $tanamanTerpilih) === $pilihan)>{{ $pilihan }}</option>
                        @endforeach
                    </select>
                    @error('jenis_tanaman')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="ahli_id" class="block text-sm font-medium text-stone-800 mb-1.5">Pilih Mantri Tani (Opsional)</label>
                    <select id="ahli_id" name="ahli_id"
                            class="w-full min-h-12 text-base rounded-xl border border-stone-300 bg-stone-50 px-3.5 py-2.5 text-stone-900 focus:border-emerald-700 focus:bg-white focus:outline-none">
                        <option value="">Otomatis (Mantri Tani tercepat)</option>
                        @foreach ($daftarAhli as $ahli)
                            <option value="{{ $ahli->id }}" @selected((string) old('ahli_id', $ahliTerpilih) === (string) $ahli->id)>
                                {{ $ahli->nama }} — {{ $ahli->profilAhli->spesialisasi ?? 'Ahli Pertanian' }}
                                {{ ($ahli->profilAhli->sedang_online ?? false) ? '(Online)' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="foto_tanaman" class="block text-sm font-medium text-stone-800 mb-1.5">Foto Daun / Bagian Terserang</label>
                    <input id="foto_tanaman" name="foto_tanaman" type="file" accept="image/*" capture="environment"
                           onchange="pratinjauFotoDaun(this)"
                           class="w-full min-h-12 text-sm rounded-xl border border-dashed border-emerald-700/40 bg-emerald-50/40 p-2.5 text-stone-700 file:mr-3 file:rounded-lg file:border-0 file:bg-emerald-900 file:px-3.5 file:py-2 file:text-sm file:font-medium file:text-white">
                    <p class="text-xs text-stone-500 mt-1">Bisa langsung jepret kamera HP atau pilih galeri (maks. 4 MB).</p>
                    <img id="preview-foto-daun" src="" alt="Pratinjau foto daun"
                         class="hidden mt-3 w-full h-44 object-cover rounded-xl border border-stone-200">
                    @error('foto_tanaman')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="ringkasan_gejala" class="block text-sm font-medium text-stone-800 mb-1.5">Ceritakan Gejala di Lahan</label>
                    <textarea id="ringkasan_gejala" name="ringkasan_gejala" rows="4" required
                              placeholder="Contoh: Daun padi umur 35 HST muncul bercak cokelat seperti belah ketupat, mulai menyebar setelah hujan 2 hari..."
                              class="w-full text-base rounded-xl border border-stone-300 bg-stone-50 p-3.5 text-stone-900 focus:border-emerald-700 focus:bg-white focus:outline-none">{{ old('ringkasan_gejala') }}</textarea>
                    @error('ringkasan_gejala')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit"
                        class="w-full min-h-12 rounded-xl bg-emerald-900 hover:bg-emerald-800 text-white font-semibold text-base px-5 py-3 transition cursor-pointer">
                    Kirim ke Mantri Tani
                </button>
            </form>
        </div>

        {{-- Daftar Riwayat Konsultasi --}}
        <div class="lg:col-span-7 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="font-serif text-xl text-emerald-950">
                    {{ auth()->user()->peran === 'petani' ? 'Riwayat Konsultasi Anda' : 'Antrean Konsultasi Petani' }}
                </h2>
                <span class="text-xs text-stone-500">{{ $daftarKonsultasi->total() }} percakapan</span>
            </div>

            @forelse ($daftarKonsultasi as $item)
                @php
                    $warnaStatus = match($item->status) {
                        'aktif' => 'bg-emerald-100 text-emerald-900',
                        'selesai' => 'bg-stone-200 text-stone-700',
                        default => 'bg-amber-100 text-amber-900',
                    };
                    $labelStatus = match($item->status) {
                        'aktif' => 'Sedang Ditangani',
                        'selesai' => 'Selesai',
                        default => 'Menunggu Balasan',
                    };
                    $pesanTerakhir = $item->pesan->first();
                @endphp

                <a href="{{ route('konsultasi.detail', $item) }}"
                   class="block bg-white rounded-2xl border border-stone-200 p-4 sm:p-5 hover:border-emerald-700/40 hover:shadow-sm transition">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-emerald-950 text-white text-xs font-medium">
                                {{ $item->jenis_tanaman }}
                            </span>
                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium {{ $warnaStatus }}">
                                {{ $labelStatus }}
                            </span>
                        </div>
                        <span class="text-xs text-stone-500 shrink-0">{{ $item->updated_at->diffForHumans() }}</span>
                    </div>

                    <p class="mt-3 text-stone-900 font-medium line-clamp-2">{{ $item->ringkasan_gejala }}</p>

                    <div class="mt-3 pt-3 border-t border-stone-100 flex flex-wrap items-center justify-between gap-2 text-xs text-stone-600">
                        <span>
                            Petani: <strong class="text-stone-800">{{ $item->petani->nama ?? '-' }}</strong>
                            @if ($item->ahli)
                                &middot; Mantri: <strong class="text-emerald-900">{{ $item->ahli->nama }}</strong>
                            @endif
                        </span>
                        <span class="font-semibold text-emerald-800">Buka Ruang Chat &rarr;</span>
                    </div>
                </a>
            @empty
                <div class="bg-white rounded-2xl border border-stone-200 p-8 text-center">
                    <p class="text-stone-700 font-medium">Belum ada riwayat konsultasi.</p>
                    <p class="text-sm text-stone-500 mt-1">Kirim foto daun dan keluhan tanaman melalui formulir di samping.</p>
                </div>
            @endforelse

            <div class="pt-2">
                {{ $daftarKonsultasi->links() }}
            </div>
        </div>
    </div>
</section>

<script>
    function pratinjauFotoDaun(input) {
        var img = document.getElementById('preview-foto-daun');
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function (e) {
                img.src = e.target.result;
                img.classList.remove('hidden');
            };
            reader.readAsDataURL(input.files[0]);
        } else {
            img.src = '';
            img.classList.add('hidden');
        }
    }
</script>
@endsection