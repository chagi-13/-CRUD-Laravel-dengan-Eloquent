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
                Form Edit Pinjam
            </div>

            <div class="card-body px-4">
                <form action="/pinjam/editaksi" method="post"> 
                    {{ csrf_field() }} 

                    <input type="hidden" name="idpinjamdetail" value="{{ $datadetail->idpinjamdetail }}">
                    <input type="hidden" name="idpinjam" value="{{ $datadetail->pinjam->idpinjam }}">
                    
                    <div class="mb-3">
                        <label class="form-label">Nama Siswa</label>
                        <select name="idsiswa" class="form-control" required>
                            <option value="">--Pilih Siswa--</option>
                            @foreach ($datasiswa as $p)
                                <option value="{{ $p->idsiswa }}"
                                    {{ old('idsiswa', optional($datadetail->pinjam)->idsiswa) == $p->idsiswa ? 'selected' : '' }}>
                                    {{ $p->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama Petugas</label>
                        <select name="idpetugas" class="form-control" required>
                            <option value="">--Pilih Petugas--</option>
                            @foreach ($datapetugas as $p)
                                <option value="{{ $p -> idpetugas }}" 
                                    {{ old('idpetugas', $datadetail -> pinjam -> idpetugas) == $p -> idpetugas ? 'selected' : '' }}>
                                    {{ $p -> namapetugas }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Judul Buku</label>
                        <select name="idbuku" class="form-control" required>
                            <option value="">-- Pilih Buku --</option>

                            @foreach ($databuku as $b)
                                <option value="{{ $b->idbuku }}"
                                    {{ old('idbuku', $datadetail -> idbuku) == $b -> idbuku ? 'selected' : '' }}>
                                    {{ $b -> judul }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="/pinjam" class="btn btn-secondary">Kembali</a>
                        <button type="submit" class="btn btn-success">Edit Data</button>
                    </div> 
                </form> 
            </div>
        </div>
    </div>
</body>
</html>