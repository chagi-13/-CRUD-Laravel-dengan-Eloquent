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
<body style="background: #D1E7DD">
    <div class="container my-5">
        <div class="card shadow-sm">
            <div class="card-header bg-success text-white">
                Form Edit Siswa
            </div>

            <div class="card-body px-4">
                @foreach ($datasiswa as $s)
                    <form action="/siswa/editaksi" method="post"> 
                        {{ csrf_field() }} 
                        <input type="hidden" name="id" value="{{ $s -> idsiswa }}">
                        
                        <div class="mb-3">
                            <label class="form-label">NIS</label>
                            <input type="text" name="nis" value="{{ $s -> nis }}" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nama</label>
                            <input type="text" name="nama" value="{{ $s -> nama }}" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Kelas</label>
                            <input type="text" name="kelas" value="{{ $s -> kelas }}" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Alamat</label>
                            <textarea name="alamat" class="form-control" rows="3" required>{{ $s -> alamat }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">HP</label>
                            <input type="number" name="hp" value="{{ $s -> hp }}" class="form-control" required>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="/siswa" class="btn btn-secondary">Kembali</a>
                            <button type="submit" class="btn btn-success">Edit Data</button>
                        </div> 
                    </form> 
                @endforeach
            </div>
        </div>
    </div>
</body>
</html>