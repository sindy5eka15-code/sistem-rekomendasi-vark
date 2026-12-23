<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Format</title>
    <style>
        body { font-family: Arial; background: #f4f2fd; padding: 30px; }
        .box { max-width: 600px; margin: auto; background: white; padding: 30px; border-radius: 12px; }
        h1, a { color: #5142a6; }
        input { padding: 6px; }
        form { display: inline; }
        .baris { border-bottom: 1px solid #ddd; padding: 10px 0; }
    </style>
</head>
<body>
<div class="box">
    <h1>Kelola Format</h1>
    <a href="{{ route('kelola-materi.index') }}">Kelola Materi</a>

    @if (session('sukses'))
        <p>{{ session('sukses') }}</p>
    @endif
    @foreach ($errors->all() as $error)
        <p style="color: red">{{ $error }}</p>
    @endforeach

    <p>
        <form method="POST" action="{{ route('kelola-format.store') }}">
            @csrf
            <input type="text" name="nama" placeholder="Format baru">
            <button>Tambah</button>
        </form>
    </p>

    @foreach ($formats as $format)
        <div class="baris">
            <form method="POST" action="{{ route('kelola-format.update', $format) }}">
                @csrf
                @method('PUT')
                <input type="text" name="nama" value="{{ $format->nama }}">
                <button>Ubah</button>
            </form>
            <form method="POST" action="{{ route('kelola-format.destroy', $format) }}"
                  onsubmit="return confirm('Hapus format ini?')">
                @csrf
                @method('DELETE')
                <button>Hapus</button>
            </form>
        </div>
    @endforeach
</div>
</body>
</html>