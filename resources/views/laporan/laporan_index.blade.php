
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan K-Pop Store</title>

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

        .print-only {
            display: none;
        }

        /* Pengaturan tampilan saat dicetak */
        
@media print {
    @page {
        size: A4 landscape;
        margin: 10mm;
    }

    body {
        background: white;
        font-family: Arial, sans-serif;
    }

    .container-box {
        width: 100%;
        max-width: 100%;
        margin: 0;
        padding: 10px;
        box-shadow: none;
        border-radius: 0;
    }

    .no-print {
        display: none !important;
    }

    .print-only {
        display: block;
    }

    h2 {
        color: black;
        text-align: center;
    }

    .table-responsive {
        overflow: visible !important;
    }

    .table {
        width: 100% !important;
        table-layout: fixed;
        border-collapse: collapse;
        font-size: 10px;
    }

    .table th,
    .table td {
        border: 1px solid black !important;
        padding: 5px;
        overflow-wrap: anywhere;
    }

    .table thead th {
        background: #ddd !important;
        color: black !important;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }

    .alert {
        border: 1px solid black;
        color: black;
        background: white;
    }
}

    </style>
</head>

<body>

<div class="container container-box">

    <h2>Laporan Produk K-Pop Store</h2>

    <hr>

    <p>
        Berikut adalah laporan data produk yang tersedia
        pada K-Pop Store.
    </p>

    <!-- Tanggal Cetak -->
    <div class="print-only mb-3">
        <p>Tanggal Cetak: {{ date('d-m-Y H:i:s') }}</p>
    </div>

    <!-- Filter Kategori -->
    <form action="{{ url('/laporan') }}" method="GET"
          class="row g-3 mb-4 no-print">

        <div class="col-md-4">
            <label class="form-label">Filter Kategori</label>

            <select name="kategori" class="form-select">
                <option value="">Semua Kategori</option>

                <option value="Album" {{ ($kategori ?? '') == 'Album' ? 'selected' : '' }}>
                    Album
                </option>

                <option value="Photocard" {{ ($kategori ?? '') == 'Photocard' ? 'selected' : '' }}>
                    Photocard
                </option>

                <option value="Lightstick" {{ ($kategori ?? '') == 'Lightstick' ? 'selected' : '' }}>
                    Lightstick
                </option>
            </select>
        </div>

        <div class="col-md-3 d-flex align-items-end">
            <button type="submit" class="btn btn-primary">
                Filter Data
            </button>

            <a href="{{ url('/laporan') }}" class="btn btn-secondary ms-2">
                Reset
            </a>
        </div>

    </form>

    <!-- Tombol Unduhan dan Cetak -->
    <div class="mb-4 no-print">

        <a href="{{ url('/laporan/pdf') }}?kategori={{ request('kategori') }}"
           class="btn btn-danger">
            Unduh Laporan PDF
        </a>

        <a href="{{ url('/laporan/excel') }}?kategori={{ request('kategori') }}"
           class="btn btn-success">
            Export Excel
        </a>

        <button type="button" class="btn btn-primary"
                onclick="window.print()">
            Cetak Langsung
        </button>

    </div>

    <!-- Tabel Laporan -->
    <div class="table-responsive">

        <table class="table table-bordered table-hover">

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
                        <td>{{ $item['nama'] }}</td>
                        <td>{{ $item['kategori'] }}</td>

                        <td>
                            Rp {{ number_format($item['harga'], 0, ',', '.') }}
                        </td>

                        <td>{{ $item['stok'] }}</td>
                        <td>{{ $item['diskon'] }}%</td>

                        <td>
                            @if ($item['stok'] > 0)
                                <span class="badge bg-success">Tersedia</span>
                            @else
                                <span class="badge bg-danger">Stok Habis</span>
                            @endif
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="8" class="text-center">
                            Data produk tidak ditemukan.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="alert alert-info mt-4">
        <strong>Informasi:</strong>
        Laporan ini menampilkan data produk K-Pop Store
        berdasarkan kategori yang dipilih.
    </div>

</div>

</body>
</html>
