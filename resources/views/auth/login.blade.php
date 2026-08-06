<!DOCTYPE html>

<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="apple-touch-icon" href="/icons/icon-192.png">
    <link rel="icon" type="image/svg+xml" href="{{ asset('icons/favicon.png') }}">
    <title>Login - BSI Virtual Assistant</title>
    @vite('resources/css/pages/auth.css')
</head>
<body>
    <div class="auth-wrapper">
        <div class="auth-form-side">
            <div class="auth-form-container">
                <a href="{{ route('home') }}" class="auth-logo">
                    <span class="auth-logo-mark">
                        <img 
                            src="{{ asset('icons/transparent_Assistant.svg') }}" 
                            alt="Assistant Logo" 
                            class="auth-logo-image"
                        >
                    </span>
                    <span class="auth-logo-text">
                        <span class="auth-logo-title">Virtual Assistant</span>
                        <span class="auth-logo-subtitle">Layanan digital perbankan syariah</span>
                    </span>
                </a>
                <div class="auth-heading">
                    <h1 class="auth-title">Selamat datang kembali</h1>
                    <p class="auth-subtitle">
                        Masuk untuk bertanya tentang rekening, transaksi, dan layanan BSI dengan bantuan asisten digital.
                    </p>
                </div>
                @if ($errors->any())
                    <div class="auth-error">
                        {{ $errors->first() }}
                    </div>
                @endif
                <form method="POST" action="{{ route('login') }}" class="auth-form">
                    @csrf
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="Email"
                            required
                            autofocus
                        >
                    </div>
                    <div class="form-group password-group">
                        <label for="password">Password</label>
                        <div class="password-input-wrapper">
                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Password"
                                required
                            >
                            <button
                                type="button"
                                class="password-toggle"
                                aria-label="Tampilkan password"
                                aria-pressed="false"
                            >
                                <x-icon name="eye" :size="20" class="password-icon password-icon-show" />
                                <x-icon name="eye-off" :size="20" class="password-icon password-icon-hide" />
                            </button>
                        </div>
                    </div>
                    {{-- <a href="{{ route('password.request') }}" class="auth-forgot-link">
                        Perlu aktivasi ulang atau lupa password?
                    </a> --}}
                    <button type="submit" class="btn-primary">
                        Masuk
                    </button>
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
                        <span class="btn-google-text">Masuk dengan Google</span>
                    </span>
                </a>
                <p class="auth-footer">
                    Belum punya akun? <a href="{{ route('register') }}">Registrasi</a>
                </p>
            </div>
        </div>
        <div class="auth-illustration-side">
            <div class="illustration-glow illustration-glow-gold"></div>
            <div class="illustration-glow illustration-glow-soft"></div>
            <div class="illustration-content">
                {{-- <div class="assistant-badge">
                    <span></span>
                    Asisten aktif 24/7
                </div> --}}
                <div class="illustration-heading">
                    <h2>Asisten digital untuk kebutuhan perbankan syariahmu</h2>
                    <p>
                        Dapatkan arahan cepat tentang pembukaan rekening, layanan BSI, dan pertanyaan umum sebelum terhubung ke layanan resmi.
                    </p>
                </div>
                <div class="assistant-card">
                    <div class="assistant-card-header">
                        <div class="assistant-avatar">
                            <x-icon name="bot" :size="30" />
                        </div>
                        <div>
                            <strong>Devia Assistant</strong>
                            <span>Siap membantu dalam hitungan detik</span>
                        </div>
                    </div>
                    <div class="assistant-message assistant-message-bot">
                        Halo, saya bisa bantu jelaskan syarat buka rekening, informasi kartu, hingga panduan layanan digital.
                    </div>
                    <div class="assistant-message assistant-message-user">
                        Saya ingin tahu cara membuka rekening online.
                    </div>
                    <div class="assistant-chip-grid">
                        <div class="assistant-chip assistant-chip-green">
                            <x-icon name="landmark" :size="18" />
                            Buka rekening
                        </div>
                        <div class="assistant-chip assistant-chip-gold">
                            <x-icon name="shield-check" :size="18" />
                            Layanan aman
                        </div>
                    </div>
                </div>
                <div class="assistant-proof">
                    <x-icon name="sparkle" :size="18" />
                    <p>Informasi ringkas, respons cepat, dan tetap selaras dengan layanan resmi BSI.</p>
                </div>
            </div>
        </div>
    </div>
    <script>
        const passwordInput = document.querySelector('#password');
        const passwordToggle = document.querySelector('.password-toggle');
        if (passwordInput && passwordToggle) {
            passwordToggle.addEventListener('click', function () {
                const isPassword = passwordInput.type === 'password';
                passwordInput.type = isPassword ? 'text' : 'password';
                passwordToggle.setAttribute('aria-pressed', String(isPassword));
                passwordToggle.setAttribute(
                    'aria-label',
                    isPassword ? 'Sembunyikan password' : 'Tampilkan password'
                );
            });
        }
    </script>

    @if (isset($waiting) && $waiting)
        <div class="queue-waiting-overlay">
            <div class="queue-card">
                <div class="queue-logo">
                    <img src="{{ asset('icons/transparent_Assistant.svg') }}" alt="Assistant Logo" class="queue-logo-img">
                </div>
                <div class="queue-content">
                    <h1 class="queue-title">Asisten Sedang Penuh</h1>
                    <p class="queue-subtitle">Mohon tunggu sebentar. Kapasitas maksimum tercapai (10 pengguna aktif). Anda sedang mengantri.</p>
                    
                    <div class="queue-status-box">
                        <div class="queue-badge">
                            Posisi Antrian Anda: <strong id="queue-pos">{{ $queuePosition }}</strong>
                        </div>
                    </div>

                    <div class="queue-spinner-wrapper">
                        <div class="queue-spinner"></div>
                    </div>

                    <p class="queue-footer">
                        Halaman ini akan otomatis dialihkan setelah giliran Anda tiba.
                    </p>
                    
                    <form method="POST" action="{{ route('logout') }}" style="margin-top: 1.5rem; text-align: center;">
                        @csrf
                        <button type="submit" class="queue-logout-btn">
                            Batal & Keluar
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <script>
            // Polling status antrian setiap 5 detik
            const pollInterval = setInterval(() => {
                fetch('{{ route('queue.status') }}')
                    .then(response => response.json())
                    .then(data => {
                        if (data.status === 'active') {
                            clearInterval(pollInterval);
                            window.location.href = '{{ route('assistant') }}';
                        } else {
                            const posEl = document.getElementById('queue-pos');
                            if (posEl) posEl.textContent = data.position;
                        }
                    })
                    .catch(err => console.error('Error polling queue status:', err));
            }, 5000);
            // Lepas session jika user menutup tab
            window.addEventListener('beforeunload', () => {
                navigator.sendBeacon('{{ route('assistant.leave') }}');
            });
        </script>
    @endif
</body>
</html>
</html>
