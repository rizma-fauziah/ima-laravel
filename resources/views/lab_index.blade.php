
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Direktori Laboratorium</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 1000px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        h1 {
            color: #333;
        }

        .info {
            background: #e8f4ff;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .filter {
            margin-bottom: 20px;
        }

        .filter a {
            text-decoration: none;
            background: #007bff;
            color: white;
            padding: 8px 12px;
            border-radius: 5px;
            margin-right: 5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }

        th {
            background-color: #343a40;
            color: white;
        }

        .tersedia {
            background: #28a745;
            color: white;
            padding: 5px 10px;
            border-radius: 5px;
        }

        .maintenance {
            background: #ffc107;
            color: black;
            padding: 5px 10px;
            border-radius: 5px;
        }

        .btn-detail {
            background: #17a2b8;
            color: white;
            padding: 7px 10px;
            text-decoration: none;
            border-radius: 5px;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Direktori Laboratorium Komputer</h1>

    <div class="info">
        <h3>Informasi Laboratorium</h3>
        <p>
            Total Laboratorium:
            {{ count($labs) }}
        </p>

        <p>
            Total Unit PC:
            {{ $totalPC }}
        </p>
    </div>

    <div class="filter">
        <strong>Filter Status:</strong>

        <a href="/laboratorium">Semua Lab</a>

        <a href="/laboratorium/status/Tersedia">
            Tersedia
        </a>

        <a href="/laboratorium/status/Maintenance">
            Maintenance
        </a>
    </div>

    <table>
        <thead>
            <tr>
                <th>Kode Lab</th>
                <th>Nama Lab</th>
                <th>Penanggung Jawab</th>
                <th>Kapasitas PC</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($labs as $lab)
                <tr>
                    <td>{{ $lab['kode_lab'] }}</td>

                    <td>{{ $lab['nama_lab'] }}</td>

                    <td>{{ $lab['penanggung_jawab'] }}</td>

                    <td>{{ $lab['kapasitas_pc'] }}</td>

                    <td>
                        @if ($lab['status'] == 'Tersedia')
                            <span class="tersedia">
                                Tersedia
                            </span>
                        @else
                            <span class="maintenance">
                                Maintenance
                            </span>
                        @endif
                    </td>

                    <td>
                        <a class="btn-detail"
                           href="/laboratorium/detail/{{ $lab['kode_lab'] }}">
                            Lihat Detail
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">
                        Data laboratorium tidak ditemukan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>

</body>
</html>
