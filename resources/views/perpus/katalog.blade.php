
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Katalog Buku E-Perpustakaan</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f5f7fb;
            color: #2c3e50;
        }

        .navbar {
            background: #263b5b;
            color: white;
            padding: 18px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar h2 {
            margin: 0;
            font-size: 22px;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            font-size: 14px;
        }

        .container {
            max-width: 1150px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .header {
            margin-bottom: 25px;
        }

        .header h1 {
            margin-bottom: 8px;
        }

        .header p {
            color: #777;
            margin-top: 0;
        }

        .filter-box {
            background: white;
            padding: 20px;
            border-radius: 10px;
            display: flex;
            gap: 12px;
            margin-bottom: 25px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.05);
        }

        .filter-box input,
        .filter-box select {
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
        }

        .filter-box input {
            flex: 1;
        }

        .book-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 22px;
        }

        .book-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 3px 12px rgba(0,0,0,0.06);
            transition: 0.2s;
        }

        .book-card:hover {
            transform: translateY(-4px);
        }

        .book-cover {
            height: 210px;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            color: white;
            text-align: center;
        }

        .cover-title {
            font-size: 21px;
            font-weight: bold;
            line-height: 1.4;
        }

        .cover-1 { background: #34495e; }
        .cover-2 { background: #8e44ad; }
        .cover-3 { background: #16a085; }
        .cover-4 { background: #c0392b; }
        .cover-5 { background: #2980b9; }
        .cover-6 { background: #d35400; }
        .cover-7 { background: #2c3e50; }
        .cover-8 { background: #7f8c8d; }
        .cover-9 { background: #27ae60; }
        .cover-10 { background: #9b59b6; }
        .cover-11 { background: #e67e22; }
        .cover-12 { background: #34495e; }

        .book-info {
            padding: 16px;
        }

        .category {
            font-size: 11px;
            color: #3498db;
            font-weight: bold;
            text-transform: uppercase;
        }

        .book-info h3 {
            font-size: 16px;
            margin: 8px 0;
        }

        .author {
            font-size: 13px;
            color: #777;
            margin-bottom: 12px;
        }

        .stock {
            font-size: 13px;
            margin-bottom: 12px;
        }

        .status {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 15px;
            font-size: 11px;
            font-weight: bold;
        }

        .available {
            background: #d4edda;
            color: #155724;
        }

        .borrowed {
            background: #f8d7da;
            color: #721c24;
        }

        .btn {
            display: block;
            width: 100%;
            padding: 10px;
            border: none;
            border-radius: 5px;
            background: #263b5b;
            color: white;
            text-align: center;
            text-decoration: none;
            font-size: 13px;
            margin-top: 12px;
            cursor: pointer;
        }

        .btn-disabled {
            background: #aaa;
            cursor: not-allowed;
        }

        .empty {
            display: none;
            text-align: center;
            padding: 40px;
            color: #777;
            background: white;
            border-radius: 10px;
        }

        @media (max-width: 900px) {
            .book-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (max-width: 650px) {
            .book-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .filter-box {
                flex-direction: column;
            }

            .navbar {
                padding: 18px 20px;
            }
        }
    </style>
</head>

<body>

    <div class="navbar">
        <h2>E-Perpustakaan</h2>
        <a href="{{ url('/perpus/dashboard') }}">Kembali ke Dashboard</a>
    </div>

    <div class="container">

        <div class="header">
            <h1>Katalog Buku</h1>
            <p>Temukan berbagai buku menarik di perpustakaan kampus.</p>
        </div>

        <div class="filter-box">
            <input
                type="text"
                id="searchBook"
                placeholder="Cari judul atau penulis buku..."
            >

            <select id="categoryFilter">
                <option value="">Semua Kategori</option>
                <option value="Novel">Novel</option>
                <option value="Teknologi">Teknologi</option>
                <option value="Pendidikan">Pendidikan</option>
                <option value="Pengembangan Diri">Pengembangan Diri</option>
                <option value="Sejarah">Sejarah</option>
            </select>
        </div>

        <div class="book-grid" id="bookGrid">

            @php
                $books = [
                    ['Laskar Pelangi', 'Andrea Hirata', 'Novel', 5, 'cover-1'],
                    ['Bumi', 'Tere Liye', 'Novel', 3, 'cover-2'],
                    ['Atomic Habits', 'James Clear', 'Pengembangan Diri', 4, 'cover-3'],
                    ['Negeri 5 Menara', 'Ahmad Fuadi', 'Novel', 0, 'cover-4'],
                    ['Clean Code', 'Robert C. Martin', 'Teknologi', 2, 'cover-5'],
                    ['Dasar Pemrograman', 'Abdul Kadir', 'Teknologi', 6, 'cover-6'],
                    ['Algoritma dan Pemrograman', 'Rinaldi Munir', 'Teknologi', 3, 'cover-7'],
                    ['Pendidikan Karakter', 'Thomas Lickona', 'Pendidikan', 2, 'cover-8'],
                    ['Mindset', 'Carol S. Dweck', 'Pengembangan Diri', 5, 'cover-9'],
                    ['Sejarah Indonesia', 'M.C. Ricklefs', 'Sejarah', 1, 'cover-10'],
                    ['Rich Dad Poor Dad', 'Robert T. Kiyosaki', 'Pengembangan Diri', 0, 'cover-11'],
                    ['Belajar Laravel', 'Jubilee Enterprise', 'Teknologi', 4, 'cover-12'],
                ];
            @endphp

            @foreach ($books as $index => $book)
                <div
                    class="book-card"
                    data-title="{{ strtolower($book[0]) }}"
                    data-author="{{ strtolower($book[1]) }}"
                    data-category="{{ $book[2] }}"
                >

                    <div class="book-cover {{ $book[4] }}">
                        <div class="cover-title">
                            {{ $book[0] }}
                        </div>
                    </div>

                    <div class="book-info">

                        <span class="category">
                            {{ $book[2] }}
                        </span>

                        <h3>{{ $book[0] }}</h3>

                        <p class="author">
                            Penulis: {{ $book[1] }}
                        </p>

                        <p class="stock">
                            Stok: {{ $book[3] }} buku
                        </p>

                        @if ($book[3] > 0)
                            <span class="status available">
                                Tersedia
                            </span>

                            <a href="#" class="btn">
                                {{ Auth::user()->role === 'pustakawan' ? 'Kelola Buku' : 'Pinjam Buku' }}
                            </a>
                        @else
                            <span class="status borrowed">
                                Sedang Dipinjam
                            </span>

                            <button class="btn btn-disabled" disabled>
                                Buku Tidak Tersedia
                            </button>
                        @endif

                    </div>
                </div>
            @endforeach

        </div>

        <div class="empty" id="emptyMessage">
            Buku yang kamu cari tidak ditemukan.
        </div>

    </div>

    <script>
        const searchInput = document.getElementById('searchBook');
        const categoryFilter = document.getElementById('categoryFilter');
        const bookCards = document.querySelectorAll('.book-card');
        const emptyMessage = document.getElementById('emptyMessage');

        function filterBooks() {
            const searchValue = searchInput.value.toLowerCase();
            const categoryValue = categoryFilter.value;
            let visibleCount = 0;

            bookCards.forEach(function(card) {
                const title = card.dataset.title;
                const author = card.dataset.author;
                const category = card.dataset.category;

                const matchSearch =
                    title.includes(searchValue) ||
                    author.includes(searchValue);

                const matchCategory =
                    categoryValue === '' ||
                    category === categoryValue;

                if (matchSearch && matchCategory) {
                    card.style.display = '';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });

            emptyMessage.style.display =
                visibleCount === 0 ? 'block' : 'none';
        }

        searchInput.addEventListener('input', filterBooks);
        categoryFilter.addEventListener('change', filterBooks);
    </script>

</body>
</html>
