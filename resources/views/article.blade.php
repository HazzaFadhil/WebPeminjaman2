<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tutorial Laravel #24 : Relasi One To Many Eloquent</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.2.1/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <div class="container">
        <div class="card mt-5">
            <div class="card-body">
                <h3 class="text-center"><a href="https://www.malasngoding.com">www.malasngoding.com</a></h3>
                <h5 class="text-center my-4">Eloquent One To Many Relationship</h5>
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Judul Article</th>
                            <th>Tag</th>
                            <th width="15%" class="text-center">Jumlah Tag</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($artikel as $a)
                            <tr>
                                <td>{{ $a->judul }}</td>
                                <td>
                                    @foreach($a->tags as $t)
                                        {{ $t->tag }}@if(!$loop->last), @endif
                                    @endforeach
                                </td>
                                <td class="text-center">{{ $a->tags->count() }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>

</html>