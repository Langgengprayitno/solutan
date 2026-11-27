@extends('layouts.auth')

@section('judul', 'Daftar Petani Baru - Solutan')

@section('konten')
<div class="card">
    <h1 class="font-display" style="margin:0 0 6px;font-size:1.55rem;">Daftar Akun Petani</h1>
    <p style="margin:0 0 20px;color:#46584c;font-size:0.94rem;">Gratis untuk seluruh petani Indonesia. Buat username yang mudah Anda ingat.</p>

    <form method="POST" action="{{ route('daftar.proses') }}">
        @csrf
        <div style="margin-bottom:13px;">
            <label for="nama" style="display:block;font-weight:700;font-size:0.9rem;margin-bottom:5px;">Nama Lengkap Petani</label>
            <input class="input-solutan" id="nama" name="nama" type="text" value="{{ old('nama') }}" placeholder="Contoh: Slamet Raharjo" required>
        </div>

        <div style="margin-bottom:13px;">
            <label for="username" style="display:block;font-weight:700;font-size:0.9rem;margin-bottom:5px;">Username (untuk login)</label>
            <input class="input-solutan" id="username" name="username" type="text" autocapitalize="none" value="{{ old('username') }}" placeholder="Contoh: pak_slamet" required>
        </div>

        <div style="margin-bottom:13px;">
            <label for="no_hp" style="display:block;font-weight:700;font-size:0.9rem;margin-bottom:5px;">Nomor WhatsApp (opsional, untuk kurir COD)</label>
            <input class="input-solutan" id="no_hp" name="no_hp" type="tel" inputmode="numeric" value="{{ old('no_hp') }}" placeholder="08xxxxxxxxxx">
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:13px;">
            <div>
                <label for="desa" style="display:block;font-weight:700;font-size:0.88rem;margin-bottom:5px;">Desa</label>
                <input class="input-solutan" id="desa" name="desa" type="text" value="{{ old('desa') }}" placeholder="Nama desa">
            </div>
            <div>
                <label for="kecamatan" style="display:block;font-weight:700;font-size:0.88rem;margin-bottom:5px;">Kecamatan</label>
                <input class="input-solutan" id="kecamatan" name="kecamatan" type="text" value="{{ old('kecamatan') }}" placeholder="Kecamatan">
            </div>
        </div>

        <div style="margin-bottom:13px;">
            <label for="kata_sandi" style="display:block;font-weight:700;font-size:0.9rem;margin-bottom:5px;">Buat Kata Sandi (min. 6 karakter)</label>
            <input class="input-solutan" id="kata_sandi" name="kata_sandi" type="password" required>
        </div>

        <div style="margin-bottom:20px;">
            <label for="kata_sandi_confirmation" style="display:block;font-weight:700;font-size:0.9rem;margin-bottom:5px;">Ulangi Kata Sandi</label>
            <input class="input-solutan" id="kata_sandi_confirmation" name="kata_sandi_confirmation" type="password" required>
        </div>

        <button class="btn-utama" type="submit">Daftar Akun Petani</button>
    </form>

    <div style="margin-top:16px;padding-top:14px;border-top:1px solid #d6cebc;text-align:center;font-size:0.93rem;">
        Sudah terdaftar?
        <a href="{{ route('masuk') }}" style="color:#1c6b3f;font-weight:800;text-decoration:underline;">Masuk di sini</a>
    </div>
</div>
@endsection