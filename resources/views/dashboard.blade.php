
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pengguna - CuacaPintar</title>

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

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 265px;
            height: 100vh;
            padding: 28px 20px;
            background: #102b46;
            color: white;
            display: flex;
            flex-direction: column;
        }

        .logo {
            font-size: 25px;
            font-weight: bold;
            margin-bottom: 12px;
        }

        .logo span {
            color: #38bdf8;
        }

        .sidebar-description {
            color: #a9c2d7;
            font-size: 12px;
            margin-bottom: 35px;
        }

        .menu-title {
            color: #8ba9c2;
            font-size: 11px;
            font-weight: bold;
            margin: 10px 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .menu-link {
            display: block;
            padding: 13px 14px;
            margin-bottom: 7px;
            color: #dceaf5;
            text-decoration: none;
            font-size: 14px;
            border-radius: 8px;
            transition: .2s;
        }

        .menu-link:hover,
        .menu-link.active {
            background: #183e5d;
            color: white;
        }

        .menu-link.active {
            border-left: 4px solid #38bdf8;
        }

        .menu-link.disabled {
            opacity: .45;
            cursor: not-allowed;
        }

        .sidebar-bottom {
            margin-top: auto;
        }

        .logout-button {
            width: 100%;
            padding: 13px;
            border: none;
            border-radius: 8px;
            background: #dc3545;
            color: white;
            text-align: left;
            font-size: 14px;
            cursor: pointer;
        }

        .logout-button:hover {
            background: #bb2635;
        }

        .main {
            margin-left: 265px;
            padding: 30px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding: 20px 25px;
            background: white;
            border-radius: 12px;
            margin-bottom: 25px;
            box-shadow: 0 3px 12px rgba(0,0,0,.04);
        }

        .topbar h2 {
            font-size: 21px;
        }

        .user-info {
            font-size: 13px;
            color: #64748b;
            text-align: right;
        }

        .welcome {
            padding: 35px;
            background: linear-gradient(120deg, #087eb8, #06b6d4);
            color: white;
            border-radius: 15px;
            margin-bottom: 28px;
            box-shadow: 0 8px 20px rgba(8,126,184,.15);
        }

        .welcome h1 {
            font-size: 27px;
            margin-bottom: 12px;
        }

        .welcome p {
            line-height: 1.8;
            font-size: 14px;
            color: #e0f7ff;
            max-width: 650px;
        }

        .section-title {
            font-size: 19px;
            margin-bottom: 17px;
        }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 28px;
        }

        .feature-card {
            background: white;
            padding: 23px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 3px 12px rgba(0,0,0,.03);
            min-height: 175px;
            display: flex;
            flex-direction: column;
        }

        .feature-icon {
            width: 45px;
            height: 45px;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 10px;
            background: #e0f2fe;
            color: #087eb8;
            font-size: 22px;
            margin-bottom: 15px;
        }

        .feature-card h3 {
            font-size: 16px;
            margin-bottom: 9px;
        }

        .feature-card p {
            font-size: 13px;
            line-height: 1.6;
            color: #64748b;
            margin-bottom: 15px;
        }

        .feature-action {
            display: inline-block;
            margin-top: auto;
            color: #087eb8;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
        }

        .feature-action:hover {
            text-decoration: underline;
        }

        .feature-action.disabled {
            color: #94a3b8;
            cursor: default;
            text-decoration: none;
        }

        .information {
            background: white;
            padding: 23px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
        }

        .information h3 {
            margin-bottom: 10px;
            font-size: 16px;
        }

        .information p {
            color: #64748b;
            line-height: 1.7;
            font-size: 13px;
        }

        @media(max-width: 1000px) {
            .feature-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media(max-width: 650px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
                min-height: auto;
            }

            .sidebar-bottom {
                margin-top: 20px;
            }

            .main {
                margin-left: 0;
                padding: 18px;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .user-info {
                text-align: left;
            }

            .welcome {
                padding: 25px;
            }

            .welcome h1 {
                font-size: 22px;
            }

            .feature-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <aside class="sidebar">

        <div class="logo">
            Cuaca<span>Pintar</span>
        </div>

        <p class="sidebar-description">
            Sistem Informasi Cuaca dan Kelautan
        </p>

        <div class="menu-title">Menu Utama</div>

        <a href="{{ route('dashboard') }}"
           class="menu-link active">
            Dashboard
        </a>

        <a href="{{ route('cuaca.prediksi') }}"
           class="menu-link">
            Prediksi Cuaca
        </a>

        <a href="{{ route('cuaca.prediksi') }}"
           class="menu-link">
            Prakiraan Cuaca
        </a>

        <a href="#"
           class="menu-link disabled"
           aria-disabled="true">
            Pasang Surut
        </a>

        <a href="#"
           class="menu-link disabled"
           aria-disabled="true">
            Riwayat Pencarian
        </a>

        <a href="#"
           class="menu-link disabled"
           aria-disabled="true">
            Profil Pengguna
        </a>

        <div class="sidebar-bottom">
            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit" class="logout-button">
                    Logout
                </button>
            </form>
        </div>

    </aside>

    <main class="main">

        <header class="topbar">
            <h2>Dashboard Pengguna</h2>

            <div class="user-info">
                <strong>{{ $user->nama }}</strong>
                <br>
                {{ $user->email }}
            </div>
        </header>

        <section class="welcome">
            <h1>Selamat Datang, {{ $user->nama }}!</h1>

            <p>
                Selamat datang di CuacaPintar.
                Gunakan aplikasi ini untuk memperoleh informasi
                cuaca, memantau kondisi perairan, dan melihat
                riwayat pencarian lokasi.
            </p>
        </section>

        <h2 class="section-title">Layanan CuacaPintar</h2>

        <section class="feature-grid">

            <div class="feature-card">
                <div class="feature-icon">☀</div>
                <h3>Prediksi Cuaca</h3>
                <p>
                    Cari lokasi dan lihat informasi cuaca
                    berdasarkan koordinat wilayah.
                </p>
                <a href="{{ route('cuaca.prediksi') }}"
                   class="feature-action">
                    Buka Prediksi Cuaca →
                </a>
            </div>

            <div class="feature-card">
                <div class="feature-icon">🌤</div>
                <h3>Prakiraan Cuaca</h3>
                <p>
                    Lihat informasi suhu, kelembapan,
                    kecepatan angin, dan peluang hujan.
                </p>
                <a href="{{ route('cuaca.prediksi') }}"
                   class="feature-action">
                    Lihat Prakiraan →
                </a>
            </div>

            <div class="feature-card">
                <div class="feature-icon">🌊</div>
                <h3>Pasang Surut Air Laut</h3>
                <p>
                    Fitur informasi perubahan ketinggian
                    air laut. Data simulasi akan diberi label
                    dengan jelas.
                </p>
                <span class="feature-action disabled">
                    Dalam Pengembangan
                </span>
            </div>

            <div class="feature-card">
                <div class="feature-icon">◷</div>
                <h3>Riwayat Pencarian</h3>
                <p>
                    Lihat kembali lokasi yang pernah
                    dicari melalui akun pengguna.
                </p>
                <span class="feature-action disabled">
                    Dalam Pengembangan
                </span>
            </div>

            <div class="feature-card">
                <div class="feature-icon">👤</div>
                <h3>Profil Pengguna</h3>
                <p>
                    Informasi akun dan identitas
                    pengguna CuacaPintar.
                </p>
                <span class="feature-action disabled">
                    Dalam Pengembangan
                </span>
            </div>

        </section>

        <section class="information">
            <h3>Informasi Aplikasi</h3>
            <p>
                CuacaPintar menyediakan informasi cuaca
                dan fitur pendukung pemantauan kondisi laut.
                Informasi simulasi pasang surut bukan merupakan
                data observasi atau jaminan keselamatan pelayaran.
            </p>
        </section>

    </main>

</body>
</html>
