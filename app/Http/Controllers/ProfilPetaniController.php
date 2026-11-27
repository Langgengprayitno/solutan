<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfilPetaniController extends Controller
{
    public function tampil(Request $request): View
    {
        return view('petani.profil', [
            'petani' => $request->user(),
        ]);
    }

    public function perbarui(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:120'],
            'desa' => ['required', 'string', 'max:100'],
            'kecamatan' => ['required', 'string', 'max:100'],
            'kabupaten' => ['required', 'string', 'max:100'],
            'alamat_pengiriman' => ['required', 'string', 'max:500'],
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'desa.required' => 'Nama desa wajib diisi.',
            'kecamatan.required' => 'Nama kecamatan wajib diisi.',
            'kabupaten.required' => 'Nama kabupaten/kota wajib diisi.',
            'alamat_pengiriman.required' => 'Alamat lengkap pengiriman COD wajib diisi.',
        ]);

        $request->user()->update($data);

        return back()->with('sukses', 'Alamat pengiriman petani berhasil disimpan.');
    }
}