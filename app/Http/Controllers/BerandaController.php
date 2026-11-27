<?php

namespace App\Http\Controllers;

use App\Models\EnsiklopediPenyakit;
use App\Models\KategoriProduk;
use App\Models\Komoditas;
use App\Models\PanduanDosisPupuk;
use App\Models\Pengguna;
use App\Models\PengumumanBeranda;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BerandaController extends Controller
{
    public function index(Request $request): View
    {
        $pengumuman = PengumumanBeranda::where('aktif', true)
            ->orderBy('urutan')
            ->get();

        $daftarAhli = Pengguna::where('peran', 'ahli')
            ->with('profilAhli')
            ->whereHas('profilAhli', function ($q): void {
                $q->where('sedang_online', true);
            })
            ->get();

        $kategoriProduk = KategoriProduk::orderBy('id')->get();
        $daftarProduk = Produk::with('kategori')
            ->where('aktif', true)
            ->orderBy('id')
            ->get();

        $panduanPupuk = PanduanDosisPupuk::orderBy('id')->get();

        $daftarKomoditas = Komoditas::with('hargaTerbaru')
            ->where('aktif', true)
            ->orderBy('id')
            ->get();

        $daftarPenyakit = EnsiklopediPenyakit::orderBy('id')->get();

        return view('beranda.index', [
            'penggunaAktif' => $request->user(),
            'pengumuman' => $pengumuman,
            'daftarAhli' => $daftarAhli,
            'jumlahAhliOnline' => $daftarAhli->count(),
            'kategoriProduk' => $kategoriProduk,
            'daftarProduk' => $daftarProduk,
            'panduanPupuk' => $panduanPupuk,
            'daftarKomoditas' => $daftarKomoditas,
            'daftarPenyakit' => $daftarPenyakit,
        ]);
    }
}