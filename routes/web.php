<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\MateriController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RiwayatController;
use App\Http\Controllers\TopikController;
use App\Models\HasilKuesioner;
use App\Services\RekomendasiService;
use Spatie\Permission\Middleware\RoleMiddleware;

// Halaman Welcome
Route::get('/', function () {
    return view('welcome');
});

// Halaman Halo
Route::get('/halo', function () {
    return 'Halo Laravel!';
});

// Halaman Mahasiswa
Route::get('/mahasiswa', [MahasiswaController::class, 'index']);

// Halaman Home
Route::get('/home', function () {
    return view('home');
})->name('home');

// Halaman Kuesioner
Route::get('/kuesioner', function () {
    return view('kuesioner.index');
})->name('kuesioner.index');

// Proses Jawaban Kuesioner VARK 16 Pertanyaan
Route::post('/kuesioner/proses', function (Request $request) {

    // Validasi jawaban
    $request->validate([
        'jawaban' => 'required|array|size:16',
        'jawaban.*' => 'required|array|min:1',
        'jawaban.*.*' => 'required|in:V,A,R,K',
    ]);

    // Inisialisasi skor
    $skor = [
        'V' => 0,
        'A' => 0,
        'R' => 0,
        'K' => 0,
    ];

    // Menghitung skor setiap gaya belajar
    foreach ($request->jawaban as $pilihan) {
        foreach ($pilihan as $kategori) {
            $skor[$kategori]++;
        }
    }

    // Menentukan skor tertinggi
    $maksimal = max($skor);

    // Menentukan gaya belajar dominan
    $hasil = array_keys(
        array_filter($skor, function ($nilai) use ($maksimal) {
            return $nilai == $maksimal;
        })
    );

    // Rekomendasi materi dengan Cosine Similarity
    $materis = (new RekomendasiService())->hitung($skor);

    // Simpan riwayat hasil
    HasilKuesioner::create([
        'v' => $skor['V'],
        'a' => $skor['A'],
        'r' => $skor['R'],
        'k' => $skor['K'],
        'hasil' => implode(', ', $hasil),
    ]);

    // Menampilkan halaman hasil
    return view('kuesioner.hasil', compact('skor', 'hasil', 'materis'));

})->name('kuesioner.proses');


// ========================================
// HALAMAN DETAIL MATERI BELAJAR VARK
// ========================================

Route::get('/materi/{kategori}', function ($kategori) {

    $materi = [

        // Materi Visual
        'visual' => [
            'nama' => 'Visual',
            'deskripsi' => 'Belajar melalui gambar, diagram, warna, dan ilustrasi.',
            'daftar' => [
                'Pengertian dan konsep dasar materi',
                'Memahami materi melalui diagram',
                'Membuat peta konsep pembelajaran',
                'Menggunakan infografis untuk memahami informasi',
            ],
        ],

        // Materi Aural
        'aural' => [
            'nama' => 'Aural',
            'deskripsi' => 'Belajar melalui pendengaran, penjelasan lisan, dan diskusi.',
            'daftar' => [
                'Mendengarkan penjelasan materi',
                'Mengikuti diskusi pembelajaran',
                'Mendengarkan rekaman pembelajaran',
                'Menjelaskan kembali materi secara lisan',
            ],
        ],

        // Materi Read/Write
        'read-write' => [
            'nama' => 'Read/Write',
            'deskripsi' => 'Belajar melalui membaca dan menulis informasi.',
            'daftar' => [
                'Membaca modul pembelajaran',
                'Membaca buku dan artikel',
                'Membuat rangkuman materi',
                'Menyusun catatan pembelajaran',
            ],
        ],

        // Materi Kinesthetic
        'kinesthetic' => [
            'nama' => 'Kinesthetic',
            'deskripsi' => 'Belajar melalui praktik dan pengalaman langsung.',
            'daftar' => [
                'Melakukan praktik langsung',
                'Mengerjakan latihan soal',
                'Mempelajari studi kasus',
                'Melakukan simulasi pembelajaran',
            ],
        ],

    ];

    // Memeriksa kategori materi
    if (!array_key_exists($kategori, $materi)) {
        abort(404);
    }

    // Menampilkan halaman detail materi
    return view('materi.detail', [
        'dataMateri' => $materi[$kategori]
    ]);

})->name('materi.detail');


// ========================================
// LOGIN
// ========================================

Route::get('/login', [AuthController::class, 'form'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// ========================================
// KHUSUS ADMIN
// ========================================

Route::middleware(['auth', RoleMiddleware::class . ':admin'])->group(function () {
    // Kelola materi (CRUD)
    Route::resource('kelola-materi', MateriController::class)
        ->parameters(['kelola-materi' => 'materi'])
        ->except('show');

    // Kelola topik (CRUD)
    Route::resource('kelola-topik', TopikController::class)
        ->parameters(['kelola-topik' => 'topik'])
        ->only(['index', 'store', 'update', 'destroy']);

    // Laporan riwayat dan ekspor CSV
    Route::get('/riwayat', [RiwayatController::class, 'index'])->name('riwayat.index');
    Route::get('/riwayat/ekspor', [RiwayatController::class, 'ekspor'])->name('riwayat.ekspor');
});

// Kelola format (khusus admin)
Route::resource('kelola-format', \App\Http\Controllers\FormatController::class)
    ->parameters(['kelola-format' => 'format'])
    ->only(['index', 'store', 'update', 'destroy'])
    ->middleware(['auth', RoleMiddleware::class . ':admin']);