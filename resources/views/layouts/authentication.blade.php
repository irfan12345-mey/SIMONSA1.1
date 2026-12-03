<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'SIMONSA') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Inter', sans-serif;
            background-color: #05100a;
            color: #d1d5db;
        }

        .bg-image-wrapper {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: 0;
            background-color: #05100a;
            /* Warna dasar jika gambar tidak menutupi layar */
            display: flex;
            align-items: center;
            /* Posisikan gambar di tengah secara vertikal */
            justify-content: center;
        }

        /* GANTI CSS GAMBAR */
        .bg-image-wrapper img {
            width: 100%;
            height: auto;
            /* Biarkan tinggi mengikuti proporsi asli */
            min-height: 100%;
            /* Minimal setinggi layar */
            /* 'contain' membuat gambar utuh tanpa terpotong/zoom berlebihan */
            object-fit: cover;
            object-position: center center;
            opacity: 1;
        }

        /* Overlay dibuat memutar/melengkung agar bayangan lebih merata */
        .bg-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            /* Gradasi lebih halus agar gambar lebih kelihatan terang */
            background: linear-gradient(90deg, rgba(5, 16, 10, 0.9) 0%, rgba(5, 16, 10, 0.4) 50%, rgba(5, 16, 10, 0.6) 100%);
        }

        .main-container {
            position: relative;
            z-index: 10;
            display: flex;
            min-height: 100vh;
            width: 100%;
        }

        .left-panel {
            display: none;
            flex-direction: column;
            justify-content: space-between;
            padding: 3rem;
            width: 50%;
            box-sizing: border-box;
        }

        .right-panel {
            display: flex;
            align-items: center;
            justify-content: center;
            /* Memastikan form di tengah area kanan */
            width: 100%;
            padding: 2rem;
            /* Padding agar tidak mentok layar */
            box-sizing: border-box;
        }

        /* Card Form diubah: lebih transparan dan ukuran pas */
        .login-card {
            width: 100%;
            max-width: 420px;
            /* Background transparan gelap */
            background-color: rgba(8, 20, 14, 0.75) !important;
            backdrop-filter: blur(16px);
            border: 1px solid rgba(42, 75, 56, 0.8);
            border-radius: 1.5rem;
            padding: 2.5rem 2rem;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.7), 0 0 40px rgba(16, 185, 129, 0.08);
            box-sizing: border-box;
            position: relative;
            overflow: hidden;
            transition: transform 0.2s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.3s ease;
            transform-style: preserve-3d;
        }

        .card-spotlight {
            position: absolute;
            inset: 0;
            pointer-events: none;
            opacity: 0;
            transition: opacity 0.3s ease;
            background: radial-gradient(400px circle at var(--mouse-x, 50%) var(--mouse-y, 50%), rgba(16, 185, 129, 0.12), transparent 60%);
            z-index: 0;
        }

        .login-card:hover .card-spotlight {
            opacity: 1;
        }

        .login-card > *:not(.card-spotlight) {
            position: relative;
            z-index: 1;
        }

        .feature-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.45rem 0.85rem;
            border-radius: 9999px;
            background: rgba(16, 185, 129, 0.1);
            border: 1px solid rgba(16, 185, 129, 0.25);
            color: #a7f3d0;
            font-size: 0.75rem;
            font-weight: 500;
            backdrop-filter: blur(8px);
            transition: transform 0.25s ease, background 0.25s ease;
        }

        .feature-pill:hover {
            transform: translateY(-2px);
            background: rgba(16, 185, 129, 0.18);
        }

        #auth-particles {
            position: fixed;
            inset: 0;
            z-index: 2;
            pointer-events: none;
        }

        @media (min-width: 1024px) {
            .left-panel {
                display: flex;
            }

            .right-panel {
                width: 50%;
                padding-right: 5rem;
                /* Memberi jarak dari kanan layar */
            }
        }
    </style>
</head>

