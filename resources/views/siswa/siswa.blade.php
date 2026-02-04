@extends('index')

@section('judul','Data Siswa')

@section('konten')
    <a href="/siswa/tambah" style="text-decoration: none;"><button class="btn bg-success px-4 text-white my-4">Tambah</button></a>
    <table class="table table-striped align-middle">
        <thead class="table-success">
            <tr style="height: 40px; font-size: 14px;">
                <th>ID</th>
                <th>NIS</th>
                <th>Nama</th>
                <th>Kelas</th>
                <th>Alamat</th>
                <th>HP</th>
                <th style=" width: 150px;">Aksi</th>
            </tr>
        </thead>
        @foreach ($datasiswa as $s)
        <tbody>
            <tr style="height: 40px; font-size: 14px;">
                <th style="font-weight:400">{{ $s -> idsiswa }}</th>
                <th style="font-weight:400">{{ $s -> nis }}</th>
                <th style="font-weight:400">{{ $s -> nama }}</th>
                <th style="font-weight:400">{{ $s -> kelas }}</th>
                <th style="font-weight:400">{{ $s -> alamat }}</th>
                <th style="font-weight:400">{{ $s -> hp }}</th>
                <th style="font-weight:400;">
                    <a href="/siswa/edit/{{ $s -> idsiswa }}" style="text-decoration: none; font-size: 14px;" class="btn bg-success text-white">Edit</a>
                    <a href="/siswa/hapus/{{ $s -> idsiswa }}" style="text-decoration: none; font-size: 14px;" class="btn bg-danger text-white" onclick="return confirm('Yakin ingin menghapus data?')">Hapus</a>
                </th>
            </tr>
        </tbody>
        @endforeach
    </table>
@endsection