@extends('layouts.auth')

@section('judul', 'Masuk Petani - Solutan')

@section('konten')
<div class="card" x-data="{ lihatSandi: false }">
    <h1 class="font-display" style="margin:0 0 6px;font-size:1.6rem;">Masuk ke Solutan</h1>
    <p style="margin:0 0 20px;color:#46584c;font-size:0.95rem;">Gunakan username dan kata sandi Anda untuk akses konsultasi Mantri Tani serta pesanan COD.</p>

    <form method="POST" action="{{ route('masuk.proses') }}">
        @csrf
        <div style="margin-bottom:14px;">
            <label for="username" style="display:block;font-weight:700;font-size:0.92rem;margin-bottom:6px;">Username</label>
            <input class="input-solutan" id="username" name="username" type="text" autocapitalize="none" autocomplete="username" value="{{ old('username') }}" placeholder="Contoh: slamet" required autofocus>
        </div>

        <div style="margin-bottom:14px;">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px;">
                <label for="kata_sandi" style="font-weight:700;font-size:0.92rem;">Kata Sandi</label>
                <button type="button" @click="lihatSandi = !lihatSandi" style="background:none;border:0;color:#1c6b3f;font-weight:700;font-size:0.85rem;cursor:pointer;" x-text="lihatSandi ? 'Sembunyikan' : 'Lihat sandi'"></button>
            </div>
            <input class="input-solutan" id="kata_sandi" name="kata_sandi" :type="lihatSandi ? 'text' : 'password'" placeholder="Masukkan kata sandi" required>
        </div>

        <label style="display:flex;align-items:center;gap:8px;margin-bottom:20px;font-size:0.92rem;color:#46584c;cursor:pointer;">
            <input type="checkbox" name="ingat_saya" value="1" style="width:18px;height:18px;">
            <span>Ingat saya di HP ini</span>
        </label>

        <button class="btn-utama" type="submit">Masuk Sekarang</button>
    </form>

    <div style="margin-top:18px;padding-top:16px;border-top:1px solid #d6cebc;text-align:center;font-size:0.94rem;">
        Belum punya akun petani?
        <a href="{{ route('daftar') }}" style="color:#1c6b3f;font-weight:800;text-decoration:underline;">Daftar gratis di sini</a>
    </div>
</div>
@endsection