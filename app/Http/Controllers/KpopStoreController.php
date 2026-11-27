<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class KpopStoreController extends Controller
{
    // Data produk K-Pop
    private function daftarProduk()
    {
        return [
            [
                'kode' => 'PRD-001',
                'nama' => 'BTS - Album',
                'kategori' => 'Album',
                'harga' => 250000,
                'stok' => 10,
                'diskon' => 10
            ],
            [
                'kode' => 'PRD-002',
                'nama' => 'BLACKPINK - Photocard',
                'kategori' => 'Photocard',
                'harga' => 50000,
                'stok' => 20,
                'diskon' => 5
            ],
            [
                'kode' => 'PRD-003',
                'nama' => 'SEVENTEEN - Lightstick',
                'kategori' => 'Lightstick',
                'harga' => 650000,
                'stok' => 0,
                'diskon' => 0
            ],
            [
                'kode' => 'PRD-004',
                'nama' => 'ENHYPEN - Album',
                'kategori' => 'Album',
                'harga' => 300000,
                'stok' => 15,
                'diskon' => 15
            ],
        ];
    }

    // Menampilkan katalog produk
    public function index()
    {
        $produk = $this->daftarProduk();

        return view('kpop.index', compact('produk'));
    }

    // Simulasi transaksi
    public function transaksi(Request $request, $kode)
    {
        $produk = collect($this->daftarProduk())
            ->firstWhere('kode', $kode);

        // Produk tidak ditemukan
        if (!$produk) {
            abort(404);
        }

        try {
            $jumlah = (int) $request->query('jumlah', 1);

            if ($jumlah <= 0) {
                throw new \Exception(
                    'Jumlah pembelian harus lebih dari 0.'
                );
            }

            if ($produk['stok'] <= 0) {
                throw new \Exception(
                    'Stok produk sedang habis.'
                );
            }

            if ($jumlah > $produk['stok']) {
                throw new \Exception(
                    'Jumlah pembelian melebihi stok tersedia.'
                );
            }

            $subtotal = $produk['harga'] * $jumlah;

            $potongan = $subtotal * $produk['diskon'] / 100;

            $total = $subtotal - $potongan;

            return view('kpop.transaksi', compact(
                'produk',
                'jumlah',
                'subtotal',
                'potongan',
                'total'
            ));

        } catch (\Exception $e) {

            Log::error('Kesalahan Transaksi K-Pop Store', [
                'kode_produk' => $kode,
                'pesan' => $e->getMessage()
            ]);

            return view('kpop.transaksi-error', [
                'pesan' => $e->getMessage(),
                'produk' => $produk
            ]);
        }
    }

    // Debugging menggunakan dd()
    public function debug($kode)
    {
        $produk = collect($this->daftarProduk())
            ->firstWhere('kode', $kode);

        if (!$produk) {
            abort(404);
        }

        dd([
            'INFO_DEBUG' => 'Memeriksa data produk K-Pop',
            'kode_produk' => $kode,
            'data_produk' => $produk
        ]);
    }

    // Pengujian Error 404
    public function ujiError404($kode)
    {
        $produk = collect($this->daftarProduk())
            ->firstWhere('kode', $kode);

        if (!$produk) {
            abort(404);
        }

        return redirect()->route('kpop.index');
    }
}
