
@extends('layouts.admin')

@section('title', 'Tambah Peserta')
@section('top-title', 'Tambah Peserta')

@section('content')

<div class="page-heading">
    <div>
        <h1>Tambah Peserta</h1>
        <p>Masukkan informasi peserta yang akan ditambahkan.</p>
    </div>
</div>

<div class="card">

    <form action="{{ route('peserta.store') }}" method="POST">

        @csrf

        <div class="form-group">
            <label>Nama Lengkap</label>

            <input type="text"
                   name="nama"
                   placeholder="Masukkan nama lengkap"
                   value="{{ old('nama') }}">

            @error('nama')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Instansi / Kampus</label>

            <input type="text"
                   name="instansi"
                   placeholder="Masukkan instansi atau kampus"
                   value="{{ old('instansi') }}">

            @error('instansi')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Nomor Kontak</label>

            <input type="text"
                   name="kontak"
                   placeholder="Masukkan nomor kontak"
                   value="{{ old('kontak') }}">

            @error('kontak')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Email</label>

            <input type="email"
                   name="email"
                   placeholder="Masukkan alamat email"
                   value="{{ old('email') }}">

            @error('email')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-actions">

            <button type="submit" class="btn btn-green">
                <i class="bi bi-save"></i>
                Simpan Peserta
            </button>

            <a href="{{ route('peserta.index') }}" class="btn btn-secondary">
                Batal
            </a>

        </div>

    </form>

</div>

@endsection
