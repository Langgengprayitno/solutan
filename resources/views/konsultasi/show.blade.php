@extends('layouts.solutan')

@section('judul', 'Ruang Chat Konsultasi — Solutan')

@section('konten')
<section class="max-w-4xl mx-auto px-4 sm:px-6 py-6 sm:py-10">
    {{-- Header Ruang Chat --}}
    <div class="bg-white rounded-2xl border border-stone-200 p-4 sm:p-5 mb-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <a href="{{ route('konsultasi.index') }}" class="text-xs font-semibold text-emerald-800 hover:underline">
                &larr; Kembali ke Daftar Konsultasi
            </a>
            <div class="flex items-center gap-2 flex-wrap mt-2">
                <h1 class="font-serif text-2xl text-emerald-950">Konsultasi {{ $konsultasi->jenis_tanaman }}</h1>
                <span class="px-2.5 py-1 rounded-lg text-xs font-semibold
                    {{ $konsultasi->status === 'selesai' ? 'bg-stone-200 text-stone-700' : ($konsultasi->status === 'aktif' ? 'bg-emerald-100 text-emerald-900' : 'bg-amber-100 text-amber-900') }}">
                    {{ strtoupper(str_replace('_', ' ', $konsultasi->status)) }}
                </span>
            </div>
            <p class="text-xs sm:text-sm text-stone-600 mt-1">
                Petani: <strong>{{ $konsultasi->petani->nama ?? '-' }}</strong>
                &middot; Mantri Tani: <strong>{{ $konsultasi->ahli->nama ?? 'Menunggu Mantri Tani' }}</strong>
            </p>
        </div>

        @if ($konsultasi->status !== 'selesai')
            <form action="{{ route('konsultasi.selesai', $konsultasi) }}" method="POST"
                  onsubmit="return confirm('Tandai konsultasi ini sudah selesai?')">
                @csrf
                <button type="submit"
                        class="min-h-11 px-4 py-2 rounded-xl border border-stone-300 text-stone-700 hover:bg-stone-100 text-sm font-medium cursor-pointer">
                    Tandai Selesai
                </button>
            </form>
        @endif
    </div>

    @if (session('sukses'))
        <div class="mb-4 p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-sm">
            {{ session('sukses') }}
        </div>
    @endif
    @if (session('galat'))
        <div class="mb-4 p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm">
            {{ session('galat') }}
        </div>
    @endif

    {{-- Alur Pesan Chat --}}
    <div id="daftar-pesan" class="bg-stone-50 rounded-2xl border border-stone-200 p-4 sm:p-6 space-y-4 max-h-[60vh] overflow-y-auto mb-5">
        @foreach ($konsultasi->pesan->sortBy('created_at') as $pesan)
            @php
                $pesanSaya = $pesan->pengirim_id === auth()->id();
            @endphp
            <div class="flex {{ $pesanSaya ? 'justify-end' : 'justify-start' }}">
                <div class="max-w-[85%] sm:max-w-[75%] rounded-2xl px-4 py-3 shadow-xs
                    {{ $pesanSaya ? 'bg-emerald-900 text-white rounded-br-sm' : 'bg-white text-stone-900 border border-stone-200 rounded-bl-sm' }}">
                    <div class="flex items-center justify-between gap-3 text-[11px] mb-1 {{ $pesanSaya ? 'text-emerald-200' : 'text-stone-500' }}">
                        <span class="font-semibold">
                            {{ $pesan->pengirim->nama ?? 'Pengguna' }}
                            @if (($pesan->pengirim->peran ?? '') === 'ahli')
                                (Mantri Tani)
                            @endif
                        </span>
                        <span>{{ $pesan->created_at->format('d M, H:i') }}</span>
                    </div>

                    @if ($pesan->foto_tanaman)
                        <a href="{{ asset('storage/' . $pesan->foto_tanaman) }}" target="_blank" class="block my-2">
                            <img src="{{ asset('storage/' . $pesan->foto_tanaman) }}"
                                 alt="Foto tanaman konsultasi"
                                 class="w-full max-h-64 object-cover rounded-xl border border-black/10">
                        </a>
                    @endif

                    <p class="text-sm sm:text-base whitespace-pre-line leading-relaxed">{{ $pesan->isi_pesan }}</p>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Form Balas Chat --}}
    @if ($konsultasi->status !== 'selesai')
        <form action="{{ route('konsultasi.kirim', $konsultasi) }}" method="POST" enctype="multipart/form-data"
              class="bg-white rounded-2xl border border-stone-200 p-4 sm:p-5 space-y-3 shadow-sm">
            @csrf
            <div>
                <label for="isi_pesan" class="sr-only">Tulis balasan</label>
                <textarea id="isi_pesan" name="isi_pesan" rows="3"
                          placeholder="Tulis balasan, dosis obat, atau perkembangan tanaman..."
                          class="w-full text-base rounded-xl border border-stone-300 bg-stone-50 p-3 text-stone-900 focus:border-emerald-700 focus:bg-white focus:outline-none">{{ old('isi_pesan') }}</textarea>
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <input type="file" name="foto_tanaman" accept="image/*" capture="environment"
                       class="text-sm text-stone-600 file:mr-3 file:rounded-lg file:border-0 file:bg-stone-200 file:px-3 file:py-2 file:text-xs file:font-semibold file:text-stone-800">
                <button type="submit"
                        class="min-h-12 px-6 py-2.5 rounded-xl bg-emerald-900 hover:bg-emerald-800 text-white font-semibold text-base transition cursor-pointer">
                    Kirim Pesan
                </button>
            </div>
        </form>
    @else
        <div class="bg-stone-100 rounded-2xl border border-stone-200 p-4 text-center text-sm text-stone-600">
            Konsultasi ini telah selesai. <a href="{{ route('konsultasi.index') }}" class="font-semibold text-emerald-900 underline">Buat konsultasi baru</a> jika perlu bantuan lagi.
        </div>
    @endif
</section>

<script>
    window.addEventListener('load', function () {
        var box = document.getElementById('daftar-pesan');
        if (box) {
            box.scrollTop = box.scrollHeight;
        }
    });
</script>
@endsection