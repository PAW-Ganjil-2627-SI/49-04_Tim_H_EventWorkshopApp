<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Event Management</title>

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
            width: 50%;
            background: #3ccf6e;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 70px;
            color: #111312;
        }

        .left-side h1 {
            font-size: 42px;
            font-weight: 800;
            line-height: 1.3;
            margin-bottom: 20px;
        }

        .left-side p {
            font-size: 15px;
            line-height: 1.8;
            max-width: 420px;
        }

        .right-side {
            width: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            background: white;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.05);
        }

        .login-card h2 {
            font-size: 28px;
            font-weight: 800;
            color: #111312;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #8d918e;
            font-size: 13px;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #ececec;
            border-radius: 8px;
            font-size: 13px;
            outline: none;
        }

        input:focus {
            border-color: #3ccf6e;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            color: #666;
            margin-bottom: 22px;
        }

        .remember input {
            accent-color: #1b9c4b;
        }

        .login-button {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 8px;
            background: #3ccf6e;
            color: #111312;
            font-size: 14px;
            font-weight: 800;
            cursor: pointer;
            transition: 0.2s;
        }

        .login-button:hover {
            background: #1b9c4b;
            color: white;
        }

        .bottom-text {
            text-align: center;
            font-size: 12px;
            color: #8d918e;
            margin-top: 25px;
        }

        .bottom-text a,
        .forgot a {
            color: #1b9c4b;
            font-weight: 700;
            text-decoration: none;
        }

        .forgot {
            text-align: right;
            font-size: 11px;
            margin-top: -10px;
            margin-bottom: 20px;
        }

        .error {
            color: #ef4444;
            font-size: 12px;
            margin-top: 7px;
        }

        .alert {
            background: #fee2e2;
            color: #b91c1c;
            padding: 12px;
            border-radius: 8px;
            font-size: 12px;
            margin-bottom: 20px;
        }

        @media (max-width: 768px) {
            .left-side {
                display: none;
            }

            .right-side {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <div class="left-side">
        <h1>Selamat Datang<br> Kembali!</h1>
        <p>
            Masuk ke akunmu dan temukan berbagai event menarik.
            Mulai pengalaman baru dan jangan lewatkan kesempatan
            untuk berkembang bersama.
        </p>
    </div>

    <div class="right-side">
        <div class="login-card">

            <h2>Login</h2>
            <p class="subtitle">Silakan masuk menggunakan akunmu.</p>

            @if ($errors->any())
                <div class="alert">
                    Email atau password yang kamu masukkan tidak sesuai.
                </div>
            @endif

            @if (session('status'))
                <div class="alert" style="background:#dcfce7;color:#166534;">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="form-group">
                    <label for="email">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Masukkan email"
                        required
                        autofocus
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
                        placeholder="Masukkan password"
                        required
                        autocomplete="current-password"
                    >
                    @error('password')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="remember">
                    <input type="checkbox" id="remember" name="remember">
                    <label for="remember" style="margin:0;font-weight:500;">
                        Ingat saya
                    </label>
                </div>

                <button type="submit" class="login-button">
                    Masuk
                </button>
            </form>

            <div class="bottom-text">
                Belum punya akun?
                <a href="{{ route('register') }}">Daftar sekarang</a>
            </div>

            <div class="bottom-text" style="margin-top:15px;">
                <a href="{{ url('/') }}">Kembali ke halaman utama</a>
            </div>

        </div>
    </div>

</body>
</html>
