<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Speaker</title>

    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Montserrat', sans-serif;
            background: #f5f6f5;
            color: #111312;
        }

        /* NAVBAR */
        .navbar {
            height: 75px;
            background: #ffffff;
            padding: 0 38px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid #ececec;
        }

        /* LOGO EVENT MANAGEMENT */
        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 19px;
            font-weight: 800;
            color: #111312;
            line-height: 1.1;
        }

        .brand-icon {
            width: 42px;
            height: 42px;
            background: #111312;
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #3ccf6e;
            font-size: 25px;
            font-weight: 800;
            flex-shrink: 0;
        }

        /* TOMBOL KEMBALI */
        .btn-back {
            background: white;
            border: 1px solid #e5e8e5;
            color: #555d57;
            text-decoration: none;
            padding: 9px 15px;
            border-radius: 7px;
            font-size: 11px;
            font-weight: 600;
            transition: 0.2s;
        }

        .btn-back:hover {
            border-color: #3ccf6e;
            color: #1b9c4b;
            background: #f7fff9;
        }

        /* KONTEN UTAMA */
        .main {
            max-width: 1400px;
            margin: 0 auto;
            padding: 38px;
            min-height: calc(100vh - 130px);
        }

        /* JUDUL HALAMAN */
        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 27px;
        }

        .heading-text h1 {
            font-size: 27px;
            font-weight: 800;
            margin-bottom: 8px;
            letter-spacing: -0.5px;
        }

        .heading-text p {
            color: #8d918e;
            font-size: 12px;
            line-height: 1.6;
        }

        /* TOMBOL TAMBAH */
        .btn-add {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #3ccf6e;
            color: #111312;
            padding: 12px 17px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;
            box-shadow: 0 3px 8px rgba(60, 207, 110, 0.15);
            transition: 0.2s;
            white-space: nowrap;
        }

        .btn-add:hover {
            background: #1b9c4b;
            color: white;
            transform: translateY(-1px);
        }

        /* RINGKASAN SPEAKER */
        .summary-card {
            background: white;
            border: 1px solid #ececec;
            border-radius: 12px;
            padding: 20px 23px;
            margin-bottom: 23px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.025);
        }

        .summary-info p {
            color: #8d918e;
            font-size: 11px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .summary-info h2 {
            font-size: 27px;
            font-weight: 800;
        }

        .summary-icon {
            width: 46px;
            height: 46px;
            border-radius: 11px;
            background: #e8f8ee;
            color: #1b9c4b;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 21px;
        }

        /* TABEL SPEAKER */
        .table-card {
            background: white;
            border: 1px solid #ececec;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.025);
        }

        .table-heading {
            padding: 23px 25px;
            border-bottom: 1px solid #ececec;
        }

        .table-heading h3 {
            font-size: 15px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .table-heading p {
            font-size: 11px;
            color: #8d918e;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
            padding: 0 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        thead th {
            padding: 16px 13px;
            text-align: left;
            font-size: 10px;
            color: #8d918e;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            background: #fafbfa;
        }

        tbody td {
            padding: 17px 13px;
            border-bottom: 1px solid #f0f0f0;
            font-size: 11px;
            color: #555d57;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        tbody tr:hover {
            background: #fbfdfb;
        }

        .number {
            color: #8d918e;
            width: 45px;
        }

        .speaker-name {
            color: #111312;
            font-weight: 700;
        }

        .email {
            color: #626962;
        }

        .skill {
            display: inline-block;
            background: #e8f8ee;
            color: #1b9c4b;
            padding: 6px 9px;
            border-radius: 5px;
            font-size: 10px;
            font-weight: 600;
        }

        /* TOMBOL AKSI */
        .actions {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .btn-action {
            display: inline-block;
            padding: 8px 11px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 10px;
            font-family: 'Montserrat', sans-serif;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: 0.2s;
        }

        .detail {
            background: #e8f8ee;
            color: #1b9c4b;
        }

        .detail:hover {
            background: #d7f2e0;
        }

        .edit {
            background: #3ccf6e;
            color: #111312;
        }

        .edit:hover {
            background: #1b9c4b;
            color: white;
        }

        .delete {
            background: #fff0f0;
            color: #dc3545;
        }

        .delete:hover {
            background: #dc3545;
            color: white;
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: #8d918e;
            font-size: 12px;
        }

        /* NOTIFIKASI */
        .alert-success {
            background: #e8f8ee;
            border: 1px solid #ccebd6;
            color: #1b9c4b;
            padding: 13px 17px;
            border-radius: 8px;
            font-size: 11px;
            margin-bottom: 20px;
        }

        /* FOOTER */
        footer {
            text-align: center;
            color: #8d918e;
            font-size: 11px;
            padding: 22px;
        }

        /* RESPONSIVE */
        @media (max-width: 700px) {
            .navbar {
                padding: 0 17px;
            }

            .main {
                padding: 25px 16px;
            }

            .page-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .heading-text h1 {
                font-size: 23px;
            }

            .summary-card {
                padding: 17px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar">

        <div class="brand">
            <div class="brand-icon">e.</div>

            <span>
                Event<br>
                Management
            </span>
        </div>

        <a href="{{ route('admin.dashboard') }}" class="btn-back">
            Kembali ke Halaman Utama
        </a>

    </nav>

    <!-- KONTEN UTAMA -->
    <main class="main">

        <!-- JUDUL DAN TOMBOL TAMBAH -->
        <div class="page-heading">

            <div class="heading-text">
                <h1>Data Speaker</h1>
                <p>Kelola informasi narasumber untuk event dan workshop.</p>
            </div>

            <a href="{{ route('speakers.create') }}" class="btn-add">
                + Tambah Speaker
            </a>

        </div>

        <!-- NOTIFIKASI -->
        @if(session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        <!-- RINGKASAN -->
        <div class="summary-card">

            <div class="summary-info">
                <p>TOTAL SPEAKER TERDAFTAR</p>
                <h2>{{ $speakers->count() }}</h2>
            </div>

            <div class="summary-icon">
                ♙
            </div>

        </div>

        <!-- TABEL SPEAKER -->
        <div class="table-card">

            <div class="table-heading">
                <h3>Daftar Narasumber</h3>
                <p>Informasi speaker yang telah terdaftar dalam sistem.</p>
            </div>

            <div class="table-wrapper">

                <table>

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Speaker</th>
                            <th>Email</th>
                            <th>Keahlian</th>
                            <th>Institusi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($speakers as $speaker)

                            <tr>

                                <td class="number">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="speaker-name">
                                    {{ $speaker->nama }}
                                </td>

                                <td class="email">
                                    {{ $speaker->email }}
                                </td>

                                <td>
                                    <span class="skill">
                                        {{ $speaker->keahlian }}
                                    </span>
                                </td>

                                <td>
                                    {{ $speaker->institusi ?? '-' }}
                                </td>

                                <td>
                                    <div class="actions">

                                        <a href="{{ route('speakers.show', $speaker->id) }}"
                                           class="btn-action detail">
                                            Detail
                                        </a>

                                        <a href="{{ route('speakers.edit', $speaker->id) }}"
                                           class="btn-action edit">
                                            Edit
                                        </a>

                                        <form action="{{ route('speakers.destroy', $speaker->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus speaker ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn-action delete">
                                                Hapus
                                            </button>

                                        </form>

                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="empty">
                                    Belum ada data speaker. Silakan tambahkan narasumber baru.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </main>

    <!-- FOOTER -->
    <footer>
        Sistem Pengelolaan Event dan Workshop
    </footer>

</body>
</html>
