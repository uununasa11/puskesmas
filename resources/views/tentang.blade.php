@extends('layouts.landing')

@section('title', 'Tentang Kami | Puskesmas Jagapura')

@section('content')
    <!-- Hero -->
    <section class="relative px-6 py-20 md:py-24 overflow-hidden">
        <div class="absolute top-20 left-10 w-72 h-72 bg-primary/20 rounded-full blur-[80px] -z-5 animate-pulse"></div>
        <div class="absolute bottom-20 right-10 w-80 h-80 bg-tertiary/20 rounded-full blur-[90px] -z-5 animate-pulse" style="animation-delay: 1s;"></div>
        <div class="max-w-7xl mx-auto text-center scroll-reveal">
            <span class="inline-flex items-center gap-2 px-5 py-2 bg-secondary-container text-on-secondary-container rounded-full text-sm font-bold mb-6 tracking-wide backdrop-blur-sm border border-white/40 shadow-sm floating-badge">
                <span class="material-symbols-outlined text-lg">favorite</span> Tentang Kami
            </span>
            <h1 class="text-4xl md:text-6xl font-black leading-tight mb-5">Melayani dengan Sepenuh Hati</h1>
            <p class="text-on-surface-variant max-w-2xl mx-auto text-lg">Mengenal lebih dekat Puskesmas Jagapura: sejarah, visi, misi, dan komitmen kami terhadap kesehatan masyarakat.</p>
        </div>
    </section>

    <!-- Cerita Kami -->
    <section class="px-6 pb-24">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row gap-16 items-center">
            <div class="flex-1 relative scroll-reveal">
                <div class="absolute inset-0 bg-gradient-to-tr from-primary/10 to-secondary/10 rounded-full blur-2xl animate-spin-slow"></div>
                <img alt="Tim Kesehatan Puskesmas Jagapura"
                    class="relative rounded-2xl shadow-2xl z-10 w-full object-cover aspect-square hover:scale-[1.02] transition duration-700"
                    src="{{ asset('assets/images/team.jpg') }}" />
            </div>
            <div class="flex-1 scroll-reveal">
                <h2 class="text-4xl font-black mb-6">Cerita <span class="text-secondary italic">Kami</span></h2>
                <p class="text-on-surface-variant text-lg leading-relaxed mb-6">Puskesmas Jagapura berdiri dengan satu tujuan sederhana: menghadirkan layanan kesehatan yang mudah, cepat, dan berpusat pada manusia. Kami menggabungkan keahlian medis dengan teknologi untuk memastikan setiap pasien merasa diperhatikan sejak langkah pertama.</p>
                <p class="text-on-surface-variant text-lg leading-relaxed mb-8">Dengan sistem antrian online dan rekam medis terintegrasi, kami berkomitmen mengurangi waktu tunggu dan meningkatkan kualitas pengalaman setiap kunjungan Anda.</p>
                <div class="grid grid-cols-2 gap-4">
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
        </div>
    </section>

    <!-- Visi & Misi -->
    <section class="px-6 pb-24 bg-surface-container-low">
        <div class="max-w-7xl mx-auto">
            <div class="mb-16 text-center scroll-reveal">
                <h2 class="text-4xl md:text-5xl font-black mb-4">Visi & Misi</h2>
                <p class="text-on-surface-variant max-w-2xl mx-auto text-lg">Prinsip yang menuntun setiap langkah pelayanan kami.</p>
            </div>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <div class="bg-white p-10 rounded-[2rem] shadow-md hover:shadow-2xl transition-all duration-500 bento-card border border-pink-100 scroll-reveal">
                    <div class="w-14 h-14 rounded-2xl bg-primary-container flex items-center justify-center mb-6">
                        <span class="material-symbols-outlined text-on-primary-container text-3xl">visibility</span>
                    </div>
                    <h3 class="text-2xl font-bold text-on-surface mb-3">Visi</h3>
                    <p class="text-on-surface-variant text-lg leading-relaxed">Menjadi puskesmas terdepan dalam pelayanan kesehatan masyarakat yang mudah diakses, inovatif, dan berkeadilan di wilayah Jagapura.</p>
                </div>
                <div class="bg-white p-10 rounded-[2rem] shadow-md hover:shadow-2xl transition-all duration-500 bento-card border border-pink-100 scroll-reveal">
                    <div class="w-14 h-14 rounded-2xl bg-secondary-container flex items-center justify-center mb-6">
                        <span class="material-symbols-outlined text-on-secondary-container text-3xl">flag</span>
                    </div>
                    <h3 class="text-2xl font-bold text-on-surface mb-3">Misi</h3>
                    <ul class="space-y-3">
                        <li class="flex gap-3 text-on-surface-variant text-lg leading-relaxed">
                            <span class="material-symbols-outlined text-secondary shrink-0">check_circle</span>
                            Memberikan pelayanan kesehatan yang cepat, ramah, dan berkualitas.
                        </li>
                        <li class="flex gap-3 text-on-surface-variant text-lg leading-relaxed">
                            <span class="material-symbols-outlined text-secondary shrink-0">check_circle</span>
                            Memanfaatkan teknologi untuk mempermudah akses layanan bagi seluruh masyarakat.
                        </li>
                        <li class="flex gap-3 text-on-surface-variant text-lg leading-relaxed">
                            <span class="material-symbols-outlined text-secondary shrink-0">check_circle</span>
                            Meningkatkan kapasitas dan profesionalisme tenaga kesehatan.
                        </li>
                        <li class="flex gap-3 text-on-surface-variant text-lg leading-relaxed">
                            <span class="material-symbols-outlined text-secondary shrink-0">check_circle</span>
                            Membangun kemitraan yang kuat dengan masyarakat dan pemangku kepentingan.
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Nilai Kami -->
    <section class="px-6 py-24">
        <div class="max-w-7xl mx-auto">
            <div class="mb-16 text-center scroll-reveal">
                <h2 class="text-4xl md:text-5xl font-black mb-4">Nilai Kami</h2>
                <p class="text-on-surface-variant max-w-2xl mx-auto text-lg">Nilai yang menjadi landasan dalam setiap interaksi kami dengan pasien.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-white p-8 rounded-[2rem] shadow-md hover:shadow-2xl transition-all duration-500 bento-card border border-pink-100 scroll-reveal text-center">
                    <div class="w-14 h-14 mx-auto rounded-full bg-primary/10 text-primary flex items-center justify-center mb-5">
                        <span class="material-symbols-outlined text-3xl">favorite</span>
                    </div>
                    <h3 class="text-xl font-bold text-on-surface mb-2">Kepedulian</h3>
                    <p class="text-on-surface-variant">Mendengarkan dan memahami kebutuhan setiap pasien dengan empati.</p>
                </div>
                <div class="bg-white p-8 rounded-[2rem] shadow-md hover:shadow-2xl transition-all duration-500 bento-card border border-pink-100 scroll-reveal text-center">
                    <div class="w-14 h-14 mx-auto rounded-full bg-secondary/10 text-secondary flex items-center justify-center mb-5">
                        <span class="material-symbols-outlined text-3xl">verified_user</span>
                    </div>
                    <h3 class="text-xl font-bold text-on-surface mb-2">Integritas</h3>
                    <p class="text-on-surface-variant">Menjunjung tinggi kejujuran, etika, dan transparansi dalam pelayanan.</p>
                </div>
                <div class="bg-white p-8 rounded-[2rem] shadow-md hover:shadow-2xl transition-all duration-500 bento-card border border-pink-100 scroll-reveal text-center">
                    <div class="w-14 h-14 mx-auto rounded-full bg-tertiary/10 text-tertiary flex items-center justify-center mb-5">
                        <span class="material-symbols-outlined text-3xl">lightbulb</span>
                    </div>
                    <h3 class="text-xl font-bold text-on-surface mb-2">Inovasi</h3>
                    <p class="text-on-surface-variant">Terus berinovasi menghadirkan layanan kesehatan yang lebih baik.</p>
                </div>
                <div class="bg-white p-8 rounded-[2rem] shadow-md hover:shadow-2xl transition-all duration-500 bento-card border border-pink-100 scroll-reveal text-center">
                    <div class="w-14 h-14 mx-auto rounded-full bg-primary-container/60 text-primary flex items-center justify-center mb-5">
                        <span class="material-symbols-outlined text-3xl">group</span>
                    </div>
                    <h3 class="text-xl font-bold text-on-surface mb-2">Kebersamaan</h3>
                    <p class="text-on-surface-variant">Bekerja sama membangun kesehatan masyarakat yang lebih baik.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="px-6 pb-24">
        <div class="max-w-7xl mx-auto animated-bg-cta rounded-3xl p-12 md:p-20 relative overflow-hidden text-center text-white shadow-2xl">
            <div class="absolute top-0 right-0 w-64 h-64 bg-white/15 rounded-full -translate-y-1/2 translate-x-1/2 blur-3xl animate-pulse"></div>
            <div class="absolute bottom-0 left-0 w-64 h-64 bg-black/10 rounded-full translate-y-1/2 -translate-x-1/2 blur-3xl"></div>
            <h2 class="text-4xl md:text-5xl font-black mb-6 relative z-10">Kenali Kami Lebih Dekat?</h2>
            <p class="text-xl text-white/90 mb-10 max-w-2xl mx-auto relative z-10">Kunjungi kami atau hubungi tim kami untuk informasi lebih lanjut.</p>
            <div class="relative z-10 flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('spesialis') }}" class="bg-white text-primary px-10 py-4 rounded-full text-lg font-bold shadow-2xl hover:shadow-white/30 transition-all duration-300 hover:scale-105 decoration-transparent">Lihat Spesialis</a>
                <a href="{{ route('kontak') }}" class="bg-white/20 border-2 border-white/60 text-white px-10 py-4 rounded-full text-lg font-bold hover:bg-white/30 transition-all duration-300 hover:-translate-y-1">Hubungi Kami</a>
            </div>
        </div>
    </section>
@endsection
