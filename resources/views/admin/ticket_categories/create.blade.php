<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kategori Tiket</title>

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
            --red: #ef4444;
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

        /* FORM */
        .section-heading {
            font-size: 16px;
            font-weight: 800;
            margin-bottom: 17px;
        }

        .form-container {
            background: white;
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 25px;
            width: 100%;
        }

        .form-group {
            margin-bottom: 22px;
        }

        .form-group label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .required {
            color: var(--red);
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid var(--line);
            border-radius: 8px;
            outline: none;
            font-family: inherit;
            font-size: 12px;
            color: var(--black);
            background: white;
            transition: 0.2s;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: var(--green);
            box-shadow: 0 0 0 3px rgba(60, 207, 110, 0.12);
        }

        textarea {
            min-height: 110px;
            resize: vertical;
        }

        .input-error {
            border-color: var(--red);
        }

        .error-message {
            display: block;
            color: var(--red);
            font-size: 11px;
            font-weight: 600;
            margin-top: 7px;
        }

        .actions {
            display: flex;
            gap: 12px;
            margin-top: 30px;
        }

        .btn {
            border: none;
            padding: 12px 20px;
            border-radius: 7px;
            font-family: inherit;
            font-size: 11px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn-cancel {
            background: #eeeeee;
            color: #555;
        }

        .btn-cancel:hover {
            background: #ef4444;
            color: white;
        }

        .btn-save {
            background: var(--green);
            color: var(--black);
        }

        .btn-save:hover {
            background: var(--green-dark);
            color: white;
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
                <h1>Tambah Kategori Tiket</h1>
                <p>Tambahkan kategori tiket baru untuk event.</p>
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

        <h2 class="section-heading">Form Kategori Tiket</h2>

        <div class="form-container">

            <form action="{{ route('admin.ticket-categories.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="event_id">
                        Nama Event <span class="required">*</span>
                    </label>

                    <select name="event_id" id="event_id"
                            class="@error('event_id') input-error @enderror" required>
                        <option value="">Pilih Event</option>

                        @foreach ($events as $event)
                            <option value="{{ $event->id }}"
                                {{ old('event_id') == $event->id ? 'selected' : '' }}>
                                {{ $event->nama_event }}
                            </option>
                        @endforeach
                    </select>

                    @error('event_id')
                        <small class="error-message">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="tipe_tiket">
                        Tipe Tiket <span class="required">*</span>
                    </label>

                    <select name="tipe_tiket" id="tipe_tiket"
                            class="@error('tipe_tiket') input-error @enderror" required>
                        <option value="">Pilih Tipe Tiket</option>

                        <option value="Early Bird" {{ old('tipe_tiket') == 'Early Bird' ? 'selected' : '' }}>
                            Early Bird
                        </option>

                        <option value="Regular" {{ old('tipe_tiket') == 'Regular' ? 'selected' : '' }}>
                            Regular
                        </option>

                        <option value="VIP" {{ old('tipe_tiket') == 'VIP' ? 'selected' : '' }}>
                            VIP
                        </option>
                    </select>

                    @error('tipe_tiket')
                        <small class="error-message">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="harga">
                        Harga Tiket <span class="required">*</span>
                    </label>

                    <input type="number" name="harga" id="harga"
                           placeholder="Masukkan harga tiket"
                           min="0" value="{{ old('harga') }}"
                           class="@error('harga') input-error @enderror" required>

                    @error('harga')
                        <small class="error-message">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="kuota">
                        Kuota Tiket <span class="required">*</span>
                    </label>

                    <input type="number" name="kuota" id="kuota"
                           placeholder="Masukkan jumlah kuota tiket"
                           min="0" value="{{ old('kuota') }}"
                           class="@error('kuota') input-error @enderror" required>

                    @error('kuota')
                        <small class="error-message">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="benefit">
                        Benefit <span class="required">*</span>
                    </label>

                    <textarea name="benefit" id="benefit"
                              placeholder="Tuliskan benefit yang didapatkan peserta..."
                              class="@error('benefit') input-error @enderror"
                              required>{{ old('benefit') }}</textarea>

                    @error('benefit')
                        <small class="error-message">{{ $message }}</small>
                    @enderror
                </div>

                <div class="actions">
                    <a href="{{ route('admin.ticket-categories.index') }}" class="btn btn-cancel">
                        Batal
                    </a>

                    <button type="submit" class="btn btn-save">
                        Simpan Kategori
                    </button>
                </div>

            </form>

        </div>

    </main>
</div>
</body>
</html>

