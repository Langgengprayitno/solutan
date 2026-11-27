@extends('layouts.auth')

@section('judul', 'Profil & Alamat Pengiriman - Solutan')

@section('konten')
<div class="card">
    <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;margin-bottom:14px;">
        <span style="display:inline-block;padding:5px 12px;border-radius:999px;background:#eae4d5;font-size:0.8rem;font-weight:800;color:#133422;text-transform:uppercase;">
            Peran: {{ $modePeran ?? $petani->peran }}
        </span>
        <span style="font-size:0.86rem;color:#46584c;font-weight:700;">{{ $petani->no_hp }}</span>
    </div>

    <h1 class="font-display" style="margin:0 0 6px;font-size:1.5rem;">Halo, {{ $petani->nama }}</h1>

    @if ($petani->peran === 'petani')
        <p style="margin:0 0 18px;color:#46584c;font-size:0.93rem;">Pastikan alamat desa dan patokan rumah Anda benar agar pengiriman COD Toko Tani lebih cepat sampai.</p>

        <form method="POST" action="{{ route('petani.profil.perbarui') }}">
            @csrf
            <div style="margin-bottom:12px;">
                <label for="nama" style="display:block;font-weight:700;font-size:0.9rem;margin-bottom:5px;">Nama Lengkap</label>
                <input class="input-solutan" id="nama" name="nama" type="text" value="{{ old('nama', $petani->nama) }}" required>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:12px;">
                <div>
                    <label for="desa" style="display:block;font-weight:700;font-size:0.88rem;margin-bottom:5px;">Desa</label>
                    <input class="input-solutan" id="desa" name="desa" type="text" value="{{ old('desa', $petani->desa) }}" required>
                </div>
                <div>
                    <label for="kecamatan" style="display:block;font-weight:700;font-size:0.88rem;margin-bottom:5px;">Kecamatan</label>
                    <input class="input-solutan" id="kecamatan" name="kecamatan" type="text" value="{{ old('kecamatan', $petani->kecamatan) }}" required>
                </div>
            </div>

            <div style="margin-bottom:12px;">
                <label for="kabupaten" style="display:block;font-weight:700;font-size:0.9rem;margin-bottom:5px;">Kabupaten / Kota</label>
                <input class="input-solutan" id="kabupaten" name="kabupaten" type="text" value="{{ old('kabupaten', $petani->kabupaten) }}" required>
            </div>

            <div style="margin-bottom:18px;">
                <label for="alamat_pengiriman" style="display:block;font-weight:700;font-size:0.9rem;margin-bottom:5px;">Alamat Lengkap &amp; Patokan Pengiriman COD</label>
                <textarea class="input-solutan" id="alamat_pengiriman" name="alamat_pengiriman" rows="3" placeholder="Contoh: Dusun Krajan RT 02/RW 01, dekat balai desa" required>{{ old('alamat_pengiriman', $petani->alamat_pengiriman) }}</textarea>
            </div>

            <button class="btn-utama" type="submit">Simpan Alamat Pengiriman</button>
        </form>
    @else
        <p style="margin:0 0 18px;color:#46584c;font-size:0.94rem;">Login berhasil dengan pemisah peran <strong>{{ $petani->peran }}</strong>. Dashboard khusus {{ $modePeran ?? $petani->peran }} akan kita lengkapi di Fase 6 (Filament).</p>
    @endif

    <form method="POST" action="{{ route('keluar') }}" style="margin-top:14px;">
        @csrf
        <button class="btn-sekunder" type="submit">Keluar dari Akun</button>
    </form>
</div>
@endsection