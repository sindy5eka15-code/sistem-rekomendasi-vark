
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sistem Rekomendasi Materi Belajar VARK</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f2fc;
            margin: 0;
            color: #333;
        }

        header {
            background: #5145a5;
            color: white;
            padding: 30px 20px;
            text-align: center;
        }

        header h1 {
            margin: 10px 0;
        }

        .container {
            max-width: 850px;
            margin: 55px auto;
            background: white;
            padding: 45px 30px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        .container h2 {
            color: #5145a5;
            margin-bottom: 20px;
        }

        .container p {
            line-height: 1.7;
            font-size: 16px;
        }

        .tombol {
            display: inline-block;
            background: #5145a5;
            color: white;
            padding: 14px 30px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 16px;
            font-weight: bold;
            margin-top: 20px;
            cursor: pointer;
            transition: 0.3s;
        }

        .tombol:hover {
            background: #392d80;
            transform: translateY(-2px);
        }

        footer {
            text-align: center;
            padding: 20px;
            color: #777;
            font-size: 13px;
        }
    </style>
</head>

<body>

    <header>
        <h1>Selamat Datang!</h1>
        <p>Sistem Rekomendasi Materi Belajar VARK</p>
    </header>

    <div class="container">

        <h2>Kenali Gaya Belajar Kamu</h2>

        <p>
            Temukan gaya belajar yang sesuai dengan dirimu
            melalui pendekatan VARK.
        </p>

        <p>
            Sistem ini membantu memberikan rekomendasi
            materi belajar berdasarkan gaya belajar.
        </p>

        <a href="/kuesioner" class="tombol">
            Mulai Identifikasi
        </a>

    </div>

    <footer>
        Sistem Rekomendasi Materi Belajar VARK
    </footer>

</body>
</html>
