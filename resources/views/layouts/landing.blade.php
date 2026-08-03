<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>@yield('title', 'Puskesmas Jagapura | Layanan Kesehatan Terpercaya')</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/logo.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('assets/logo.png') }}">
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome/css/all.min.css') }}">
    <!-- Tailwind + Google Fonts + Material Icons -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&display=swap"
        rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap"
        rel="stylesheet">
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "inverse-primary": "#fe96c2",
                        "on-primary-container": "#6c1e46",
                        "on-primary-fixed-variant": "#77274f",
                        "on-error-container": "#68001f",
                        "primary-container": "#ffa7cb",
                        "background": "#fff8f8",
                        "on-secondary-fixed-variant": "#3e6c6b",
                        "surface-container-lowest": "#ffffff",
                        "secondary-fixed-dim": "#bbece9",
                        "on-error": "#fff7f7",
                        "tertiary-fixed": "#6bf2e6",
                        "surface": "#fff8f8",
                        "primary": "#974169",
                        "on-primary-fixed": "#510530",
                        "on-background": "#4f2438",
                        "on-surface-variant": "#835065",
                        "surface-container-highest": "#ffd9e5",
                        "outline": "#a26b81",
                        "on-secondary": "#e0fffd",
                        "surface-container": "#ffe8ee",
                        "error-dim": "#770326",
                        "surface-tint": "#974169",
                        "on-primary": "#fff7f8",
                        "outline-variant": "#dea1b8",
                        "primary-dim": "#88355d",
                        "primary-fixed": "#ffa7cb",
                        "error-container": "#f76a80",
                        "tertiary-fixed-dim": "#5ae3d8",
                        "surface-bright": "#fff8f8",
                        "tertiary-dim": "#005e58",
                        "on-tertiary-fixed-variant": "#00635d",
                        "secondary-container": "#c9faf8",
                        "on-secondary-fixed": "#204f4e",
                        "tertiary": "#006b65",
                        "on-tertiary-container": "#005853",
                        "secondary": "#396765",
                        "on-secondary-container": "#346260",
                        "surface-dim": "#ffcdde",
                        "on-surface": "#4f2438",
                        "inverse-surface": "#1c0711",
                        "secondary-dim": "#2c5a59",
                        "error": "#ac3149",
                        "tertiary-container": "#6bf2e6",
                        "inverse-on-surface": "#b893a0",
                        "on-tertiary": "#e1fffb",
                        "surface-variant": "#ffd9e5",
                        "surface-container-low": "#fff0f3",
                        "surface-container-high": "#ffe0ea",
                        "on-tertiary-fixed": "#004440",
                        "primary-fixed-dim": "#fb93bf",
                        "secondary-fixed": "#c9faf8"
                    },
                    fontFamily: {
                        "headline": ["DM Sans", "sans-serif"],
                        "body": ["DM Sans", "sans-serif"],
                        "label": ["DM Sans", "sans-serif"]
                    },
                    borderRadius: {
                        "DEFAULT": "1rem",
                        "lg": "2rem",
                        "xl": "3rem",
                        "full": "9999px"
                    },
                    animation: {
                        'float': 'float 6s ease-in-out infinite',
                        'glow-pulse': 'glowPulse 2.5s ease-in-out infinite',
                        'slide-up-fade': 'slideUpFade 0.5s cubic-bezier(0.2, 0.9, 0.4, 1.1) forwards',
                        'bounce-soft': 'bounceSoft 1s ease infinite',
                        'spin-slow': 'spin 8s linear infinite',
                        'shimmer': 'shimmer 2s infinite',
                        'marquee': 'marquee 20s linear infinite',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': {
                                transform: 'translateY(0px)'
                            },
                            '50%': {
                                transform: 'translateY(-12px)'
                            }
                        },
                        glowPulse: {
                            '0%, 100%': {
                                boxShadow: '0 0 5px rgba(151,65,105,0.3)'
                            },
                            '50%': {
                                boxShadow: '0 0 22px rgba(151,65,105,0.7)'
                            }
                        },
                        slideUpFade: {
                            '0%': {
                                opacity: '0',
                                transform: 'translateY(20px)'
                            },
                            '100%': {
                                opacity: '1',
                                transform: 'translateY(0)'
                            }
                        },
                        bounceSoft: {
                            '0%,100%': {
                                transform: 'translateY(0)'
                            },
                            '50%': {
                                transform: 'translateY(-6px)'
                            }
                        },
                        shimmer: {
                            '0%': {
                                backgroundPosition: '-200% 0'
                            },
                            '100%': {
                                backgroundPosition: '200% 0'
                            }
                        },
                        marquee: {
                            '0%': {
                                transform: 'translateX(0%)'
                            },
                            '100%': {
                                transform: 'translateX(-100%)'
                            }
                        }
                    }
                }
            },
        }
    </script>
    <style>
        body {
            font-family: 'DM Sans', sans-serif;
            scroll-behavior: smooth;
            overflow-x: hidden;
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            vertical-align: middle;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .hover-lift {
            transition: transform 0.25s cubic-bezier(0.2, 0.9, 0.4, 1.1), box-shadow 0.3s ease;
        }

        .hover-lift:hover {
            transform: translateY(-6px) scale(1.02);
            box-shadow: 0 25px 35px -12px rgba(151, 65, 105, 0.25);
        }

        .glass-nav {
            background: rgba(255, 248, 248, 0.75);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(224, 64, 160, 0.15);
        }

        .bento-card {
            transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }

        .bento-card:hover {
            transform: translateY(-8px) scale(1.01);
            background: linear-gradient(135deg, #ffffff, #fff5f9);
        }

        .shimmer-text {
            background: linear-gradient(120deg, #974169, #f5a3c1, #974169);
            background-size: 200% auto;
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            animation: shimmer 3s linear infinite;
        }

        .rotate-hover {
            transition: transform 0.4s ease;
        }

        .rotate-hover:hover {
            transform: rotate(3deg) scale(1.02);
        }

        .pulse-ring {
            animation: glowPulse 2s infinite;
        }

        .floating-badge {
            animation: float 4s ease-in-out infinite;
        }

        .scroll-reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.7s ease, transform 0.7s ease;
        }

        .scroll-reveal.revealed {
            opacity: 1;
            transform: translateY(0);
        }

        @keyframes gradientBG {
            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
        }

        .animated-bg-cta {
            background: linear-gradient(95deg, #e040a0, #974169, #7c52aa, #e040a0);
            background-size: 300% 300%;
            animation: gradientBG 8s ease infinite;
        }
    </style>
    @stack('styles')
</head>

<body
    class="bg-background text-on-background selection:bg-primary-container selection:text-on-primary-container overflow-x-hidden">
    <!-- Glassmorphic Navbar + micro-interactions -->
    <header class="fixed top-0 w-full z-50 glass-nav transition-all duration-300">
        <nav class="flex justify-between items-center px-6 md:px-10 h-20 max-w-7xl mx-auto font-['DM_Sans'] font-bold">
            <a href="{{ route('home') }}"
                class="text-2xl font-black tracking-tight cursor-pointer group flex items-center gap-1 decoration-transparent">
                <span
                    class="group-hover:scale-110 transition-transform duration-200 h-12 w-12 mr-4 inline-flex items-center justify-center"><img
                        src="{{ asset('assets/logo.png') }}" alt="Logo"
                        class="h-12 w-12 object-contain rounded-full"></span>
                <span class="bg-gradient-to-r from-primary to-secondary bg-clip-text text-transparent">Puskesmas
                    Jagapura</span>
            </a>
            <div class="hidden md:flex items-center gap-8 text-base">
                <a class="{{ request()->routeIs('home') ? 'text-primary after:w-full' : 'text-on-surface/80 hover:text-primary' }} transition-all duration-300 relative after:absolute after:bottom-[-6px] after:left-0 after:h-[2px] after:bg-primary after:transition-all after:duration-300 hover:after:w-full"
                    href="{{ route('home') }}">Layanan</a>
                <a class="{{ request()->routeIs('spesialis') ? 'text-primary after:w-full' : 'text-on-surface/80 hover:text-primary' }} transition-all duration-300 relative after:absolute after:bottom-[-6px] after:left-0 after:h-[2px] after:bg-primary after:transition-all after:duration-300 hover:after:w-full"
                    href="{{ route('spesialis') }}">Spesialis</a>
                <a class="{{ request()->routeIs('tentang') ? 'text-primary after:w-full' : 'text-on-surface/80 hover:text-primary' }} transition-all duration-300 relative after:absolute after:bottom-[-6px] after:left-0 after:h-[2px] after:bg-primary after:transition-all after:duration-300 hover:after:w-full"
                    href="{{ route('tentang') }}">Tentang</a>
                <a class="{{ request()->routeIs('kontak') ? 'text-primary after:w-full' : 'text-on-surface/80 hover:text-primary' }} transition-all duration-300 relative after:absolute after:bottom-[-6px] after:left-0 after:h-[2px] after:bg-primary after:transition-all after:duration-300 hover:after:w-full"
                    href="{{ route('kontak') }}">Kontak</a>
            </div>
            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                        class="bg-primary/10 text-primary px-6 py-2.5 rounded-full font-bold hover:bg-primary/20 transition-all duration-300 flex items-center gap-2 decoration-transparent">
                        <span>Keluar</span>
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">@csrf</form>
                    <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : (auth()->user()->role === 'dokter' ? route('dokter.dashboard') : (auth()->user()->role === 'apoteker' ? route('apoteker.dashboard') : route('pasien.dashboard'))) }}"
                        class="bg-primary text-on-primary px-6 py-2.5 rounded-full font-bold shadow-md hover:shadow-xl transition-all duration-300 active:scale-95 flex items-center gap-2 group decoration-transparent">
                        <span>Dashboard</span>
                        <span class="material-symbols-outlined text-lg group-hover:translate-x-1 transition">arrow_forward</span>
                    </a>
                @else
                    <a href="{{ route('login') }}"
                        class="bg-primary text-on-primary px-6 py-2.5 rounded-full font-bold shadow-md hover:shadow-xl transition-all duration-300 active:scale-95 flex items-center gap-2 group decoration-transparent">
                        <span>Daftar Sekarang</span>
                        <span class="material-symbols-outlined text-lg group-hover:translate-x-1 transition">arrow_forward</span>
                    </a>
                @endauth
            </div>
        </nav>
    </header>

    <main class="pt-20">
        @yield('content')
    </main>

    <!-- Footer with micro-interactions -->
    <footer
        class="w-full bg-white rounded-t-[48px] mt-12 border-t border-slate-100 shadow-[0_-20px_40px_-12px_rgba(124,82,170,0.08)]">
        <div
            class="max-w-7xl mx-auto p-10 flex flex-col md:flex-row justify-between items-center gap-8 font-['DM_Sans'] text-sm text-slate-500">
            <div class="flex flex-col items-center md:items-start gap-2">
                <div
                    class="text-xl font-black bg-gradient-to-r from-primary to-secondary bg-clip-text text-transparent flex items-center gap-1">
                    Puskesmas Jagapura <span class="material-symbols-outlined text-primary">favorite</span></div>
                <p class="max-w-xs text-center md:text-left">© {{ date('Y') }} Puskesmas Jagapura. Melayani dengan
                    Sepenuh Hati</p>
            </div>
            <div class="flex gap-8 flex-wrap justify-center">
                <a class="hover:text-primary transition-all hover:-translate-y-0.5 duration-200" href="{{ route('tentang') }}">Tentang
                    Kami</a>
                <a class="hover:text-primary transition-all hover:-translate-y-0.5" href="{{ route('spesialis') }}">Spesialis</a>
                <a class="hover:text-primary transition-all hover:-translate-y-0.5" href="{{ route('kontak') }}">Hubungi
                    Kami</a>
                <a class="text-primary font-semibold hover:underline decoration-wavy" href="{{ route('login') }}">Portal
                    Pasien</a>
            </div>
            <div class="flex gap-4">
                <div
                    class="w-10 h-10 rounded-full bg-slate-50 flex items-center justify-center text-slate-500 hover:bg-primary-container hover:text-on-primary-container transition-all cursor-pointer shadow-sm hover:shadow-md">
                    <span class="material-symbols-outlined text-base">share</span>
                </div>
                <div
                    class="w-10 h-10 rounded-full bg-slate-50 flex items-center justify-center text-slate-500 hover:bg-secondary-container hover:text-on-secondary-container transition-all">
                    <span class="material-symbols-outlined text-base">public</span>
                </div>
            </div>
        </div>
    </footer>

    <!-- scroll reveal script -->
    <script>
        const revealElements = document.querySelectorAll('.scroll-reveal');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('revealed');
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: "0px 0px -40px 0px"
        });
        revealElements.forEach(el => observer.observe(el));
    </script>
    @stack('scripts')
</body>

</html>
