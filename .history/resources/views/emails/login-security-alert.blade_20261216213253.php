
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Peringatan Keamanan Cuaca Pintar</title>
</head>
<body style="font-family:Arial,sans-serif;background:#f1f5f9;padding:25px;">

    <div style="max-width:550px;margin:auto;background:white;padding:30px;border-radius:12px;border:1px solid #e2e8f0;">

        <h2 style="color:#1e3a8a;">🌤️ Cuaca Pintar</h2>

        <div style="background:#fff7ed;padding:15px;border-radius:8px;color:#9a3412;">
            <h3>Peringatan Keamanan Akun</h3>
        </div>

        <p>Halo,</p>

        <p>
            Kami mendeteksi <strong>4 kali percobaan login
            dengan password yang salah</strong> pada akun
            Cuaca Pintar kamu.
        </p>

        <p><strong>Informasi aktivitas:</strong></p>

        <ul>
            <li>Aktivitas: Percobaan login gagal</li>
            <li>Jumlah: 4 kali</li>
            <li>Waktu: {{ $waktuKejadian }}</li>
            <li>Alamat IP: {{ $alamatIP }}</li>
        </ul>

        <p>
            Sistem menerapkan pembatasan login selama
            1 menit sebelum percobaan berikutnya.
        </p>

        <p>
            Apabila kamu tidak melakukan aktivitas tersebut,
            segera periksa keamanan akunmu.
        </p>

        <hr>

        <small style="color:#64748b;">
            Email otomatis dari Sistem Keamanan Cuaca Pintar.
            Jangan membalas email ini.
        </small>

    </div>

</body>
</html>
