
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Gaya Belajar</title>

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
            text-align: center;
        }

        h1, h2 {
            color: #5143a5;
        }

        .hasil {
            background: #eeeafd;
            padding: 20px;
            border-radius: 10px;
            margin: 20px 0;
        }

        .skor {
            text-align: left;
            margin: 20px auto;
        }

        .rekomendasi {
            background: #f8f7fc;
            padding: 20px;
            border-radius: 10px;
            margin: 20px 0;
            text-align: left;
        }

        .rekomendasi h3 {
            color: #5143a5;
        }

        .rekomendasi li {
            margin-bottom: 10px;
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

        a:hover {
            background: #392d80;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Hasil Identifikasi Gaya Belajar</h1>

    <p>Berdasarkan jawaban kuesioner kamu, diperoleh hasil:</p>

    <div class="hasil">

        @foreach ($hasil as $kategori)

            @if ($kategori == 'V')
                <h2>Visual</h2>
                <p>Memiliki preferensi belajar melalui gambar, diagram, dan ilustrasi.</p>

            @elseif ($kategori == 'A')
                <h2>Aural</h2>
                <p>Memiliki preferensi belajar melalui penjelasan lisan dan diskusi.</p>

            @elseif ($kategori == 'R')
                <h2>Read/Write</h2>
                <p>Memiliki preferensi belajar melalui bacaan dan catatan tertulis.</p>

            @elseif ($kategori == 'K')
                <h2>Kinesthetic</h2>
                <p>Memiliki preferensi belajar melalui praktik dan pengalaman langsung.</p>
            @endif

        @endforeach

        @if (count($hasil) > 1)
            <p><b>Gaya belajar multimodal</b></p>
        @endif

    </div>

    <h3>Rincian Skor</h3>

    <div class="skor">

        @foreach ($skor as $kategori => $nilai)
            <p>
                {{ $kategori }} :
                <b>{{ $nilai }}</b>
            </p>
        @endforeach

    </div>

    <h2>Rekomendasi Materi Belajar</h2>

    @php
        $rekomendasi = [
            'V' => [
                'nama' => 'Visual',
                'materi' => [
                    'Materi pembelajaran menggunakan gambar dan ilustrasi.',
                    'Materi dalam bentuk diagram dan peta konsep.',
                    'Video pembelajaran dengan tampilan visual.',
                    'Infografis untuk menjelaskan konsep pembelajaran.'
                ]
            ],

            'A' => [
                'nama' => 'Aural',
                'materi' => [
                    'Materi pembelajaran dalam bentuk audio.',
                    'Video pembelajaran dengan penjelasan lisan.',
                    'Rekaman penjelasan materi.',
                    'Materi melalui diskusi dan tanya jawab.'
                ]
            ],

            'R' => [
                'nama' => 'Read/Write',
                'materi' => [
                    'Materi pembelajaran dalam bentuk modul teks.',
                    'Buku dan artikel pembelajaran.',
                    'Ringkasan materi tertulis.',
                    'Dokumen pembelajaran dan catatan.'
                ]
            ],

            'K' => [
                'nama' => 'Kinesthetic',
                'materi' => [
                    'Materi pembelajaran berbasis praktik langsung.',
                    'Tutorial dan demonstrasi penggunaan aplikasi.',
                    'Latihan soal dan studi kasus.',
                    'Proyek atau simulasi pembelajaran.'
                ]
            ]
        ];
    @endphp

    @foreach ($hasil as $kategori)

        <div class="rekomendasi">

            <h3>
                Rekomendasi untuk gaya belajar
                {{ $rekomendasi[$kategori]['nama'] }}
            </h3>

            <ul>
                @foreach ($rekomendasi[$kategori]['materi'] as $materi)
                    <li>{{ $materi }}</li>
                @endforeach
            </ul>

        </div>

    @endforeach

    <a href="{{ route('home') }}">Kembali ke Beranda</a>

</div>

</body>
</html>
