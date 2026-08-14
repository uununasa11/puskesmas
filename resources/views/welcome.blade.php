<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Puskesmas Jagapura ✨ | Layanan Kesehatan Terpercaya</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/logo.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('assets/logo.png') }}">
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome/css/all.min.css') }}">
    <!-- Tailwind + Google Fonts + Material Icons -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "inverse-primary": "#86efac",
                        "on-primary-container": "#15803d",
                        "on-primary-fixed-variant": "#15803d",
                        "on-error-container": "#15803d",
                        "primary-container": "#dcfce7",
                        "background": "#fff8f8",
                        "on-secondary-fixed-variant": "#3e6c6b",
                        "surface-container-lowest": "#ffffff",
                        "secondary-fixed-dim": "#dcfce7",
                        "on-error": "#fff7f7",
                        "tertiary-fixed": "#6bf2e6",
                        "surface": "#fff8f8",
                        "primary": "#16a34a",
                        "on-primary-fixed": "#15803d",
                        "on-background": "#15803d",
                        "on-surface-variant": "#15803d",
                        "surface-container-highest": "#dcfce7",
                        "outline": "#15803d",
                        "on-secondary": "#dcfce7",
                        "surface-container": "#f0fdf4",
                        "error-dim": "#15803d",
                        "surface-tint": "#16a34a",
                        "on-primary": "#fff7f8",
                        "outline-variant": "#86efac",
                        "primary-dim": "#15803d",
                        "primary-fixed": "#dcfce7",
                        "error-container": "#16a34a",
                        "tertiary-fixed-dim": "#5ae3d8",
                        "surface-bright": "#fff8f8",
                        "tertiary-dim": "#005e58",
                        "on-tertiary-fixed-variant": "#00635d",
                        "secondary-container": "#dcfce7",
                        "on-secondary-fixed": "#204f4e",
                        "tertiary": "#006b65",
                        "on-tertiary-container": "#005853",
                        "secondary": "#396765",
                        "on-secondary-container": "#346260",
                        "surface-dim": "#dcfce7",
                        "on-surface": "#15803d",
                        "inverse-surface": "#1c0711",
                        "secondary-dim": "#2c5a59",
                        "error": "#15803d",
                        "tertiary-container": "#6bf2e6",
                        "inverse-on-surface": "#b893a0",
                        "on-tertiary": "#e1fffb",
                        "surface-variant": "#dcfce7",
                        "surface-container-low": "#f0fdf4",
                        "surface-container-high": "#f0fdf4",
                        "on-tertiary-fixed": "#004440",
                        "primary-fixed-dim": "#86efac",
                        "secondary-fixed": "#dcfce7"
                    },
                    fontFamily: {
                        "headline": ["DM Sans", "sans-serif"],
                        "body": ["DM Sans", "sans-serif"],
                        "label": ["DM Sans", "sans-serif"]
                    },
                    borderRadius: { "DEFAULT": "1rem", "lg": "2rem", "xl": "3rem", "full": "9999px" },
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
                        float: { '0%, 100%': { transform: 'translateY(0px)' }, '50%': { transform: 'translateY(-12px)' } },
                        glowPulse: { '0%, 100%': { boxShadow: '0 0 5px rgba(151,65,105,0.3)' }, '50%': { boxShadow: '0 0 22px rgba(151,65,105,0.7)' } },
                        slideUpFade: { '0%': { opacity: '0', transform: 'translateY(20px)' }, '100%': { opacity: '1', transform: 'translateY(0)' } },
                        bounceSoft: { '0%,100%': { transform: 'translateY(0)' }, '50%': { transform: 'translateY(-6px)' } },
                        shimmer: { '0%': { backgroundPosition: '-200% 0' }, '100%': { backgroundPosition: '200% 0' } },
                        marquee: { '0%': { transform: 'translateX(0%)' }, '100%': { transform: 'translateX(-100%)' } }
                    }
                }
            },
        }
    </script>
    <style>
        body { font-family: 'DM Sans', sans-serif; scroll-behavior: smooth; overflow-x: hidden; }
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; vertical-align: middle; display: inline-flex; align-items: center; justify-content: center; }
        .hover-lift { transition: transform 0.25s cubic-bezier(0.2, 0.9, 0.4, 1.1), box-shadow 0.3s ease; }
        .hover-lift:hover { transform: translateY(-6px) scale(1.02); box-shadow: 0 25px 35px -12px rgba(151,65,105,0.25); }
        .glass-nav { background: rgba(255, 248, 248, 0.75); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); border-bottom: 1px solid rgba(224,64,160,0.15); }
        .bento-card { transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94); }
        .bento-card:hover { transform: translateY(-8px) scale(1.01); background: linear-gradient(135deg, #ffffff, #f0fdf4); }
        .shimmer-text { background: linear-gradient(120deg, #16a34a, #86efac, #16a34a); background-size: 200% auto; -webkit-background-clip: text; background-clip: text; color: transparent; animation: shimmer 3s linear infinite; }
        .rotate-hover { transition: transform 0.4s ease; }
        .rotate-hover:hover { transform: rotate(3deg) scale(1.02); }
        .pulse-ring { animation: glowPulse 2s infinite; }
        .floating-badge { animation: float 4s ease-in-out infinite; }
        .scroll-reveal { opacity: 0; transform: translateY(30px); transition: opacity 0.7s ease, transform 0.7s ease; }
        .scroll-reveal.revealed { opacity: 1; transform: translateY(0); }
        @keyframes gradientBG { 0% { background-position: 0% 50%; } 50% { background-position: 100% 50%; } 100% { background-position: 0% 50%; } }
        .animated-bg-cta { background: linear-gradient(95deg, #16a34a, #16a34a, #15803d, #16a34a); background-size: 300% 300%; animation: gradientBG 8s ease infinite; }
    </style>
</head>
<body class="bg-background text-on-background selection:bg-primary-container selection:text-on-primary-container overflow-x-hidden">
    <!-- Glassmorphic Navbar + micro-interactions -->
    <header class="fixed top-0 w-full z-50 glass-nav transition-all duration-300">
        <nav class="flex justify-between items-center px-6 md:px-10 h-20 max-w-7xl mx-auto font-['DM_Sans'] font-bold">
            <div class="text-2xl font-black tracking-tight cursor-pointer group flex items-center gap-1">
                <img src="{{ asset('assets/logo.png') }}" alt="Logo" class="h-12 w-12 object-contain group-hover:scale-110 transition-transform duration-200">
                <span class="bg-gradient-to-r from-primary to-secondary bg-clip-text text-transparent">Puskesmas Jagapura</span>
            </div>
            <div class="hidden md:flex items-center gap-8 text-base">
                <a class="text-on-surface/80 hover:text-primary transition-all duration-300 relative after:absolute after:bottom-[-6px] after:left-0 after:w-0 after:h-[2px] after:bg-primary after:transition-all after:duration-300 hover:after:w-full" href="#">Layanan</a>
                <a class="text-on-surface/80 hover:text-primary transition-all duration-300 relative after:absolute after:bottom-[-6px] after:left-0 after:w-0 after:h-[2px] after:bg-primary after:transition-all after:duration-300 hover:after:w-full" href="#">Spesialis</a>
                <a class="text-on-surface/80 hover:text-primary transition-all duration-300 relative after:absolute after:bottom-[-6px] after:left-0 after:w-0 after:h-[2px] after:bg-primary after:transition-all after:duration-300 hover:after:w-full" href="#">Tentang</a>
                <a class="text-on-surface/80 hover:text-primary transition-all duration-300 relative after:absolute after:bottom-[-6px] after:left-0 after:w-0 after:h-[2px] after:bg-primary after:transition-all after:duration-300 hover:after:w-full" href="#">Kontak</a>
            </div>
            <a href="{{ route('login') }}" class="bg-primary text-on-primary px-6 py-2.5 rounded-full font-bold shadow-md hover:shadow-xl transition-all duration-300 active:scale-95 flex items-center gap-2 group decoration-transparent">
                <span>✨ Daftar Sekarang</span>
                <span class="material-symbols-outlined text-lg group-hover:translate-x-1 transition">arrow_forward</span>
            </a>
        </nav>
    </header>

    <main class="pt-20">
        <!-- HERO: animated + interactive elements -->
        <section class="relative px-6 py-20 md:py-28 overflow-hidden">
            <div class="absolute top-20 left-10 w-72 h-72 bg-primary/20 rounded-full blur-[80px] -z-5 animate-pulse"></div>
            <div class="absolute bottom-20 right-10 w-80 h-80 bg-tertiary/20 rounded-full blur-[90px] -z-5 animate-pulse" style="animation-delay: 1s;"></div>
            <div class="max-w-7xl mx-auto grid md:grid-cols-2 gap-12 items-center">
                <div class="z-10 text-center md:text-left scroll-reveal">
                    <span class="inline-flex items-center gap-2 px-5 py-2 bg-secondary-container text-on-secondary-container rounded-full text-sm font-bold mb-6 tracking-wide backdrop-blur-sm border border-white/40 shadow-sm floating-badge">
                        <span class="material-symbols-outlined text-sm">sparkle</span> ✨ LAYANAN KESEHATAN GENERASI BARU
                    </span>
                    <h1 class="text-5xl md:text-7xl font-black leading-tight mb-6">
                        Keunggulan dalam <span class="text-primary italic inline-block hover:scale-105 transition-transform duration-300">Pelayanan</span> yang Menyenangkan
                    </h1>
                    <p class="text-xl text-on-surface-variant mb-10 max-w-lg leading-relaxed">
                        Puskesmas Jagapura menggabungkan keahlian medis kelas dunia dengan pengalaman yang berpusat pada manusia. Kami percaya penyembuhan dimulai dengan senyuman.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center md:justify-start">
                        <a href="{{ route('login') }}" class="bg-primary text-on-primary px-8 py-4 rounded-full text-lg font-bold shadow-[0_12px_24px_-8px_rgba(151,65,105,0.4)] hover:shadow-[0_20px_30px_-10px_rgba(151,65,105,0.5)] transition-all duration-300 hover:-translate-y-1 flex items-center gap-2 group decoration-transparent w-fit">
                            <span>Buat Janji Temu</span>
                            <span class="material-symbols-outlined group-hover:translate-x-1 transition">calendar_month</span>
                        </a>
                        <button class="bg-white/70 backdrop-blur-sm border-2 border-primary/30 text-primary px-8 py-4 rounded-full text-lg font-bold hover:bg-primary/5 transition-all duration-300 hover:-translate-y-1 flex items-center gap-2">
                            <span class="material-symbols-outlined">theater_comedy</span> Tur Virtual
                        </button>
                    </div>
                </div>
                <div class="relative scroll-reveal" style="transition-delay: 0.1s;">
                    <div class="absolute -top-16 -left-16 w-72 h-72 bg-primary/15 rounded-full blur-3xl animate-spin-slow"></div>
                    <div class="relative rounded-2xl overflow-hidden shadow-2xl rotate-1 hover:rotate-0 transition-all duration-700 ease-out">
                        <img alt="Modern Medical Facility" class="w-full h-[500px] object-cover hover:scale-105 transition duration-700" src="{{ asset('assets/images/hero-clinic.jpg') }}"/>
                    </div>
                    <div class="absolute -bottom-6 -left-6 bg-white/90 backdrop-blur-md p-5 rounded-2xl shadow-xl hover-lift flex items-center gap-4 border border-white/40">
                        <div class="w-12 h-12 rounded-full bg-gradient-to-br from-secondary-container to-secondary flex items-center justify-center text-on-secondary-container animate-pulse">
                            <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">star</span>
                        </div>
                        <div>
                            <p class="font-black text-on-surface text-xl">4.9<span class="text-sm">/5</span></p>
                            <p class="text-sm font-medium text-slate-500">2rb+ ulasan positif</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- BENTO GRID: animated hover & modern -->
        <section class="px-6 py-24 bg-surface-container-low">
            <div class="max-w-7xl mx-auto">
                <div class="mb-16 text-center scroll-reveal">
                    <h2 class="text-4xl md:text-5xl font-black mb-4 italic inline-flex items-center gap-2">Poli Spesialis Kami <span class="material-symbols-outlined text-primary text-4xl">auto_awesome</span></h2>
                    <p class="text-on-surface-variant max-w-2xl mx-auto text-lg">Temukan standar baru layanan kesehatan di seluruh departemen spesialis kami, dirancang untuk kenyamanan Anda.</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                    <!-- General Medicine -->
                    <div class="md:col-span-2 bg-white p-6 rounded-2xl shadow-md hover:shadow-2xl transition-all duration-500 bento-card group border border-green-100 scroll-reveal">
                        <div class="w-14 h-14 rounded-2xl bg-primary-container flex items-center justify-center mb-5 group-hover:scale-110 transition-transform">
                            <span class="material-symbols-outlined text-on-primary-container text-3xl">stethoscope</span>
                        </div>
                        <h3 class="text-2xl font-bold text-on-surface mb-2">Pengobatan Umum</h3>
                        <p class="text-on-surface-variant mb-5">Perawatan primer yang menyeluruh untuk semua usia dengan fokus pada pencegahan dan pengelolaan kesehatan jangka panjang.</p>
                        <img alt="General Medicine Consultation" class="rounded-xl h-48 w-full object-cover transition-all duration-500 group-hover:scale-[1.02]" src="{{ asset('assets/images/konsultasi.jpg') }}"/>
                    </div>
                    <!-- Pediatrics -->
                    <div class="bg-secondary-container p-6 rounded-2xl shadow-md hover:shadow-2xl transition-all duration-500 bento-card scroll-reveal">
                        <div class="w-14 h-14 rounded-2xl bg-white flex items-center justify-center mb-5 group-hover:rotate-3 transition">
                            <span class="material-symbols-outlined text-[#15803d] text-3xl">child_care</span>
                        </div>
                        <h3 class="text-2xl font-bold text-on-secondary-container mb-2">Kesehatan Anak</h3>
                        <p class="text-on-secondary-container/80 mb-5">Menciptakan lingkungan yang menyenangkan dan nyaman bagi pasien termuda kami untuk tumbuh sehat dan kuat.</p>
                        <img alt="Pediatrics Care" class="rounded-xl h-32 w-full object-cover mt-auto transition-all" src="{{ asset('assets/images/anak.jpg') }}"/>
                    </div>
                    <!-- Dental Care -->
                    <div class="bg-tertiary-container p-6 rounded-2xl shadow-md hover:shadow-2xl transition-all duration-500 bento-card scroll-reveal">
                        <div class="w-14 h-14 rounded-2xl bg-white flex items-center justify-center mb-5">
                            <span class="material-symbols-outlined text-[#0096cc] text-3xl">dentistry</span>
                        </div>
                        <h3 class="text-2xl font-bold text-on-tertiary-container mb-2">Poli Gigi</h3>
                        <p class="text-on-tertiary-container/80 mb-5">Kedokteran gigi modern yang membuat Anda tersenyum. Perawatan yang tidak menyakitkan, efisien, dan estetis.</p>
                        <img alt="Modern Dental Clinic" class="rounded-xl h-32 w-full object-cover" src="{{ asset('assets/images/gigi.jpg') }}"/>
                    </div>
                    <!-- Cardiology Expanded -->
                    <div class="md:col-span-4 bg-white p-8 rounded-2xl shadow-lg border border-green-100 hover:shadow-2xl transition-all duration-500 flex flex-col md:flex-row items-center gap-8 scroll-reveal">
                        <div class="flex-1">
                            <div class="w-14 h-14 rounded-2xl bg-primary-container flex items-center justify-center mb-5 animate-pulse">
                                <span class="material-symbols-outlined text-on-primary-container text-3xl" style="font-variation-settings: 'FILL' 1;">favorite</span>
                            </div>
                            <h3 class="text-2xl font-bold text-on-surface mb-2">Layanan Kesehatan Unggulan</h3>
                            <p class="text-on-surface-variant text-lg mb-6">Diagnostik dan perawatan kesehatan jantung dengan teknologi non-invasif terkini.</p>
                            <div class="grid grid-cols-2 gap-4 w-full">
                                <div class="bg-surface-container p-4 rounded-xl text-center hover:scale-105 transition-all">
                                    <p class="text-3xl font-black text-primary">24/7</p>
                                    <p class="text-sm font-bold text-on-surface-variant">Pelayanan Darurat</p>
                                </div>
                                <div class="bg-surface-container p-4 rounded-xl text-center hover:scale-105 transition-all">
                                    <p class="text-3xl font-black text-secondary">15+</p>
                                    <p class="text-sm font-bold text-on-surface-variant">Tenaga Medis Profesional</p>
                                </div>
                            </div>
                        </div>
                        <div class="flex-1 w-full">
                            <img alt="Cardiology Diagnostic" class="rounded-xl h-64 w-full object-cover rotate-hover transition-all" src="{{ asset('assets/images/jantung.jpg') }}"/>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Why Sanctuary Section + interactive counters -->
        <section class="px-6 py-24 overflow-hidden">
            <div class="max-w-7xl mx-auto flex flex-col md:flex-row gap-16 items-center">
                <div class="flex-1 relative scroll-reveal">
                    <div class="absolute inset-0 bg-gradient-to-tr from-primary/10 to-secondary/10 rounded-full blur-2xl animate-spin-slow"></div>
                    <img alt="Lingkungan Ramah Pasien" class="relative rounded-2xl shadow-2xl z-10 w-full object-cover aspect-square hover:scale-[1.02] transition duration-700" src="{{ asset('assets/images/team.jpg') }}"/>
                </div>
                <div class="flex-1 scroll-reveal">
                    <h2 class="text-4xl font-black mb-12">Mengapa Memilih <span class="text-secondary italic relative inline-block after:content-[''] after:absolute after:w-full after:h-2 after:bg-secondary/30 after:bottom-0 after:left-0 after:rounded-full">Jagapura?</span></h2>
                    <div class="space-y-8">
                        <div class="flex gap-6 items-start group hover:translate-x-2 transition-transform duration-300">
                            <div class="shrink-0 w-16 h-16 rounded-full bg-primary/10 flex items-center justify-center text-primary shadow-md group-hover:bg-primary group-hover:text-white transition-all"><span class="material-symbols-outlined text-2xl">app_registration</span></div>
                            <div><h4 class="text-xl font-bold mb-2">Pendaftaran Online</h4><p class="text-on-surface-variant">Lewati antrean kertas. Daftar kurang dari 60 detik melalui aplikasi atau situs kami.</p></div>
                        </div>
                        <div class="flex gap-6 items-start group hover:translate-x-2 transition-transform duration-300">
                            <div class="shrink-0 w-16 h-16 rounded-full bg-secondary/10 flex items-center justify-center text-secondary group-hover:bg-secondary group-hover:text-white transition-all"><span class="material-symbols-outlined text-2xl">update</span></div>
                            <div><h4 class="text-xl font-bold mb-2">Pantau Antrian Secara Real-Time</h4><p class="text-on-surface-variant">Jangan menunggu di ruang tunggu. Pantau status antrian Anda secara langsung dan datang tepat saat giliran Anda.</p></div>
                        </div>
                        <div class="flex gap-6 items-start group hover:translate-x-2 transition-transform duration-300">
                            <div class="shrink-0 w-16 h-16 rounded-full bg-tertiary/10 flex items-center justify-center text-tertiary group-hover:bg-tertiary group-hover:text-white transition-all"><span class="material-symbols-outlined text-2xl">medication</span></div>
                            <div><h4 class="text-xl font-bold mb-2">Apotek Terintegrasi</h4><p class="text-on-surface-variant">Resep dikirimkan langsung ke apotek kami untuk pengambilan tanpa menunggu.</p></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section with gradient + animated -->
        <section class="px-6 py-20">
            <div class="max-w-7xl mx-auto animated-bg-cta rounded-3xl p-12 md:p-20 relative overflow-hidden text-center text-white shadow-2xl transition-all hover:shadow-primary/30">
                <div class="absolute top-0 right-0 w-64 h-64 bg-white/15 rounded-full -translate-y-1/2 translate-x-1/2 blur-3xl animate-pulse"></div>
                <div class="absolute bottom-0 left-0 w-64 h-64 bg-black/10 rounded-full translate-y-1/2 -translate-x-1/2 blur-3xl"></div>
                <h2 class="text-4xl md:text-5xl font-black mb-6 relative z-10 flex flex-wrap justify-center gap-3">Siap Mendapatkan Pengalaman Kesehatan yang Lebih Baik? <span class="material-symbols-outlined text-5xl">rocket_launch</span></h2>
                <p class="text-xl text-white/90 mb-10 max-w-2xl mx-auto relative z-10">Bergabunglah dengan ribuan pasien yang telah merasakan layanan kesehatan yang menyenangkan, efisien, dan manusiawi.</p>
                <div class="relative z-10">
                    <a href="{{ route('login') }}" class="bg-white text-primary px-12 py-5 rounded-full text-xl font-bold shadow-2xl hover:shadow-white/30 transition-all duration-300 hover:scale-105 flex items-center gap-3 w-fit mx-auto decoration-transparent">
                        <span>✨ Ambil Antrian Sekarang ✨</span>
                    </a>
                </div>
                <div class="mt-10 flex gap-6 justify-center text-sm font-medium tracking-wide">
                    <span class="flex items-center gap-1">⭐ 4.9 Skor Kepercayaan</span>
                    <span class="flex items-center gap-1">🎉 2000+ ulasan</span>
                    <span class="flex items-center gap-1">⚡ 98% kepuasan</span>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer with micro-interactions -->
    <footer class="w-full bg-white rounded-t-[48px] mt-12 border-t border-slate-100 shadow-[0_-20px_40px_-12px_rgba(124,82,170,0.08)]">
        <div class="max-w-7xl mx-auto p-10 flex flex-col md:flex-row justify-between items-center gap-8 font-['DM_Sans'] text-sm text-slate-500">
            <div class="flex flex-col items-center md:items-start gap-2">
                <div class="text-xl font-black bg-gradient-to-r from-primary to-secondary bg-clip-text text-transparent flex items-center gap-1">Puskesmas Jagapura <span class="material-symbols-outlined text-primary">favorite</span></div>
                <p class="max-w-xs text-center md:text-left">© 2024 Puskesmas Jagapura. Keunggulan dalam Layanan Kesehatan.</p>
            </div>
            <div class="flex gap-8 flex-wrap justify-center">
                <a class="hover:text-primary transition-all hover:-translate-y-0.5 duration-200" href="#">Kebijakan Privasi</a>
                <a class="hover:text-primary transition-all hover:-translate-y-0.5" href="#">Ketentuan Layanan</a>
                <a class="text-primary font-semibold hover:underline decoration-wavy" href="#">Portal Pasien</a>
                <a class="hover:text-primary transition-all hover:-translate-y-0.5" href="#">Karier</a>
            </div>
            <div class="flex gap-4">
                <div class="w-10 h-10 rounded-full bg-slate-50 flex items-center justify-center text-slate-500 hover:bg-primary-container hover:text-on-primary-container transition-all cursor-pointer shadow-sm hover:shadow-md"><span class="material-symbols-outlined text-base">share</span></div>
                <div class="w-10 h-10 rounded-full bg-slate-50 flex items-center justify-center text-slate-500 hover:bg-secondary-container hover:text-on-secondary-container transition-all"><span class="material-symbols-outlined text-base">public</span></div>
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
        }, { threshold: 0.1, rootMargin: "0px 0px -40px 0px" });
        revealElements.forEach(el => observer.observe(el));
        // additional floating effect for buttons
        document.querySelectorAll('button').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                alert("✨ Terima kasih telah menjelajahi Puskesmas Jagapura! ✨\n(Demo Booking — layanan modern segera hadir)");
            });
        });
    </script>
</body>
</html>