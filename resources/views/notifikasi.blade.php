<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tutorial Laravel #33 : Notifikasi Session</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
</head>
<body>
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-10 mx-auto">
                <div class="text-center mb-4">
                    <h2>Tutorial Laravel #33 : Notifikasi Dengan Session</h2>
                </div>

                @foreach (['sukses' => 'success', 'gagal' => 'danger', 'peringatan' => 'warning'] as $key => $type)
                    @if (session()->has($key))
                        <div class="alert alert-{{ $type }} alert-dismissible fade show" role="alert">
                            <strong>{{ session($key) }}</strong>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif
                @endforeach

                <div class="text-center mt-4">
                    <a href="/pesan/sukses" class="btn btn-success">NOTIFIKASI SUKSES</a>
                    <a href="/pesan/gagal" class="btn btn-danger">NOTIFIKASI GAGAL</a>
                    <a href="/pesan/peringatan" class="btn btn-warning">NOTIFIKASI PERINGATAN</a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.3.1.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
</body>
</html>
