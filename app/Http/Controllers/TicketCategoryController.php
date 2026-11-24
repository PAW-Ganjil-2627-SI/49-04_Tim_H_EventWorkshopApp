<?php

namespace App\Http\Controllers;

use App\Models\TicketCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TicketCategoryController extends Controller
{
    // Menampilkan daftar kategori tiket
    public function index()
    {
        $categories = TicketCategory::latest()->get();

        foreach ($categories as $category) {
            $category->event = DB::table('events')
                ->where('id', $category->event_id)
                ->first();
        }

        return view('admin.ticket_categories.index', compact('categories'));
    }

    // Menampilkan form tambah kategori tiket
    public function create()
    {
        $events = DB::table('events')->get();

        // Data contoh sementara jika belum ada event
        if ($events->isEmpty()) {
            $events = collect([
                (object) [
                    'id' => 0,
                    'nama_event' => 'Contoh Event (Data Sementara)'
                ]
            ]);
        }

        return view('admin.ticket_categories.create', compact('events'));
    }

    // Menyimpan kategori tiket baru
    public function store(Request $request)
    {
        $request->validate([
            'event_id' => 'required|exists:events,id',
            'tipe_tiket' => 'required|string|max:100',
            'harga' => 'required|numeric|min:0',
            'kuota' => 'required|integer|min:1',
            'benefit' => 'nullable|string',
        ]);

        TicketCategory::create($request->only([
            'event_id',
            'tipe_tiket',
            'harga',
            'kuota',
            'benefit',
        ]));

        return redirect()
            ->route('admin.ticket-categories.index')
            ->with('success', 'Kategori tiket berhasil ditambahkan.');
    }

    // Menampilkan detail kategori tiket
    public function show(TicketCategory $ticket_category)
    {
        $ticket_category->event = DB::table('events')
            ->where('id', $ticket_category->event_id)
            ->first();

        return view('admin.ticket_categories.show', [
            'category' => $ticket_category
        ]);
    }

    // Menampilkan form edit kategori tiket
    public function edit(TicketCategory $ticket_category)
    {
        $events = DB::table('events')->get();

        if ($events->isEmpty()) {
            $events = collect([
                (object) [
                    'id' => 0,
                    'nama_event' => 'Contoh Event (Data Sementara)'
                ]
            ]);
        }

        return view('admin.ticket_categories.edit', [
            'category' => $ticket_category,
            'events' => $events
        ]);
    }

    // Memperbarui kategori tiket
    public function update(Request $request, TicketCategory $ticket_category)
    {
        $request->validate([
            'event_id' => 'required|exists:events,id',
            'tipe_tiket' => 'required|string|max:100',
            'harga' => 'required|numeric|min:0',
            'kuota' => 'required|integer|min:1',
            'benefit' => 'nullable|string',
        ]);

        $ticket_category->update($request->only([
            'event_id',
            'tipe_tiket',
            'harga',
            'kuota',
            'benefit',
        ]));

        return redirect()
            ->route('admin.ticket-categories.index')
            ->with('success', 'Kategori tiket berhasil diperbarui.');
    }

    // Menghapus kategori tiket
    public function destroy(TicketCategory $ticket_category)
    {
        $ticket_category->delete();

        return redirect()
            ->route('admin.ticket-categories.index')
            ->with('success', 'Kategori tiket berhasil dihapus.');
    }
}

