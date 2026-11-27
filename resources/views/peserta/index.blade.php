
@extends('layouts.admin')

@section('title', 'Data Peserta')
@section('top-title', 'Data Peserta')

@section('content')

<div class="page-heading">
    <div>
        <h1>Data Peserta</h1>
        <p>Kelola data dan biodata peserta event.</p>
    </div>

    <a href="{{ route('peserta.create') }}" class="btn btn-green">
        <i class="bi bi-plus-lg"></i>
        Tambah Peserta
    </a>
</div>

@if(session('success'))
    <div class="alert-success">
        <i class="bi bi-check-circle"></i>
        {{ session('success') }}
    </div>
@endif

<div class="card">

    <!-- FORM PENCARIAN -->
    <form action="{{ route('peserta.index') }}" method="GET" class="search-form">

        <input type="text"
               name="search"
               placeholder="Cari nama, instansi, atau email..."
               value="{{ request('search') }}">

        <button type="submit" class="btn btn-green">
            <i class="bi bi-search"></i>
            Cari
        </button>

        @if(request('search'))
            <a href="{{ route('peserta.index') }}" class="btn btn-secondary">
                Reset
            </a>
        @endif

    </form>

    <!-- TABEL PESERTA -->
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Peserta</th>
                    <th>Instansi</th>
                    <th>Kontak</th>
                    <th>Email</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($peserta as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><strong>{{ $item->nama }}</strong></td>
                        <td>{{ $item->instansi }}</td>
                        <td>{{ $item->kontak }}</td>
                        <td>{{ $item->email }}</td>

                        <td>
                            <div class="actions">

                                <!-- DETAIL -->
                                <a href="{{ route('peserta.show', $item->id) }}"
                                   class="action-btn view-btn"
                                   title="Lihat Detail">
                                    <i class="bi bi-eye"></i>
                                </a>

                                <!-- EDIT -->
                                <a href="{{ route('peserta.edit', $item->id) }}"
                                   class="action-btn edit-btn"
                                   title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <!-- HAPUS -->
                                <form action="{{ route('peserta.destroy', $item->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus peserta ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="action-btn delete-btn"
                                            title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>

                                </form>

                            </div>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="6" style="text-align:center;padding:30px;">
                            Belum ada data peserta.
                        </td>
                    </tr>

                @endforelse

            </tbody>
        </table>
    </div>

</div>

@endsection
