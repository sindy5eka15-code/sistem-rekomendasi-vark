
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kuesioner Gaya Belajar VARK</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f2fc;
            margin: 0;
            padding: 30px;
            color: #333;
        }

        .container {
            max-width: 800px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
        }

        h1 {
            color: #5143a5;
            text-align: center;
        }

        .question {
            padding: 18px;
            margin-bottom: 15px;
            background: #f8f7fc;
            border-radius: 8px;
        }

        .question p {
            font-weight: bold;
        }

        label {
            display: block;
            margin: 9px 0;
            cursor: pointer;
        }

        input {
            margin-right: 8px;
        }

        button {
            background: #5143a5;
            color: white;
            padding: 13px 25px;
            border: none;
            border-radius: 7px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background: #392e83;
        }

        .info {
            background: #eeeafd;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
    </style>
</head>

<body>

@php
$pertanyaan = [

1 => [
    'Saat mencari informasi di internet, saya lebih suka:',
    ['V' => 'Melihat gambar, diagram, atau ilustrasi.',
     'A' => 'Mendengarkan penjelasan atau audio.',
     'R' => 'Membaca artikel dan penjelasan tertulis.',
     'K' => 'Mencoba langsung informasi yang ditemukan.']
],

2 => [
    'Ketika kesulitan merakit suatu barang, saya akan:',
    ['V' => 'Melihat gambar petunjuk perakitan.',
     'A' => 'Mendengarkan seseorang menjelaskan langkahnya.',
     'R' => 'Membaca buku panduan secara terperinci.',
     'K' => 'Mencoba merakitnya secara langsung.']
],

3 => [
    'Ketika ingin mempelajari proyek baru, saya lebih suka:',
    ['V' => 'Melihat contoh gambar hasil proyek.',
     'A' => 'Mendengarkan penjelasan dari orang lain.',
     'R' => 'Membaca panduan atau dokumentasi.',
     'K' => 'Langsung mencoba mengerjakan proyek.']
],

4 => [
    'Untuk memastikan suatu gerakan atau latihan dilakukan dengan benar, saya:',
    ['V' => 'Melihat gambar atau ilustrasi gerakan.',
     'A' => 'Mendengarkan instruksi gerakan.',
     'R' => 'Membaca petunjuk langkah-langkahnya.',
     'K' => 'Mempraktikkan gerakan tersebut sendiri.']
],

5 => [
    'Ketika mengikuti penjelasan seorang pengajar, saya lebih menyukai:',
    ['V' => 'Diagram, gambar, dan tampilan visual.',
     'A' => 'Penjelasan lisan dan diskusi.',
     'R' => 'Catatan dan materi tertulis.',
     'K' => 'Demonstrasi dan praktik langsung.']
],

6 => [
    'Ketika menerima hasil tes atau penilaian, saya lebih suka:',
    ['V' => 'Melihat grafik atau diagram hasil penilaian.',
     'A' => 'Mendengarkan penjelasan mengenai hasilnya.',
     'R' => 'Membaca komentar dan catatan tertulis.',
     'K' => 'Mendapatkan contoh agar bisa memperbaiki kesalahan.']
],

7 => [
    'Saat memilih bidang studi atau karier, saya mempertimbangkan:',
    ['V' => 'Gambaran visual mengenai pekerjaan tersebut.',
     'A' => 'Cerita dan pengalaman orang yang bekerja di bidang itu.',
     'R' => 'Informasi tertulis mengenai bidang tersebut.',
     'K' => 'Kesempatan mencoba pekerjaan secara langsung.']
],

8 => [
    'Sebelum mengunjungi suatu tempat, saya lebih suka:',
    ['V' => 'Melihat foto, peta, dan ilustrasi tempat.',
     'A' => 'Mendengarkan rekomendasi orang lain.',
     'R' => 'Membaca informasi dan ulasan tempat.',
     'K' => 'Mencari pengalaman langsung melalui kunjungan.']
],

9 => [
    'Untuk belajar mengambil foto yang lebih baik, saya memilih:',
    ['V' => 'Melihat contoh foto yang bagus.',
     'A' => 'Mendengarkan penjelasan fotografer.',
     'R' => 'Membaca panduan fotografi.',
     'K' => 'Langsung berlatih mengambil foto.']
],

10 => [
    'Ketika menonton video tutorial, bagian yang paling membantu saya:',
    ['V' => 'Diagram, ilustrasi, dan tampilan visual.',
     'A' => 'Suara dan penjelasan narator.',
     'R' => 'Teks, catatan, dan keterangan tertulis.',
     'K' => 'Demonstrasi tindakan secara langsung.']
],

11 => [
    'Ketika mempertimbangkan pilihan keuangan atau tabungan, saya:',
    ['V' => 'Melihat grafik perbandingan keuangan.',
     'A' => 'Mendiskusikan pilihan dengan orang lain.',
     'R' => 'Membaca informasi dan rincian tertulis.',
     'K' => 'Mencoba simulasi perhitungan keuangan.']
],

12 => [
    'Sebelum melakukan perjalanan, saya biasanya:',
    ['V' => 'Melihat peta dan foto lokasi tujuan.',
     'A' => 'Mendengarkan rekomendasi perjalanan.',
     'R' => 'Membaca panduan perjalanan.',
     'K' => 'Mencoba menyusun rencana perjalanan sendiri.']
],

13 => [
    'Ketika menyusun sejarah atau profil suatu daerah, saya lebih suka:',
    ['V' => 'Menggunakan foto, peta, dan diagram.',
     'A' => 'Mengumpulkan cerita melalui wawancara.',
     'R' => 'Membaca buku dan dokumen sejarah.',
     'K' => 'Mengunjungi lokasi dan mengamati langsung.']
],

14 => [
    'Ketika belajar menggunakan program komputer baru, saya:',
    ['V' => 'Melihat tangkapan layar dan ilustrasi.',
     'A' => 'Mendengarkan penjelasan penggunaan program.',
     'R' => 'Membaca panduan penggunaan program.',
     'K' => 'Langsung mencoba fitur-fitur program.']
],

15 => [
    'Ketika belajar permainan baru, saya lebih suka:',
    ['V' => 'Melihat gambar atau contoh permainan.',
     'A' => 'Mendengarkan penjelasan aturan permainan.',
     'R' => 'Membaca aturan permainan secara tertulis.',
     'K' => 'Langsung mencoba memainkan permainan.']
],

16 => [
    'Secara umum, cara belajar yang paling saya sukai adalah:',
    ['V' => 'Belajar melalui gambar dan diagram.',
     'A' => 'Belajar melalui penjelasan dan diskusi.',
     'R' => 'Belajar melalui bacaan dan catatan.',
     'K' => 'Belajar melalui praktik dan pengalaman.']
],

];
@endphp

<div class="container">

    <h1>Kuesioner Gaya Belajar VARK</h1>

    <p>
        Jawablah 16 pertanyaan berikut sesuai dengan kebiasaan
        belajar kamu.
    </p>

    <div class="info">
        <b>Petunjuk:</b>
        Pilih satu atau lebih jawaban yang paling sesuai dengan
        kebiasaan kamu pada setiap pertanyaan.
    </div>

    <form action="{{ route('kuesioner.proses') }}" method="POST">

        @csrf

        @foreach ($pertanyaan as $nomor => $data)

            <div class="question">

                <p>{{ $nomor }}. {{ $data[0] }}</p>

                @foreach ($data[1] as $kategori => $pilihan)

                    <label>
                        <input
                            type="checkbox"
                            name="jawaban[{{ $nomor }}][]"
                            value="{{ $kategori }}"
                        >
                        {{ $pilihan }}
                    </label>

                @endforeach

            </div>

        @endforeach

        <button type="submit">Kirim Jawaban</button>

    </form>

</div>

</body>
</html>
