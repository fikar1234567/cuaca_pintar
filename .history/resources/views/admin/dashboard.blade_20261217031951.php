<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Admin - CuacaPintar</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            color: #18334d;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 250px;
            background: #102b46;
            color: white;
            padding: 30px 22px;
        }

        .logo {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 45px;
        }

        .logo span {
            color: #38bdf8;
        }

        .menu-title {
            color: #91a9bc;
            font-size: 12px;
            margin-bottom: 15px;
            text-transform: uppercase;
        }

        .menu {
            display: block;
            padding: 13px 15px;
            background: #183e5d;
            color: white;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
        }

        .main {
            flex: 1;
            padding: 35px;
            min-width: 0;
        }

        .topbar {
            background: white;
            padding: 22px 25px;
            border-radius: 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 30px;
        }

        .topbar h1 {
            font-size: 23px;
        }

        .admin-info {
            color: #0788ce;
            font-size: 13px;
            font-weight: bold;
        }

        .welcome {
            background: linear-gradient(120deg, #087eb8, #06b6d4);
            padding: 35px;
            border-radius: 14px;
            color: white;
            margin-bottom: 25px;
        }

        .welcome h2 {
            font-size: 25px;
            margin-bottom: 12px;
        }

        .welcome p {
            font-size: 14px;
            line-height: 1.7;
            color: #e0f7ff;
        }

        .section-title {
            margin-bottom: 18px;
            font-size: 18px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            border: 1px solid #e5edf3;
            transition: transform .2s, box-shadow .2s;
        }

        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px rgba(16, 43, 70, .08);
        }

        .stat-number {
            color: #087eb8 !important;
            font-size: 30px !important;
            font-weight: bold;
            margin-bottom: 12px;

        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            border: 1px solid #e5edf3;
        }

        .card .icon {
            font-size: 27px;
            margin-bottom: 15px;
        }

        .card h3 {
            font-size: 15px;
            margin-bottom: 10px;
        }

        .card p {
            color: #8293a3;
            font-size: 13px;
            line-height: 1.6;
        }

        .footer {
            margin-top: 35px;
            text-align: center;
            color: #94a3b8;
            font-size: 12px;
        }

        @media (max-width: 800px) {
            .cards {
                grid-template-columns: 1fr;
            }

            .sidebar {
                width: 190px;
            }

            .main {
                padding: 20px;
            }
        }

        @media (max-width: 550px) {
            .layout {
                display: block;
            }

            .sidebar {
                width: 100%;
                padding: 20px;
            }

            .logo {
                margin-bottom: 20px;
            }

            .main {
                padding: 18px;
            }
        }
    </style>
</head>

<body>

    <div class="layout">

        <aside class="sidebar">

            <div class="logo">
                Cuaca<span>Pintar</span>
            </div>

            <div class="menu-title">Menu Administrator</div>

            <a href="{{ route('admin.dashboard') }}" class="menu">
                🏠 Dashboard Admin
            </a>

            <a href="{{ route('admin.users.index') }}"
                class="menu"
                style="margin-top: 10px;">
                Manajemen Pengguna
            </a>

            <a href="{{ route('admin.security.index') }}"
                class="menu"
                style="margin-top: 10px;">
                Catatan Keamanan
            </a>

            <form action="{{ route('logout') }}"
                method="POST"
                style="margin-top: 20px;">

                @csrf

                <button type="submit"
                    style="
                        width: 100%;
                        padding: 13px 15px;
                        border: none;
                        border-radius: 8px;
                        background: #dc3545;
                        color: white;
                        text-align: left;
                        font-size: 14px;
                        cursor: pointer;
                    ">
                    ↪ Logout
                </button>

            </form>

        </aside>

        <main class="main">

            <header class="topbar">
                <h1>Dashboard Administrator</h1>

                <div class="admin-info">
                    ADMINISTRATOR
                </div>
            </header>

            <section class="welcome">

                <h2>
                    Selamat Datang,
                    {{ $admin->nama }}!
                </h2>

                <p>
                    Kamu berhasil masuk ke halaman administrator
                    CuacaPintar. Seluruh akses dashboard ini
                    dilindungi oleh sistem autentikasi dan
                    verifikasi OTP.
                </p>

            </section>

            <h2 class="section-title">Informasi Sistem</h2>

            <section class="cards">

                <div class="card">
                    <div class="icon">👥</div>
                    <h3>Total Pengguna</h3>
                    <p class="stat-number">{{ $totalUsers }}</p>
                    <p>Seluruh akun terdaftar di CuacaPintar.</p>
                </div>

                <div class="card">
                    <div class="icon">🛡️</div>
                    <h3>Administrator</h3>
                    <p class="stat-number">{{ $totalAdmin }}</p>
                    <p>Jumlah akun administrator.</p>
                </div>

                <div class="card">
                    <div class="icon">👤</div>
                    <h3>Pengguna Biasa</h3>
                    <p class="stat-number">{{ $totalUser }}</p>
                    <p>Jumlah akun pengguna.</p>
                </div>

                <div class="card">
                    <div class="icon">✅</div>
                    <h3>Akun Aktif</h3>
                    <p class="stat-number">{{ $totalAktif }}</p>
                    <p>Pengguna yang memiliki status aktif.</p>
                </div>

                <div class="card">
                    <div class="icon">⛔</div>
                    <h3>Akun Nonaktif</h3>
                    <p class="stat-number">{{ $totalNonaktif }}</p>
                    <p>Pengguna yang berstatus nonaktif.</p>
                </div>

                <div class="card">
                    <div class="icon">🔒</div>
                    <h3>Akun Terkunci</h3>
                    <p class="stat-number">{{ $totalTerkunci }}</p>
                    <p>Pengguna yang berstatus terkunci.</p>
                </div>

            </section>

            <div class="footer">
                &copy; {{ date('Y') }} CuacaPintar.
                Administrator Panel.
            </div>

        </main>

    </div>

</body>

</html>