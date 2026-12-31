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
            width: 250px;
            height: 100vh;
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

        .menu {
            padding: 13px;
            background: #183e5d;
            border-radius: 8px;
            font-size: 14px;
        }

        .main {
            margin-left: 250px;
            padding: 35px;
        }

        .topbar {
            padding: 22px;
            background: white;
            border-radius: 12px;
            margin-bottom: 25px;
        }

        .welcome {
            padding: 35px;
            background: linear-gradient(120deg, #087eb8, #06b6d4);
            color: white;
            border-radius: 14px;
        }

        .welcome h1 {
            margin-bottom: 12px;
        }

        .welcome p {
            line-height: 1.8;
            font-size: 14px;
            color: #e0f7ff;
        }

        @media (max-width: 600px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .main {
                margin-left: 0;
                padding: 20px;
            }
        }
    </style>
</head>

<body>

    <aside class="sidebar">
        <div class="logo">
            Cuaca<span>Pintar</span>
        </div>

        <div class="menu">
            🏠 Dashboard Pengguna
        </div>

        <form action="{{ route('logout') }}"
            method="POST"
            style="margin-top: 20px;">

            @csrf

            <button type="submit"
                style="
                    width: 100%;
                    padding: 13px;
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
            <h2>Dashboard Pengguna</h2>
        </header>

        <section class="welcome">
            <h1>
                Selamat Datang, {{ $user->nama }}!
            </h1>

            <p>
                Kamu berhasil masuk ke aplikasi CuacaPintar.
                Silakan gunakan layanan informasi dan
                prakiraan cuaca yang tersedia.
            </p>
        </section>

    </main>

</body>

</html>