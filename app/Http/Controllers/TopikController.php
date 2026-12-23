<?php

namespace App\Http\Controllers;

use App\Http\Requests\TopikRequest;
use App\Models\Materi;
use App\Models\Topik;

class TopikController extends Controller
{
    public function index()
    {
        return view('topik.index', ['topiks' => Topik::orderBy('nama')->get()]);
    }

    public function store(TopikRequest $request)
    {
        Topik::create($request->validated());

        return back()->with('sukses', 'Topik berhasil ditambahkan.');
    }

    public function update(TopikRequest $request, Topik $topik)
    {
        // Materi yang memakai nama lama ikut diganti
        Materi::where('topik', $topik->nama)->update(['topik' => $request->validated('nama')]);
        $topik->update($request->validated());

        return back()->with('sukses', 'Topik berhasil diubah.');
    }

    public function destroy(Topik $topik)
    {
        if (Materi::where('topik', $topik->nama)->exists()) {
            return back()->with('sukses', 'Topik tidak bisa dihapus karena masih dipakai materi.');
        }

        $topik->delete();

        return back()->with('sukses', 'Topik berhasil dihapus.');
    }
}