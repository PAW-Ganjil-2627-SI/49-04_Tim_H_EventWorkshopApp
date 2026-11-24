<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - Event Management</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            font-family: 'Montserrat', sans-serif;
        }

        body {
            background: #f5f6f5;
            color: #111312;
        }

        .profile-page {
            max-width: 1000px;
            margin: auto;
            padding: 45px 25px;
        }

        .top-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .top-section h1 {
            font-size: 28px;
            font-weight: 800;
        }

        .top-section p {
            font-size: 12px;
            color: #8d918e;
            margin-top: 7px;
        }

        .back-button {
            padding: 12px 18px;
            background: #3ccf6e;
            color: #111312;
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;
            border-radius: 7px;
        }

        .back-button:hover {
            background: #1b9c4b;
            color: white;
        }

        .profile-card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            border: 1px solid #ececec;
            margin-bottom: 22px;
        }

        .profile-card button {
            background: #3ccf6e !important;
            color: #111312 !important;
            border-radius: 7px !important;
            font-weight: 700 !important;
            font-size: 12px !important;
            padding: 11px 20px !important;
            border: none !important;
        }

        .profile-card button:hover {
            background: #1b9c4b !important;
            color: white !important;
        }

        .profile-card input {
            border-radius: 7px !important;
            border-color: #ececec !important;
            font-size: 13px !important;
        }

        .profile-card input:focus {
            border-color: #3ccf6e !important;
            --tw-ring-color: #3ccf6e !important;
        }

        @media (max-width: 600px) {
            .profile-page {
                padding: 25px 15px;
            }

            .profile-card {
                padding: 20px;
            }

            .top-section {
                align-items: flex-start;
                gap: 15px;
            }
        }
    </style>
</head>

<body>

    <main class="profile-page">

        <div class="top-section">
            <div>
                <h1>Profile Saya</h1>
                <p>Kelola informasi akun dan keamanan profilmu.</p>
            </div>

            <a href="{{ url('/dashboard') }}" class="back-button">
                Kembali ke Dashboard
            </a>
        </div>

        <div class="profile-card">
            @include('profile.partials.update-profile-information-form')
        </div>

        <div class="profile-card">
            @include('profile.partials.update-password-form')
        </div>

        <div class="profile-card">
            @include('profile.partials.delete-user-form')
        </div>

    </main>

</body>
</html>
