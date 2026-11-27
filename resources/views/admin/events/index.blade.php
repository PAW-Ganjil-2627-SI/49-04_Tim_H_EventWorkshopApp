
@extends('admin.layouts.app')

@php
    $activePage = 'events';
@endphp

@section('title', 'Master Event')
@section('page-heading', 'Master Event')
@section('page-subtitle', 'Kelola seluruh data event yang tersedia.')

@section('content')

<style>
    .event-card {
        background: #fff;
        border: 1px solid #ececec;
        border-radius: 16px;
        padding: 24px;
    }

    .event-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 22px;
        flex-wrap: wrap;
    }

    .event-toolbar h3 {
        margin: 0;
        font-size: 18px;
        font-weight: 700;
        color: #111312;
    }

    .event-toolbar p {
        margin: 5px 0 0;
        font-size: 13px;
        color: #8d918e;
    }

    .btn-add-event {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 11px 17px;
        background: #3ccf6e;
        color: #111312;
        border: none;
        border-radius: 10px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
        transition: .2s;
    }

    .btn-add-event:hover {
        background: #2dbb5c;
        color: #111312;
        transform: translateY(-1px);
    }

    .event-table-wrapper {
        overflow-x: auto;
    }

    .event-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 700px;
    }

    .event-table thead th {
        background: #f7f8f7;
        color: #777c78;
        font-size: 12px;
        font-weight: 600;
        padding: 14px 16px;
        text-align: left;
        border-bottom: 1px solid #ececec;
    }

    .event-table tbody td {
        padding: 16px;
        border-bottom: 1px solid #f0f0f0;
        font-size: 13px;
        color: #333;
        vertical-align: middle;
    }

    .event-table tbody tr:hover {
        background: #fafafa;
    }

    .event-name {
        font-weight: 700;
        color: #111312;
    }

    .event-description {
        font-size: 12px;
        color: #8d918e;
        margin-top: 4px;
    }

    .category-badge {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }

    .category-teknologi {
        background: #e8f4ff;
        color: #2473b8;
    }

    .category-bisnis {
        background: #fff3df;
        color: #b77a19;
    }

    .event-actions {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .btn-action {
        width: 32px;
        height: 32px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        border: none;
        text-decoration: none;
        cursor: pointer;
        font-size: 14px;
    }

    .btn-view {
        background: #e8f4ff;
        color: #2473b8;
    }

    .btn-edit {
        background: #fff3df;
        color: #b77a19;
    }

    .btn-delete {
        background: #ffeaea;
        color: #d33b3b;
    }

    .btn-action:hover {
        opacity: .75;
    }

    .empty-event {
        text-align: center;
        padding: 50px 20px;
        color: #8d918e;
    }

    .empty-event i {
        font-size: 35px;
        display: block;
        margin-bottom: 12px;
    }

    .empty-event h4 {
        color: #333;
        font-size: 15px;
        margin-bottom: 5px;
    }

    .empty-event p {
        font-size: 13px;
    }

    .pagination-wrapper {
        margin-top: 20px;
    }
</style>

<div class="event-card">

    <div class="event-toolbar">
        <div>
            <h3>Daftar Event</h3>
            <p>Data event yang telah terdaftar dalam sistem.</p>
        </div>

        <a href="{{ route('admin.events.create') }}" class="btn-add-event">
            <i class="bi bi-plus-lg"></i>
            Tambah Event
        </a>
    </div>

    <div class="event-table-wrapper">
        <table class="event-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Event</th>
                    <th>Kategori</th>
                    <th>Durasi Sesi</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($events as $event)
                    <tr>
                        <td>
                            {{ $events->firstItem() + $loop->index }}
                        </td>

                        <td>
                            <div class="event-name">
                                {{ $event->nama_event }}
                            </div>

                            <div class="event-description">
                                {{ Str::limit($event->deskripsi ?? 'Tidak ada deskripsi', 60) }}
                            </div>
                        </td>

                        <td>
                            <span class="category-badge
                                {{ $event->kategori == 'Teknologi'
                                    ? 'category-teknologi'
                                    : 'category-bisnis' }}">
                                {{ $event->kategori }}
                            </span>
                        </td>

                        <td>
                            {{ $event->durasi_sesi }} menit
                        </td>

                        <td>
                            <div class="event-actions">

                                <a href="{{ route('admin.events.show', $event) }}"
                                   class="btn-action btn-view"
                                   title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>

                                <a href="{{ route('admin.events.edit', $event) }}"
                                   class="btn-action btn-edit"
                                   title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <form action="{{ route('admin.events.destroy', $event) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus event ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn-action btn-delete"
                                            title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="5">
                            <div class="empty-event">
                                <i class="bi bi-calendar-x"></i>
                                <h4>Belum Ada Event</h4>
                                <p>Data event masih kosong. Silakan tambahkan event baru.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($events->hasPages())
        <div class="pagination-wrapper">
            {{ $events->links() }}
        </div>
    @endif

</div>

@endsection
