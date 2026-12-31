
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Pengguna - CuacaPintar</title>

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
            background: #dc3545;
            color: white;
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
            border: 1px solid #e5edf3;
            border-radius: 12px;
        }

        .form-card h2 {
            font-size: 18px;
            margin-bottom: 8px;
        }

        .form-subtitle {
            color: #8293a3;
            font-size: 13px;
            line-height: 1.6;
            margin-bottom: 25px;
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
            background: white;
            font-size: 14px;
            outline: none;
        }

        input:focus,
        select:focus {
            border-color: #0788ce;
            box-shadow: 0 0 0 3px rgba(7, 136, 206, .08);
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .help {
            color: #8293a3;
            font-size: 12px;
            margin-top: 7px;
            line-height: 1.5;
        }

        .alert-error {
            padding: 14px;
            margin-bottom: 20px;
            border-radius: 8px;
            color: #991b1b;
            background: #fee2e2;
            border: 1px solid #fecaca;
            font-size: 13px;
            line-height: 1.8;
        }

        .alert-info {
            padding: 14px;
            margin-bottom: 22px;
            border-radius: 8px;
            color: #075985;
            background: #e0f2fe;
            border: 1px solid #bae6fd;
            font-size: 13px;
            line-height: 1.7;
        }

        .actions {
            display: flex;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 25px;
        }

        .btn {
            padding: 13px 20px;
            border: none;
            border-radius: 8px;
            display: inline-block;
            text-decoration: none;
            text-align: center;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
        }

        .btn-save {
            background: #087eb8;
            color: white;
        }

        .btn-save:hover {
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

            .form-card {
                padding: 22px;
            }

            .form-row {
                grid-template-columns: 1fr;
                gap: 0;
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
            <h1>Edit Pengguna</h1>
        </header>

        <p class="description">
            Perbarui informasi dan hak akses akun pengguna
            yang terdaftar di CuacaPintar.
        </p>

        <section class="form-card">

            <h2>Formulir Edit Pengguna</h2>

            <p class="form-subtitle">
                Perbarui data pengguna dengan teliti.
            </p>

            @if ($errors->any())
                <div class="alert-error">
                    <strong>Periksa kembali data berikut:</strong>

                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <div class="alert-info">
                Kosongkan kolom password jika tidak ingin mengganti
                password pengguna. Perubahan email, password, role,
                atau status akan mencabut sesi login lama pengguna.
            </div>

            <form action="{{ route('admin.users.update', $user->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="nama">Nama Lengkap</label>

                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        value="{{ old('nama', $user->nama) }}"
                        maxlength="100"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="email">Alamat Email</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email', $user->email) }}"
                        maxlength="150"
                        required
                    >

                    <p class="help">
                        Jika email diubah, alamat baru harus diverifikasi kembali.
                    </p>
                </div>

                <div class="form-row">

                    <div class="form-group">
                        <label for="password">Password Baru</label>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            minlength="8"
                            autocomplete="new-password"
                            placeholder="Kosongkan jika tidak diubah"
                        >

                        <p class="help">
                            Minimal 8 karakter apabila ingin mengganti password.
                        </p>
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation">
                            Konfirmasi Password Baru
                        </label>

                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            minlength="8"
                            autocomplete="new-password"
                            placeholder="Ulangi password baru"
                        >
                    </div>

                </div>

                <div class="form-row">

                    <div class="form-group">
                        <label for="role">Hak Akses / Role</label>

                        <select id="role" name="role" required>

                            <option value="user"
                                {{ old('role', $user->role) === 'user' ? 'selected' : '' }}>
                                User
                            </option>

                            <option value="admin"
                                {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>
                                Administrator
                            </option>

                        </select>
                    </div>

                    <div class="form-group">
                        <label for="status">Status Akun</label>

                        <select id="status" name="status" required>

                            <option value="aktif"
                                {{ old('status', $user->status) === 'aktif' ? 'selected' : '' }}>
                                Aktif
                            </option>

                            <option value="nonaktif"
                                {{ old('status', $user->status) === 'nonaktif' ? 'selected' : '' }}>
                                Nonaktif
                            </option>

                            <option value="terkunci"
                                {{ old('status', $user->status) === 'terkunci' ? 'selected' : '' }}>
                                Terkunci
                            </option>

                        </select>
                    </div>

                </div>

                <div class="actions">

                    <a href="{{ route('admin.users.index') }}"
                       class="btn btn-cancel">
                        Batal
                    </a>

                    <button type="submit" class="btn btn-save">
                        Simpan Perubahan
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
