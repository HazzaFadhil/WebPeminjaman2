<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.2.1/css/bootstrap.min.css" rel="stylesheet">
    <title>Tutorial Laravel #21 : CRUD Eloquent Laravel - www.malasngoding.com</title>
</head>

<body>
    <div class="container">
        <div class="card mt-5">
            <div class="card-header text-center">
                CRUD Data Pegawai - <strong>EDIT DATA</strong> - <a
                    href="https://www.malasngoding.com/category/laravel" target="_blank">www.malasngoding.com</a>
            </div>
            <div class="card-body">
                <a href="/pegawai" class="btn btn-primary">Kembali</a>
                <br />
                <br />

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="post" action="/pegawai/update/{{ $pegawai->pegawai_id }}">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label>Nama</label>
                        <input type="text" name="pegawai_nama" class="form-control"
                            value="{{ old('pegawai_nama', $pegawai->pegawai_nama) }}">
                    </div>

                    <div class="form-group">
                        <label>Jabatan</label>
                        <input type="text" name="pegawai_jabatan" class="form-control"
                            value="{{ old('pegawai_jabatan', $pegawai->pegawai_jabatan) }}">
                    </div>

                    <div class="form-group">
                        <label>Umur</label>
                        <input type="number" name="pegawai_umur" class="form-control"
                            value="{{ old('pegawai_umur', $pegawai->pegawai_umur) }}">
                    </div>

                    <div class="form-group">
                        <label>Alamat</label>
                        <textarea name="pegawai_alamat" class="form-control">{{ old('pegawai_alamat', $pegawai->pegawai_alamat) }}</textarea>
                    </div>

                    <div class="form-group">
                        <input type="submit" class="btn btn-success" value="Simpan">
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>

</html>
