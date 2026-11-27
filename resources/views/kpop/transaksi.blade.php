
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Transaksi - K-Pop Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background:#f4f6f9">

<div class="container mt-5">
    <div class="card shadow p-4">
        <h2 class="text-primary">Hasil Simulasi Transaksi</h2>
        <hr>

        <p><strong>Kode Produk:</strong> {{ $produk['kode'] }}</p>
        <p><strong>Nama Produk:</strong> {{ $produk['nama'] }}</p>
        <p><strong>Harga Satuan:</strong> Rp {{ number_format($produk['harga'], 0, ',', '.') }}</p>
        <p><strong>Jumlah Pembelian:</strong> {{ $jumlah }}</p>
        <p><strong>Subtotal:</strong> Rp {{ number_format($subtotal, 0, ',', '.') }}</p>
        <p><strong>Diskon:</strong> {{ $produk['diskon'] }}%</p>
        <p><strong>Potongan Harga:</strong> Rp {{ number_format($potongan, 0, ',', '.') }}</p>

        <div class="alert alert-success">
            <h4>Total Pembayaran:
                Rp {{ number_format($total, 0, ',', '.') }}
            </h4>
            Transaksi berhasil dihitung!
        </div>

        <a href="{{ route('kpop.index') }}" class="btn btn-dark">
            Kembali ke Katalog
        </a>
    </div>
</div>

</body>
</html>
