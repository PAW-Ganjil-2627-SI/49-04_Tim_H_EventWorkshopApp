
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Kategori Tiket</title>

    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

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

        .sidebar {
            width: 245px;
            background: white;
            padding: 28px 20px;
            border-right: 1px solid var(--line);
            position: fixed;
            height: 100vh;
            display: flex;
            flex-direction: column;
            z-index: 10;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 11px;
            margin-bottom: 42px;
        }

        .logo-box {
            width: 38px;
            height: 38px;
            background: var(--black);
            color: var(--green);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
            font-weight: 800;
        }

        .logo-text {
            font-size: 14px;
            font-weight: 800;
        }

        .menu-title {
            font-size: 10px;
            color: var(--gray);
            font-weight: 700;
            letter-spacing: 1px;
            margin: 0 0 13px 10px;
        }

        .menu {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px 13px;
            text-decoration: none;
            color: #626762;
            font-size: 12px;
            font-weight: 600;
            border-radius: 9px;
            transition: .2s;
        }

        .menu a i {
            font-size: 17px;
        }

        .menu a:hover,
        .menu a.active {
            background: #e9f9ee;
            color: var(--green-dark);
        }

        .sidebar-bottom {
            margin-top: auto;
        }

        .sidebar-bottom a {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px 13px;
            text-decoration: none;
            color: #626762;
            font-size: 12px;
            font-weight: 600;
            border-radius: 9px;
            transition: .2s;
        }

        .sidebar-bottom a:hover {
            background: #f1f1f1;
        }

        .sidebar-bottom form {
            margin-top: 7px;
        }

        .logout-btn {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px 13px;
            border: none;
            background: white;
            color: #626762;
            font-family: inherit;
            font-size: 12px;
            font-weight: 600;
            border-radius: 9px;
            cursor: pointer;
            transition: .2s;
        }

        .logout-btn:hover {
            background: #fff0f0;
            color: #e53935;
        }

        .main {
            margin-left: 245px;
            width: calc(100% - 245px);
            padding: 35px 42px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 32px;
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
            gap: 11px;
            background: white;
            padding: 9px 14px;
            border-radius: 12px;
            border: 1px solid var(--line);
        }

        .avatar {
            width: 36px;
            height: 36px;
            background: var(--green);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            font-weight: 800;
            font-size: 14px;
        }

        .profile-info strong {
            display: block;
            font-size: 11px;
        }

        .profile-info span {
            display: block;
            font-size: 10px;
            color: var(--gray);
            margin-top: 3px;
        }

        .detail-card {
            background: white;
            border: 1px solid var(--line);
            border-radius: 15px;
            padding: 30px;
        }

        .detail-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 22px;
            border-bottom: 1px solid var(--line);
            margin-bottom: 25px;
        }

        .detail-heading h2 {
            font-size: 17px;
            font-weight: 800;
        }

        .detail-heading p {
            font-size: 11px;
            color: var(--gray);
            margin-top: 7px;
        }

        .detail-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
        }

        .detail-item {
            padding: 18px;
            border: 1px solid var(--line);
            border-radius: 10px;
            background: #fff;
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
            margin-top: 28px;
            padding-top: 22px;
            border-top: 1px solid var(--line);
        }

        .btn {
            padding: 12px 20px;
            border-radius: 9px;
            text-decoration: none;
            font-family: inherit;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
            border: none;
        }

        .btn-back {
            background: white;
            color: #666;
            border: 1px solid #ddd;
        }

        .btn-back:hover {
            background: #fff0f0;
            color: #e53935;
            border-color: #e53935;
        }

        .btn-edit {
            background: var(--green);
            color: var(--black);
        }

        .btn-edit:hover {
            background: var(--green-dark);
            color: white;
        }

        @media (max-width: 1000px) {
            .main {
                padding: 30px 25px;
            }
        }

        @media (max-width: 650px) {
            .sidebar {
                width: 70px;
                padding: 25px 10px;
            }

            .logo-text,
            .menu-title,
            .menu a span,
            .sidebar-bottom span {
                display: none;
            }

            .logo {
                justify-content: center;
            }

            .menu a,
            .sidebar-bottom a,
            .logout-btn {
                justify-content: center;
                padding: 13px 5px;
            }

            .main {
                margin-left: 70px;
                width: calc(100% - 70px);
                padding: 25px 15px;
            }

            .detail-grid {
                grid-template-columns: 1fr;
            }

            .detail-item.full {
                grid-column: auto;
            }

            .profile-info {
                display: none;
            }

            .detail-card {
                padding: 20px;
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
            <div class="logo-text">Event Management</div>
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
            <a href="{{ route('profile.edit') }}">
                <i class="bi bi-person"></i>
                <span>Profile</span>
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout-btn">
                    <i class="bi bi-box-arrow-right"></i>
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
                <div class="avatar">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>

                <div class="profile-info">
                    <strong>{{ Auth::user()->name }}</strong>
                    <span>Administrator</span>
                </div>
            </div>
        </div>

        <div class="detail-card">

            <div class="detail-heading">
                <div>
                    <h2>Informasi Kategori Tiket</h2>
                    <p>Rincian kategori tiket yang telah terdaftar.</p>
                </div>
            </div>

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
                    Kembali
                </a>

                <a href="{{ route('admin.ticket-categories.edit', $category->id) }}" class="btn btn-edit">
                    <i class="bi bi-pencil-square"></i>
                    Edit Kategori
                </a>
            </div>

        </div>

    </main>
</div>
</body>
</html>
