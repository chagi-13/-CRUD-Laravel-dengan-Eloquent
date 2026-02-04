<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel="stylesheet" type="text/css" href="{{ asset('bootstrap/css/bootstrap.min.css') }}">
    <script type="text/javascript" src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</head>
<body>
    <nav class="navbar navbar-expand-lg bg-light">
        <div class="container">
            <a class="navbar-brand fw-bold text-success fs-4">Perpustakaan</a>
            <ul class="navbar-nav">
                <li class="navbar-item"><a href="/penulis" class="nav-link text-success">Penulis</a></li>
                <li class="navbar-item"><a href="/penerbit" class="nav-link text-success">Penerbit</a></li>
                <li class="navbar-item"><a href="/buku" class="nav-link text-success">Buku</a></li>
                <li class="navbar-item"><a href="/siswa" class="nav-link text-success">Siswa</a></li>
                <li class="navbar-item"><a href="/petugas" class="nav-link text-success">Petugas</a></li>
                <li class="navbar-item"><a href="/pinjam" class="nav-link text-success">Peminjaman</a></li>
            </ul>
        </div>
    </nav>
    <nav class="navbar navbar-expand-lg bg-success">
        <div class="container">
            <a class="navbar-brand fs-5 text-white">@yield('judul')</a>
        </div>
    </nav>
    <div class="container">@yield('konten')</div>
</body>
</html>