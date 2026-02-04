@extends('index')

@section('judul','Data Pinjam')

@section('konten')
    <a href="/pinjam/tambah" style="text-decoration: none;"><button class="btn bg-success px-4 text-white my-4">Tambah</button></a>
    <table class="table table-striped align-middle">
        <thead class="table-success">
            <tr style="height: 40px; font-size: 14px;">
                <th>ID</th>
                <th>Nama Siswa</th>
                <th>Nama Petugas</th>
                <th>Judul Buku</th>
                <th>Waktu Pinjam</th>
                <th style=" width: 150px;">Aksi</th>
            </tr>
        </thead>
        @foreach ($datapinjam as $s)
            @foreach ($s->pinjamdetail as $p)
                <tbody>
                    <tr style="height: 40px; font-size: 14px;">
                        <th style="font-weight:400">{{ $s -> idpinjam }}</th>
                        <th style="font-weight:400">{{ $s -> siswa -> nama ?? '-' }}</th>
                        <th style="font-weight:400">{{ $s -> petugas -> namapetugas ?? '-' }}</th>
                        <th style="font-weight:400">{{ $p -> buku -> judul ?? '-' }}</th>
                        <th style="font-weight:400">{{ $s -> waktupinjam }}</th>
                        <th style="font-weight:400;">
                            <a href="/pinjam/edit/{{ $p -> idpinjamdetail }}" style="text-decoration: none; font-size: 14px;" class="btn bg-success text-white">Edit</a>
                            <a href="/pinjam/hapus/{{ $p -> idpinjamdetail }}" style="text-decoration: none; font-size: 14px;" class="btn bg-danger text-white" onclick="return confirm('Yakin ingin menghapus data?')">Hapus</a>
                        </th>
                    </tr>
                </tbody>
            @endforeach
        @endforeach
    </table>
@endsection