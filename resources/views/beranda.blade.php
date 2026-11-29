
view ini katanya bagian antarmuka atau bagian depan aplikasi, segala sesuatu yang diproses dalam sistem akan ditampilkan pada view
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LARAVEL PERTAMA DITAHUN 2026</title>
</head>

<body>
    <main>
        <header>
            <h1>Halaman beranda</h1>
            <p>brow <a href="login.blade.php">login disini</a></p>
        </header>

        @yield('content')

        <footer>

        </footer>

    </main>
</body>

</html>