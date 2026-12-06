<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catatan</title>
</head>

<body>
    <h1>Tambah Catatan</h1>

    @if (session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    @if ($errors->any())
        <ul style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="/tambah-catatan/proses" method="POST">
        @csrf
        <div>
            <label for="judul">Judul:</label><br>
            <input type="text" id="judul" name="judul" value="{{ old('judul') }}">
        </div>
        <br>
        <div>
            <label for="isi">Isi:</label><br>
            <textarea id="isi" name="isi" rows="4" cols="30">{{ old('isi') }}</textarea>
        </div>
        <br>
        <button type="submit">Simpan</button>
    </form>

    <br>

    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Judul</th>
                <th>Isi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($catatan as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->judul }}</td>
                    <td>{{ $item->isi }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">Belum ada catatan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>

</html>