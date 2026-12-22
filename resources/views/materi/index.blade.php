<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Materi</title>
    <style>
        body { font-family: Arial; background: #f4f2fd; padding: 30px; }
        .box { max-width: 900px; margin: auto; background: white; padding: 30px; border-radius: 12px; }
        h1 { color: #5142a6; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        a, button { color: #5142a6; cursor: pointer; }
    </style>
</head>
<body>
<div class="box">
    <h1>Kelola Materi</h1>

    <form action="{{ route('logout') }}" method="POST" style="text-align: right">
        @csrf
        <button>Logout</button>
    </form>

    @if (session('sukses'))
        <p style="color: green">{{ session('sukses') }}</p>
    @endif

    <a href="{{ route('kelola-materi.create') }}">+ Tambah Materi</a>

    <form method="GET" style="margin-top: 15px">
        <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari judul">
        <button>Cari</button>
    </form>

    <table>
        <tr><th>Judul</th><th>Gaya</th><th>Format</th><th>Tingkat</th><th>Topik</th><th>Aksi</th></tr>
        @forelse ($materis as $item)
            <tr>
                <td>{{ $item->judul }}</td>
                <td>{{ $item->gaya_belajar }}</td>
                <td>{{ $item->format }}</td>
                <td>{{ $item->tingkat }}</td>
                <td>{{ $item->topik }}</td>
                <td>
                    <a href="{{ route('kelola-materi.edit', $item) }}">Ubah</a>
                    <form action="{{ route('kelola-materi.destroy', $item) }}" method="POST"
                          style="display: inline" onsubmit="return confirm('Hapus materi ini?')">
                        @csrf
                        @method('DELETE')
                        <button>Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="6">Belum ada materi.</td></tr>
        @endforelse
    </table>

    {{ $materis->links('pagination::simple-default') }}
</div>
</body>
</html>