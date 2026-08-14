<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover" />
    <title>@yield('title', 'Puskesmas Jagapura | Layanan Kesehatan Terpercaya')</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/logo.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('assets/logo.png') }}">
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome/css/all.min.css') }}">
    
    <!-- Tailwind CSS + Google Fonts (Plus Jakarta Sans) + Material Symbols -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "surface-container-high": "#e2e8f8",
                        "on-secondary-container": "#4d676c",
                        "secondary": "#496368",
                        "background": "#f9f9ff",
                        "primary-container": "#16a34a",
                        "tertiary-fixed-dim": "#b4cbca",
                        "surface-tint": "#006a66",
                        "tertiary-container": "#8fa5a4",
                        "surface": "#ffffff",
                        "on-secondary": "#ffffff",
                        "tertiary-fixed": "#d0e7e6",
                        "surface-container-highest": "#dce2f3",
                        "inverse-primary": "#4edad3",
                        "surface-variant": "#dce2f3",
                        "on-error-container": "#93000a",
                        "tertiary": "#4d6262",
                        "surface-dim": "#d3daea",
                        "on-surface-variant": "#3c4948",
                        "surface-container": "#e7eefe",
                        "on-primary-fixed-variant": "#00504c",
                        "on-primary": "#ffffff",
                        "surface-container-lowest": "#ffffff",
                        "on-secondary-fixed-variant": "#324b50",
                        "outline": "#6c7a78",
                        "surface-bright": "#f9f9ff",
                        "inverse-on-surface": "#ebf1ff",
                        "on-background": "#151c27",
                        "on-tertiary-fixed": "#0a1f1f",
                        "secondary-fixed-dim": "#b0cbd1",
                        "error-container": "#ffdad6",
                        "on-tertiary-fixed-variant": "#364a4a",
                        "secondary-container": "#c9e4eb",
                        "primary-fixed-dim": "#4edad3",
                        "on-error": "#ffffff",
                        "on-surface": "#151c27",
                        "outline-variant": "#bbc9c7",
                        "on-primary-fixed": "#00201e",
                        "inverse-surface": "#2a313d",
                        "on-tertiary": "#ffffff",
                        "primary-fixed": "#70f7ef",
                        "on-primary-container": "#ffffff",
                        "surface-container-low": "#f0f3ff",
                        "on-secondary-fixed": "#031f24",
                        "primary": "#16a34a",
                        "secondary-fixed": "#cce7ee",
                        "on-tertiary-container": "#273b3b",
                        "error": "#ba1a1a",
                        "dark-teal": "#15803d"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "2xl": "1rem",
                        "3xl": "1.5rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "margin-desktop": "80px",
                        "stack-lg": "32px",
                        "stack-md": "16px",
                        "gutter": "24px",
                        "section-padding": "100px",
                        "stack-sm": "8px",
                        "margin-mobile": "20px"
                    },
                    "fontFamily": {
                        "body": ["Plus Jakarta Sans", "sans-serif"],
                        "headline": ["Plus Jakarta Sans", "sans-serif"],
                        "label": ["Plus Jakarta Sans", "sans-serif"]
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            scroll-behavior: smooth;
            background-color: #f9f9ff;
            color: #151c27;
        }

        .glassmorphism {
            background: #ffffff;
            border: 1px solid #e5e7eb;
        }

        .soft-shadow {
            box-shadow: 0px 8px 30px rgba(22, 163, 74, 0.12);
        }

        .hero-solid {
            background-color: #ffffff;
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            vertical-align: middle;
            display: inline-flex;
            align-items: center;
            justify-content: center;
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

        .hover-lift {
            transition: transform 0.25s cubic-bezier(0.2, 0.9, 0.4, 1.1), box-shadow 0.3s ease;
        }

        .hover-lift:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 30px -10px rgba(0, 180, 173, 0.2);
        }

        .bento-card {
            transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            background-color: #ffffff;
        }

        .bento-card:hover {
            transform: translateY(-6px);
            box-shadow: 0px 12px 35px rgba(0, 180, 173, 0.15);
        }
    </style>
    @stack('styles')
