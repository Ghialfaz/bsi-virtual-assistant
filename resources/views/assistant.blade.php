<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0a6e4f">
    <link rel="apple-touch-icon" href="/icons/icon-192.png">
    <link rel="icon" type="image/svg+xml" href="{{ asset('icons/favicon.png') }}">
    <link rel="manifest" href="/manifest.json">
    <title>Asisten Digital - BSI Virtual Assistant</title>
    @vite(['resources/css/pages/assistant.css', 'resources/js/app.js'])
</head>
<body class="assistant-page">

    @if ($waiting)
        <div class="queue-waiting-container">
            <div class="queue-card">
                <div class="queue-logo">
                    <img src="{{ asset('icons/transparent_Assistant.svg') }}" alt="Assistant Logo" class="queue-logo-img">
                </div>
                <div class="queue-content">
                    <h1 class="queue-title">Asisten Sedang Melayani Pengguna Lain</h1>
                    <p class="queue-subtitle">Mohon tunggu sebentar. Anda sedang berada dalam antrian akses karena kapasitas penuh (maksimal 10 pengguna aktif).</p>
                    
                    <div class="queue-status-box">
                        <div class="queue-badge">
                            Posisi Antrian Anda: <strong id="queue-pos">{{ $queuePosition }}</strong>
                        </div>
                    </div>

                    <div class="queue-spinner-wrapper">
                        <div class="queue-spinner"></div>
                    </div>

                    <p class="queue-footer">
                        Halaman ini akan otomatis memuat ulang setelah giliran Anda tiba.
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
            }, 3000);
            // Lepas session jika user menutup tab
            window.addEventListener('beforeunload', () => {
                navigator.sendBeacon('{{ route('assistant.leave') }}');
            });
        </script>
    @else
        <div class="assistant-floating-btns">
            @if(auth()->user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}" class="floating-btn" aria-label="Dashboard Admin">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="3" width="7" height="7"/>
                        <rect x="14" y="3" width="7" height="7"/>
                        <rect x="3" y="14" width="7" height="7"/>
                        <rect x="14" y="14" width="7" height="7"/>
                    </svg>
                </a>
            @endif
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="floating-btn" aria-label="Keluar">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                        <polyline points="16 17 21 12 16 7"/>
                        <line x1="21" y1="12" x2="9" y2="12"/>
                    </svg>
                </button>
            </form>
            <button class="floating-btn" aria-label="Pengaturan" disabled>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="3"/>
                    <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/>
                </svg>
            </button>
        </div>

        <div class="assistant-user-float">
            <button class="user-float-btn" type="button" aria-label="Akun pengguna">
                <span class="user-avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </span>
                <span class="user-info">
                    <span class="user-label">Masuk sebagai</span>
                    <span class="user-name">{{ auth()->user()->name }}</span>
                </span>
            </button>
        </div>

        <div
            id="avatar-viewer"
            class="avatar-canvas"
            style="background-image: url('{{ asset('img/background_blur_two.webp') }}');"
        ></div>

        <div id="chat-box"></div>

        <script>
            window.BSI_USER = {
                id: {{ auth()->id() }},
                name: @json(auth()->user()->name),
                isAdmin: @json(auth()->user()->isAdmin()),
                usageCount: {{ $usageCount }},
                maxUsage: {{ auth()->user()->isAdmin() ? 'null' : 5 }},
            }

            // Heartbeat setiap 30 detik untuk user yang aktif menggunakan chat
            const heartbeatInterval = setInterval(() => {
                fetch('{{ route('assistant.heartbeat') }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json'
                    }
                }).catch(err => console.error('Heartbeat error:', err));
            }, 30000);

            // Lepas session jika user menutup tab
            window.addEventListener('beforeunload', () => {
                navigator.sendBeacon('{{ route('assistant.leave') }}');
            });
        </script>
    @endif

</body>
</html>