@extends('layouts.app')

@section('title', 'BSI Virtual Assistant - Asisten Digital Perbankan Syariah')

@section('content')

    {{-- Hero --}}
    <section class="hero" id="heroCursorArea">
        <div class="hero-cursor-wave" id="heroCursorWave"></div>
        <div class="hero-inner">
            <div class="hero-text">
                <h1 class="hero-title">
                    Layanan Perbankan Syariah <br>
                    <span class="hero-title-accent">Lebih Mudah & Cepat</span>
                </h1>
                <p class="hero-desc">
                    Tanyakan apa saja tentang pembukaan rekening, produk, dan layanan BSI
                    langsung kepada asisten digital kami yang siap membantu kapan saja.
                </p>
                <div class="hero-actions">
                    @auth
                        <a href="{{ route('assistant') }}" class="btn-hero-primary">Mulai Chat</a>
                    @else
                        <a href="{{ route('register') }}" class="btn-hero-primary">Mulai Sekarang</a>
                        <a href="{{ route('login') }}" class="btn-hero-secondary">Masuk</a>
                    @endauth
                </div>
            </div>
            <div class="hero-avatar">
                <div class="avatar-placeholder">
                    <div class="avatar-placeholder-inner">
                        <div class="avatar-pulse"></div>
                        <span class="avatar-placeholder-label">Avatar 3D</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- About --}}
    <section class="about">
        <div class="section-inner about-inner">
            <div class="about-content">
                <div class="section-label about-label">Tentang Maskot</div>
                <h2 class="section-title about-title">
                    Kenapa Pedang Hijau menjadi maskot utama?
                </h2>
                <p class="section-desc about-desc">
                    Pedang Hijau dipilih sebagai simbol asisten digital yang tenang, tajam, dan sigap.
                    Ia bukan sekadar elemen visual, melainkan representasi dari bantuan yang cepat,
                    terarah, dan mampu memotong kerumitan informasi menjadi jawaban yang mudah dipahami.
                </p>
                <div class="about-sword-list">
                    <div class="about-sword-item">
                        <span class="about-sword-line"></span>
                        <div>
                            <h3>Tajam dalam memahami pertanyaan</h3>
                            <p>
                                Seperti pedang yang presisi, asisten ini dirancang untuk membaca maksud pengguna
                                dan memberi jawaban yang langsung ke inti kebutuhan.
                            </p>
                        </div>
                    </div>
                    <div class="about-sword-item">
                        <span class="about-sword-line"></span>
                        <div>
                            <h3>Hijau sebagai simbol aman dan menenangkan</h3>
                            <p>
                                Warna hijau memberi kesan terpercaya, ramah, dan selaras dengan karakter layanan
                                digital yang membantu tanpa terasa rumit.
                            </p>
                        </div>
                    </div>
                    <div class="about-sword-item">
                        <span class="about-sword-line"></span>
                        <div>
                            <h3>Maskot yang unik dan mudah diingat</h3>
                            <p>
                                Alih-alih memakai robot biasa, Pedang Hijau memberi identitas yang lebih berkarakter:
                                sederhana, kuat, futuristik, dan punya cerita.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Fitur --}}
    <section class="features">
        <div class="section-inner">
            <div class="section-label">Fitur Unggulan</div>
            <h2 class="section-title">Kenapa BSI Virtual Assistant?</h2>

            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                        </svg>
                    </div>
                    <h3 class="feature-title">Chat Berbasis AI</h3>
                    <p class="feature-desc">
                        Tanya jawab secara natural menggunakan bahasa sehari-hari,
                        dijawab oleh AI yang memahami konteks layanan BSI.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <circle cx="12" cy="8" r="4"/>
                            <path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/>
                        </svg>
                    </div>
                    <h3 class="feature-title">Avatar 3D Interaktif</h3>
                    <p class="feature-desc">
                        Asisten hadir dalam wujud karakter 3D yang berbicara
                        dan berekspresi secara real-time saat menjawab pertanyaan.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M12 1a3 3 0 0 0-3 3v8a3 3 0 0 0 6 0V4a3 3 0 0 0-3-3z"/>
                            <path d="M19 10v2a7 7 0 0 1-14 0v-2"/>
                            <line x1="12" y1="19" x2="12" y2="23"/>
                            <line x1="8" y1="23" x2="16" y2="23"/>
                        </svg>
                    </div>
                    <h3 class="feature-title">Input & Output Suara</h3>
                    <p class="feature-desc">
                        Bertanya langsung dengan suara tanpa mengetik,
                        dan dengarkan jawaban asisten secara langsung.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <rect x="5" y="2" width="14" height="20" rx="2" ry="2"/>
                            <line x1="12" y1="18" x2="12" y2="18"/>
                        </svg>
                    </div>
                    <h3 class="feature-title">Akses dari Mana Saja</h3>
                    <p class="feature-desc">
                        Tersedia sebagai Progressive Web App - bisa diinstall
                        di HP dan diakses tanpa perlu membuka browser setiap saat.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Footer --}}
    <footer class="footer">
        <div class="footer-inner">
            <div class="footer-left">
                <p class="footer-copy">
                    &copy; {{ date('Y') }} Made by Ghi with Love
                </p>
                {{-- <p class="footer-made">
                    Made by <span>Ghi</span> with <span class="footer-love">♥</span>
                </p> --}}
            </div>
            <div class="footer-socials" aria-label="Social media links">
                <a href="#" class="footer-social footer-social-facebook" aria-label="Facebook">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M15.12 8.5H13.4c-.56 0-.74.3-.74.7v1.35h2.37l-.31 2.42h-2.06V19h-2.5v-6.03H8.07v-2.42h2.09V8.92c0-2.08 1.26-3.21 3.12-3.21.89 0 1.65.07 1.87.1v2.69h-.03Z"/>
                    </svg>
                </a>
                <a href="#" class="footer-social footer-social-instagram" aria-label="Instagram">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M7.8 4.5h8.4A3.3 3.3 0 0 1 19.5 7.8v8.4a3.3 3.3 0 0 1-3.3 3.3H7.8a3.3 3.3 0 0 1-3.3-3.3V7.8A3.3 3.3 0 0 1 7.8 4.5Zm0 1.8a1.5 1.5 0 0 0-1.5 1.5v8.4a1.5 1.5 0 0 0 1.5 1.5h8.4a1.5 1.5 0 0 0 1.5-1.5V7.8a1.5 1.5 0 0 0-1.5-1.5H7.8Zm4.2 2.2a3.5 3.5 0 1 1 0 7 3.5 3.5 0 0 1 0-7Zm0 1.8a1.7 1.7 0 1 0 0 3.4 1.7 1.7 0 0 0 0-3.4Zm3.7-2.15a.75.75 0 1 1 0 1.5.75.75 0 0 1 0-1.5Z"/>
                    </svg>
                </a>
                <a href="#" class="footer-social footer-social-x" aria-label="X">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M14.4 10.7 20.05 4h-2.1l-4.48 5.31L9.84 4H4l6.83 9.78L4.82 20h2.1l4.86-5.75L15.74 20H21.6l-7.2-9.3Zm-1.72 2.04-.84-1.16L7.16 5.63h1.7l3.6 4.74.84 1.15 4.95 6.85h-1.7l-3.87-5.63Z"/>
                    </svg>
                </a>
                <a href="#" class="footer-social footer-social-linkedin" aria-label="LinkedIn">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M6.65 8.7H4.4V19h2.25V8.7ZM5.52 4.5a1.3 1.3 0 1 0 0 2.6 1.3 1.3 0 0 0 0-2.6ZM19.6 13.05c0-2.9-1.55-4.25-3.62-4.25-1.67 0-2.42.92-2.84 1.56V8.7h-2.25V19h2.25v-5.74c0-1.51.29-2.98 2.16-2.98 1.84 0 1.87 1.73 1.87 3.07V19h2.43v-5.95Z"/>
                    </svg>
                </a>
            </div>
        </div>
    </footer>
@endsection