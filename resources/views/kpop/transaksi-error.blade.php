
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Error Transaksi - K-Pop Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background:#f4f6f9">

<div class="container mt-5">
    <div class="card shadow p-4">
        <h2 class="text-danger">Transaksi Tidak Dapat Diproses</h2>
        <hr>

        <p><strong>Kode Produk:</strong> {{ $produk['kode'] }}</p>
        <p><strong>Nama Produk:</strong> {{ $produk['nama'] }}</p>

        <div class="alert alert-warning">
            <strong>Peringatan:</strong>
            {{ $pesan }}
        </div>

        <a href="{{ route('kpop.index') }}" class="btn btn-dark">
            Kembali ke Katalog
        </a>
    </div>
</div>

</body>
</html>
