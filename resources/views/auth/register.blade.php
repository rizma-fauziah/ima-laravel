
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Registrasi E-Perpustakaan</title>
</head>
<body>

    <h2>Registrasi Akun E-Perpustakaan</h2>

    @if(session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

    @if($errors->any())
        <ul style="color: red;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="/perpus/register" method="POST">
        @csrf

        <label>Nama:</label><br>
        <input type="text" name="name" required>
        <br><br>

        <label>Email:</label><br>
        <input type="email" name="email" required>
        <br><br>

        <label>Password:</label><br>
        <input type="password" name="password" required>
        <br><br>

        <label>Role:</label><br>
        <select name="role" required>
            <option value="anggota">Anggota</option>
            <option value="pustakawan">Pustakawan</option>
        </select>
        <br><br>

        <button type="submit">Registrasi</button>
    </form>

    <p>
        Sudah punya akun?
        <a href="/perpus/login">Login di sini</a>
    </p>

</body>
</html>
