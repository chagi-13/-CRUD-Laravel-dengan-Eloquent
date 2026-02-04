@extends('index')

@section('judul','Data Buku')

@section('konten')
    <a href="/buku/tambah" style="text-decoration: none;"><button class="btn bg-success px-4 text-white my-4">Tambah</button></a>
    <table class="table table-striped align-middle">
        <thead class="table-success">
            <tr style="height: 40px; font-size: 14px;">
                <th>ID</th>
                <th>Kode Buku</th>
                <th>Judul Buku</th>
                <th>Stok</th>
                <th>Nama Penerbit</th>
                <th>Nama Penulis</th>
                <th style=" width: 150px;">Aksi</th>
            </tr>
        </thead>
        @foreach ($databuku as $s)
        <tbody>
            <tr style="height: 40px; font-size: 14px;">
                <th style="font-weight:400">{{ $s -> idbuku }}</th>
                <th style="font-weight:400">{{ $s -> kodebuku }}</th>
                <th style="font-weight:400">{{ $s -> judul }}</th>
                <th style="font-weight:400">{{ $s -> stok }}</th>
                <th style="font-weight:400">{{ $s -> penerbit -> namapenerbit ?? '-' }}</th>
                <th style="font-weight:400">{{ $s -> penulis -> namapenulis ?? '-' }}</th>
                <th style="font-weight:400;">
                    <a href="/buku/edit/{{ $s -> idbuku }}" style="text-decoration: none; font-size: 14px;" class="btn bg-success text-white">Edit</a>
                    <a href="/buku/hapus/{{ $s -> idbuku }}" style="text-decoration: none; font-size: 14px;" class="btn bg-danger text-white" onclick="return confirm('Yakin ingin menghapus data?')">Hapus</a>
                </th>
            </tr>
        </tbody>
        @endforeach
    </table>
@endsection