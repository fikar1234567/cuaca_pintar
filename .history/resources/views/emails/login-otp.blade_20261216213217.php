
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Verifikasi OTP Cuaca Pintar</title>
</head>
<body style="font-family:Arial,sans-serif;background:#f1f5f9;padding:25px;">

    <div style="max-width:500px;margin:auto;background:white;padding:30px;border-radius:12px;border:1px solid #e2e8f0;">

        <h2 style="color:#2563eb;">🌤️ Cuaca Pintar</h2>

        <p>Halo,</p>

        <p>
            Berikut kode OTP untuk melanjutkan
            proses login aplikasi Cuaca Pintar.
        </p>

        <div style="background:#eff6ff;padding:20px;text-align:center;border-radius:10px;">

            <h1 style="letter-spacing:8px;color:#1d4ed8;">
                {{ $kodeOTP }}
            </h1>

        </div>

        <p>
            Kode berlaku selama
            <strong>{{ $masaBerlaku }} menit</strong>.
        </p>

        <p>
            Jangan berikan kode OTP ini kepada siapa pun.
        </p>

        <hr>

        <small style="color:#64748b;">
            Email otomatis dari Sistem Cuaca Pintar.
        </small>

    </div>

</body>
</html>
