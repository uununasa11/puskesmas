<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Portal Admin') | Puskesmas Jagapura</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/logo.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('assets/logo.png') }}">
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome/css/all.min.css') }}">
    <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome/css/all.min.css') }}">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        "primary": "#16a34a",
                        "dark-teal": "#15803d",
                        "primary-light": "#dcfce7",
                        "primary-soft": "#f0fdf4",
                        "on-primary": "#ffffff",
                        "surface": "#ffffff",
                        "surface-card": "#ffffff",
                        "on-surface": "#151c27",
                        "muted": "#6c7a78",
                    },
                    fontFamily: {
                        sans: ["Plus Jakarta Sans", "sans-serif"]
                    },
                    borderRadius: {
                        DEFAULT: "1rem",
                        xl: "1.5rem",
                        "2xl": "2rem",
                        full: "9999px"
                    },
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

        html,
        body {
            height: 100%;
            margin: 0;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #f9f9ff;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 12px 18px;
            border-radius: 50px;
            font-size: 15px;
            font-weight: 600;
            color: #6c7a78;
            cursor: pointer;
            transition: all 0.18s ease;
            text-decoration: none;
            margin-bottom: 8px;
        }

        .nav-item:hover {
            background: #dcfce7;
            color: #16a34a;
        }

        .nav-item.active {
            background: #16a34a;
            color: #ffffff;
            font-weight: 700;
        }

        .nav-item.active {
            background: #dcfce7;
            color: #16a34a;
            font-weight: 700;
        }

        .nav-item .material-symbols-outlined {
            font-size: 20px;
        }

        ::-webkit-scrollbar {
            width: 4px;
        }

        ::-webkit-scrollbar-track {
            background: transparent;
        }

        ::-webkit-scrollbar-thumb {
            background: #86efac;
            border-radius: 99px;
        }
    </style>
    @stack('styles')
</head>

