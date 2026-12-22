<?php

namespace App\Services;

use App\Models\Materi;

class RekomendasiService
{
    public function hitung(array $skor, int $jumlah = 5)
    {
        $kode = ['Visual' => 'V', 'Aural' => 'A', 'Read/Write' => 'R', 'Kinesthetic' => 'K'];
        $panjangProfil = sqrt(array_sum(array_map(fn ($n) => $n * $n, $skor)));

        return Materi::all()
            ->map(function ($materi) use ($skor, $kode, $panjangProfil) {
                // Vektor materi bernilai 1 pada gaya belajarnya, 0 pada yang lain,
                // sehingga cosine = skor gaya tersebut / panjang vektor profil
                $nilai = $skor[$kode[$materi->gaya_belajar] ?? ''] ?? 0;
                $materi->kemiripan = $panjangProfil > 0 ? $nilai / $panjangProfil : 0;

                return $materi;
            })
            ->where('kemiripan', '>', 0)
            ->sortByDesc('kemiripan')
            ->take($jumlah);
    }
}