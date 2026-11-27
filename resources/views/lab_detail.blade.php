
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Laboratorium</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            padding: 20px;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        h1 {
            color: #333;
        }

        .detail {
            line-height: 2;
        }

        a {
            display: inline-block;
            margin-top: 15px;
            background: #007bff;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 5px;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Detail Laboratorium</h1>

    <div class="detail">
        <p>
            <strong>Kode Lab:</strong>
            {{ $lab['kode_lab'] }}
        </p>

        <p>
            <strong>Nama Lab:</strong>
            {{ $lab['nama_lab'] }}
        </p>

        <p>
            <strong>Penanggung Jawab:</strong>
            {{ $lab['penanggung_jawab'] }}
        </p>

        <p>
            <strong>Kapasitas PC:</strong>
            {{ $lab['kapasitas_pc'] }} unit
        </p>

        <p>
            <strong>Status:</strong>
            {{ $lab['status'] }}
        </p>

        <p>
            <strong>Fasilitas:</strong>
            {{ $lab['fasilitas'] }}
        </p>
    </div>

    <a href="/laboratorium">
        Kembali ke Daftar Lab
    </a>

</div>

</body>
</html>
