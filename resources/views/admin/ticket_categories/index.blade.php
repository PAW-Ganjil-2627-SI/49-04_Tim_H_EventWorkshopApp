<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kategori Tiket | Admin</title>

    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --green: #3ccf6e;
            --green-dark: #1b9c4b;
            --black: #111312;
            --gray: #8d918e;
            --light: #f5f6f5;
            --line: #ececec;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Montserrat', sans-serif;
            background: var(--light);
            color: var(--black);
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 245px;
            background: white;
            padding: 28px 20px;
            border-right: 1px solid var(--line);
            display: flex;
            flex-direction: column;
            position: fixed;
            height: 100vh;
            z-index: 10;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 45px;
            font-size: 17px;
            font-weight: 800;
        }

        .logo-box {
            background: var(--black);
            color: var(--green);
            width: 38px;
            height: 38px;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
        }

        .menu-title {
            color: var(--gray);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.3px;
            margin: 0 0 15px 10px;
        }

        .menu {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .menu a {
            text-decoration: none;
            color: #666;
            padding: 13px 12px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 13px;
            font-size: 13px;
            font-weight: 600;
            transition: 0.2s;
        }

        .menu a:hover,
        .menu a.active {
            background: var(--green);
            color: var(--black);
        }

        .menu a i {
            font-size: 17px;
        }

        .sidebar-bottom {
            margin-top: auto;
        }

        .logout {
            width: 100%;
            border: none;
            background: white;
            color: #666;
            padding: 13px 12px;
            text-align: left;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 13px;
            border-radius: 8px;
            transition: 0.2s;
        }

        .logout:hover {
            background: #ef4444;
            color: white;
        }

        /* MAIN */
        .main {
            margin-left: 245px;
            width: calc(100% - 245px);
            padding: 35px 42px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 35px;
        }

        .topbar h1 {
            font-size: 25px;
            font-weight: 800;
        }

        .topbar p {
            color: var(--gray);
            font-size: 12px;
            margin-top: 7px;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 12px;
            background: white;
            padding: 9px 15px;
            border-radius: 10px;
            border: 1px solid var(--line);
        }

        .profile-avatar {
            width: 35px;
            height: 35px;
            background: var(--green);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
        }

        .profile-info strong {
            display: block;
            font-size: 12px;
        }

        .profile-info span {
            font-size: 10px;
            color: var(--gray);
        }

        /* CONTENT */
        .section-heading {
            font-size: 16px;
            font-weight: 800;
            margin-bottom: 17px;
        }

        .table-container {
            background: white;
            border: 1px solid var(--line);
            border-radius: 12px;
            overflow: hidden;
        }

        .table-header {
            padding: 22px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .table-header h2 {
            font-size: 15px;
            font-weight: 800;
        }

        .table-header p {
            color: var(--gray);
            font-size: 11px;
            margin-top: 6px;
        }

        .btn-add {
            background: var(--green);
            color: var(--black);
            text-decoration: none;
            padding: 11px 15px;
            border-radius: 7px;
            font-size: 11px;
            font-weight: 700;
            transition: 0.2s;
        }

        .btn-add:hover {
            background: var(--green-dark);
            color: white;
        }

        .alert {
            margin: 0 22px 15px;
            padding: 13px 15px;
            border-radius: 8px;
            background: #e0f8e8;
            color: #1b9c4b;
            font-size: 12px;
            font-weight: 600;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 700px;
        }

        th {
            background: #f8f9f8;
            color: var(--gray);
            text-align: left;
            padding: 15px 22px;
            font-size: 10px;
            font-weight: 700;
        }

        td {
            padding: 17px 22px;
            border-top: 1px solid var(--line);
            font-size: 12px;
        }

        td strong {
            font-weight: 700;
        }

        .price {
            font-weight: 700;
            color: var(--green-dark);
        }

        .actions {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .action {
            display: inline-block;
            text-decoration: none;
            border: none;
            padding: 7px 10px;
            border-radius: 6px;
            font-family: inherit;
            font-size: 10px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.2s;
        }

        .detail {
            background: #e0f8e8;
            color: #1b9c4b;
        }

        .detail:hover {
            background: var(--green);
            color: var(--black);
        }

        .edit {
            background: #fff3d8;
            color: #a87514;
        }

        .edit:hover {
            background: #f5d68f;
        }

        .delete {
            background: #fee2e2;
            color: #dc2626;
        }

        .delete:hover {
            background: #ef4444;
            color: white;
        }

        .empty {
            text-align: center;
            color: var(--gray);
            padding: 35px;
        }

        .empty strong {
            display: block;
            color: var(--black);
            margin-bottom: 7px;
        }

        /* RESPONSIVE */
        @media (max-width: 1000px) {
            .main {
                padding: 28px 25px;
            }
        }

        @media (max-width: 650px) {
            .sidebar {
                width: 70px;
                padding: 20px 10px;
            }

            .logo {
                justify-content: center;
            }

            .logo span,
            .menu-title,
            .menu a span,
            .logout span {
                display: none;
            }

            .menu a,
            .logout {
                justify-content: center;
                padding: 14px 5px;
            }

            .main {
                margin-left: 70px;
                width: calc(100% - 70px);
                padding: 22px 15px;
            }

            .topbar h1 {
                font-size: 20px;
            }

            .profile-info {
                display: none;
            }

            .table-header {
                gap: 15px;
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>
<div class="layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="logo">
            <div class="logo-box">e.</div>
            <span>Event Management</span>
        </div>

        <div class="menu-title">MENU UTAMA</div>

        <nav class="menu">
            <a href="{{ route('admin.dashboard') }}">
                <i class="bi bi-grid"></i>
                <span>Dashboard</span>
            </a>

            <a href="#">
                <i class="bi bi-calendar-event"></i>
                <span>Kelola Event</span>
            </a>

            <a href="#">
                <i class="bi bi-people"></i>
                <span>Data Peserta</span>
            </a>

            <a href="#">
                <i class="bi bi-mic"></i>
                <span>Data Speaker</span>
            </a>

            <a href="{{ route('admin.ticket-categories.index') }}" class="active">
                <i class="bi bi-ticket-perforated"></i>
                <span>Kategori Tiket</span>
            </a>
        </nav>

        <div class="sidebar-bottom">

            <nav class="menu">
                <a href="{{ route('profile.edit') }}">
                    <i class="bi bi-person"></i>
                    <span>Profile</span>
                </a>
            </nav>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout">
                    <i class="bi bi-box-arrow-left"></i>
                    <span>Keluar</span>
                </button>
            </form>

        </div>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="main">

        <div class="topbar">
            <div>
                <h1>Kategori Tiket</h1>
                <p>Kelola kategori tiket untuk setiap event.</p>
            </div>

            <div class="profile">
                <div class="profile-avatar">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>

                <div class="profile-info">
                    <strong>{{ Auth::user()->name }}</strong>
                    <span>Administrator</span>
                </div>
            </div>
        </div>

        <h2 class="section-heading">Manajemen Kategori Tiket</h2>

        <div class="table-container">

            <div class="table-header">
                <div>
                    <h2>Daftar Kategori Tiket</h2>
                    <p>Kelola informasi dan harga kategori tiket event.</p>
                </div>

                <a href="{{ route('admin.ticket-categories.create') }}" class="btn-add">
                    + Tambah Kategori
                </a>
            </div>

            @if(session('success'))
                <div class="alert">
                    <i class="bi bi-check-circle"></i>
                    {{ session('success') }}
                </div>
            @endif

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>NAMA EVENT</th>
                            <th>TIPE TIKET</th>
                            <th>HARGA</th>
                            <th>KUOTA</th>
                            <th>AKSI</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($categories as $category)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    <strong>{{ $category->event->nama_event ?? '-' }}</strong>
                                </td>

                                <td>{{ $category->tipe_tiket }}</td>

                                <td class="price">
                                    Rp {{ number_format($category->harga, 0, ',', '.') }}
                                </td>

                                <td>{{ $category->kuota }}</td>

                                <td>
                                    <div class="actions">

                                        <a href="{{ route('admin.ticket-categories.show', $category->id) }}" class="action detail">
                                            Detail
                                        </a>

                                        <a href="{{ route('admin.ticket-categories.edit', $category->id) }}" class="action edit">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.ticket-categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus kategori tiket ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="action delete">
                                                Hapus
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="empty">
                                    <strong>Belum ada kategori tiket.</strong>
                                    Silakan tambahkan kategori tiket terlebih dahulu.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>

    </main>
</div>
</body>
</html>
