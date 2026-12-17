
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Verifikasi Email</title>
</head>
<body style="font-family: Arial, sans-serif; background: #f5f5f5; padding: 30px;">
    <div style="max-width: 500px; margin: auto; background: white; padding: 30px; border-radius: 10px;">
        <h2 style="color: #176b45;">Pemasaran Ikan Majene</h2>

        <p>Halo, {{ $nama }}!</p>

        <p>Terima kasih telah mendaftar. Gunakan kode OTP berikut untuk memverifikasi alamat email kamu:</p>

        <div style="background: #eaf5ee; padding: 20px; text-align: center; border-radius: 8px;">
            <h1 style="letter-spacing: 8px; color: #176b45;">
                {{ $otp }}
            </h1>
        </div>

        <p>Kode ini hanya berlaku selama <strong>5 menit</strong>.</p>

        <p>Jangan berikan kode ini kepada siapa pun.</p>

        <p>Jika kamu tidak merasa melakukan pendaftaran, abaikan email ini.</p>

        <hr>

        <small style="color: #777;">Email otomatis dari Sistem Informasi Pemasaran Ikan Pesisir Majene.</small>
    </div>
</body>
</html>