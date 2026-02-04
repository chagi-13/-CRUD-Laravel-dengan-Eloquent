<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <p>
        {{ $var_nama }}
    </p>
    <ul>
        @foreach ( $var_hobi as $item)
            <li>{{ $item }}</li>
        @endforeach
    </ul>
</body>
</html>