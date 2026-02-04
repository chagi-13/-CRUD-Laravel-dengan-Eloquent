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
                Form Tambah Buku
            </div>

            <div class="card-body px-4">
                <form action="/buku/tambahaksi" method="post">
                    {{ csrf_field() }}

                    <div class="mb-3">
                        <label class="form-label">Kode Buku</label>
                        <input type="text" name="kodebuku" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Judul</label>
                        <input type="text" name="judul" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Stok</label>
                        <input type="text" name="stok" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama Penerbit</label>
                        <select name="idpenerbit" class="form-control" required>
                            <option value="">--Pilih Penerbit--</option>
                            @foreach ($datapenerbit as $p)
                                <option value="{{ $p -> idpenerbit }}">{{ $p -> namapenerbit }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama Penulis</label>
                        <select name="idpenulis" class="form-control" required>
                            <option value="">--Pilih Penulis--</option>
                            @foreach ($datapenulis as $p)
                                <option value="{{ $p -> idpenulis }}">{{ $p -> namapenulis }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="/buku" class="btn btn-secondary">Kembali</a>
                        <button type="submit" class="btn btn-success">Simpan Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>