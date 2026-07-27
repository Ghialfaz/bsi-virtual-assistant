<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="apple-touch-icon" href="/icons/icon-192.png">
    <link rel="icon" type="image/svg+xml" href="{{ asset('icons/favicon.png') }}">
    <title>Daftar - BSI Virtual Assistant</title>
    @vite('resources/css/pages/auth.css')
</head>
<body>
    <div class="auth-wrapper">
        <div class="auth-form-side">
            <div class="auth-form-container">

                {{-- <a href="{{ route('home') }}" class="auth-logo">
                    <span class="auth-logo-mark">
                        <span class="auth-logo-icon">B</span>
                    </span>
                    <span class="auth-logo-text">
                        <span class="auth-logo-title">BSI Virtual Assistant</span>
                        <span class="auth-logo-subtitle">Layanan digital perbankan syariah</span>
                    </span>
                </a> --}}

                <div class="auth-heading">
                    <h1 class="auth-title-register">Buat akun baru</h1>
                    <p class="auth-subtitle">
                        Daftar sekali, akses asisten digital kapan saja untuk membantu kebutuhan perbankan Anda.
                    </p>
                </div>

                @if ($errors->any())
                    <div class="auth-error" role="alert">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}" class="auth-form">
                    @csrf

                    <div class="form-group">
                        <label for="name">Nama Lengkap</label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="Nama lengkap"
                            autocomplete="name"
                            required
                            autofocus
                        >
                    </div>

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="Email"
                            autocomplete="email"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="no_hp">No. HP</label>
                        <input
                            type="tel"
                            id="no_hp"
                            name="no_hp"
                            value="{{ old('no_hp') }}"
                            placeholder="No. HP"
                            autocomplete="tel"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="is_nasabah">Status Nasabah</label>
                        <select id="is_nasabah" name="is_nasabah" required>
                            <option value="" disabled selected>Pilih status nasabah</option>
                            <option value="1" {{ old('is_nasabah') === '1' ? 'selected' : '' }}>Sudah nasabah BSI</option>
                            <option value="0" {{ old('is_nasabah') === '0' ? 'selected' : '' }}>Belum nasabah BSI</option>
                        </select>
                    </div>

                    <div class="form-group password-group">
                        <label for="password">Password</label>
                        <div class="password-input-wrapper">
                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Password"
                                autocomplete="new-password"
                                required
                                minlength="8"
                            >
                            <button
                                type="button"
                                class="password-toggle"
                                aria-label="Tampilkan password"
                                aria-pressed="false"
                                data-target="password"
                            >
                                <x-icon name="eye" :size="20" class="password-icon password-icon-show" />
                                <x-icon name="eye-off" :size="20" class="password-icon password-icon-hide" />
                            </button>
                        </div>
                    </div>

                    <div class="form-group password-group">
                        <label for="password_confirmation">Konfirmasi Password</label>
                        <div class="password-input-wrapper">
                            <input
                                type="password"
                                id="password_confirmation"
                                name="password_confirmation"
                                placeholder="Ulangi password"
                                autocomplete="new-password"
                                required
                                minlength="8"
                            >
                            <button
                                type="button"
                                class="password-toggle"
                                aria-label="Tampilkan password"
                                aria-pressed="false"
                                data-target="password_confirmation"
                            >
                                <x-icon name="eye" :size="20" class="password-icon password-icon-show" />
                                <x-icon name="eye-off" :size="20" class="password-icon password-icon-hide" />
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn-primary">Daftar</button>
                </form>

                <div class="auth-divider">
                    <span>atau</span>
                </div>

                <a href="{{ route('google.redirect') }}" class="btn-google">
                    <span class="btn-google-state"></span>
                    <span class="btn-google-content">
                        <span class="btn-google-icon">
                            <img src="{{ asset('icons/google.png') }}" alt="Google">
                        </span>
                        <span class="btn-google-text">Daftar dengan Google</span>
                    </span>
                </a>

                <p class="auth-footer">
                    Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
                </p>

            </div>
        </div>

        <div class="auth-illustration-side">
            <div class="illustration-glow illustration-glow-gold"></div>
            <div class="illustration-glow illustration-glow-soft"></div>
            <div class="illustration-content">
                <div class="illustration-heading">
                    <h2>Mulai perjalanan perbankan syariah Anda</h2>
                    <p>
                        Daftar sekali, akses asisten digital kapan saja untuk mendapatkan informasi layanan BSI dengan cepat.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.querySelectorAll('.password-toggle').forEach(function (toggle) {
            toggle.addEventListener('click', function () {
                const targetId = toggle.getAttribute('data-target');
                const input = document.getElementById(targetId);
                if (!input) return;
                const isPassword = input.type === 'password';
                input.type = isPassword ? 'text' : 'password';
                toggle.setAttribute('aria-pressed', String(isPassword));
                toggle.setAttribute(
                    'aria-label',
                    isPassword ? 'Sembunyikan password' : 'Tampilkan password'
                );
            });
        });
    </script>
</body>
</html>