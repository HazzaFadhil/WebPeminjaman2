<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>15 tutorial Membuat Pagination Pada Laravel</title>
</head>

<body>

    <style type="text/css">
        .pagination-wrapper {
            display: flex;
            justify-content: center;
            margin-top: 12px;
        }

        .pagination {
            display: flex;
            gap: 6px;
            padding: 0;
            margin: 0;
            align-items: center;
            list-style: none;
        }

        .pagination svg {
            width: 16px;
            height: 16px;
        }
    </style>

    <h2>malasngoding.com</h2>

    <h3>Data Pegawai cik</h3>

    <p>
        Cari Data Pegawai : 
    </p>
    <form action="/pegawai/cari" method="GET">
		<input type="text" name="cari" placeholder="Cari Pegawai .." value="{{ old('cari') }}">
		<input type="submit" value="CARI">
	</form>
    
    <br>

    @if (session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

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
                <td>{{ $p->pegawai_nama }}</td>
                <td>{{ $p->pegawai_jabatan }}</td>
                <td>{{ $p->pegawai_umur }}</td>
                <td>{{ $p->pegawai_alamat }}</td>
                <td>
                    <a href="/pegawai/edit/{{ $p->pegawai_id }}">Edit</a>

                    <a href="/pegawai/hapus/{{ $p->pegawai_id }}">Hapus</a>
                </td>
            </tr>
        @endforeach
    </table>

    <br>
    Halaman: {{ $pegawai->currentPage() }} <br />
    Jumlah Data: {{ $pegawai->total() }} <br />
    Data Per halaman: {{ $pegawai->perPage() }} <br>

    <div class="pagination-wrapper">
        {{ $pegawai->links('pagination::bootstrap-4') }}
    </div>
</body>

</html>