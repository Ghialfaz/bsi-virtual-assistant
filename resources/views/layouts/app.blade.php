<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0a6e4f">
    <link rel="manifest" href="/manifest.json">
    <link rel="apple-touch-icon" href="/icons/icon-192.png">
    <link rel="icon" type="image/svg+xml" href="{{ asset('icons/favicon.png') }}">
    <title>@yield('title', 'BSI Virtual Assistant')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body>
    {{-- Navbar --}}
    <nav class="navbar">
        <div class="navbar-inner">
            <a href="{{ route('home') }}" class="navbar-logo">
                <img 
                    src="{{ asset('icons/transparent_Assistant.svg') }}" 
                    alt="Assistant Logo" 
                    class="logo-image"
                >
                
                <span class="logo-text">Virtual Assistant</span>
            </a>
            <button class="navbar-toggle" id="navbarToggle" aria-label="Buka menu">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </nav>
    {{-- Drawer menu --}}
    <div class="navbar-drawer" id="navbarDrawer">
        <div class="drawer-inner">
            <nav class="drawer-nav">
                <a href="{{ route('home') }}" class="drawer-link {{ request()->routeIs('home') ? 'active' : '' }}">
                    Beranda
                </a>
                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="drawer-link {{ request()->routeIs('admin.*') ? 'active' : '' }}">
                            Dashboard Admin
                        </a>
                    @else
                        <a href="{{ route('assistant') }}" class="drawer-link {{ request()->routeIs('assistant') ? 'active' : '' }}">
                            Asisten Digital
                        </a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="drawer-link drawer-logout">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="drawer-link {{ request()->routeIs('login') ? 'active' : '' }}">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="drawer-link drawer-link-cta">
                        Daftar
                    </a>
                @endauth
            </nav>
            @auth
                <div class="drawer-user">
                    <div class="drawer-user-avatar">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="drawer-user-info">
                        <span class="drawer-user-name">{{ auth()->user()->name }}</span>
                        <span class="drawer-user-email">{{ auth()->user()->email }}</span>
                    </div>
                </div>
            @endauth
        </div>
    </div>
    {{-- Overlay --}}
    <div class="navbar-overlay" id="navbarOverlay"></div>
    <canvas id="swordCursorCanvas" class="sword-cursor-canvas"></canvas>
    {{-- Konten utama --}}
    <main class="main-content">
        @yield('content')
    </main>

    {{-- Toggle script --}}
    <script>
        const toggle = document.getElementById('navbarToggle')
        const drawer = document.getElementById('navbarDrawer')
        const overlay = document.getElementById('navbarOverlay')
        function openDrawer() {
            drawer.classList.add('open')
            overlay.classList.add('visible')
            toggle.classList.add('open')
            document.body.classList.add('drawer-open')
            toggle.setAttribute('aria-label', 'Tutup menu')
        }
        function closeDrawer() {
            drawer.classList.remove('open')
            overlay.classList.remove('visible')
            toggle.classList.remove('open')
            document.body.classList.remove('drawer-open')
            toggle.setAttribute('aria-label', 'Buka menu')
        }
        toggle.addEventListener('click', () => {
            drawer.classList.contains('open') ? closeDrawer() : openDrawer()
        })
        overlay.addEventListener('click', closeDrawer)
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                closeDrawer()
            }
        })
    </script>
    <script>
        const swordCanvas = document.getElementById('swordCursorCanvas');
        if (swordCanvas) {
            const ctx = swordCanvas.getContext('2d');
            function resizeSwordCanvas() {
                swordCanvas.width = window.innerWidth;
                swordCanvas.height = window.innerHeight;
            }
            resizeSwordCanvas();
            window.addEventListener('resize', resizeSwordCanvas);
            const mouse = {
                x: window.innerWidth / 2,
                y: window.innerHeight / 2
            };
            const sword = {
                x: window.innerWidth / 2,
                y: window.innerHeight / 2,
                angle: 0,
                scale: 0.5
            };
            const ease = 0.14;
            window.addEventListener('mousemove', function (event) {
                mouse.x = event.clientX;
                mouse.y = event.clientY;
            });
            window.addEventListener('touchmove', function (event) {
                if (!event.touches || !event.touches.length) return;
                mouse.x = event.touches[0].clientX;
                mouse.y = event.touches[0].clientY;
            }, { passive: true });
            function drawSword(x, y, angle, scale) {
                ctx.save();
                ctx.translate(x, y);
                ctx.rotate(angle);
                ctx.scale(scale, scale);
                ctx.shadowBlur = 22;
                ctx.shadowColor = 'rgba(10, 110, 79, 0.7)';
                ctx.fillStyle = 'rgba(10, 110, 79, 0.92)';
                ctx.strokeStyle = 'rgba(230, 244, 239, 0.95)';
                ctx.lineWidth = 1.5;
                ctx.beginPath();
                ctx.moveTo(80, 0);
                ctx.lineTo(45, -6);
                ctx.lineTo(-45, -6);
                ctx.lineTo(-45, -15);
                ctx.lineTo(-38, -15);
                ctx.lineTo(-38, -2);
                ctx.lineTo(-38, 2);
                ctx.lineTo(-38, 15);
                ctx.lineTo(-45, 15);
                ctx.lineTo(-45, 6);
                ctx.lineTo(45, 6);
                ctx.closePath();
                ctx.fill();
                ctx.stroke();
                ctx.strokeStyle = 'rgba(230, 244, 239, 0.86)';
                ctx.lineWidth = 2.4;
                ctx.beginPath();
                ctx.moveTo(-38, 0);
                ctx.lineTo(65, 0);
                ctx.stroke();
                ctx.fillStyle = 'rgba(230, 244, 239, 0.95)';
                for (let i = -25; i <= 50; i += 15) {
                    ctx.beginPath();
                    ctx.arc(i, 0, 2, 0, Math.PI * 2);
                    ctx.fill();
                }
                ctx.fillStyle = '#074a35';
                ctx.strokeStyle = '#c9a23f';
                ctx.lineWidth = 1;
                ctx.fillRect(-75, -4, 30, 8);
                ctx.strokeRect(-75, -4, 30, 8);
                ctx.fillStyle = '#c9a23f';
                ctx.fillRect(-65, -5, 2, 10);
                ctx.fillRect(-53, -5, 2, 10);
                ctx.beginPath();
                ctx.arc(-78, 0, 7, 0, Math.PI * 2);
                ctx.fillStyle = '#0a6e4f';
                ctx.fill();
                ctx.stroke();
                ctx.beginPath();
                ctx.arc(-78, 0, 2, 0, Math.PI * 2);
                ctx.fillStyle = '#e6f4ef';
                ctx.fill();
                ctx.restore();
            }
            function animateSword() {
                ctx.clearRect(0, 0, swordCanvas.width, swordCanvas.height);
                const dx = mouse.x - sword.x;
                const dy = mouse.y - sword.y;
                sword.x += dx * ease;
                sword.y += dy * ease;
                if (Math.abs(dx) > 0.1 || Math.abs(dy) > 0.1) {
                    sword.angle = Math.atan2(dy, dx);
                }
                drawSword(sword.x, sword.y, sword.angle, sword.scale);
                requestAnimationFrame(animateSword);
            }
            animateSword();
        }
    </script>
    @stack('scripts')
</body>
</html>