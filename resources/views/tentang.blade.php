@extends('layouts.landing')

@section('title', 'Tentang Kami | Puskesmas Jagapura')

@section('content')
<!-- Hero Section -->
<section class="bg-white py-16 px-margin-mobile md:px-margin-desktop">
    <div class="max-w-[1300px] mx-auto text-center scroll-reveal">
        <span class="inline-flex items-center gap-2 px-4 py-2 bg-secondary-container text-on-secondary-fixed-variant rounded-full text-xs font-bold mb-4">
            <span class="material-symbols-outlined text-sm text-primary">info</span> Profil Puskesmas
        </span>
        <h1 class="text-3xl md:text-5xl font-extrabold text-on-background tracking-tight mb-4">Tentang Puskesmas Jagapura</h1>
        <p class="text-on-surface-variant max-w-2xl mx-auto text-base md:text-lg leading-relaxed">
            Mengenal lebih dekat Puskesmas Jagapura: sejarah, visi, misi, dan komitmen kami terhadap kesehatan masyarakat.
        </p>
    </div>
</section>

<!-- Cerita Kami -->
<section class="py-12 px-margin-mobile md:px-margin-desktop bg-surface">
    <div class="max-w-[1300px] mx-auto flex flex-col md:flex-row gap-12 items-center">
        <div class="flex-1 scroll-reveal">
            <img class="rounded-3xl shadow-xl w-full h-[400px] object-cover border-4 border-surface" src="{{ asset('assets/images/team.jpg') }}" alt="Tim Kesehatan Puskesmas Jagapura" />
        </div>
        <div class="flex-1 scroll-reveal">
            <span class="text-xs font-bold text-primary uppercase tracking-widest block mb-2">Dedikasi & Pelayanan</span>
            <h2 class="text-3xl font-extrabold text-on-background mb-4">Cerita Puskesmas Kami</h2>
            <p class="text-on-surface-variant text-base leading-relaxed mb-4">
                Puskesmas Jagapura berdiri dengan satu tujuan sederhana: menghadirkan layanan kesehatan yang mudah, cepat, dan berpusat pada masyarakat. Kami menggabungkan keahlian medis dengan teknologi untuk memastikan setiap pasien merasa diperhatikan sejak langkah pertama.
            </p>
            <p class="text-on-surface-variant text-base leading-relaxed mb-6">
                Dengan sistem antrian online dan rekam medis terintegrasi, kami berkomitmen mengurangi waktu tunggu dan meningkatkan kualitas pengalaman setiap kunjungan Anda.
            </p>
            <div class="grid grid-cols-2 gap-4">
                <div class="bg-surface-container-low p-4 rounded-2xl text-center border border-gray-100">
                    <p class="text-3xl font-extrabold text-primary">24/7</p>
                    <p class="text-xs font-bold text-on-surface-variant mt-1">Layanan Gawat Darurat</p>
                </div>
                <div class="bg-surface-container-low p-4 rounded-2xl text-center border border-gray-100">
                    <p class="text-3xl font-extrabold text-secondary">15+</p>
                    <p class="text-xs font-bold text-on-surface-variant mt-1">Tenaga Medis Profesional</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Visi & Misi -->
