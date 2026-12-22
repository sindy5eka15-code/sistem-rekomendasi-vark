<?php

namespace App\Http\Controllers;

use App\Http\Requests\MateriRequest;
use App\Models\Materi;
use Illuminate\Http\Request;

class MateriController extends Controller
{
    public function index(Request $request)
    {
        $materis = Materi::when($request->cari, function ($query, $cari) {
                $query->where('judul', 'like', "%{$cari}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('materi.index', compact('materis'));
    }

    public function create()
    {
        return view('materi.form', ['materi' => new Materi()]);
    }

    public function store(MateriRequest $request)
    {
        Materi::create($request->validated());

        return redirect()->route('kelola-materi.index')
            ->with('sukses', 'Materi berhasil ditambahkan.');
    }

    public function edit(Materi $materi)
    {
        return view('materi.form', compact('materi'));
    }

    public function update(MateriRequest $request, Materi $materi)
    {
        $materi->update($request->validated());

        return redirect()->route('kelola-materi.index')
            ->with('sukses', 'Materi berhasil diubah.');
    }

    public function destroy(Materi $materi)
    {
        $materi->delete();

        return redirect()->route('kelola-materi.index')
            ->with('sukses', 'Materi berhasil dihapus.');
    }
}