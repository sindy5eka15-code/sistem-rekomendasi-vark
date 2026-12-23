<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Materi</title>
    <style>
        body { font-family: Arial; background: #f4f2fd; padding: 30px; }
        .box { max-width: 600px; margin: auto; background: white; padding: 30px; border-radius: 12px; }
        h1 { color: #5142a6; }
        input, textarea, select { width: 100%; padding: 8px; margin: 5px 0 15px; box-sizing: border-box; }
        button { background: #5142a6; color: white; border: 0; padding: 10px 20px; border-radius: 6px; }
    </style>
</head>
<body>
<div class="box">
    <h1>{{ $materi->exists ? 'Ubah' : 'Tambah' }} Materi</h1>

    @foreach ($errors->all() as $error)
        <p style="color: red">{{ $error }}</p>
    @endforeach

    <form method="POST" action="{{ $materi->exists ? route('kelola-materi.update', $materi) : route('kelola-materi.store') }}">
        @csrf
        @if ($materi->exists)
            @method('PUT')
        @endif

        <label>Judul</label>
        <input type="text" name="judul" value="{{ old('judul', $materi->judul) }}">

        <label>Deskripsi</label>
        <textarea name="deskripsi">{{ old('deskripsi', $materi->deskripsi) }}</textarea>

        <label>Link materi (boleh kosong)</label>
        <input type="text" name="link_materi" value="{{ old('link_materi', $materi->link_materi) }}">

        @foreach ([
            'gaya_belajar' => ['Visual', 'Aural', 'Read/Write', 'Kinesthetic'],
            'format' => \App\Models\Format::orderBy('nama')->pluck('nama'),
            'tingkat' => ['pemula', 'menengah', 'lanjut'],
            'topik' => \App\Models\Topik::orderBy('nama')->pluck('nama'),
        ] as $nama => $pilihan)
            <label>{{ ucwords(str_replace('_', ' ', $nama)) }}</label>
            <select name="{{ $nama }}">
                @foreach ($pilihan as $nilai)
                    <option value="{{ $nilai }}" @selected(old($nama, $materi->$nama) == $nilai)>{{ $nilai }}</option>
                @endforeach
            </select>
        @endforeach

        <button>Simpan</button>
        <a href="{{ route('kelola-materi.index') }}">Batal</a>
    </form>
</div>
</body>
</html>