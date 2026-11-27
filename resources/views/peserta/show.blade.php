
@extends('layouts.admin')

@section('title', 'Detail Peserta')
@section('top-title', 'Detail Biodata Peserta')

@section('content')

<div class="page-heading">
    <div>
        <h1>Detail Biodata</h1>
        <p>Informasi lengkap mengenai peserta.</p>
    </div>

    <a href="{{ route('peserta.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i>
        Kembali
    </a>
</div>

@if(session('success'))
    <div class="alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="card">

    <!-- PROFIL PESERTA -->
    <div class="detail-profile">

        <div class="detail-avatar">
            {{ strtoupper(substr($peserta->nama, 0, 1)) }}
        </div>

        <h2>{{ $peserta->nama }}</h2>

        <p>{{ $peserta->instansi }}</p>

    </div>

    <!-- INFORMASI BIODATA -->
    <div class="detail-row">
        <div class="detail-label">Nama Lengkap</div>
        <div class="detail-value">{{ $peserta->nama }}</div>
    </div>

    <div class="detail-row">
        <div class="detail-label">Instansi / Kampus</div>
        <div class="detail-value">{{ $peserta->instansi }}</div>
    </div>

    <div class="detail-row">
        <div class="detail-label">Nomor Kontak</div>
        <div class="detail-value">{{ $peserta->kontak }}</div>
    </div>

    <div class="detail-row">
        <div class="detail-label">Email</div>
        <div class="detail-value">{{ $peserta->email }}</div>
    </div>

    <!-- TOMBOL EDIT -->
    <div class="form-actions">

        <a href="{{ route('peserta.edit', $peserta->id) }}" class="btn btn-green">
            <i class="bi bi-pencil"></i>
            Edit Biodata
        </a>

        <a href="{{ route('peserta.index') }}" class="btn btn-secondary">
            Kembali ke Data Peserta
        </a>

    </div>

</div>

@endsection
