
@extends('admin.layouts.app')

@php
    $activePage = 'events';
@endphp

@section('title', 'Tambah Event')
@section('page-heading', 'Tambah Event')
@section('page-subtitle', 'Tambahkan data event baru ke dalam sistem.')

@section('content')

<style>
    .form-card {
        background: #fff;
        border: 1px solid #ececec;
        border-radius: 16px;
        padding: 28px;
    }

    .form-title {
        font-size: 18px;
        font-weight: 700;
        color: #111312;
        margin-bottom: 6px;
    }

    .form-description {
        font-size: 13px;
        color: #8d918e;
        margin-bottom: 25px;
    }

    .event-form-group {
        margin-bottom: 22px;
    }

    .event-form-group label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #333;
        margin-bottom: 8px;
    }

    .event-form-group input,
    .event-form-group select,
    .event-form-group textarea {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #e3e5e3;
        border-radius: 10px;
        font-size: 13px;
        outline: none;
        background: #fff;
        transition: .2s;
    }

    .event-form-group input:focus,
    .event-form-group select:focus,
    .event-form-group textarea:focus {
        border-color: #3ccf6e;
        box-shadow: 0 0 0 3px rgba(60, 207, 110, .12);
    }

    .event-form-group textarea {
        resize: vertical;
        min-height: 120px;
    }

    .form-hint {
        font-size: 11px;
        color: #8d918e;
        margin-top: 6px;
    }

    .form-error {
        color: #d33b3b;
        font-size: 12px;
        margin-top: 6px;
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 30px;
        padding-top: 20px;
        border-top: 1px solid #f0f0f0;
    }

    .btn-cancel,
    .btn-save {
        padding: 11px 18px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
    }

    .btn-cancel {
        background: #f3f4f3;
        color: #555;
        border: 1px solid #e5e5e5;
    }

    .btn-save {
        background: #3ccf6e;
        color: #111312;
        border: none;
    }

    .btn-save:hover {
        background: #2dbb5c;
    }

    .btn-cancel:hover {
        background: #e8e9e8;
    }
</style>

<div class="form-card">

    <h3 class="form-title">Informasi Event</h3>
    <p class="form-description">
        Lengkapi formulir berikut untuk membuat event baru.
    </p>

    <form action="{{ route('admin.events.store') }}" method="POST">
        @csrf

        <div class="event-form-group">
            <label for="nama_event">Nama Event *</label>

            <input
                type="text"
                id="nama_event"
                name="nama_event"
                value="{{ old('nama_event') }}"
                placeholder="Masukkan nama event"
                maxlength="150"
                required
            >

            @error('nama_event')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="event-form-group">
            <label for="deskripsi">Deskripsi Event</label>

            <textarea
                id="deskripsi"
                name="deskripsi"
                placeholder="Jelaskan informasi mengenai event..."
            >{{ old('deskripsi') }}</textarea>

            @error('deskripsi')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="event-form-group">
            <label for="kategori">Kategori Event *</label>

            <select id="kategori" name="kategori" required>
                <option value="">-- Pilih Kategori --</option>

                <option value="Teknologi"
                    {{ old('kategori') == 'Teknologi' ? 'selected' : '' }}>
                    Teknologi
                </option>

                <option value="Bisnis"
                    {{ old('kategori') == 'Bisnis' ? 'selected' : '' }}>
                    Bisnis
                </option>
            </select>

            @error('kategori')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="event-form-group">
            <label for="silabus">Silabus Event</label>

            <textarea
                id="silabus"
                name="silabus"
                placeholder="Masukkan silabus atau materi event..."
            >{{ old('silabus') }}</textarea>

            @error('silabus')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="event-form-group">
            <label for="durasi_sesi">Durasi Sesi (Menit) *</label>

            <input
                type="number"
                id="durasi_sesi"
                name="durasi_sesi"
                value="{{ old('durasi_sesi') }}"
                placeholder="Contoh: 120"
                min="1"
                required
            >

            <div class="form-hint">
                Masukkan durasi sesi dalam satuan menit.
            </div>

            @error('durasi_sesi')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-actions">

            <a href="{{ route('admin.events.index') }}" class="btn-cancel">
                Batal
            </a>

            <button type="submit" class="btn-save">
                <i class="bi bi-check-lg"></i>
                Simpan Event
            </button>

        </div>

    </form>

</div>

@endsection
