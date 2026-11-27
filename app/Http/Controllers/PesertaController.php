<?php

namespace App\Http\Controllers;

use App\Models\Peserta;
use Illuminate\Http\Request;

class PesertaController extends Controller
{
    // Menampilkan daftar peserta
    public function index(Request $request)
    {
        $query = Peserta::query();

        // Fitur pencarian peserta
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('instansi', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $peserta = $query->orderBy('id', 'desc')->get();

        return view('peserta.index', compact('peserta'));
    }

    // Menampilkan form tambah peserta
    public function create()
    {
        return view('peserta.create');
    }

    // Menyimpan data peserta baru
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'instansi' => 'required|string|max:100',
            'kontak' => 'required|string|max:20',
            'email' => 'required|email|max:100',
        ]);

        Peserta::create([
            'nama' => $request->nama,
            'instansi' => $request->instansi,
            'kontak' => $request->kontak,
            'email' => $request->email,
        ]);

        return redirect()
            ->route('peserta.index')
            ->with('success', 'Data peserta berhasil ditambahkan!');
    }

    // Menampilkan detail peserta
    public function show(Peserta $peserta)
    {
        return view('peserta.show', compact('peserta'));
    }

    // Menampilkan form edit peserta
    public function edit(Peserta $peserta)
    {
        return view('peserta.edit', compact('peserta'));
    }

    // Memperbarui data peserta
    public function update(Request $request, Peserta $peserta)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'instansi' => 'required|string|max:100',
            'kontak' => 'required|string|max:20',
            'email' => 'required|email|max:100',
        ]);

        $peserta->update([
            'nama' => $request->nama,
            'instansi' => $request->instansi,
            'kontak' => $request->kontak,
            'email' => $request->email,
        ]);

        return redirect()
            ->route('peserta.index')
            ->with('success', 'Data peserta berhasil diperbarui!');
    }

    // Menghapus data peserta
    public function destroy(Peserta $peserta)
    {
        $peserta->delete();

        return redirect()
            ->route('peserta.index')
            ->with('success', 'Data peserta berhasil dihapus!');
    }
}
