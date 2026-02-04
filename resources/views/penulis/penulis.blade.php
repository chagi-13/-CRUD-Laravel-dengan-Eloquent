@extends('index')

@section('judul','Data Penulis')

@section('konten')

    <a href="/penulis/tambah" style="text-decoration: none;"><button class="btn bg-success px-4 text-white my-4">Tambah</button></a>
    <table class="table table-striped align-middle">
        <thead class="table-success">
            <tr style="height: 40px; font-size: 14px;">
                <th>ID</th>
                <th>Nama Penulis</th>
                <th style=" width: 150px;">Aksi</th>
            </tr>
        </thead>
        @foreach ($datapenulis as $s)
        <tbody>
            <tr style="height: 40px; font-size: 14px;">
                <th style="font-weight:400">{{ $s -> idpenulis }}</th>
                <th style="font-weight:400">{{ $s -> namapenulis }}</th>
                <th style="font-weight:400;">
                    <a href="/penulis/edit/{{ $s -> idpenulis }}" style="text-decoration: none; font-size: 14px;" class="btn bg-success text-white">Edit</a>
                    <a href="/penulis/hapus/{{ $s -> idpenulis }}" style="text-decoration: none; font-size: 14px;" class="btn bg-danger text-white" onclick="return confirm('Yakin ingin menghapus data?')">Hapus</a>
                </th>
            </tr>
        </tbody>
        @endforeach
    </table>

@endsection