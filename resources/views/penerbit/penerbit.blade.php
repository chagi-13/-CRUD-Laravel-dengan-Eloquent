@extends('index')

@section('judul','Data Penerbit')

@section('konten')
    <a href="/penerbit/tambah"  style="text-decoration: none;"><button class="btn bg-success px-4 text-white my-4">Tambah</button></a>
    <table class="table table-striped align-middle">
        <thead class="table-success">
            <tr style="height: 40px; font-size: 14px;">
                <th>ID</th>
                <th>Nama Penerbit</th>
                <th>Kota</th>
                <th>ISBN</th>
                <th style=" width: 150px;">Aksi</th>
            </tr>
        </thead>
        @foreach ($datapenerbit as $s)
        <tbody>
            <tr style="height: 40px; font-size: 14px;">
                <th style="font-weight:400">{{ $s -> idpenerbit }}</th>
                <th style="font-weight:400">{{ $s -> namapenerbit }}</th>
                <th style="font-weight:400">{{ $s -> kota }}</th>
                <th style="font-weight:400">{{ $s -> isbn }}</th>
                <th style="font-weight:400;">
                    <a href="/penerbit/edit/{{ $s -> idpenerbit }}" style="text-decoration: none; font-size: 14px;" class="btn bg-success text-white">Edit</a>
                    <a href="/penerbit/hapus/{{ $s -> idpenerbit }}" style="text-decoration: none; font-size: 14px;" class="btn bg-danger text-white" onclick="return confirm('Yakin ingin menghapus data?')">Hapus</a>
                </th>
            </tr>
        </tbody>
        @endforeach
    </table>
@endsection