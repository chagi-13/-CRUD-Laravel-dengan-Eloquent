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
                Form Tambah Pinjam
            </div>

            <div class="card-body px-4">
                <form action="/pinjam/tambahaksi" method="post">
                    {{ csrf_field() }}

                    <div class="mb-3">
                        <label class="form-label">Nama Siswa</label>
                        <select name="idsiswa" class="form-control" required>
                            <option value="">--Pilih Siswa--</option>
                            @foreach ($datasiswa as $p)
                                <option value="{{ $p -> idsiswa }}">{{ $p -> nama }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama Petugas</label>
                        <select name="idpetugas" class="form-control" required>
                            <option value="">--Pilih Petugas--</option>
                            @foreach ($datapetugas as $p)
                                <option value="{{ $p -> idpetugas }}">{{ $p -> namapetugas }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Buku</label>

                        <div id="buku-container">
                            <div class="buku-item d-flex mb-2">
                                <select name="buku[]" class="form-control me-2" required>
                                    <option value="">-- Pilih Buku --</option>
                                    @foreach ($databuku as $b)
                                        <option value="{{ $b->idbuku }}">
                                            {{ $b->judul }}
                                        </option>
                                    @endforeach
                                </select>

                                <button type="button" class="btn btn-outline-success"
                                    onclick="tambahBuku()">Tambah Buku</button>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Waktu Pinjam</label>
                        <input type="datetime-local" name="waktupinjam" id="waktupinjam" class="form-control" readonly>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="/pinjam" class="btn btn-secondary">Kembali</a>
                        <button type="submit" class="btn btn-success">Simpan Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
<script>
    const input = document.getElementById('waktupinjam');
    const now = new Date();

    // harus diubah ke format 'YYYY-MM-DDTHH:MM'
    const year = now.getFullYear();
    const month = String(now.getMonth() + 1).padStart(2, '0'); // +1 karena bulan dimulai dari 0
    const day = String(now.getDate()).padStart(2, '0');
    const hours = String(now.getHours()).padStart(2, '0');
    const minutes = String(now.getMinutes()).padStart(2, '0');

    input.value = `${year}-${month}-${day}T${hours}:${minutes}`;

    function tambahBuku() {
        let container = document.getElementById("buku-container");

        let div = document.createElement("div");
        div.className = "buku-item d-flex align-items-center mb-2";

        let select = container.querySelector("select").cloneNode(true);
        select.classList.add("me-2");
        select.value = "";

        let btnHapus = document.createElement("button");
        btnHapus.type = "button";
        btnHapus.className = "btn btn-outline-danger btn-sm";
        btnHapus.innerHTML = "Hapus";
        btnHapus.onclick = function () {
            div.remove();
        };

        div.appendChild(select);
        div.appendChild(btnHapus);
        container.appendChild(div);
    }
</script>