<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catatan</title>
</head>
<body>
    <h1>Tambah Catatan</h1>

    <!-- Menampilkan pesan sukses dari Controller -->
    @if (session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <!-- Menampilkan pesan error jika input kosong -->
    @if ($errors->any())
        <ul style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="/store-catatan" method="POST">
        @csrf
        Judul: <input type="text" name="judul" value="{{ old('judul') }}"><br>
        Isi: <input type="text" name="isi" value="{{ old('isi') }}"><br>
        <input type="submit" value="Simpan">
    </form>

    <br>

    <table border="1">
        <tr>
            <th>No</th>
            <th>Judul</th>
            <th>Isi</th>
        </tr>

        <!-- Pindahkan @foreach ke luar tag <tr> agar setiap data membuat baris baru -->
        @foreach ($catatan as $item)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $item->judul }}</td>
        <td>{{ $item->isi }}</td>
    </tr>
@endforeach

    </table>
</body>
</html>
