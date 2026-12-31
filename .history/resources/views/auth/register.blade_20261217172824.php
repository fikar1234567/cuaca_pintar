
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - CuacaPintar</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #edf5fb;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
            color: #18334d;
        }

        .container {
            width: 100%;
            max-width: 950px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: white;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 18px 55px rgba(16, 43, 70, .13);
        }

        .welcome {
            background: linear-gradient(145deg, #102b46, #087eb8);
            color: white;
            padding: 55px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .logo {
            font-size: 27px;
            font-weight: bold;
            margin-bottom: 35px;
        }

        .logo span {
            color: #51d6ef;
        }

        .welcome h1 {
            font-size: 34px;
            line-height: 1.3;
            margin-bottom: 18px;
        }

        .welcome p {
            color: #d5e9f5;
            line-height: 1.8;
            font-size: 14px;
        }

        .weather-icon {
            font-size: 65px;
            margin-top: 35px;
        }

        .form-area {
            padding: 45px 42px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-area h2 {
            font-size: 28px;
            margin-bottom: 10px;
            color: #102b46;
        }

        .subtitle {
            color: #8293a3;
            font-size: 14px;
            margin-bottom: 25px;
            line-height: 1.6;
        }

        .form-group {
            margin-bottom: 17px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid #dce6ee;
            border-radius: 9px;
            outline: none;
            font-size: 14px;
        }

        input:focus {
            border-color: #0788ce;
            box-shadow: 0 0 0 3px rgba(7, 136, 206, .1);
        }

        .password-info {
            color: #8293a3;
            font-size: 11px;
            margin-top: 7px;
            line-height: 1.5;
        }

        .btn-register {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 9px;
            background: #087eb8;
            color: white;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 5px;
        }

        .btn-register:hover {
            background: #05699d;
        }

        .alert {
            padding: 12px 14px;
            border-radius: 9px;
            margin-bottom: 17px;
            font-size: 13px;
            line-height: 1.6;
        }

        .alert-error {
            color: #991b1b;
            background: #fee2e2;
            border: 1px solid #fecaca;
        }

        .login-link {
            margin-top: 22px;
            text-align: center;
            font-size: 13px;
            color: #64748b;
        }

        .login-link a {
            color: #087eb8;
            font-weight: bold;
            text-decoration: none;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        .footer {
            margin-top: 24px;
            text-align: center;
            font-size: 12px;
            color: #91a0ae;
        }

        @media(max-width: 700px) {
            .container {
                grid-template-columns: 1fr;
                max-width: 450px;
            }

            .welcome {
                padding: 30px;
            }

            .welcome h1 {
                font-size: 25px;
            }

            .weather-icon {
                display: none;
            }

            .form-area {
                padding: 35px 28px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="welcome">

        <div class="logo">
            Cuaca<span>Pintar</span>
        </div>

        <h1>Bergabung Bersama Kami!</h1>

        <p>
            Buat akun CuacaPintar untuk menikmati layanan
            informasi cuaca, prakiraan cuaca, dan fitur
            pendukung pemantauan kondisi lingkungan.
        </p>

        <div class="weather-icon">🌤️</div>

    </div>

    <div class="form-area">

        <h2>Buat Akun Baru</h2>

        <p class="subtitle">
            Silakan lengkapi formulir berikut untuk mendaftar
            sebagai pengguna CuacaPintar.
        </p>

        @if ($errors->any())
            <div class="alert alert-error">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('register.store') }}" method="POST">

            @csrf

            <div class="form-group">

                <label for="nama">Nama Lengkap</label>

                <input
                    type="text"
                    id="nama"
                    name="nama"
                    placeholder="Masukkan nama lengkap"
                    value="{{ old('nama') }}"
                    maxlength="100"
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
                    placeholder="contoh@email.com"
                    value="{{ old('email') }}"
                    maxlength="150"
                    autocomplete="email"
                    required
                >

            </div>

            <div class="form-group">

                <label for="password">Password</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Buat password"
                    minlength="10"
                    autocomplete="new-password"
                    required
                >

                <p class="password-info">
                    Minimal 10 karakter, mengandung huruf besar,
                    huruf kecil, dan angka.
                </p>

            </div>

            <div class="form-group">

                <label for="password_confirmation">
                    Konfirmasi Password
                </label>

                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    placeholder="Masukkan ulang password"
                    autocomplete="new-password"
                    required
                >

            </div>

            <button type="submit" class="btn-register">
                Daftar Sekarang
            </button>

        </form>

        <div class="login-link">
            Sudah punya akun?
            <a href="{{ route('login') }}">Login di sini</a>
        </div>

        <div class="footer">
            &copy; {{ date('Y') }} CuacaPintar.
            Sistem Informasi Prakiraan Cuaca.
        </div>

    </div>

</div>

</body>
</html>
