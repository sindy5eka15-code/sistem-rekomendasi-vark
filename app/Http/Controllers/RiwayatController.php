<?php

namespace App\Http\Controllers;

use App\Models\HasilKuesioner;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class RiwayatController extends Controller
{
    private function saring(Request $request)
    {
        $request->validate([
            'gaya' => ['nullable', 'in:V,A,R,K'],
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date'],
        ]);

        return HasilKuesioner::query()
            ->when($request->gaya, fn ($q, $gaya) => $q->where('hasil', 'like', "%{$gaya}%"))
            ->when($request->dari, fn ($q, $tgl) => $q->where('created_at', '>=', Carbon::parse($tgl, 'Asia/Jakarta')->startOfDay()->utc()))
            ->when($request->sampai, fn ($q, $tgl) => $q->where('created_at', '<=', Carbon::parse($tgl, 'Asia/Jakarta')->endOfDay()->utc()))
            ->latest();
    }

    public function index(Request $request)
    {
        $riwayat = $this->saring($request)->paginate(10)->withQueryString();

        return view('riwayat.index', compact('riwayat'));
    }

    public function ekspor(Request $request)
    {
        $data = $this->saring($request)->get();

        return response()->streamDownload(function () use ($data) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Waktu (WIB)', 'V', 'A', 'R', 'K', 'Hasil']);
            foreach ($data as $d) {
                fputcsv($file, [$d->created_at->timezone('Asia/Jakarta')->format('d-m-Y H:i'), $d->v, $d->a, $d->r, $d->k, $d->hasil]);
            }
            fclose($file);
        }, 'riwayat-vark.csv');
    }
}