<body>

    <div class="bg-image-wrapper">
        <!-- Pastikan gambar ini ada di public/images/ -->
        <img src="{{ asset('images/bg-sawit3.webp') }}" alt="Background" />
        <div class="bg-overlay"></div>
    </div>

    <canvas id="auth-particles"></canvas>

    <div class="main-container">

        <!-- Kiri (Logo & Teks) -->
        <div class="left-panel">
            <div style="display: flex; align-items: center; gap: 1rem;">
                <img src="{{ asset('images/logo.png') }}" alt="Logo" style="height: 3.5rem; width: auto;" />
                <div>
                    <div style="color: white; font-weight: 700; font-size: 1.5rem; letter-spacing: 0.05em;">SIMONSA
                    </div>
                    <div style="color: #9ca3af; font-size: 0.75rem;">Sistem Monitoring & Analisis Panen</div>
                </div>
            </div>
            <div style="max-width: 30rem; margin-bottom: 2rem;">
                <div id="auth-greeting" style="color: #34d399; font-size: 0.85rem; font-weight: 600; letter-spacing: 0.08em; text-transform: uppercase; margin-bottom: 0.75rem;">
                    Selamat Datang
                </div>
                <p style="color: white; font-size: 1.35rem; font-weight: 500; line-height: 1.55; margin-bottom: 1.25rem;">
                    "Produktivitas kelapa sawit adalah kunci kemajuan perkebunan berkelanjutan."
                </p>
                <div style="display: flex; flex-wrap: wrap; gap: 0.5rem; margin-bottom: 1.5rem;">
                    <span class="feature-pill">&#9679; Monitoring Real-Time</span>
                    <span class="feature-pill">&#9679; Analisis Produktivitas</span>
                    <span class="feature-pill">&#9679; Laporan Siap Cetak</span>
                </div>
                <p style="color: #d4af37; font-size: 0.875rem; font-weight: 600;">&mdash; SIMONSA</p>
            </div>
        </div>

        <!-- Kanan (Form) -->
        <div class="right-panel">
            <div class="login-card" id="auth-card">
                <div class="card-spotlight" id="card-spotlight"></div>
                {{ $slot }}
            </div>
        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // 1. Dynamic time-based greeting
            const greetingEl = document.getElementById('auth-greeting');
            if (greetingEl) {
                const hour = new Date().getHours();
                let greet = 'Selamat Datang';
                if (hour >= 4 && hour < 11) greet = 'Selamat Pagi';
                else if (hour >= 11 && hour < 15) greet = 'Selamat Siang';
                else if (hour >= 15 && hour < 18) greet = 'Selamat Sore';
                else greet = 'Selamat Malam';
                greetingEl.textContent = greet + ' • Portal Perkebunan';
            }

            // 2. 3D subtle tilt & spotlight on card
            const card = document.getElementById('auth-card');
            if (card) {
                card.addEventListener('mousemove', (e) => {
                    const rect = card.getBoundingClientRect();
                    const x = e.clientX - rect.left;
                    const y = e.clientY - rect.top;
                    card.style.setProperty('--mouse-x', `${x}px`);
                    card.style.setProperty('--mouse-y', `${y}px`);

                    const centerX = rect.width / 2;
                    const centerY = rect.height / 2;
                    const rotateX = ((y - centerY) / centerY) * -2.5;
                    const rotateY = ((x - centerX) / centerX) * 2.5;
                    card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg)`;
                });

                card.addEventListener('mouseleave', () => {
                    card.style.transform = 'perspective(1000px) rotateX(0deg) rotateY(0deg)';
                });
            }

            // 3. Submit button loading feedback
            document.querySelectorAll('.login-card form').forEach((form) => {
                form.addEventListener('submit', () => {
                    const btn = form.querySelector('button[type="submit"]');
                    if (btn && !btn.dataset.submitted) {
                        btn.dataset.submitted = 'true';
                        btn.style.opacity = '0.85';
                        btn.style.pointerEvents = 'none';
                        btn.innerHTML = '<span style="display:inline-flex;align-items:center;gap:0.5rem;">Memproses...</span>';
                    }
                });
            });

            // 4. Floating ambient particles canvas
            const canvas = document.getElementById('auth-particles');
            if (canvas) {
                const ctx = canvas.getContext('2d');
                let w = canvas.width = window.innerWidth;
                let h = canvas.height = window.innerHeight;
                window.addEventListener('resize', () => {
                    w = canvas.width = window.innerWidth;
                    h = canvas.height = window.innerHeight;
                });

                const particles = Array.from({ length: 32 }, () => ({
                    x: Math.random() * w,
                    y: Math.random() * h,
                    r: Math.random() * 2 + 0.8,
                    vx: (Math.random() - 0.5) * 0.35,
                    vy: -Math.random() * 0.45 - 0.15,
                    alpha: Math.random() * 0.45 + 0.15,
                    gold: Math.random() > 0.7
                }));

                function draw() {
                    ctx.clearRect(0, 0, w, h);
                    for (const p of particles) {
                        p.x += p.vx;
                        p.y += p.vy;
                        if (p.y < -10) { p.y = h + 10; p.x = Math.random() * w; }
                        if (p.x < -10) p.x = w + 10;
                        if (p.x > w + 10) p.x = -10;

                        ctx.beginPath();
                        ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
                        ctx.fillStyle = p.gold
                            ? `rgba(212, 175, 55, ${p.alpha})`
                            : `rgba(52, 211, 153, ${p.alpha})`;
                        ctx.fill();
                    }
                    requestAnimationFrame(draw);
                }
                draw();
            }
        });
    </script>
</body>

</html>