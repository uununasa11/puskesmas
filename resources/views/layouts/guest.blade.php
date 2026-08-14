<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>@yield('title', 'Auth') | Puskesmas Jagapura</title>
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
                    colors: {
                        "primary": "#16a34a",
                        "dark-teal": "#15803d",
                        "secondary": "#496368",
                        "background": "#f9f9ff",
                        "surface": "#ffffff",
                        "surface-container": "#e7eefe",
                        "surface-container-low": "#f0f3ff",
                        "surface-container-lowest": "#ffffff",
                        "on-background": "#151c27",
                        "on-surface": "#151c27",
                        "on-surface-variant": "#3c4948",
                        "on-primary": "#ffffff",
                        "outline": "#6c7a78",
                        "outline-variant": "#bbc9c7",
                        "error": "#ba1a1a",
                        "error-container": "#ffdad6"
                    },
                    fontFamily: {
                        "body": ["Plus Jakarta Sans", "sans-serif"],
                        "headline": ["Plus Jakarta Sans", "sans-serif"],
                        "label": ["Plus Jakarta Sans", "sans-serif"]
                    },
                    borderRadius: {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "2xl": "1rem",
                        "3xl": "1.5rem",
                        "full": "9999px"
                    }
                }
            }
        }
    </script>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            vertical-align: middle;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f9f9ff;
            color: #151c27;
        }

        .soft-shadow {
            box-shadow: 0px 8px 30px rgba(22, 163, 74, 0.12);
        }
    </style>
    @stack('styles')
</head>

<body class="bg-background text-on-background min-h-screen flex items-center justify-center p-0 m-0 overflow-x-hidden antialiased font-body">
    <main class="flex min-h-screen w-full flex-col lg:flex-row">
        <!-- Left Section: Solid Branding Sidebar -->
        <section class="hidden lg:flex lg:w-1/2 bg-primary relative items-center justify-center p-12 overflow-hidden text-on-primary">
            <div class="relative z-10 text-center flex flex-col items-center max-w-lg">
                <!-- Logo & Brand Header -->
                <a href="{{ url('/') }}" class="mb-8 p-6 bg-white/10 rounded-3xl border border-white/20 shadow-lg hover:scale-105 transition-transform duration-300 block decoration-transparent">
                    <img src="{{ asset('assets/logo.png') }}" alt="Logo Puskesmas Jagapura" class="w-20 h-20 object-contain rounded-full bg-white p-1 shadow-md mx-auto mb-3">
                    <h1 class="text-3xl lg:text-4xl font-extrabold text-white tracking-tight mb-1">Puskesmas Jagapura</h1>
                    <p class="text-white/90 text-sm font-semibold tracking-wider uppercase">Portal Layanan Kesehatan Digital</p>
                </a>

                <div class="relative w-full max-w-sm aspect-video mb-8 rounded-2xl overflow-hidden shadow-2xl border-4 border-white/20">
                    <img alt="Modern Medical Facility" class="object-cover w-full h-full" src="{{ asset('assets/images/medical-facility.jpg') }}" />
                </div>

                <h2 class="text-2xl lg:text-3xl font-extrabold text-white mb-3">Kesehatan Anda, Prioritas Kami</h2>
                <p class="text-white/90 text-sm leading-relaxed font-medium">
                    Selamat datang di Puskesmas Jagapura. Dapatkan kemudahan pendaftaran antrian online dan layanan kesehatan terpercaya dengan cepat dan efisien.
                </p>
            </div>
        </section>

        <!-- Right Section: Login/Register Forms -->
        <section class="flex-1 flex items-center justify-center bg-background p-6 md:p-12 relative">
            <div class="w-full max-w-md">
                <!-- Mobile Logo Header -->
                <div class="lg:hidden text-center mb-8">
                    <img src="{{ asset('assets/logo.png') }}" alt="Logo Puskesmas Jagapura" class="w-16 h-16 object-contain mx-auto mb-2 rounded-full">
                    <h1 class="text-2xl font-extrabold text-primary tracking-tight">Puskesmas Jagapura</h1>
                    <p class="text-xs font-semibold text-secondary">Pelayanan Sepenuh Hati</p>
                </div>

                @yield('header')

                @if ($errors->any())
                    <div class="mb-5 px-4 py-3 bg-red-50 border border-red-200 rounded-2xl text-xs text-red-700 font-medium flex items-start gap-2">
                        <span class="material-symbols-outlined text-base mt-0.5 text-red-600">error</span>
                        <ul class="list-none space-y-0.5 m-0 p-0 text-left">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (session('status'))
                    <div class="mb-5 px-4 py-3 bg-teal-50 border border-teal-200 rounded-2xl text-xs text-teal-800 font-medium flex items-center gap-2">
                        <span class="material-symbols-outlined text-base text-primary">check_circle</span>
                        {{ session('status') }}
                    </div>
                @endif

                @if (session('success'))
                    <div class="mb-5 px-4 py-3 bg-teal-50 border border-teal-200 rounded-2xl text-xs text-teal-800 font-medium flex items-center gap-2">
                        <span class="material-symbols-outlined text-base text-primary">check_circle</span>
                        {{ session('success') }}
                    </div>
                @endif

                <!-- Solid Form Card Container -->
                <div class="bg-surface rounded-3xl soft-shadow border border-gray-100 overflow-hidden">
                    @hasSection('tabs')
                        @yield('tabs')
                    @endif

                    <div class="p-6 sm:p-8">
                        @yield('content')
                    </div>
                </div>

                <!-- Footer Links -->
                <div class="mt-8 flex flex-col items-center gap-3 text-center">
                    @yield('footer_text')

                    <div class="flex gap-4 text-xs font-semibold text-secondary pt-2">
                        <a class="hover:text-primary transition-colors" href="{{ route('home') }}">Beranda</a>
                        <span class="text-gray-300">•</span>
                        <a class="hover:text-primary transition-colors" href="{{ route('spesialis') }}">Poliklinik</a>
                        <span class="text-gray-300">•</span>
                        <a class="hover:text-primary transition-colors" href="{{ route('kontak') }}">Hubungi Kami</a>
                    </div>
                    <p class="text-[11px] text-gray-400 font-medium mt-1">© {{ date('Y') }} Puskesmas Jagapura. All rights reserved.</p>
                </div>
            </div>
        </section>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
