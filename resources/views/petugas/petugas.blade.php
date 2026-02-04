@extends('index')

@section('judul','Data Petugas')

@section('konten')
    <a href="/petugas/tambah" style="text-decoration: none;"><button class="btn bg-success px-4 text-white my-4">Tambah</button></a>
    <table class="table table-striped align-middle">
        <thead class="table-success">
            <tr style="height: 40px; font-size: 14px;">
                <th>ID</th>
                <th>NIP</th>
                <th>Nama Petugas</th>
                <th>No HP</th>
                <th style=" width: 150px;">Aksi</th>
            </tr>
        </thead>
        @foreach ($datapetugas as $s)
        <tbody>
            <tr style="height: 40px; font-size: 14px;">
                <th style="font-weight:400">{{ $s -> idpetugas }}</th>
                <th style="font-weight:400">{{ $s -> nip }}</th>
                <th style="font-weight:400">{{ $s -> namapetugas }}</th>
                <th style="font-weight:400">{{ $s -> hppetugas }}</th>
                <th style="font-weight:400;">
                    <a href="/petugas/edit/{{ $s -> idpetugas }}" style="text-decoration: none; font-size: 14px;" class="btn bg-success text-white">Edit</a>
                    <a href="/petugas/hapus/{{ $s -> idpetugas }}" style="text-decoration: none; font-size: 14px;" class="btn bg-danger text-white" onclick="return confirm('Yakin ingin menghapus data?')">Hapus</a>
                </th>
            </tr>
        </tbody>
        @endforeach
    </table>
@endsection