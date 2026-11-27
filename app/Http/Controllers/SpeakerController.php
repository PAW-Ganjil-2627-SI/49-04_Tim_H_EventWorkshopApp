<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Speaker;

class SpeakerController extends Controller
{
    // Menampilkan seluruh data speaker
    public function index()
    {
        $speakers = Speaker::all();

        return view('speakers.index', compact('speakers'));
    }

    // Menampilkan halaman tambah speaker
    public function create()
    {
        return view('speakers.create');
    }

    // Menyimpan data speaker ke database
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:speakers,email',
            'telepon' => 'nullable|string|max:255',
            'keahlian' => 'required|string|max:255',
            'institusi' => 'nullable|string|max:255',
            'portofolio' => 'nullable|string|max:255',
        ]);

        Speaker::create($request->all());

        return redirect()->route('speakers.index')
            ->with('success', 'Data speaker berhasil ditambahkan!');
    }

    // Menampilkan detail speaker
    public function show(string $id)
    {
        $speaker = Speaker::findOrFail($id);

        return view('speakers.show', compact('speaker'));
    }

    // Menampilkan halaman edit speaker
    public function edit(string $id)
    {
        $speaker = Speaker::findOrFail($id);

        return view('speakers.edit', compact('speaker'));
    }

    // Memperbarui data speaker
    public function update(Request $request, string $id)
    {
        $speaker = Speaker::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:speakers,email,' . $speaker->id,
            'telepon' => 'nullable|string|max:255',
            'keahlian' => 'required|string|max:255',
            'institusi' => 'nullable|string|max:255',
            'portofolio' => 'nullable|string|max:255',
        ]);

        $speaker->update($request->all());

        return redirect()->route('speakers.index')
            ->with('success', 'Data speaker berhasil diperbarui!');
    }

    // Menghapus data speaker
    public function destroy(string $id)
    {
        $speaker = Speaker::findOrFail($id);
        $speaker->delete();

        return redirect()->route('speakers.index')
            ->with('success', 'Data speaker berhasil dihapus!');
    }
}
