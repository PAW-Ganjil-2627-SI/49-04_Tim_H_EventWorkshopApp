
@extends('layouts.admin')

@section('title', 'Edit Peserta')
@section('top-title', 'Edit Biodata Peserta')

@section('content')

<div class="page-heading">
    <div>
        <h1>Edit Biodata</h1>
            <p>Perbarui informasi peserta.</p>
    </div>
</div>

<div class="card">

    <form action="{{ route('peserta.update', $peserta->id) }}" method="POST">

        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Nama Lengkap</label>

            <input type="text"
                   name="nama"
                   value="{{ old('nama', $peserta->nama) }}">

            @error('nama')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Instansi / Kampus</label>

            <input type="text"
                   name="instansi"
                   value="{{ old('instansi', $peserta->instansi) }}">

            @error('instansi')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Nomor Kontak</label>

            <input type="text"
                   name="kontak"
                   value="{{ old('kontak', $peserta->kontak) }}">

            @error('kontak')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Email</label>

            <input type="email"
                   name="email"
                   value="{{ old('email', $peserta->email) }}">

            @error('email')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-actions">

            <button type="submit" class="btn btn-green">
                <i class="bi bi-save"></i>
                Update Biodata
            </button>

            <a href="{{ route('peserta.show', $peserta->id) }}" class="btn btn-secondary">
                Batal
            </a>

        </div>

    </form>

</div>

@endsection