<body>
    <div class="flex h-screen overflow-hidden">

        {{-- ===================== SIDEBAR ===================== --}}
        <aside id="adminSidebar"
            class="fixed inset-y-0 left-0 z-50 w-64 flex flex-col h-full bg-surface border-r border-gray-100 px-5 py-6 overflow-y-auto transition-transform duration-300 lg:static lg:translate-x-0 -translate-x-full shadow-xl lg:shadow-none">

            {{-- Brand Logo --}}
            <a href="{{ route('home') }}" class="flex items-center gap-3 px-2 mb-6 group decoration-transparent">
                <img src="{{ asset('assets/logo.png') }}" alt="Logo Puskesmas Jagapura" class="w-10 h-10 object-contain rounded-full shadow-sm group-hover:scale-105 transition-transform" />
                <div class="flex flex-col text-left">
                    <span class="text-base font-extrabold text-on-surface tracking-tight">Puskesmas Jagapura</span>
                    <span class="text-[10px] font-bold text-primary tracking-wider uppercase">Portal Admin</span>
                </div>
            </a>

            {{-- User Welcome --}}
            <div class="flex flex-col items-center text-center pb-6 border-b border-gray-100 mb-4">
                <div
                    class="w-16 h-16 rounded-full bg-primary-light flex items-center justify-center mb-3 ring-2 ring-primary/20 overflow-hidden">
                    @if (auth()->user()->photo)
                        <img src="{{ asset('storage/' . auth()->user()->photo) }}" class="w-full h-full object-cover" alt="avatar">
                    @else
                        <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=dcfce7&color=16a34a"
                            class="w-full h-full object-cover" alt="avatar">
                    @endif
                </div>
                <p class="text-primary font-black text-sm leading-tight">Selamat datang kembali!</p>
                <p class="text-muted text-xs mt-0.5 font-medium">Tetap sehat & bahagia</p>
            </div>

            {{-- Navigation --}}
            <nav class="flex flex-col gap-1 flex-1">
                <a href="{{ route('admin.clinic-quotas.index') }}"
                    class="nav-item {{ request()->routeIs('admin.clinic-quotas.*') ? 'active' : '' }}">
                    <span class="material-symbols-outlined">chair_alt</span> Kuota Poli
                </a>
                <a href="{{ route('admin.patient-checkins.index') }}"
                    class="nav-item {{ request()->routeIs('admin.patient-checkins.*') ? 'active' : '' }}">
                    <span class="material-symbols-outlined">how_to_reg</span> Check-in Pasien
                </a>
                <a href="{{ route('admin.queue-control.index') }}"
                    class="nav-item {{ request()->routeIs('admin.queue-control.*') ? 'active' : '' }}">
                    <span class="material-symbols-outlined">campaign</span> Kontrol Antrian
                </a>
                <a href="{{ route('admin.display') }}" target="_blank"
                    class="nav-item {{ request()->routeIs('admin.display') ? 'active' : '' }}">
                    <span class="material-symbols-outlined">tv</span> Display Antrian
                </a>
                <a href="{{ route('admin.reset-queues.index') }}"
                    class="nav-item {{ request()->routeIs('admin.reset-queues.*') ? 'active' : '' }}">
                    <span class="material-symbols-outlined">history</span> Reset Antrian
                </a>
                <a href="{{ route('admin.visit-reports.index') }}"
                    class="nav-item {{ request()->routeIs('admin.visit-reports.*') ? 'active' : '' }}">
                    <span class="material-symbols-outlined">bar_chart</span> Laporan Kunjungan
                </a>
                <a href="{{ route('admin.health-tips.index') }}"
                    class="nav-item {{ request()->routeIs('admin.health-tips.*') ? 'active' : '' }}">
                    <span class="material-symbols-outlined">lightbulb</span> Tips Kesehatan
                </a>
                <a href="{{ route('admin.doctors.index') }}"
                    class="nav-item {{ request()->routeIs('admin.doctors.*') ? 'active' : '' }}">
                    <span class="material-symbols-outlined">medical_information</span> Dokter
                </a>
                <a href="{{ route('admin.clinics.index') }}"
                    class="nav-item {{ request()->routeIs('admin.clinics.*') ? 'active' : '' }}">
                    <span class="material-symbols-outlined">local_hospital</span> Poli
                </a>
                <a href="{{ route('admin.settings') }}"
                    class="nav-item {{ request()->routeIs('admin.settings') ? 'active' : '' }}">
                    <span class="material-symbols-outlined">settings</span> Pengaturan Lokasi
                </a>
            </nav>

            {{-- Emergency Support & Footer Profile --}}
            <div class="pt-6 relative">
                <div class="absolute top-0 left-0 right-0 h-px bg-gray-100"></div>

                <button
                    class="w-full bg-[#16a34a] text-white text-sm font-bold py-3 px-4 rounded-full hover:bg-[#15803d] transition-colors shadow flex items-center justify-center gap-2 mb-6">
                    <span class="material-symbols-outlined text-lg">podcasts</span>
                    Peringatan Darurat
                </button>

                <div class="flex items-center gap-3 px-2">
                    <div class="w-10 h-10 rounded-full overflow-hidden shrink-0">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=eceff1&color=374151"
                            class="w-full h-full object-cover">
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs font-black text-on-surface truncate">{{ auth()->user()->name }}</p>
                        <p class="text-[10px] text-muted uppercase font-bold tracking-wider mt-0.5">Admin</p>
                    </div>
                </div>
            </div>
        </aside>

        {{-- Sidebar overlay for mobile --}}
        <div id="adminOverlay"
            class="fixed inset-0 bg-black/40 z-40 hidden lg:hidden transition-opacity duration-300 opacity-0"></div>

        {{-- ===================== MAIN AREA ===================== --}}
        <div class="flex-1 flex flex-col min-h-0 overflow-hidden bg-[#fafafa]">
            {{-- Top Header --}}
            <header
                class="bg-white border-b border-green-50 px-4 lg:px-8 h-16 flex items-center justify-between shrink-0 shadow-sm gap-3">
                <div class="flex items-center gap-3">
                    <button id="adminSidebarToggle"
                        class="lg:hidden w-9 h-9 rounded-full flex items-center justify-center hover:bg-green-50 transition border border-gray-100 shadow-sm text-gray-500">
                        <span class="material-symbols-outlined text-[20px]">menu</span>
                    </button>
                    <span
                        class="material-symbols-outlined text-primary text-3xl group-hover:scale-110 transition-transform duration-200 h-12 w-12 mr-4"><img
                            src="{{ asset('assets/logo.png') }}" alt="Logo"></span>
                    <h1 class="text-[#16a34a] font-black text-lg lg:text-xl tracking-tight flex items-center gap-2">
                        Puskesmas Jagapura</h1>
                </div>
                <div class="flex items-center gap-3">
                    <button class="w-9 h-9 rounded-full flex items-center justify-center hover:bg-green-50 transition">
                        <span class="material-symbols-outlined text-gray-400 text-xl">notifications</span>
                    </button>
                    <button class="w-9 h-9 rounded-full flex items-center justify-center hover:bg-green-50 transition">
                        <span class="material-symbols-outlined text-gray-400 text-xl">help_outline</span>
                    </button>
                    <div
                        class="w-9 h-9 rounded-full bg-[#dcfce7] overflow-hidden ml-2 ring-2 ring-transparent hover:ring-[#16a34a] transition cursor-pointer flex items-center justify-center text-[#16a34a] font-bold text-sm">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    {{-- Hidden Logout Form triggered by avatar --}}
                    <form method="POST" action="{{ route('logout') }}" id="logout-form" class="hidden">
                        @csrf
                    </form>
                    <button onclick="document.getElementById('logout-form').submit()"
                        class="text-xs text-gray-400 hover:text-[#16a34a] font-medium ml-1" title="Keluar">
                        <span class="material-symbols-outlined text-base">logout</span>
                    </button>
                </div>
            </header>

            {{-- Flash Messages --}}
            @if (session('success'))
                <div
                    class="mx-8 mt-5 px-4 py-3 bg-green-50 text-green-700 rounded-xl text-sm font-medium flex items-center gap-2 border border-green-100">
                    <span class="material-symbols-outlined text-base">check_circle</span> {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div
                    class="mx-8 mt-5 px-4 py-3 bg-red-50 text-red-600 rounded-xl text-sm font-medium flex items-center gap-2 border border-red-100">
                    <span class="material-symbols-outlined text-base">error</span> {{ session('error') }}
                </div>
            @endif

            {{-- Page Content --}}
            <main class="flex-1 overflow-y-auto p-4 lg:p-8">
                @yield('content')
            </main>
        </div>
    </div>
    <script>
        // Sidebar toggle for mobile
        const aToggle = document.getElementById('adminSidebarToggle');
        const aSidebar = document.getElementById('adminSidebar');
        const aOverlay = document.getElementById('adminOverlay');

        function toggleAdminSidebar() {
            aSidebar.classList.toggle('-translate-x-full');
            if (aOverlay) {
                if (aSidebar.classList.contains('-translate-x-full')) {
                    aOverlay.classList.add('opacity-0');
                    setTimeout(() => aOverlay.classList.add('hidden'), 300);
                } else {
                    aOverlay.classList.remove('hidden');
                    setTimeout(() => aOverlay.classList.remove('opacity-0'), 10);
                }
            }
        }

        if (aToggle && aSidebar) {
            aToggle.addEventListener('click', toggleAdminSidebar);
        }

        if (aOverlay) {
            aOverlay.addEventListener('click', toggleAdminSidebar);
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