<section class="py-16 px-margin-mobile md:px-margin-desktop bg-surface-container-low">
    <div class="max-w-[1300px] mx-auto">
        <div class="mb-12 text-center scroll-reveal">
            <span class="text-xs font-bold text-primary uppercase tracking-widest block mb-2">Panduan Utama</span>
            <h2 class="text-3xl md:text-4xl font-extrabold text-on-background mb-3">Visi & Misi</h2>
            <p class="text-on-surface-variant max-w-xl mx-auto text-sm md:text-base">Prinsip yang menuntun setiap langkah pelayanan kami.</p>
        </div>
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Visi -->
            <div class="bg-surface p-8 rounded-3xl soft-shadow bento-card border border-gray-100 scroll-reveal">
                <div class="w-12 h-12 rounded-xl bg-primary text-on-primary flex items-center justify-center mb-6">
                    <span class="material-symbols-outlined text-2xl">visibility</span>
                </div>
                <h3 class="text-xl font-bold text-on-background mb-3">Visi</h3>
                <p class="text-on-surface-variant text-base leading-relaxed">
                    Menjadi puskesmas terdepan dalam pelayanan kesehatan masyarakat yang mudah diakses, inovatif, dan berkeadilan di wilayah Jagapura dan sekitarnya.
                </p>
            </div>
            <!-- Misi -->
            <div class="bg-surface p-8 rounded-3xl soft-shadow bento-card border border-gray-100 scroll-reveal">
                <div class="w-12 h-12 rounded-xl bg-secondary text-on-primary flex items-center justify-center mb-6">
                    <span class="material-symbols-outlined text-2xl">flag</span>
                </div>
                <h3 class="text-xl font-bold text-on-background mb-3">Misi</h3>
                <ul class="space-y-3">
                    <li class="flex gap-3 text-on-surface-variant text-sm leading-relaxed">
                        <span class="material-symbols-outlined text-primary shrink-0 text-lg">check_circle</span>
                        Memberikan pelayanan kesehatan yang cepat, ramah, dan berkualitas.
                    </li>
                    <li class="flex gap-3 text-on-surface-variant text-sm leading-relaxed">
                        <span class="material-symbols-outlined text-primary shrink-0 text-lg">check_circle</span>
                        Memanfaatkan teknologi untuk mempermudah akses layanan bagi seluruh masyarakat.
                    </li>
                    <li class="flex gap-3 text-on-surface-variant text-sm leading-relaxed">
                        <span class="material-symbols-outlined text-primary shrink-0 text-lg">check_circle</span>
                        Meningkatkan kapasitas dan profesionalisme tenaga kesehatan.
                    </li>
                    <li class="flex gap-3 text-on-surface-variant text-sm leading-relaxed">
                        <span class="material-symbols-outlined text-primary shrink-0 text-lg">check_circle</span>
                        Membangun kemitraan yang kuat dengan masyarakat dan pemangku kepentingan.
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Nilai Kami -->
<section class="py-16 px-margin-mobile md:px-margin-desktop bg-surface">
    <div class="max-w-[1300px] mx-auto">
        <div class="mb-12 text-center scroll-reveal">
            <span class="text-xs font-bold text-primary uppercase tracking-widest block mb-2">Budaya Kerja</span>
            <h2 class="text-3xl md:text-4xl font-extrabold text-on-background mb-3">Nilai-Nilai Utama</h2>
            <p class="text-on-surface-variant max-w-xl mx-auto text-sm md:text-base">Nilai yang menjadi landasan dalam setiap interaksi kami dengan pasien.</p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-surface-container-lowest p-6 rounded-2xl text-center bento-card soft-shadow border border-gray-100 scroll-reveal">
                <div class="w-14 h-14 mx-auto rounded-full bg-[#e6f7f6] text-primary flex items-center justify-center mb-4">
                    <span class="material-symbols-outlined text-2xl">favorite</span>
                </div>
                <h3 class="text-lg font-bold text-on-background mb-2">Kepedulian</h3>
                <p class="text-xs text-on-surface-variant leading-relaxed">Mendengarkan dan memahami kebutuhan setiap pasien dengan empati.</p>
            </div>

            <div class="bg-surface-container-lowest p-6 rounded-2xl text-center bento-card soft-shadow border border-gray-100 scroll-reveal">
                <div class="w-14 h-14 mx-auto rounded-full bg-[#e6f7f6] text-primary flex items-center justify-center mb-4">
                    <span class="material-symbols-outlined text-2xl">verified_user</span>
                </div>
                <h3 class="text-lg font-bold text-on-background mb-2">Integritas</h3>
                <p class="text-xs text-on-surface-variant leading-relaxed">Menjunjung tinggi kejujuran, etika medis, dan transparansi pelayanan.</p>
            </div>

            <div class="bg-surface-container-lowest p-6 rounded-2xl text-center bento-card soft-shadow border border-gray-100 scroll-reveal">
                <div class="w-14 h-14 mx-auto rounded-full bg-[#e6f7f6] text-primary flex items-center justify-center mb-4">
                    <span class="material-symbols-outlined text-2xl">lightbulb</span>
                </div>
                <h3 class="text-lg font-bold text-on-background mb-2">Inovasi</h3>
                <p class="text-xs text-on-surface-variant leading-relaxed">Terus berinovasi menghadirkan layanan digital yang mempermudah pasien.</p>
            </div>

            <div class="bg-surface-container-lowest p-6 rounded-2xl text-center bento-card soft-shadow border border-gray-100 scroll-reveal">
                <div class="w-14 h-14 mx-auto rounded-full bg-[#e6f7f6] text-primary flex items-center justify-center mb-4">
                    <span class="material-symbols-outlined text-2xl">group</span>
                </div>
                <h3 class="text-lg font-bold text-on-background mb-2">Kebersamaan</h3>
                <p class="text-xs text-on-surface-variant leading-relaxed">Bekerja sama membangun kesehatan masyarakat yang lebih baik.</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-16 px-margin-mobile md:px-margin-desktop bg-surface-container-low">
    <div class="max-w-[1300px] mx-auto bg-primary rounded-3xl p-10 md:p-14 text-center text-on-primary shadow-xl">
        <h2 class="text-2xl md:text-4xl font-extrabold mb-4">Ingin Konsultasi Layanan Medis?</h2>
        <p class="text-base text-on-primary/90 mb-8 max-w-xl mx-auto">Kunjungi kami atau hubungi tim kami untuk informasi lebih lanjut.</p>
        <div class="flex flex-wrap gap-4 justify-center">
            <a href="{{ route('spesialis') }}" class="bg-surface-container-lowest text-on-background px-8 py-3.5 rounded-full text-sm font-bold shadow-md hover:bg-gray-100 transition-all">Lihat Poliklinik</a>
            <a href="{{ route('kontak') }}" class="bg-primary-dark/30 border border-white/40 text-white px-8 py-3.5 rounded-full text-sm font-bold hover:bg-white/20 transition-all">Hubungi Kami</a>
        </div>
    </div>
</section>
@endsection
