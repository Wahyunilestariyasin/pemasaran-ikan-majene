
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Email - Ikan Majene</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css'])
</head>

<body class="register-design">

    <div class="register-brand">Ikan Majene</div>

    <main class="register-container">

        <h1>Verifikasi Email</h1>

        <p class="register-description">
            Kode verifikasi telah dikirim ke email
            <strong>{{ $email }}</strong>.
            Masukkan kode OTP 6 digit untuk menyelesaikan pendaftaran.
        </p>

        @if (session('success'))
            <p class="success-message">{{ session('success') }}</p>
        @endif

        @if (session('error'))
            <p class="error-message">{{ session('error') }}</p>
        @endif

        <form action="{{ route('register.otp.verify') }}" method="POST">
            @csrf

            <div class="register-field">
                <label>Kode OTP</label>

                <input
                    type="text"
                    name="otp"
                    inputmode="numeric"
                    pattern="[0-9]{6}"
                    maxlength="6"
                    placeholder="Masukkan 6 digit OTP"
                    value="{{ old('otp') }}"
                    required
                    autofocus
                >

                @error('otp')
                    <small class="error-message">{{ $message }}</small>
                @enderror
            </div>

            <button type="submit" class="register-submit">
                Verifikasi OTP
            </button>
        </form>

        <form action="{{ route('register.otp.resend') }}" method="POST" style="margin-top: 15px;">
            @csrf

            <button type="submit" class="register-submit">
                Kirim Ulang OTP
            </button>
        </form>

        <div class="register-login">
            Salah memasukkan email?
            <a href="{{ route('register') }}">Daftar ulang</a>
        </div>

    </main>

</body>
</html>
