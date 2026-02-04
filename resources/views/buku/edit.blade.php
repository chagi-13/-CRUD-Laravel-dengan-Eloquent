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
                Form Edit Buku
            </div>

            <div class="card-body px-4">
                @foreach ($databuku as $s)
                    <form action="/buku/editaksi" method="post"> 
                        {{ csrf_field() }} 
                        <input type="hidden" name="id" value="{{ $s -> idbuku }}">
                        
                        <div class="mb-3">
                            <label class="form-label">Kode Buku</label>
                            <input type="text" name="kodebuku" value="{{ $s -> kodebuku }}" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Judul Buku</label>
                            <input type="text" name="judul" value="{{ $s -> judul }}" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Stok</label>
                            <input type="text" name="stok" value="{{ $s -> stok }}" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nama Penerbit</label>
                            <select name="idpenerbit" class="form-control" required>
                                <option value="">--Pilih Penerbit--</option>
                                @foreach ($datapenerbit as $p)
                                    <option value="{{ $p->idpenerbit }}"
                                        {{ old('idpenerbit', $s->idpenerbit) == $p->idpenerbit ? 'selected' : '' }}>
                                        {{ $p->namapenerbit }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nama Penulis</label>
                            <select name="idpenulis" class="form-control" required>
                                <option value="">--Pilih Penulis--</option>
                                @foreach ($datapenulis as $p)
                                    <option value="{{ $p -> idpenulis }}" 
                                        {{ old('idpenulis', $s -> idpenulis) == $p -> idpenulis ? 'selected' : '' }}>
                                        {{ $p -> namapenulis }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="/buku" class="btn btn-secondary">Kembali</a>
                            <button type="submit" class="btn btn-success">Edit Data</button>
                        </div> 
                    </form> 
                @endforeach
            </div>
        </div>
    </div>
</body>
</html>