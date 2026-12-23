<?php

namespace App\Http\Controllers;

use App\Models\Format;
use App\Models\Materi;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FormatController extends Controller
{
    public function index()
    {
        return view('format.index', ['formats' => Format::orderBy('nama')->get()]);
    }

    public function store(Request $request)
    {
        Format::create($request->validate(['nama' => ['required', 'max:50', 'unique:formats,nama']]));

        return back()->with('sukses', 'Format berhasil ditambahkan.');
    }

    public function update(Request $request, Format $format)
    {
        $data = $request->validate(['nama' => ['required', 'max:50', Rule::unique('formats')->ignore($format)]]);
        Materi::where('format', $format->nama)->update(['format' => $data['nama']]);
        $format->update($data);

        return back()->with('sukses', 'Format berhasil diubah.');
    }

    public function destroy(Format $format)
    {
        if (Materi::where('format', $format->nama)->exists()) {
            return back()->with('sukses', 'Format tidak bisa dihapus karena masih dipakai materi.');
        }

        $format->delete();

        return back()->with('sukses', 'Format berhasil dihapus.');
    }
}