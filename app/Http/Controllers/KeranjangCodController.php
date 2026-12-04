<?php

namespace App\Http\Controllers;

use App\Models\DetailPesanan;
use App\Models\Pesanan;
use App\Models\Produk;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class KeranjangCodController extends Controller
{
    private const KUNCI_SESSION = 'keranjang_solutan';

    public function index(Request $request): View
    {
        $keranjang = $request->session()->get(self::KUNCI_SESSION, []);
        $produkIds = array_keys($keranjang);

        $daftarProduk = Produk::whereIn('id', $produkIds)
            ->where('aktif', true)
            ->get()
            ->keyBy('id');

        $itemKeranjang = [];
        $totalBelanja = 0;

        foreach ($keranjang as $produkId => $jumlah) {
            $produk = $daftarProduk->get($produkId);
            if (! $produk) {
                continue;
            }

            $hargaSatuan = (int) $produk->hargaSetelahDiskon();
            $qty = max(1, min((int) $jumlah, max(1, (int) $produk->stok)));
            $subtotal = $hargaSatuan * $qty;
            $totalBelanja += $subtotal;

            $itemKeranjang[] = [
                'produk' => $produk,
                'jumlah' => $qty,
                'harga_satuan' => $hargaSatuan,
                'subtotal' => $subtotal,
            ];
        }

        $pengguna = $request->user();

        $alamatBawaan = trim(implode(', ', array_filter([
            $pengguna->alamat_pengiriman,
            $pengguna->desa ? 'Desa ' . $pengguna->desa : null,
            $pengguna->kecamatan ? 'Kec. ' . $pengguna->kecamatan : null,
            $pengguna->kabupaten ? 'Kab. ' . $pengguna->kabupaten : null,
        ])));

        $riwayatPesanan = Pesanan::with(['detail.produk'])
            ->where('pengguna_id', $pengguna->id)
            ->latest()
            ->paginate(8);

        return view('toko.keranjang', [
            'itemKeranjang' => $itemKeranjang,
            'totalBelanja' => $totalBelanja,
            'ongkir' => 0,
            'alamatBawaan' => $alamatBawaan,
            'riwayatPesanan' => $riwayatPesanan,
        ]);
    }

    public function tambah(Request $request, Produk $produk): RedirectResponse
    {
        if (! $produk->aktif || $produk->stok < 1) {
            return back()->with('galat', 'Maaf, stok produk ' . $produk->nama . ' sedang habis.');
        }

        $jumlahTambah = max(1, (int) $request->input('jumlah', 1));
        $keranjang = $request->session()->get(self::KUNCI_SESSION, []);
        $jumlahSekarang = (int) ($keranjang[$produk->id] ?? 0);
        $jumlahBaru = min($produk->stok, $jumlahSekarang + $jumlahTambah);

        $keranjang[$produk->id] = $jumlahBaru;
        $request->session()->put(self::KUNCI_SESSION, $keranjang);

        return back()->with('sukses', $produk->nama . ' ditambahkan ke Keranjang COD.');
    }

    public function ubah(Request $request, Produk $produk): RedirectResponse
    {
        $aksi = $request->input('aksi', 'tambah');
        $keranjang = $request->session()->get(self::KUNCI_SESSION, []);

        if (! isset($keranjang[$produk->id])) {
            return redirect()->route('keranjang.index');
        }

        if ($aksi === 'hapus') {
            unset($keranjang[$produk->id]);
        } elseif ($aksi === 'kurang') {
            $keranjang[$produk->id] = (int) $keranjang[$produk->id] - 1;
            if ($keranjang[$produk->id] <= 0) {
                unset($keranjang[$produk->id]);
            }
        } elseif ($aksi === 'tambah') {
            $keranjang[$produk->id] = min((int) $produk->stok, (int) $keranjang[$produk->id] + 1);
        }

        $request->session()->put(self::KUNCI_SESSION, $keranjang);

        return redirect()->route('keranjang.index')->with('sukses', 'Keranjang COD diperbarui.');
    }

    public function checkout(Request $request): RedirectResponse
    {
        $keranjang = $request->session()->get(self::KUNCI_SESSION, []);

        if (empty($keranjang)) {
            return redirect()->route('keranjang.index')->with('galat', 'Keranjang COD masih kosong.');
        }

        $data = $request->validate([
            'alamat_kirim' => ['required', 'string', 'min:10', 'max:500'],
            'catatan' => ['nullable', 'string', 'max:300'],
        ], [
            'alamat_kirim.required' => 'Alamat pengiriman wajib diisi agar kurir bisa mengantar pesanan COD.',
            'alamat_kirim.min' => 'Mohon tulis alamat lebih lengkap (minimal desa/dusun, RT/RW, dan patokan).',
        ]);

        $pengguna = $request->user();

        try {
            $pesanan = DB::transaction(function () use ($keranjang, $data, $pengguna) {
                $produkList = Produk::whereIn('id', array_keys($keranjang))
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                $barisDetail = [];
                $totalBayar = 0;

                foreach ($keranjang as $produkId => $qty) {
                    $produk = $produkList->get($produkId);
                    $jumlah = (int) $qty;

                    if (! $produk || ! $produk->aktif) {
                        throw new \RuntimeException('Salah satu produk sudah tidak tersedia.');
                    }

                    if ($produk->stok < $jumlah) {
                        throw new \RuntimeException("Stok {$produk->nama} tersisa {$produk->stok} unit.");
                    }

                    $hargaSatuan = (int) $produk->hargaSetelahDiskon();
                    $subtotal = $hargaSatuan * $jumlah;
                    $totalBayar += $subtotal;

                    $barisDetail[] = [
                        'produk' => $produk,
                        'jumlah' => $jumlah,
                        'harga_satuan' => $hargaSatuan,
                        'subtotal' => $subtotal,
                    ];
                }

                $kodePesanan = 'SLT-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));

                $pesananBaru = Pesanan::create([
                    'kode_pesanan' => $kodePesanan,
                    'pengguna_id' => $pengguna->id,
                    'metode_bayar' => 'cod',
                    'ongkir' => 0,
                    'total_bayar' => $totalBayar,
                    'alamat_kirim' => $data['alamat_kirim'],
                    'catatan' => $data['catatan'] ?? null,
                    'status' => 'menunggu_konfirmasi',
                ]);

                foreach ($barisDetail as $baris) {
                    DetailPesanan::create([
                        'pesanan_id' => $pesananBaru->id,
                        'produk_id' => $baris['produk']->id,
                        'jumlah' => $baris['jumlah'],
                        'harga_satuan' => $baris['harga_satuan'],
                        'subtotal' => $baris['subtotal'],
                    ]);

                    $baris['produk']->decrement('stok', $baris['jumlah']);
                }

                return $pesananBaru;
            });
        } catch (\RuntimeException $e) {
            return redirect()->route('keranjang.index')->with('galat', $e->getMessage());
        }

        $request->session()->forget(self::KUNCI_SESSION);

        return redirect()
            ->route('keranjang.index')
            ->with('sukses', 'Pesanan COD ' . $pesanan->kode_pesanan . ' berhasil dibuat! Pembayaran dilakukan saat barang tiba.');
    }
}