<?php

namespace App\Http\Controllers;

use App\Models\Konsultasi;
use App\Models\Pengguna;
use App\Models\PesanKonsultasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class KonsultasiController extends Controller
{
    public function index(Request $request): View
    {
        $pengguna = $request->user();

        $query = Konsultasi::with(['petani', 'ahli', 'pesan' => function ($q) {
            $q->latest();
        }])->latest('updated_at');

        if ($pengguna->peran === 'petani') {
            $query->where('petani_id', $pengguna->id);
        }

        $daftarKonsultasi = $query->paginate(10);

        $daftarAhli = Pengguna::where('peran', 'ahli')
            ->with('profilAhli')
            ->get();

        return view('konsultasi.index', [
            'daftarKonsultasi' => $daftarKonsultasi,
            'daftarAhli' => $daftarAhli,
            'tanamanTerpilih' => $request->query('tanaman', 'Padi'),
            'ahliTerpilih' => $request->query('ahli_id'),
        ]);
    }

    public function simpan(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'jenis_tanaman' => ['required', 'string', 'max:80'],
            'ahli_id' => ['nullable', 'integer', 'exists:pengguna,id'],
            'ringkasan_gejala' => ['required', 'string', 'min:8', 'max:1000'],
            'foto_tanaman' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ], [
            'jenis_tanaman.required' => 'Pilih atau isi jenis tanaman terlebih dahulu.',
            'ringkasan_gejala.required' => 'Jelaskan gejala yang terlihat pada tanaman.',
            'ringkasan_gejala.min' => 'Jelaskan gejala minimal 8 karakter agar Mantri Tani mudah membantu.',
            'foto_tanaman.image' => 'File yang diunggah harus berupa gambar.',
            'foto_tanaman.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'foto_tanaman.max' => 'Ukuran foto maksimal 4 MB.',
        ]);

        $pathFoto = null;
        if ($request->hasFile('foto_tanaman')) {
            $pathFoto = $request->file('foto_tanaman')->store('konsultasi', 'public');
        }

        $pengguna = $request->user();

        $konsultasi = DB::transaction(function () use ($data, $pathFoto, $pengguna) {
            $konsultasiBaru = Konsultasi::create([
                'petani_id' => $pengguna->id,
                'ahli_id' => $data['ahli_id'] ?: null,
                'jenis_tanaman' => $data['jenis_tanaman'],
                'ringkasan_gejala' => mb_strimwidth($data['ringkasan_gejala'], 0, 180, '...'),
                'status' => 'menunggu',
            ]);

            PesanKonsultasi::create([
                'konsultasi_id' => $konsultasiBaru->id,
                'pengirim_id' => $pengguna->id,
                'isi_pesan' => $data['ringkasan_gejala'],
                'foto_tanaman' => $pathFoto,
                'sudah_dibaca' => false,
            ]);

            return $konsultasiBaru;
        });

        return redirect()
            ->route('konsultasi.detail', $konsultasi)
            ->with('sukses', 'Konsultasi berhasil dikirim. Mantri Tani akan segera membalas.');
    }

    public function detail(Request $request, Konsultasi $konsultasi): View
    {
        $pengguna = $request->user();

        if ($pengguna->peran === 'petani' && $konsultasi->petani_id !== $pengguna->id) {
            abort(403, 'Anda tidak memiliki akses ke konsultasi ini.');
        }

        $konsultasi->load(['petani', 'ahli.profilAhli', 'pesan.pengirim']);

        // Tandai pesan dari lawan bicara sebagai sudah dibaca
        PesanKonsultasi::where('konsultasi_id', $konsultasi->id)
            ->where('pengirim_id', '!=', $pengguna->id)
            ->where('sudah_dibaca', false)
            ->update(['sudah_dibaca' => true]);

        return view('konsultasi.show', [
            'konsultasi' => $konsultasi,
        ]);
    }

    public function kirimPesan(Request $request, Konsultasi $konsultasi): RedirectResponse
    {
        $pengguna = $request->user();

        if ($pengguna->peran === 'petani' && $konsultasi->petani_id !== $pengguna->id) {
            abort(403, 'Anda tidak memiliki akses ke konsultasi ini.');
        }

        if ($konsultasi->status === 'selesai') {
            return back()->with('galat', 'Konsultasi ini sudah ditandai selesai. Buat konsultasi baru jika ada keluhan lain.');
        }

        $data = $request->validate([
            'isi_pesan' => ['nullable', 'string', 'max:1500'],
            'foto_tanaman' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ], [
            'foto_tanaman.image' => 'Lampiran harus berupa gambar.',
            'foto_tanaman.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'foto_tanaman.max' => 'Ukuran foto maksimal 4 MB.',
        ]);

        if (blank($data['isi_pesan'] ?? null) && ! $request->hasFile('foto_tanaman')) {
            return back()->with('galat', 'Tulis pesan atau lampirkan foto daun terlebih dahulu.');
        }

        $pathFoto = null;
        if ($request->hasFile('foto_tanaman')) {
            $pathFoto = $request->file('foto_tanaman')->store('konsultasi', 'public');
        }

        DB::transaction(function () use ($konsultasi, $pengguna, $data, $pathFoto) {
            PesanKonsultasi::create([
                'konsultasi_id' => $konsultasi->id,
                'pengirim_id' => $pengguna->id,
                'isi_pesan' => trim((string) ($data['isi_pesan'] ?? '')) ?: 'Mengirim foto tanaman terbaru.',
                'foto_tanaman' => $pathFoto,
                'sudah_dibaca' => false,
            ]);

            // Jika Mantri Tani membalas, otomatis ambil alih & ubah status jadi aktif
            if ($pengguna->peran === 'ahli') {
                if (! $konsultasi->ahli_id) {
                    $konsultasi->ahli_id = $pengguna->id;
                }
                if ($konsultasi->status === 'menunggu') {
                    $konsultasi->status = 'aktif';
                }
            }

            $konsultasi->touch();
            $konsultasi->save();
        });

        return redirect()
            ->route('konsultasi.detail', $konsultasi)
            ->with('sukses', 'Pesan berhasil dikirim.');
    }

    public function selesaikan(Request $request, Konsultasi $konsultasi): RedirectResponse
    {
        $pengguna = $request->user();

        if ($pengguna->peran === 'petani' && $konsultasi->petani_id !== $pengguna->id) {
            abort(403, 'Anda tidak memiliki akses ke konsultasi ini.');
        }

        $konsultasi->update(['status' => 'selesai']);

        return redirect()
            ->route('konsultasi.detail', $konsultasi)
            ->with('sukses', 'Konsultasi ditandai selesai. Terima kasih telah menggunakan Solutan.');
    }
}