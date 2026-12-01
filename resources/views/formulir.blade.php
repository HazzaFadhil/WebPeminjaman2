<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>5. Request data laravel</title>
</head>
<body>
    <h1>
        belajar nangkep data form input pake form method post
    </h1>

    <form action="/formulir/proses" method="POST">
        @csrf
        Nama: <input type="text" name="nama" ><br>
        Alamat: <input type="text" name="alamat"> <br>
        <input type="submit" value="simpan">
    </form>

</body>
</html>