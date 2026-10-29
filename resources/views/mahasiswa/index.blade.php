<h1>Daftar Mahasiswa</h1>

<ul>
    @foreach($mahasiswa as $mhs)
        <li>{{ $mhs->nama }}</li>
    @endforeach
</ul>