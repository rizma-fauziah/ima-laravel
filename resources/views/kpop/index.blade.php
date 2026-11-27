
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>K-Pop Store - Katalog Produk</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
            font-family: Arial, sans-serif;
        }

        .container-box {
            background: white;
            padding: 30px;
            margin-top: 40px;
            margin-bottom: 40px;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.08);
        }

        h2 {
            color: #293e53;
            font-weight: bold;
        }

        .table thead th {
            background: #293e53;
            color: white;
            white-space: nowrap;
        }

        .table td {
            vertical-align: middle;
        }

        .badge-diskon {
            background: #8e44ad;
        }

        .badge-stok {
            background: #27ae60;
        }

        .badge-habis {
            background: #e74c3c;
        }

        .btn-debug {
            background: #9344b5;
            color: white;
        }

        .btn-debug:hover {
            background: #783497;
            color: white;
        }

        .aksi {
            min-width: 190px;
        }
    </style>
</head>

<body>

<div class="container container-box">

    <h2>K-Pop Store - Katalog Produk</h2>

    <hr>

    <p>
        Selamat datang di K-Pop Store!
        Berikut adalah daftar merchandise K-Pop yang tersedia.
    </p>

    <div class="table-responsive mt-4">

        <table class="table table-bordered table-hover align-middle">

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
                    <th>Aksi Uji Coba</th>
                </tr>
            </thead>

            <tbody>

                @foreach ($produk as $index => $item)

                    <tr>
                        <td>{{ $index + 1 }}</td>

                        <td>
                            <strong>{{ $item['kode'] }}</strong>
                        </td>

                        <td>{{ $item['nama'] }}</td>

                        <td>{{ $item['kategori'] }}</td>

                        <td>
                            Rp {{ number_format($item['harga'], 0, ',', '.') }}
                        </td>

                        <td>{{ $item['stok'] }}</td>

                        <td>
                            <span class="badge badge-diskon">
                                {{ $item['diskon'] }}%
                            </span>
                        </td>

                        <td>
                            @if ($item['stok'] > 0)
                                <span class="badge badge-stok">
                                    Tersedia
                                </span>
                            @else
                                <span class="badge badge-habis">
                                    Stok Habis
                                </span>
                            @endif
                        </td>

                        <td class="aksi">

                            <a href="{{ route('kpop.transaksi', $item['kode']) }}?jumlah=1"
                               class="btn btn-success btn-sm mb-1">
                                Hitung Transaksi
                            </a>

                            <a href="{{ route('kpop.debug', $item['kode']) }}"
                               class="btn btn-debug btn-sm mb-1">
                                Debug dd()
                            </a>

                        </td>
                    </tr>

                @endforeach

            </tbody>

        </table>

    </div>

    <div class="alert alert-info mt-4">
        <strong>Informasi:</strong>
        Katalog ini digunakan untuk simulasi transaksi dan pengujian
        Error Handling pada aplikasi K-Pop Store.
    </div>

    <div class="mt-4">

        <strong>Uji Error 404:</strong>

        <a href="{{ route('kpop.error404', 'PRD-999') }}"
           class="text-danger">
            Klik di sini untuk menguji kode produk yang tidak terdaftar
            (PRD-999)
        </a>

    </div>

</div>

</body>
</html>
