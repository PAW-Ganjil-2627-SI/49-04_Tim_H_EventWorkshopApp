<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Event Management</title>

    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Montserrat', sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            background: #f5f6f5;
        }

        .left-side {
            width: 45%;
            background: #3ccf6e;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 65px;
            color: #111312;
        }

        .left-side h1 {
            font-size: 42px;
            font-weight: 800;
            line-height: 1.3;
            margin-bottom: 20px;
        }

        .left-side p {
            font-size: 14px;
            line-height: 1.9;
            max-width: 400px;
        }

        .right-side {
            width: 55%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 35px;
        }

        .register-card {
            width: 100%;
            max-width: 440px;
            background: white;
            padding: 38px;
            border-radius: 16px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.05);
        }

        .register-card h2 {
            font-size: 27px;
            font-weight: 800;
            margin-bottom: 9px;
        }

        .subtitle {
            color: #8d918e;
            font-size: 12px;
            margin-bottom: 27px;
        }

        .form-group {
            margin-bottom: 17px;
        }

        label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        input {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #ececec;
            border-radius: 8px;
            font-size: 12px;
            outline: none;
        }

        input:focus {
            border-color: #3ccf6e;
        }

        .register-button {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 8px;
            background: #3ccf6e;
            color: #111312;
            font-size: 13px;
            font-weight: 800;
            cursor: pointer;
            margin-top: 5px;
            transition: 0.2s;
        }

        .register-button:hover {
            background: #1b9c4b;
            color: white;
        }

        .bottom-text {
            text-align: center;
            font-size: 12px;
            color: #8d918e;
            margin-top: 23px;
        }

        .bottom-text a {
            color: #1b9c4b;
            font-weight: 700;
            text-decoration: none;
        }

        .error {
            color: #ef4444;
            font-size: 11px;
            margin-top: 7px;
        }

        @media (max-width: 768px) {
            .left-side {
                display: none;
            }

            .right-side {
                width: 100%;
                padding: 20px;
            }
        }
    </style>
</head>

<body>

    <div class="left-side">
        <h1>Mulai Pengalaman<br>Barumu!</h1>
        <p>
            Buat akun dan temukan berbagai event serta workshop menarik.
            Perluas wawasan, tambah pengalaman, dan bangun relasi baru
            melalui satu platform.
        </p>
    </div>

    <div class="right-side">
        <div class="register-card">

            <h2>Buat Akun</h2>
            <p class="subtitle">Lengkapi data berikut untuk mendaftar.</p>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="form-group">
                    <label for="name">Nama Lengkap</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Masukkan nama lengkap"
                        required
                        autofocus
                        autocomplete="name"
                    >
                    @error('name')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Masukkan email"
                        required
                        autocomplete="username"
                    >
                    @error('email')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Minimal 8 karakter"
                        required
                        autocomplete="new-password"
                    >
                    @error('password')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Konfirmasi Password</label>
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Masukkan ulang password"
                        required
                        autocomplete="new-password"
                    >
                </div>

                <button type="submit" class="register-button">
                    Daftar Sekarang
                </button>
            </form>

            <div class="bottom-text">
                Sudah punya akun?
                <a href="{{ route('login') }}">Login</a>
            </div>

            <div class="bottom-text" style="margin-top:14px;">
                <a href="{{ url('/') }}">Kembali ke halaman utama</a>
            </div>

        </div>
    </div>

</body>
</html>

