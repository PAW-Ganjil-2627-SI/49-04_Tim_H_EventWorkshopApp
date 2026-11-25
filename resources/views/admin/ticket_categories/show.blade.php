<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Kategori Tiket</title>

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

        /* SIDEBAR - SAMA DENGAN DASHBOARD */
        .sidebar {
            width: 245px;
            background: white;
            padding: 28px 20px;
            border-right: 1px solid var(--line);
            display: flex;
            flex-direction: column;
            position: fixed;
            height: 100vh;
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

        /* DETAIL KATEGORI TIKET */
        .section-heading {
            font-size: 16px;
            font-weight: 800;
            margin-bottom: 17px;
        }

        .detail-card {
            background: white;
            border: 1px solid var(--line);
            border-radius: 12px;
            overflow: hidden;
        }

        .detail-header {
            padding: 22px;
            border-bottom: 1px solid var(--line);
        }

        .detail-header h2 {
            font-size: 15px;
            font-weight: 800;
        }

        .detail-header p {
            color: var(--gray);
            font-size: 11px;
            margin-top: 7px;
        }

        .detail-body {
            padding: 25px 22px;
        }

        .detail-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .detail-item {
            padding: 20px;
            border: 1px solid var(--line);
            border-radius: 10px;
            background: white;
        }

        .detail-item.full {
            grid-column: 1 / -1;
        }

        .detail-item label {
            display: block;
            font-size: 10px;
            color: var(--gray);
            font-weight: 700;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        .detail-item p {
            font-size: 13px;
            font-weight: 600;
            line-height: 1.7;
            overflow-wrap: anywhere;
        }

        .price {
            color: var(--green-dark);
            font-size: 17px !important;
            font-weight: 800 !important;
        }

        .detail-actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 25px;
            padding-top: 22px;
            border-top: 1px solid var(--line);
        }

        .btn {
            padding: 12px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-family: inherit;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
            border: none;
            display: inline-flex;
            align-items: center;
            gap: 7px;
        }

        .btn-back {
            background: white;
            color: #666;
            border: 1px solid #ddd;
        }

        .btn-back:hover {
            background: #ef4444;
            color: white;
            border-color: #ef4444;
        }

        .btn-edit {
            background: var(--green);
            color: var(--black);
        }

        .btn-edit:hover {
            background: var(--green-dark);
            color: white;
        }

        /* RESPONSIVE - SAMA DENGAN DASHBOARD */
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

            .detail-grid {
                grid-template-columns: 1fr;
            }

            .detail-item.full {
                grid-column: auto;
            }

            .topbar h1 {
                font-size: 20px;
            }

            .profile-info {
                display: none;
            }

            .detail-actions {
                flex-wrap: wrap;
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

        <!-- PROFILE DAN LOGOUT -->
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
                <h1>Detail Kategori Tiket</h1>
                <p>Informasi lengkap kategori tiket.</p>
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

        <h2 class="section-heading">Informasi Kategori Tiket</h2>

        <div class="detail-card">

            <div class="detail-header">
                <h2>Detail Kategori Tiket</h2>
                <p>Rincian kategori tiket yang telah terdaftar.</p>
            </div>

            <div class="detail-body">

                <div class="detail-grid">

                    <div class="detail-item">
                        <label>Nama Event</label>
                        <p>{{ $category->event->nama_event ?? 'Belum tersedia' }}</p>
                    </div>

                    <div class="detail-item">
                        <label>Tipe Tiket</label>
                        <p>{{ $category->tipe_tiket }}</p>
                    </div>

                    <div class="detail-item">
                        <label>Harga Tiket</label>
                        <p class="price">
                            Rp {{ number_format($category->harga, 0, ',', '.') }}
                        </p>
                    </div>

                    <div class="detail-item">
                        <label>Kuota Tiket</label>
                        <p>{{ number_format($category->kuota, 0, ',', '.') }} Tiket</p>
                    </div>

                    <div class="detail-item full">
                        <label>Benefit Tiket</label>
                        <p>{{ $category->benefit ?: 'Tidak ada benefit tambahan.' }}</p>
                    </div>

                </div>

                <div class="detail-actions">

                    <a href="{{ route('admin.ticket-categories.index') }}" class="btn btn-back">
                        <i class="bi bi-arrow-left"></i>
                        Kembali
                    </a>

                    <a href="{{ route('admin.ticket-categories.edit', $category->id) }}" class="btn btn-edit">
                        <i class="bi bi-pencil-square"></i>
                        Edit Kategori
                    </a>

                </div>

            </div>
        </div>

    </main>
</div>
</body>
</html>
