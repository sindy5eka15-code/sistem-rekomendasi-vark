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
    <h1>Laporan Riwayat Hasil</h1>
    <p><a href="{{ route('kelola-materi.index') }}">Kelola Materi</a></p>

    <form method="GET">
        Gaya:
        <select name="gaya">
            <option value="">Semua</option>
            @foreach (['V' => 'Visual', 'A' => 'Aural', 'R' => 'Read/Write', 'K' => 'Kinesthetic'] as $kode => $nama)
                <option value="{{ $kode }}" @selected(request('gaya') == $kode)>{{ $nama }}</option>
            @endforeach
        </select>
        Dari: <input type="date" name="dari" value="{{ request('dari') }}">
        Sampai: <input type="date" name="sampai" value="{{ request('sampai') }}">
        <button>Filter</button>
    </form>

    <p><a href="{{ route('riwayat.ekspor', request()->query()) }}">Ekspor CSV</a></p>

    <table>
        <tr><th>Waktu (WIB)</th><th>V</th><th>A</th><th>R</th><th>K</th><th>Hasil</th></tr>
        @forelse ($riwayat as $item)
            <tr>
                <td>{{ $item->created_at->timezone('Asia/Jakarta')->format('d-m-Y H:i') }}</td>
                <td>{{ $item->v }}</td>
                <td>{{ $item->a }}</td>
                <td>{{ $item->r }}</td>
                <td>{{ $item->k }}</td>
                <td>{{ $item->hasil }}</td>
            </tr>
        @empty
            <tr><td colspan="6">Tidak ada data.</td></tr>
        @endforelse
    </table>

    {{ $riwayat->links('pagination::simple-default') }}
</div>
</body>
</html>