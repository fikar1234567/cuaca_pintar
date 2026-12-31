<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - CuacaPintar</title>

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
            min-height: 540px;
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
            padding: 55px 42px;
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
            margin-bottom: 30px;
            line-height: 1.6;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 9px;
            font-size: 14px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 14px 15px;
            border: 1px solid #dce6ee;
            border-radius: 9px;
            outline: none;
            font-size: 14px;
            transition: .2s;
        }

        input:focus {
            border-color: #0788ce;
            box-shadow: 0 0 0 3px rgba(7, 136, 206, .1);
        }

        .btn-login {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 9px;
            background: #087eb8;
            color: white;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: .2s;
            margin-top: 5px;
        }

        .btn-login:hover {
            background: #05699d;
            transform: translateY(-1px);
        }

        .alert {
            padding: 13px 15px;
            border-radius: 9px;
            margin-bottom: 20px;
            font-size: 13px;
            line-height: 1.6;
        }

        .alert-error {
            color: #991b1b;
            background: #fee2e2;
            border: 1px solid #fecaca;
        }

        .alert-success {
            color: #166534;
            background: #dcfce7;
            border: 1px solid #bbf7d0;
        }

        .footer {
            margin-top: 28px;
            text-align: center;
            font-size: 12px;
            color: #91a0ae;
        }

        .register-link {
            margin-top: 20px;
            text-align: center;
            font-size: 13px;
            color: #64748b;
        }

        .register-link a {
            color: #087eb8;
            font-weight: bold;
            text-decoration: none;
        }

        .register-link a:hover {
            text-decoration: underline;
        }

        @media (max-width: 700px) {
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

            <h1>Selamat Datang Kembali!</h1>

            <p>
                Pantau informasi cuaca, kondisi lingkungan,
                dan prakiraan cuaca melalui satu platform
                yang mudah digunakan.
            </p>

            <div class="weather-icon">🌤️</div>
        </div>

        <div class="form-area">

            <h2>Masuk Akun</h2>

            <p class="subtitle">
                Silakan masukkan email dan password
                untuk melanjutkan ke aplikasi CuacaPintar.
            </p>

            @if (session('error'))
            <div class="alert alert-error">
                {{ session('error') }}
            </div>
            @endif

            @if (session('status'))
            <div class="alert alert-success">
                {{ session('status') }}
            </div>
            @endif

            @if ($errors->any())
            <div class="alert alert-error">
                @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
                @endforeach
            </div>
            @endif

            <form action="{{ route('login.proses') }}" method="POST">

                @csrf

                <div class="form-group">
                    <label for="email">Alamat Email</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Masukkan email"
                        value="{{ old('email') }}"
                        maxlength="150"
                        autocomplete="email"
                        required
                        autofocus>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Masukkan password"
                        autocomplete="current-password"
                        required>
                </div>

                <button type="submit" class="btn-login">
                    Masuk ke CuacaPintar
                </button>

            </form>

            <div class="register-link">
                Belum punya akun?
                <a href="{{ route('register') }}">Daftar Sekarang</a>
            </div>

            <div class="footer">
                &copy; {{ date('Y') }} CuacaPintar.
                Sistem Informasi Prakiraan Cuaca.
            </div>

        </div>

    </div>

</body>

</html>