<!DOCTYPE html>
<html>
<head>
    <title>Daftar Tamu</title>
</head>
<body>
    <h2>Daftar Tamu</h2>

    @if(count($daftarTamu) > 0)
        <table border="1" cellpadding="10" cellspacing="0">
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Pesam</th>
                <th>Alamat</th>
            </tr>
            @foreach($daftarTamu as $index => $tamu)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $tamu['nama'] }}</td>
                    <td>{{ $tamu['pesan'] }}</td>
                    <td>{{ $tamu['alamat'] }}</td>
                </tr>
            @endforeach
        </table>
    @else
        <p>Belum ada data tamu.</p>
    @endif

    <br>
    <a href="{{ route('form') }}">Kembali ke Form</a>
</body>
</html>
