<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Hasil</title>
    <style>
        body { font-family: Arial; background: #f4f2fd; padding: 30px; }
        .box { max-width: 800px; margin: auto; background: white; padding: 30px; border-radius: 12px; }
        h1 { color: #5142a6; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        a { color: #5142a6; }
    </style>
</head>
<body>
<div class="box">
    <h1>Riwayat Hasil Kuesioner</h1>
    <a href="{{ route('kelola-materi.index') }}">Kelola Materi</a>

    <table>
        <tr><th>Waktu (UTC)</th><th>V</th><th>A</th><th>R</th><th>K</th><th>Hasil</th></tr>
        @forelse ($riwayat as $item)
            <tr>
                <td>{{ $item->created_at->format('d-m-Y H:i') }}</td>
                <td>{{ $item->v }}</td>
                <td>{{ $item->a }}</td>
                <td>{{ $item->r }}</td>
                <td>{{ $item->k }}</td>
                <td>{{ $item->hasil }}</td>
            </tr>
        @empty
            <tr><td colspan="6">Belum ada riwayat.</td></tr>
        @endforelse
    </table>

    {{ $riwayat->links('pagination::simple-default') }}
</div>
</body>
</html>