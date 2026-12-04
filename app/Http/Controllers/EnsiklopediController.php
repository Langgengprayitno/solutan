<?php

namespace App\Http\Controllers;

use App\Models\EnsiklopediPenyakit;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EnsiklopediController extends Controller
{
    public function index(Request $request): View
    {
        $kataKunci = trim((string) $request->query('q', ''));
        $tanaman = trim((string) $request->query('tanaman', ''));

        $query = EnsiklopediPenyakit::query();

        if ($kataKunci !== '') {
            $query->where(function ($q) use ($kataKunci) {
                $q->where('nama_penyakit', 'like', "%{$kataKunci}%")
                    ->orWhere('ringkasan', 'like', "%{$kataKunci}%")
                    ->orWhere('gejala', 'like', "%{$kataKunci}%")
                    ->orWhere('jenis_tanaman', 'like', "%{$kataKunci}%");
            });
        }

        if ($tanaman !== '') {
            $query->where('jenis_tanaman', $tanaman);
        }

        $daftarPenyakit = $query->orderBy('jenis_tanaman')
            ->orderBy('nama_penyakit')
            ->paginate(9)
            ->withQueryString();

        $daftarTanaman = EnsiklopediPenyakit::select('jenis_tanaman')
            ->distinct()
            ->orderBy('jenis_tanaman')
            ->pluck('jenis_tanaman');

        return view('ensiklopedi.index', [
            'daftarPenyakit' => $daftarPenyakit,
            'daftarTanaman' => $daftarTanaman,
            'kataKunci' => $kataKunci,
            'tanamanTerpilih' => $tanaman,
        ]);
    }
}