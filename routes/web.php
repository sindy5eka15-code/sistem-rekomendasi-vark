
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\MahasiswaController;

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

    // Menampilkan halaman hasil
    return view('kuesioner.hasil', compact('skor', 'hasil'));

})->name('kuesioner.proses');
