<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>9 tutorial crud laravel - query builder</title>
</head>
<body>
    <h2>
        malasngoding.com
    </h2>
    <h3>
        Data Pegawai cik
    </h3>

    <a href="/pegawai/tambah"> + Tambah Pegawai Baru</a>
    <br>
    <br>

    <table border="1">
        <tr>
            <th>Nama</th>
            <th>Jabatan</th>
            <th>Umur</th>
            <th>Alamat</th>
            <th>Opsi</th>
        </tr>
        @foreach ($pegawai as $p)
        <tr>
            <td></td>
        </tr>
        
        
    </table>
</body>
</html>