</head>

<body class="bg-background text-on-background min-h-screen flex flex-col antialiased selection:bg-primary-container selection:text-on-primary font-body">
    <!-- Navigation Bar -->
    <nav class="bg-surface/95 backdrop-blur-md shadow-sm sticky top-0 z-50 transition-all duration-300 border-b border-gray-100">
        <div class="flex justify-between items-center w-full px-margin-mobile md:px-margin-desktop py-4 max-w-[1400px] mx-auto">
            <!-- Brand Logo -->
            <a href="{{ route('home') }}" class="flex items-center gap-3 group decoration-transparent">
                <img src="{{ asset('assets/logo.png') }}" alt="Logo Puskesmas Jagapura" class="w-10 h-10 object-contain rounded-full group-hover:scale-105 transition-transform duration-200" />
                <div class="flex flex-col">
                    <span class="text-xl font-extrabold text-on-background tracking-tight">Puskesmas Jagapura</span>
                    <span class="text-[11px] font-semibold text-primary -mt-1 tracking-wider uppercase">Melayani Sepenuh Hati</span>
                </div>
            </a>

            <!-- Desktop Menu -->
            <div class="hidden md:flex items-center gap-8 font-semibold text-sm">
                <a class="{{ request()->routeIs('home') ? 'text-primary font-bold border-b-2 border-primary pb-1' : 'text-on-surface-variant hover:text-primary' }} transition-colors duration-200" href="{{ route('home') }}">Beranda</a>
                <a class="{{ request()->routeIs('spesialis') ? 'text-primary font-bold border-b-2 border-primary pb-1' : 'text-on-surface-variant hover:text-primary' }} transition-colors duration-200" href="{{ route('spesialis') }}">Poliklinik & Spesialis</a>
                <a class="{{ request()->routeIs('tentang') ? 'text-primary font-bold border-b-2 border-primary pb-1' : 'text-on-surface-variant hover:text-primary' }} transition-colors duration-200" href="{{ route('tentang') }}">Tentang Kami</a>
                <a class="{{ request()->routeIs('kontak') ? 'text-primary font-bold border-b-2 border-primary pb-1' : 'text-on-surface-variant hover:text-primary' }} transition-colors duration-200" href="{{ route('kontak') }}">Kontak</a>
            </div>

            <!-- Action Buttons -->
            <div class="hidden md:flex items-center gap-3">
                @auth
                    <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : (auth()->user()->role === 'dokter' ? route('dokter.dashboard') : (auth()->user()->role === 'apoteker' ? route('apoteker.dashboard') : route('pasien.dashboard'))) }}"
                        class="bg-primary text-on-primary px-7 py-3 rounded-full font-semibold text-sm hover:bg-dark-teal transition-colors duration-200 soft-shadow flex items-center gap-2">
                        <span>Dashboard</span>
                        <span class="material-symbols-outlined text-lg">arrow_forward</span>
                    </a>
                    <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('nav-logout-form').submit();"
                        class="bg-surface-container-low text-on-surface-variant px-5 py-3 rounded-full font-semibold text-sm hover:bg-surface-container transition-colors duration-200">
                        Keluar
                    </a>
                    <form id="nav-logout-form" action="{{ route('logout') }}" method="POST" class="hidden">@csrf</form>
                @else
                    <a href="{{ route('login') }}" class="bg-primary text-on-primary px-7 py-3 rounded-full font-semibold text-sm hover:bg-dark-teal transition-colors duration-200 soft-shadow flex items-center gap-2">
                        <span>Ambil Antrian</span>
                        <span class="material-symbols-outlined text-lg">arrow_forward</span>
                    </a>
                @endauth
            </div>

            <!-- Mobile Menu Toggle Button -->
            <button id="mobile-menu-btn" class="md:hidden text-primary focus:outline-none p-2">
                <span class="material-symbols-outlined text-[32px]">menu</span>
            </button>
        </div>

        <!-- Mobile Drawer Menu -->
        <div id="mobile-menu" class="hidden md:hidden bg-surface border-b border-gray-200 px-6 py-4 flex flex-col gap-4 shadow-lg">
            <a href="{{ route('home') }}" class="text-on-background font-semibold py-2 border-b border-gray-100 flex items-center gap-2">
                <span class="material-symbols-outlined text-primary">home</span> Beranda
            </a>
            <a href="{{ route('spesialis') }}" class="text-on-background font-semibold py-2 border-b border-gray-100 flex items-center gap-2">
                <span class="material-symbols-outlined text-primary">stethoscope</span> Poliklinik & Spesialis
            </a>
            <a href="{{ route('tentang') }}" class="text-on-background font-semibold py-2 border-b border-gray-100 flex items-center gap-2">
                <span class="material-symbols-outlined text-primary">info</span> Tentang Kami
            </a>
            <a href="{{ route('kontak') }}" class="text-on-background font-semibold py-2 border-b border-gray-100 flex items-center gap-2">
                <span class="material-symbols-outlined text-primary">call</span> Kontak
            </a>
            <div class="pt-2 flex flex-col gap-2">
                @auth
                    <a href="{{ route('dashboard') }}" class="bg-primary text-on-primary py-3 rounded-full text-center font-bold text-sm">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="bg-primary text-on-primary py-3 rounded-full text-center font-bold text-sm">Ambil Antrian Online</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-[#242b35] text-white">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-gutter px-margin-mobile md:px-margin-desktop py-section-padding w-full max-w-[1400px] mx-auto">
            <!-- Col 1: Brand -->
            <div class="col-span-1 md:col-span-1">
                <div class="flex items-center gap-3 mb-stack-md">
                    <img src="{{ asset('assets/logo.png') }}" alt="Logo" class="w-10 h-10 object-contain rounded-full" />
                    <span class="text-headline-md font-bold text-white tracking-tight">Puskesmas Jagapura</span>
                </div>
                <p class="text-sm text-gray-400 mb-stack-md leading-relaxed">
                    Pelayanan kesehatan terpercaya, cepat, dan modern untuk seluruh lapisan masyarakat dengan sepenuh hati.
                </p>
                <div class="flex gap-4">
                    <a class="w-9 h-9 rounded-full bg-gray-700/60 hover:bg-primary text-gray-300 hover:text-white flex items-center justify-center transition-colors" href="#" title="Facebook"><span class="material-symbols-outlined text-lg">public</span></a>
                    <a class="w-9 h-9 rounded-full bg-gray-700/60 hover:bg-primary text-gray-300 hover:text-white flex items-center justify-center transition-colors" href="#" title="Instagram"><span class="material-symbols-outlined text-lg">photo_camera</span></a>
                    <a class="w-9 h-9 rounded-full bg-gray-700/60 hover:bg-primary text-gray-300 hover:text-white flex items-center justify-center transition-colors" href="#" title="WhatsApp"><span class="material-symbols-outlined text-lg">chat</span></a>
                </div>
            </div>

            <!-- Col 2: Services -->
            <div>
                <h4 class="text-base font-bold text-white mb-6">Poliklinik Utama</h4>
                <ul class="space-y-3">
                    <li><a class="text-sm text-gray-400 hover:text-primary transition-colors" href="{{ route('spesialis') }}">Poli Umum</a></li>
                    <li><a class="text-sm text-gray-400 hover:text-primary transition-colors" href="{{ route('spesialis') }}">Poli Gigi & Mulut</a></li>
                    <li><a class="text-sm text-gray-400 hover:text-primary transition-colors" href="{{ route('spesialis') }}">Kesehatan Ibu & Anak (KIA)</a></li>
                    <li><a class="text-sm text-gray-400 hover:text-primary transition-colors" href="{{ route('spesialis') }}">Laboratorium Medis</a></li>
                    <li><a class="text-sm text-gray-400 hover:text-primary transition-colors" href="{{ route('spesialis') }}">Pelayanan Farmasi</a></li>
                </ul>
            </div>

            <!-- Col 3: Quick Links -->
            <div>
                <h4 class="text-base font-bold text-white mb-6">Informasi & Bantuan</h4>
                <ul class="space-y-3">
                    <li><a class="text-sm text-gray-400 hover:text-primary transition-colors" href="{{ route('tentang') }}">Profil Puskesmas</a></li>
                    <li><a class="text-sm text-gray-400 hover:text-primary transition-colors" href="{{ route('kontak') }}">Hubungi Kami</a></li>
                    <li><a class="text-sm text-gray-400 hover:text-primary transition-colors" href="{{ route('login') }}">Ambil Tiket Antrian</a></li>
                    <li><a class="text-sm text-gray-400 hover:text-primary transition-colors" href="{{ route('login') }}">Portal Pasien</a></li>
                </ul>
            </div>

            <!-- Col 4: Contact Info -->
            <div>
                <h4 class="text-base font-bold text-white mb-6">Kontak Puskesmas</h4>
                <ul class="space-y-4">
                    <li class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-primary text-[20px] mt-0.5">location_on</span>
                        <span class="text-sm text-gray-400">Jl. Puskesmas Jagapura No. 1, Kec. Jagapura, Kab. Cirebon, Jawa Barat</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-primary text-[20px] mt-0.5">mail</span>
                        <span class="text-sm text-gray-400">info@puskesmasjagapura.id</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-primary text-[20px] mt-0.5">call</span>
                        <span class="text-sm text-gray-400">(0231) 123-456 / +62 812-3456-7890</span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="border-t border-gray-800 py-6 text-center bg-[#1f252e]">
            <p class="text-sm text-gray-400">© {{ date('Y') }} Puskesmas Jagapura. All rights reserved. Precision in care, excellence in health.</p>
        </div>
    </footer>

    <!-- Scripts -->
    <script>
        // Scroll reveal animation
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

        // Mobile Menu Toggle
        const menuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        if (menuBtn && mobileMenu) {
            menuBtn.addEventListener('click', () => {
                mobileMenu.classList.toggle('hidden');
            });
        }
    </script>

    <!-- SweetAlert2 Listener -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            @if(session('popup_success') || session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: "{{ session('popup_success') ?? session('success') }}",
                    confirmButtonColor: '#16a34a',
                    customClass: { popup: 'rounded-3xl', confirmButton: 'rounded-full px-6 py-2.5 font-bold' }
                });
            @endif

            @if(session('popup_error') || session('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'Perhatian',
                    text: "{{ session('popup_error') ?? session('error') }}",
                    confirmButtonColor: '#16a34a',
                    customClass: { popup: 'rounded-3xl', confirmButton: 'rounded-full px-6 py-2.5 font-bold' }
                });
            @endif

            @if(session('status'))
                Swal.fire({
                    icon: 'info',
                    title: 'Informasi',
                    text: "{{ session('status') }}",
                    confirmButtonColor: '#16a34a',
                    customClass: { popup: 'rounded-3xl', confirmButton: 'rounded-full px-6 py-2.5 font-bold' }
                });
            @endif

            @if(isset($errors) && $errors->any())
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal Validasi',
                    html: '<ul style="text-align: left; margin: 0; padding-left: 1rem;">@foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul>',
                    confirmButtonColor: '#16a34a',
                    customClass: { popup: 'rounded-3xl', confirmButton: 'rounded-full px-6 py-2.5 font-bold' }
                });
            @endif
        });
    </script>
    @stack('scripts')
</body>

</html>

