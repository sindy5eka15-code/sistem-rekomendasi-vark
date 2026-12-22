
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Materi Belajar {{ $materi['nama'] }}</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f2fc;
            padding: 30px;
        }

        .container {
            max-width: 750px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
        }

        h1, h2 {
            color: #5143a5;
        }

        .materi {
            background: #f8f7fc;
            padding: 20px;
            border-radius: 10px;
            margin-top: 20px;
        }

        li {
            margin-bottom: 15px;
        }

        a {
            display: inline-block;
            background: #5143a5;
            color: white;
            padding: 12px 25px;
            text-decoration: none;
            border-radius: 7px;
            margin-top: 20px;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Materi Belajar {{ $materi['nama'] }}</h1>

    <p>{{ $materi['deskripsi'] }}</p>

    <div class="materi">

        <h2>Daftar Materi Pembelajaran</h2>

        <ul>
            @foreach ($materi['materi'] as $item)
                <li>{{ $item }}</li>
            @endforeach
        </ul>

    </div>

    <a href="{{ route('home') }}">Kembali ke Beranda</a>

</div>

</body>
</html>
