<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar sebagai Pembeli - Ikan Majene</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css'])
</head>

<body class="register-design">

    <div class="register-brand">Ikan Majene</div>

    <main class="register-container">

        <h1>Daftar sebagai Pembeli</h1>
        <p class="register-description">
            Buat akun untuk mulai memesan ikan segar dari nelayan Majene.
        </p>

        <form action="{{ route('register.process') }}" method="POST">
            @csrf

            <div class="register-grid">

                <div class="register-field">
                    <label>Nama lengkap</label>
                    <input type="text" name="nama"
                        value="{{ old('nama') }}"
                        placeholder="Nama sesuai KTP"
                        class="@error('nama') field-error @enderror"
                        required>
                    @error('nama')
                        <small class="error-message">{{ $message }}</small>
                    @enderror
                </div>

                <div class="register-field">
                    <label>Username</label>
                    <input type="text" name="username"
                        value="{{ old('username') }}"
                        placeholder="contoh: wahyuni"
                        class="@error('username') field-error @enderror"
                        required>
                    @error('username')
                        <small class="error-message">{{ $message }}</small>
                    @enderror
                </div>

                <div class="register-field">
                    <label>Email</label>
                    <input type="email" name="email"
                        value="{{ old('email') }}"
                        placeholder="nama@email.com"
                        class="@error('email') field-error @enderror"
                        required>
                    @error('email')
                        <small class="error-message">{{ $message }}</small>
                    @enderror
                </div>

                <div class="register-field">
                    <label>Nomor telepon</label>
                    <input type="tel" name="no_whatsapp"
                        value="{{ old('no_whatsapp') }}"
                        placeholder="08xx-xxxx-xxxx"
                        maxlength="15"
                        oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                        class="@error('no_whatsapp') field-error @enderror"
                        required>
                    @error('no_whatsapp')
                        <small class="error-message">{{ $message }}</small>
                    @enderror
                </div>

                <div class="register-field">
                    <label>Password</label>
                    <input type="password" name="password"
                        placeholder="Minimal 8 karakter"
                        class="@error('password') field-error @enderror"
                        required>
                    @error('password')
                        <small class="error-message">{{ $message }}</small>
                    @enderror
                </div>

                <div class="register-field">
                    <label>Konfirmasi password</label>
                    <input type="password" name="password_confirmation"
                        placeholder="Ulangi password"
                        required>
                </div>

            </div>

            <button type="submit" class="register-submit">
                Daftar
            </button>

        </form>

        <div class="register-login">
            Sudah punya akun?
            <a href="{{ route('login') }}">Masuk</a>
        </div>

    </main>

</body>
</html>