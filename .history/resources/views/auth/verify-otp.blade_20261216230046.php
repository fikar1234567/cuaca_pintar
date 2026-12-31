
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi OTP - CuacaPintar</title>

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
            justify-content: center;
            align-items: center;
            padding: 20px;
            color: #18334d;
        }

        .container {
            background: white;
            width: 100%;
            max-width: 460px;
            padding: 42px 38px;
            border-radius: 20px;
            box-shadow: 0 18px 55px rgba(16, 43, 70, .12);
            text-align: center;
        }

        .logo {
            color: #102b46;
            font-size: 25px;
            font-weight: bold;
            margin-bottom: 30px;
        }

        .logo span {
            color: #0788ce;
        }

        .otp-icon {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: #e0f2fe;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 35px;
            margin: 0 auto 22px;
        }

        h1 {
            font-size: 26px;
            color: #102b46;
            margin-bottom: 12px;
        }

        .description {
            color: #8191a0;
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 18px;
        }

        .email {
            display: inline-block;
            color: #087eb8;
            font-weight: bold;
            background: #eff8ff;
            padding: 8px 13px;
            border-radius: 7px;
            font-size: 13px;
            margin-bottom: 25px;
            overflow-wrap: anywhere;
        }

        .otp-input {
            width: 100%;
            padding: 17px 12px;
            border: 1px solid #dce6ee;
            border-radius: 10px;
            text-align: center;
            font-size: 27px;
            font-weight: bold;
            letter-spacing: 12px;
            color: #102b46;
            outline: none;
            margin-bottom: 20px;
            transition: .2s;
        }

        .otp-input:focus {
            border-color: #0788ce;
            box-shadow: 0 0 0 3px rgba(7, 136, 206, .1);
        }

        .btn-verify {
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
        }

        .btn-verify:hover {
            background: #05699d;
            transform: translateY(-1px);
        }

        .alert {
            padding: 12px 14px;
            border-radius: 9px;
            margin-bottom: 20px;
            text-align: left;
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

        .security-note {
            margin-top: 25px;
            padding: 13px;
            background: #f5f9fc;
            border-radius: 9px;
            color: #758697;
            font-size: 12px;
            line-height: 1.6;
        }

        .footer {
            margin-top: 25px;
            color: #9aa8b5;
            font-size: 12px;
        }

        @media (max-width: 480px) {
            .container {
                padding: 35px 23px;
            }

            h1 {
                font-size: 23px;
            }

            .otp-input {
                letter-spacing: 8px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="logo">
        Cuaca<span>Pintar</span>
    </div>

    <div class="otp-icon">🔐</div>

    <h1>Verifikasi OTP</h1>

    <p class="description">
        Masukkan kode OTP enam digit yang telah
        dikirimkan ke alamat email kamu.
    </p>

    <div class="email">
        {{ $emailTampil }}
    </div>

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

    <form action="{{ route('otp.verify') }}" method="POST">

        @csrf

        <input
            type="text"
            name="kode_otp"
            class="otp-input"
            placeholder="000000"
            inputmode="numeric"
            autocomplete="one-time-code"
            pattern="[0-9]{6}"
            maxlength="6"
            minlength="6"
            required
            autofocus
            aria-label="Kode OTP enam digit"
        >

        <button type="submit" class="btn-verify">
            Verifikasi Sekarang
        </button>

    </form>

    <div class="security-note">
        🔒 Demi keamanan akun, jangan berikan kode OTP
        kepada siapa pun. Kode OTP hanya berlaku
        sesuai batas waktu yang ditentukan sistem.
    </div>

    <div class="footer">
        &copy; {{ date('Y') }} CuacaPintar.
        Perlindungan Akun Pengguna.
    </div>

</div>

</body>
</html>
