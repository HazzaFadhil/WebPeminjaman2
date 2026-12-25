<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tutorial Laravel #30 : Upload File</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
</head>
<body>
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto my-5">
                <h2 class="text-center mb-4">Tutorial Laravel #30 : Membuat Upload File</h2>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="/upload/proses" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="form-group">
                        <label for="file"><strong>File Gambar</strong></label>
                        <input id="file" type="file" name="file" class="form-control-file" accept=".jpg,.jpeg,.png">
                        <small class="form-text text-muted">Format: JPG, JPEG, PNG. Maksimal 2 MB.</small>
                    </div>

                    <div class="form-group">
                        <label for="keterangan"><strong>Keterangan</strong></label>
                        <textarea id="keterangan" class="form-control" name="keterangan" rows="3">{{ old('keterangan') }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">Upload</button>
                </form>

                <h4 class="mt-5 mb-3">Data</h4>

                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th style="width: 180px;">File</th>
                            <th>Keterangan</th>
                            <th style="width: 110px;">Opsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($gambar as $g)
                            <tr>
                                <td>
                                    <img src="{{ asset('data_file/' . $g->file) }}" alt="{{ $g->keterangan }}" class="img-thumbnail" style="width: 150px;">
                                </td>
                                <td>{{ $g->keterangan }}</td>
                                <td>
                                    <a class="btn btn-danger btn-sm" href="/upload/hapus/{{ $g->id }}">HAPUS</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted">Belum ada gambar yang diunggah.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
