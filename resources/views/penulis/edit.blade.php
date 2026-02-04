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
                Form Edit Penulis
            </div>

            <div class="card-body px-4">
                @foreach ($datapenulis as $s)
                    <form action="/penulis/editaksi" method="post"> 
                        {{ csrf_field() }} 
                        <input type="hidden" name="id" value="{{ $s -> idpenulis }}">
                        
                        <div class="mb-3">
                            <label class="form-label">Nama Penulis</label>
                            <input type="text" name="namapenulis" value="{{ $s -> namapenulis }}" class="form-control" required>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="/penulis" class="btn btn-secondary">Kembali</a>
                            <button type="submit" class="btn btn-success">Edit Data</button>
                        </div> 
                    </form> 
                @endforeach
            </div>
        </div>
    </div>
</body>
</html>