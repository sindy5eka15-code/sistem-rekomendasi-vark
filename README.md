# Sistem Rekomendasi Materi Belajar VARK

Aplikasi web untuk mengenali gaya belajar (Visual, Aural, Read/Write, Kinesthetic) lewat kuesioner 16 soal, lalu merekomendasikan materi.

**Pengembang:** Sindy Eka Fatmawati (K3523070), Pendidikan Teknik Informatika dan Komputer, FKIP UNS. Proyek individu.

Akun GitHub `dinisayadini345-ctrl` dan `sindy5eka15-code` adalah milik Sindy Eka Fatmawati.

## Fitur
- Kuesioner VARK dan perhitungan skor (jawaban boleh lebih dari satu)
- Rekomendasi materi dengan Cosine Similarity
- CRUD materi, pencarian, dan validasi
- CRUD topik dan format materi
- Login admin dengan role (Spatie Laravel Permission)
- Laporan riwayat hasil dengan filter dan ekspor CSV

## Teknologi
Laravel, PHP 8.4, MySQL, Blade, Spatie Laravel Permission, Laragon, Git/SourceTree (Gitflow).

## Cara menjalankan
1. Clone repositori, lalu jalankan `composer install`.
2. Salin `.env.example` menjadi `.env`, lalu `php artisan key:generate`.
3. Di `.env`, atur `DB_CONNECTION=mysql`, `DB_DATABASE=my_app_db`, username, dan password MySQL.
4. Tambahkan `ADMIN_PASSWORD=kata_sandi_pilihanmu` di `.env`.
5. `php artisan migrate`
6. `php artisan db:seed --class=AdminSeeder` (email admin: `admin@vark.test`)
7. `php -S 127.0.0.1:8081 -t public`
8. Login sebagai admin, lalu isi materi di `/kelola-materi`.

## Halaman
| Alamat | Keterangan |
|---|---|
| `/home` | Beranda |
| `/kuesioner` | Kuesioner |
| `/login` | Login admin |
| `/kelola-materi` | Kelola materi (admin) |
| `/kelola-topik` | Kelola topik (admin) |
| `/kelola-format` | Kelola format (admin) |
| `/riwayat` | Laporan riwayat hasil (admin) |

## Cara hitung rekomendasi
Setiap materi punya satu gaya belajar. Kemiripan = skor gaya tersebut / panjang vektor skor (V, A, R, K).

## Belum tersedia
Registrasi mahasiswa, upload file, ekspor PDF, serta rekomendasi berdasarkan format, tingkat, dan topik.

## Alur Git
`main` (rilis), `develop` (integrasi), `feature/*` (tiap fitur).