
@extends('admin.layouts.app')

@php
    $activePage = 'events';
@endphp

@section('title', 'Detail Event')
@section('page-heading', 'Detail Event')
@section('page-subtitle', 'Informasi lengkap event yang terdaftar.')

@section('content')

<style>
    .detail-card {
        background: #fff;
        border: 1px solid #ececec;
        border-radius: 16px;
        padding: 28px;
    }

    .detail-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        flex-wrap: wrap;
        gap: 12px;
    }

    .detail-header h3 {
        font-size: 18px;
        font-weight: 700;
        color: #111312;
        margin: 0;
    }

    .detail-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 22px;
    }

    .detail-item {
        padding: 18px;
        background: #f8f9f8;
        border-radius: 12px;
    }

    .detail-item.full {
        grid-column: 1 / -1;
    }

    .detail-label {
        font-size: 12px;
        font-weight: 600;
        color: #8d918e;
        margin-bottom: 8px;
    }

    .detail-value {
        font-size: 14px;
        color: #111312;
        font-weight: 500;
        line-height: 1.7;
        word-break: break-word;
    }

    .detail-category {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        background: #e8f4ff;
        color: #2473b8;
        font-size: 12px;
        font-weight: 600;
    }

    .detail-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 25px;
        padding-top: 20px;
        border-top: 1px solid #ececec;
    }

    .btn-detail {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 11px 17px;
        border-radius: 10px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
    }

    .btn-back {
        background: #f3f4f3;
        color: #555;
    }

    .btn-edit-detail {
        background: #3ccf6e;
        color: #111312;
    }

    @media(max-width: 650px) {
        .detail-grid {
            grid-template-columns: 1fr;
        }

        .detail-item.full {
            grid-column: auto;
        }
    }
</style>

<div class="detail-card">

    <div class="detail-header">
        <h3>Informasi Event</h3>
    </div>

    <div class="detail-grid">

        <div class="detail-item full">
            <div class="detail-label">Nama Event</div>
            <div class="detail-value">{{ $event->nama_event }}</div>
        </div>

        <div class="detail-item">
            <div class="detail-label">Kategori</div>
            <div class="detail-value">
                <span class="detail-category">
                    {{ $event->kategori }}
                </span>
            </div>
        </div>

        <div class="detail-item">
            <div class="detail-label">Durasi Sesi</div>
            <div class="detail-value">
                {{ $event->durasi_sesi }} menit
            </div>
        </div>

        <div class="detail-item full">
            <div class="detail-label">Deskripsi Event</div>
            <div class="detail-value">
                {{ $event->deskripsi ?: 'Tidak ada deskripsi.' }}
            </div>
        </div>

        <div class="detail-item full">
            <div class="detail-label">Silabus Event</div>
            <div class="detail-value">
                {{ $event->silabus ?: 'Tidak ada silabus.' }}
            </div>
        </div>

        <div class="detail-item">
            <div class="detail-label">Tanggal Dibuat</div>
            <div class="detail-value">
                {{ $event->created_at ? $event->created_at->format('d F Y, H:i') : '-' }}
            </div>
        </div>

        <div class="detail-item">
            <div class="detail-label">Terakhir Diperbarui</div>
            <div class="detail-value">
                {{ $event->updated_at ? $event->updated_at->format('d F Y, H:i') : '-' }}
            </div>
        </div>

    </div>

    <div class="detail-actions">

        <a href="{{ route('admin.events.index') }}" class="btn-detail btn-back">
            <i class="bi bi-arrow-left"></i>
            Kembali
        </a>

        <a href="{{ route('admin.events.edit', $event) }}" class="btn-detail btn-edit-detail">
            <i class="bi bi-pencil"></i>
            Edit Event
        </a>

    </div>

</div>

@endsection
