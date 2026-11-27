<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function tampilMasuk(): View
    {
        return view('auth.masuk');
    }

    public function prosesMasuk(Request $request): RedirectResponse
    {
        $request->merge([
            'username' => strtolower(trim((string) $request->input('username', ''))),
        ]);

        $data = $request->validate([
            'username' => ['required', 'string', 'min:3', 'max:50'],
            'kata_sandi' => ['required', 'string'],
        ], [
            'username.required' => 'Username wajib diisi.',
            'username.min' => 'Username minimal 3 karakter.',
            'kata_sandi.required' => 'Kata sandi wajib diisi.',
        ]);

        $ingatSaya = $request->boolean('ingat_saya');

        if (! Auth::attempt(['username' => $data['username'], 'password' => $data['kata_sandi']], $ingatSaya)) {
            return back()
                ->withErrors(['username' => 'Username atau kata sandi tidak cocok.'])
                ->onlyInput('username');
        }

        $request->session()->regenerate();

        return $this->arahkanSesuaiPeran($request->user());
    }

    public function tampilDaftar(): View
    {
        return view('auth.daftar');
    }

    public function prosesDaftar(Request $request): RedirectResponse
    {
        $request->merge([
            'username' => strtolower(trim((string) $request->input('username', ''))),
        ]);

        $data = $request->validate([
            'nama' => ['required', 'string', 'max:120'],
            'username' => ['required', 'string', 'min:3', 'max:50', 'alpha_dash', 'unique:pengguna,username'],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'kata_sandi' => ['required', 'string', 'min:6', 'confirmed'],
            'desa' => ['nullable', 'string', 'max:100'],
            'kecamatan' => ['nullable', 'string', 'max:100'],
        ], [
            'nama.required' => 'Nama lengkap petani wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.alpha_dash' => 'Username hanya boleh huruf, angka, garis bawah (_), atau tanda hubung (-).',
            'username.unique' => 'Username ini sudah dipakai. Coba pilih username lain.',
            'kata_sandi.required' => 'Kata sandi wajib diisi.',
            'kata_sandi.min' => 'Kata sandi minimal 6 karakter.',
            'kata_sandi.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $pengguna = Pengguna::create([
            'nama' => $data['nama'],
            'username' => $data['username'],
            'no_hp' => $data['no_hp'] ?? null,
            'kata_sandi' => $data['kata_sandi'],
            'peran' => 'petani',
            'desa' => $data['desa'] ?? null,
            'kecamatan' => $data['kecamatan'] ?? null,
        ]);

        Auth::login($pengguna);
        $request->session()->regenerate();

        return redirect()
            ->route('petani.profil')
            ->with('sukses', 'Pendaftaran berhasil! Lengkapi alamat pengiriman COD Anda di bawah ini.');
    }

    public function keluar(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('masuk')->with('sukses', 'Anda telah keluar dari akun Solutan.');
    }

    private function arahkanSesuaiPeran(Pengguna $pengguna): RedirectResponse
    {
        return match ($pengguna->peran) {
            'admin' => redirect()->route('admin.beranda'),
            'ahli' => redirect()->route('mantri.beranda'),
            default => redirect()->route('petani.profil'),
        };
    }
}