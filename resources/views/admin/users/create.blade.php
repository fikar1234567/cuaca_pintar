<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Pengguna - CuacaPintar</title>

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
            flex-shrink: 0;
            background: #102b46;
            color: white;
            padding: 30px 22px;
        }

        .logo {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 40px;
        }

        .logo span {
            color: #38bdf8;
        }

        .menu-title {
            color: #91a9bc;
            font-size: 12px;
            margin-bottom: 15px;
        }

        .menu {
            display: block;
            padding: 13px 15px;
            border-radius: 8px;
            color: white;
            text-decoration: none;
            font-size: 14px;
            margin-bottom: 10px;
        }

        .menu:hover,
        .menu.active {
            background: #183e5d;
        }

        .logout-button {
            width: 100%;
            padding: 13px 15px;
            border: none;
            border-radius: 8px;
            color: white;
            background: #dc3545;
            text-align: left;
            font-size: 14px;
            cursor: pointer;
        }

        .main {
            flex: 1;
            min-width: 0;
            padding: 30px;
        }

        .topbar {
            background: white;
            padding: 22px 25px;
            border-radius: 12px;
            margin-bottom: 25px;
        }

        .topbar h1 {
            font-size: 23px;
        }

        .description {
            color: #8293a3;
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 22px;
        }

        .form-card {
            max-width: 750px;
            background: white;
            padding: 30px;
            border-radius: 12px;
            border: 1px solid #e5edf3;
        }

        .form-card h2 {
            font-size: 18px;
            margin-bottom: 8px;
        }

        .form-subtitle {
            color: #8293a3;
            font-size: 13px;
            margin-bottom: 25px;
            line-height: 1.6;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 9px;
        }

        input,
        select {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #dce6ee;
            border-radius: 8px;
            font-size: 14px;
            outline: none;
            background: white;
        }

        input:focus,
        select:focus {
            border-color: #0788ce;
            box-shadow: 0 0 0 3px rgba(7, 136, 206, .08);
        }

        .help {
            margin-top: 7px;
            font-size: 12px;
            color: #8293a3;
            line-height: 1.5;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .alert-error {
            padding: 15px;
            border-radius: 8px;
            color: #991b1b;
            background: #fee2e2;
            border: 1px solid #fecaca;
            margin-bottom: 22px;
            font-size: 13px;
            line-height: 1.8;
        }

        .alert-info {
            padding: 14px;
            border-radius: 8px;
            color: #075985;
            background: #e0f2fe;
            border: 1px solid #bae6fd;
            margin-bottom: 22px;
            font-size: 13px;
            line-height: 1.7;
        }

        .actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 25px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-block;
            padding: 13px 20px;
            border-radius: 8px;
            border: none;
            font-size: 13px;
            font-weight: bold;
            text-decoration: none;
            cursor: pointer;
        }

        .btn-submit {
            background: #087eb8;
            color: white;
        }

        .btn-submit:hover {
            background: #05699d;
        }

        .btn-cancel {
            background: #e2e8f0;
            color: #18334d;
        }

        .footer {
            margin-top: 30px;
            text-align: center;
            color: #94a3b8;
            font-size: 12px;
        }

        @media (max-width: 700px) {
            .layout {
                display: block;
            }

            .sidebar {
                width: 100%;
                padding: 22px;
            }

            .main {
                padding: 18px;
            }

            .form-row {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .form-card {
                padding: 22px;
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

        <div class="menu-title">MENU ADMINISTRATOR</div>

        <a href="{{ route('admin.dashboard') }}" class="menu">
            Dashboard Admin
        </a>

        <a href="{{ route('admin.users.index') }}" class="menu active">
            Manajemen Pengguna
        </a>

        <form action="{{ route('logout') }}" method="POST"
              style="margin-top: 25px;">
            @csrf

            <button type="submit" class="logout-button">
                Logout
            </button>
        </form>

    </aside>

    <main class="main">

        <header class="topbar">
            <h1>Tambah Pengguna</h1>
        </header>

        <p class="description">
            Tambahkan akun baru ke dalam sistem CuacaPintar.
            Pastikan email yang dimasukkan benar dan dapat menerima OTP.
        </p>

        <section class="form-card">

            <h2>Formulir Pengguna Baru</h2>

            <p class="form-subtitle">
                Lengkapi informasi berikut untuk membuat akun baru.
            </p>

            @if ($errors->any())
                <div class="alert-error">
                    <strong>Periksa kembali data yang dimasukkan:</strong>

                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <div class="alert-info">
                Akun baru akan menggunakan verifikasi OTP ketika login.
                Pastikan pemilik akun dapat mengakses alamat email yang didaftarkan.
            </div>

            <form action="{{ route('admin.users.store') }}" method="POST">

                @csrf

                <div class="form-group">
                    <label for="nama">Nama Lengkap</label>

                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        value="{{ old('nama') }}"
                        maxlength="100"
                        placeholder="Masukkan nama lengkap"
                        autocomplete="name"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="email">Alamat Email</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        maxlength="150"
                        placeholder="contoh@email.com"
                        autocomplete="email"
                        required
                    >

                    <p class="help">
                        Gunakan email aktif yang dapat menerima kode OTP.
                    </p>
                </div>

                <div class="form-row">

                    <div class="form-group">
                        <label for="password">Password</label>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            minlength="8"
                            autocomplete="new-password"
                            placeholder="Minimal 8 karakter"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation">
                            Konfirmasi Password
                        </label>

                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            minlength="8"
                            autocomplete="new-password"
                            placeholder="Ulangi password"
                            required
                        >
                    </div>

                </div>

                <div class="form-row">

                    <div class="form-group">
                        <label for="role">Hak Akses / Role</label>

                        <select id="role" name="role" required>
                            <option value="user"
                                {{ old('role', 'user') === 'user' ? 'selected' : '' }}>
                                User
                            </option>

                            <option value="admin"
                                {{ old('role') === 'admin' ? 'selected' : '' }}>
                                Administrator
                            </option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="status">Status Akun</label>

                        <select id="status" name="status" required>
                            <option value="aktif"
                                {{ old('status', 'aktif') === 'aktif' ? 'selected' : '' }}>
                                Aktif
                            </option>

                            <option value="nonaktif"
                                {{ old('status') === 'nonaktif' ? 'selected' : '' }}>
                                Nonaktif
                            </option>

                            <option value="terkunci"
                                {{ old('status') === 'terkunci' ? 'selected' : '' }}>
                                Terkunci
                            </option>
                        </select>
                    </div>

                </div>

                <div class="actions">

                    <a href="{{ route('admin.users.index') }}"
                       class="btn btn-cancel">
                        Kembali
                    </a>

                    <button type="submit" class="btn btn-submit">
                        Simpan Pengguna
                    </button>

                </div>

            </form>

        </section>

        <div class="footer">
            &copy; {{ date('Y') }} CuacaPintar.
            Administrator Panel.
        </div>

    </main>

</div>

</body>
</html>
