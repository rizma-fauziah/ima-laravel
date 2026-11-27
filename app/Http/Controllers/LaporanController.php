<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    // Data produk K-Pop Store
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

    // Menampilkan halaman laporan
    public function index(Request $request)
    {
        $produk = collect($this->daftarProduk());

        if ($request->filled('kategori')) {
            $produk = $produk->where(
                'kategori',
                $request->kategori
            );
        }

        return view('laporan.laporan_index', [
            'produk' => $produk,
            'kategori' => $request->kategori
        ]);
    }

    // Mengunduh laporan PDF
    public function pdf(Request $request)
    {
        $produk = collect($this->daftarProduk());

        if ($request->filled('kategori')) {
            $produk = $produk->where(
                'kategori',
                $request->kategori
            );
        }

        $pdf = Pdf::loadView('laporan.laporan_pdf', [
            'produk' => $produk
        ]);

        return $pdf->download(
            'laporan-produk-kpop-store.pdf'
        );
    }

    // Mengunduh laporan Excel (CSV)
    public function excel(Request $request)
    {
        $produk = collect($this->daftarProduk());

        if ($request->filled('kategori')) {
            $produk = $produk->where(
                'kategori',
                $request->kategori
            );
        }

        $callback = function () use ($produk) {
            $file = fopen('php://output', 'w');

            // UTF-8 BOM agar karakter terbaca dengan baik di Excel
            fwrite($file, "\xEF\xBB\xBF");

            fputcsv($file, [
                'No',
                'Kode Produk',
                'Nama Produk',
                'Kategori',
                'Harga',
                'Stok',
                'Diskon',
                'Status'
            ], ';');

            foreach ($produk as $index => $item) {
                fputcsv($file, [
                    $index + 1,
                    $item['kode'],
                    $item['nama'],
                    $item['kategori'],
                    $item['harga'],
                    $item['stok'],
                    $item['diskon'] . '%',
                    $item['stok'] > 0 ? 'Tersedia' : 'Stok Habis'
                ], ';');
            }

            fclose($file);
        };

        return response()->streamDownload(
            $callback,
            'laporan-produk-kpop-store.csv',
            [
                'Content-Type' => 'text/csv; charset=UTF-8',
            ]
        );
    }
}
