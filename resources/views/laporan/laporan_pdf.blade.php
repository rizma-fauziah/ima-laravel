
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Produk K-Pop Store</title>

    <style>
        @page {
            margin: 30px 35px;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            color: #222;
        }

        .header {
            text-align: center;
            border-bottom: 3px double #293e53;
            padding-bottom: 12px;
            margin-bottom: 15px;
        }

        .header h1 {
            font-size: 20px;
            color: #293e53;
            margin: 0 0 5px 0;
        }

        .header h3 {
            font-size: 14px;
            margin: 0;
        }

        .header p {
            font-size: 10px;
            margin: 5px 0 0;
        }

        .tanggal {
            text-align: right;
            margin-bottom: 10px;
            font-size: 10px;
        }

        .judul {
            text-align: center;
            font-size: 14px;
            font-weight: bold;
            margin: 15px 0 5px;
        }

        .deskripsi {
            text-align: center;
            margin-bottom: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th, td {
            border: 1px solid #333;
            padding: 7px;
            text-align: center;
        }

        th {
            background-color: #293e53;
            color: white;
        }

        td.nama {
            text-align: left;
        }

        .rekap {
            margin-top: 20px;
            width: 60%;
        }

        .rekap td {
            text-align: left;
            padding: 7px;
        }

        .rekap td:first-child {
            font-weight: bold;
            width: 55%;
        }

        .ttd {
            width: 220px;
            margin-left: auto;
            margin-top: 35px;
            text-align: center;
            line-height: 1.5;
        }

        .ruang-ttd {
            height: 65px;
        }

        .nama-ttd {
            font-weight: bold;
            text-decoration: underline;
        }

        .footer {
            margin-top: 25px;
            text-align: center;
            font-size: 9px;
            color: #666;
        }
    </style>
</head>

<body>

    <!-- KOP / HEADER LAPORAN -->
    <div class="header">
        <h1>K-POP STORE</h1>
        <h3>SISTEM INFORMASI PENJUALAN DAN DATA PRODUK</h3>
        <p>LAPORAN DATA PRODUK K-POP STORE</p>
    </div>

    <!-- TANGGAL CETAK -->
    <div class="tanggal">
        Tanggal Cetak:
        {{ date('d-m-Y H:i:s') }}
    </div>

    <div class="judul">
        LAPORAN DATA PRODUK
    </div>

    <div class="deskripsi">
        Berikut adalah daftar produk yang tersedia pada K-Pop Store.
    </div>

    <!-- TABEL DATA PRODUK -->
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Produk</th>
                <th>Nama Produk</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Diskon</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($produk as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item['kode'] }}</td>
                    <td class="nama">{{ $item['nama'] }}</td>
                    <td>{{ $item['kategori'] }}</td>
                    <td>
                        Rp {{ number_format($item['harga'], 0, ',', '.') }}
                    </td>
                    <td>{{ $item['stok'] }}</td>
                    <td>{{ $item['diskon'] }}%</td>
                    <td>
                        {{ $item['stok'] > 0 ? 'Tersedia' : 'Stok Habis' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">Data produk tidak ditemukan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- REKAPITULASI TOTAL -->
    <table class="rekap">
        <tr>
            <td>Total Jenis Produk</td>
            <td>{{ count($produk) }} Produk</td>
        </tr>

        <tr>
            <td>Total Seluruh Stok</td>
            <td>{{ collect($produk)->sum('stok') }} Unit</td>
        </tr>

        <tr>
            <td>Produk Tersedia</td>
            <td>
                {{ collect($produk)->where('stok', '>', 0)->count() }} Produk
            </td>
        </tr>

        <tr>
            <td>Produk Stok Habis</td>
            <td>
                {{ collect($produk)->where('stok', 0)->count() }} Produk
            </td>
        </tr>
    </table>

    <!-- TANDA TANGAN -->
    <div class="ttd">
        Mengetahui,<br>
        Penanggung Jawab K-Pop Store

        <div class="ruang-ttd"></div>

        <div class="nama-ttd">
            (................................)
        </div>
    </div>

    <!-- FOOTER -->
    <div class="footer">
        Dokumen ini dibuat secara otomatis oleh Sistem Informasi K-Pop Store.
    </div>

</body>
</html>
