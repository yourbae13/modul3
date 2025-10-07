<!DOCTYPE html>
<html>
<head>
    <title>Form Buku Tamu</title>
</head>
<body>
    <h2>Form Buku Tamu</h2>

    <form action="{{ route('proses') }}" method="post">
        @csrf
        <label>Nama:</label><br>
        <input type="text" name="nama" required><br><br>

        <label>Pesan:</label><br>
        <input type="text" name="pesan" required><br><br>

        <label>Alamat:</label><br>
        <textarea name="alamat" required></textarea><br><br>

        <button type="submit">Kirim</button>
    </form>

    <br>
    <a href="{{ route('daftar.tamu') }}">Lihat Daftar Tamu</a>
</body>
</html>
