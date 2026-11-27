
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Buku E-Perpustakaan</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f7f6;
            margin: 0;
            padding: 30px;
            color: #333;
        }

        .container {
            max-width: 1000px;
            margin: auto;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        h1 {
            margin-top: 0;
            color: #245c45;
        }

        .status {
            background: #d1fae5;
            color: #065f46;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
        }

        label {
            display: block;
            margin-top: 15px;
            margin-bottom: 6px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }

        button {
            border: none;
            padding: 10px 16px;
            border-radius: 5px;
            cursor: pointer;
            color: white;
            margin-top: 15px;
        }

        .btn-simpan {
            background: #198754;
        }

        .btn-hapus {
            background: #dc3545;
            margin-top: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #245c45;
            color: white;
        }

        .pesan {
            display: none;
            padding: 12px;
            margin-top: 15px;
            border-radius: 5px;
        }

        .berhasil {
            display: block;
            background: #d1fae5;
            color: #065f46;
        }

        .gagal {
            display: block;
            background: #fee2e2;
            color: #991b1b;
        }
    </style>
</head>

<body>
<div class="container">

    <div class="card">
        <h1>Katalog Buku E-Perpustakaan</h1>
        <p>Kelola data buku melalui RESTful API Laravel.</p>
        <span class="status">API STATUS: AKTIF</span>
    </div>

    <div class="card">
        <h2>Tambah Data Buku</h2>

        <div id="pesan" class="pesan"></div>

        <form id="formBuku">
            <label>Kode Buku</label>
            <input type="text" id="kode_buku" required>

            <label>Judul Buku</label>
            <input type="text" id="judul_buku" required>

            <label>Penulis</label>
            <input type="text" id="penulis" required>

            <label>Stok</label>
            <input type="number" id="stok" min="0" required>

            <button type="submit" class="btn-simpan">
                Simpan Buku
            </button>
        </form>
    </div>

    <div class="card">
        <h2>Daftar Katalog Buku</h2>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Buku</th>
                    <th>Judul Buku</th>
                    <th>Penulis</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody id="daftarBuku">
                <tr>
                    <td colspan="6">Memuat data buku...</td>
                </tr>
            </tbody>
        </table>
    </div>

</div>

<script>
    const API_URL = '/api/buku';

    function tampilkanPesan(teks, berhasil) {
        const pesan = document.getElementById('pesan');
        pesan.textContent = teks;
        pesan.className = berhasil ? 'pesan berhasil' : 'pesan gagal';
    }

    // Mengambil data buku dari API
    async function muatDataBuku() {
        const tabel = document.getElementById('daftarBuku');

        try {
            const response = await fetch(API_URL, {
                headers: {
                    'Accept': 'application/json'
                }
            });

            const json = await response.json();

            if (!response.ok || !json.status) {
                throw new Error(json.pesan || 'Gagal mengambil data buku');
            }

            tabel.innerHTML = '';

            if (json.data.length === 0) {
                tabel.innerHTML = '<tr><td colspan="6">Belum ada data buku.</td></tr>';
                return;
            }

            json.data.forEach((buku, index) => {
                tabel.innerHTML += `
                    <tr>
                        <td>${index + 1}</td>
                        <td>${buku.kode_buku}</td>
                        <td>${buku.judul_buku}</td>
                        <td>${buku.penulis}</td>
                        <td>${buku.stok}</td>
                        <td>
                            <button class="btn-hapus"
                                onclick="hapusBuku(${buku.id})">
                                Hapus
                            </button>
                        </td>
                    </tr>
                `;
            });

        } catch (error) {
            tabel.innerHTML = '<tr><td colspan="6">Gagal memuat data buku.</td></tr>';
            tampilkanPesan(error.message, false);
        }
    }

    // Menambahkan data buku melalui API
    document.getElementById('formBuku').addEventListener('submit', async function(event) {
        event.preventDefault();

        const dataBuku = {
            kode_buku: document.getElementById('kode_buku').value,
            judul_buku: document.getElementById('judul_buku').value,
            penulis: document.getElementById('penulis').value,
            stok: document.getElementById('stok').value
        };

        try {
            const response = await fetch(API_URL, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(dataBuku)
            });

            const json = await response.json();

            if (!response.ok || !json.status) {
                let pesanError = json.pesan || 'Gagal menambahkan buku';

                if (json.errors) {
                    pesanError += ': ' + Object.values(json.errors).flat().join(', ');
                }

                tampilkanPesan(pesanError, false);
                return;
            }

            tampilkanPesan(json.pesan, true);
            this.reset();
            muatDataBuku();

        } catch (error) {
            tampilkanPesan(error.message, false);
        }
    });

    // Menghapus data buku melalui API
    async function hapusBuku(id) {
        if (!confirm('Apakah kamu yakin ingin menghapus buku ini?')) {
            return;
        }

        try {
            const response = await fetch(`${API_URL}/${id}`, {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json'
                }
            });

            const json = await response.json();

            if (!response.ok || !json.status) {
                throw new Error(json.pesan || 'Gagal menghapus buku');
            }

            tampilkanPesan(json.pesan, true);
            muatDataBuku();

        } catch (error) {
            tampilkanPesan(error.message, false);
        }
    }

    // Menampilkan data saat halaman dibuka
    muatDataBuku();
</script>

</body>
</html>
