<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    // Menampilkan seluruh data event
    public function index()
    {
        $events = Event::latest()->paginate(10);

        return view('admin.events.index', compact('events'));
    }

    // Menampilkan form tambah event
    public function create()
    {
        return view('admin.events.create');
    }

    // Menyimpan event baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_event' => 'required|string|max:150',
            'deskripsi' => 'nullable|string',
            'kategori' => 'required|in:Teknologi,Bisnis',
            'silabus' => 'nullable|string',
            'durasi_sesi' => 'required|integer|min:1',
        ]);

        Event::create($validated);

        return redirect()
            ->route('admin.events.index')
            ->with('success', 'Event berhasil ditambahkan.');
    }

    // Menampilkan detail event
    public function show(Event $event)
    {
        return view('admin.events.show', compact('event'));
    }

    // Menampilkan form edit event
    public function edit(Event $event)
    {
        return view('admin.events.edit', compact('event'));
    }

    // Memperbarui data event
    public function update(Request $request, Event $event)
    {
        $validated = $request->validate([
            'nama_event' => 'required|string|max:150',
            'deskripsi' => 'nullable|string',
            'kategori' => 'required|in:Teknologi,Bisnis',
            'silabus' => 'nullable|string',
            'durasi_sesi' => 'required|integer|min:1',
        ]);

        $event->update($validated);

        return redirect()
            ->route('admin.events.index')
            ->with('success', 'Event berhasil diperbarui.');
    }

    // Menghapus event
    public function destroy(Event $event)
    {
        $event->delete();

        return redirect()
            ->route('admin.events.index')
            ->with('success', 'Event berhasil dihapus.');
    }
}
