@extends('layouts.landing')

@section('title', 'Puskesmas Jagapura | Layanan Kesehatan Terpercaya & Modern')

@section('content')
<!-- Hero Section -->
<section class="bg-white pt-16 pb-section-padding px-margin-mobile md:px-margin-desktop relative overflow-hidden">
    <div class="max-w-[1400px] mx-auto grid grid-cols-1 md:grid-cols-2 gap-gutter items-center">
        <!-- Hero Text -->
        <div class="flex flex-col gap-stack-lg z-10 md:pl-4 scroll-reveal">
            
            <h1 class="text-[40px] md:text-[56px] leading-[48px] md:leading-[64px] font-extrabold text-on-background tracking-tight">
                Pelayanan Kesehatan<br/>
                <span class="text-primary">Terpercaya & Lebih Cepat</span>
            </h1>
            
            <p class="text-body-lg font-body-lg text-on-surface-variant max-w-lg leading-relaxed">
                Solusi pendaftaran antrian online dan rekam medis terintegrasi. Dapatkan akses layanan kesehatan tanpa antri lama dengan kenyamanan maksimal.
            </p>
            
            <div class="flex flex-wrap gap-stack-md pt-2">
                @auth
                    <a href="{{ route('dashboard') }}" class="bg-primary text-on-primary px-8 py-4 rounded-full font-bold text-sm hover:bg-dark-teal transition-all duration-200 soft-shadow flex items-center gap-2">
                        <span>Buka Dashboard</span>
                        <span class="material-symbols-outlined">arrow_forward</span>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="bg-primary text-on-primary px-8 py-4 rounded-full font-bold text-sm hover:bg-dark-teal transition-all duration-200 soft-shadow flex items-center gap-2">
                        <span>Ambil Antrian Sekarang</span>
                        <span class="material-symbols-outlined">confirmation_number</span>
                    </a>
                @endauth

                <a href="{{ route('spesialis') }}" class="bg-surface-container-lowest text-on-background border border-outline-variant/50 px-8 py-4 rounded-full font-bold text-sm hover:bg-surface-container-low transition-all duration-200 soft-shadow flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary">stethoscope</span>
                    <span>Poliklinik & Dokter</span>
                </a>
            </div>

            <!-- Social Proof Avatar Stack -->
            <div class="flex items-center gap-stack-sm mt-stack-md pt-2">
                <div class="flex -space-x-3">
                    <img class="w-11 h-11 rounded-full border-2 border-surface object-cover z-30 shadow-sm" src="{{ asset('assets/images/anak.jpg') }}" alt="Pasien Puskesmas" />
                    <img class="w-11 h-11 rounded-full border-2 border-surface object-cover z-20 shadow-sm" src="{{ asset('assets/images/konsultasi.jpg') }}" alt="Pasien Puskesmas" />
                    <img class="w-11 h-11 rounded-full border-2 border-surface object-cover z-10 shadow-sm" src="{{ asset('assets/images/team.jpg') }}" alt="Pasien Puskesmas" />
                    <div class="w-11 h-11 rounded-full bg-primary flex items-center justify-center text-on-primary font-bold border-2 border-surface z-0 text-sm shadow-sm">
                        +
                    </div>
                </div>
                <div class="ml-2">
                    <span class="text-sm font-bold text-on-background block">95K+ Pasien Terlayani</span>
                    <span class="text-xs text-on-surface-variant">Kecamatan Jagapura & Sekitarnya</span>
                </div>
            </div>
        </div>

        <!-- Hero Image + Floating Cards -->
        <div class="relative mt-stack-lg md:mt-0 z-10 flex justify-end scroll-reveal">
            <div class="relative w-full max-w-[500px]">
                <img class="w-full h-[450px] md:h-[500px] object-cover rounded-3xl shadow-2xl relative z-10 border-4 border-surface" src="{{ asset('assets/images/hero-clinic.jpg') }}" alt="Dokter dan Fasilitas Puskesmas Jagapura" />

                <!-- Floating Card 1: Specialist Doctors -->
                <div class="absolute top-8 -left-6 glassmorphism p-4 rounded-2xl soft-shadow hidden sm:flex items-center gap-3 z-20">
                    <div class="w-10 h-10 rounded-full bg-primary/20 flex items-center justify-center text-primary font-bold">
                        <span class="material-symbols-outlined">medical_services</span>
                    </div>
                    <div>
                        <p class="text-[11px] text-on-surface-variant font-bold">Tim Medis Terpercaya</p>
                        <p class="text-sm text-primary font-extrabold">Dokter & Perawat Ahli</p>
                    </div>
                </div>

                <!-- Floating Card 2: Live Status Badge -->
                <div class="absolute bottom-10 -right-6 glassmorphism px-5 py-3.5 rounded-2xl soft-shadow hidden sm:flex items-center gap-3 z-20">
                    <div class="bg-primary p-2.5 rounded-full text-on-primary flex items-center justify-center shadow-sm">
                        <span class="material-symbols-outlined text-lg">check_circle</span>
                    </div>
                    <div>
                        <p class="text-xs text-on-surface-variant font-medium">Antrian Online</p>
                        <p class="text-sm text-on-background font-bold">Sistem Berjalan Aktif</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Quick Booking & Services Section -->
<section class="bg-primary py-section-padding px-margin-mobile md:px-margin-desktop relative z-20">
    <div class="max-w-[1300px] mx-auto">
        <div class="text-center mb-stack-lg text-on-primary scroll-reveal">
            <h2 class="text-3xl md:text-[40px] font-extrabold mb-4 tracking-tight">Kemudahan Akses Layanan Kesehatan</h2>
            <p class="text-body-md font-body-md opacity-90 max-w-2xl mx-auto leading-relaxed">
                Pilih poli atau layanan sesuai kebutuhan Anda dengan registrasi antrian online yang praktis dan teratur.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
            <!-- Card 1 -->
            <div class="bg-surface-container-lowest rounded-2xl p-8 text-center soft-shadow bento-card scroll-reveal">
                <div class="w-16 h-16 mx-auto bg-[#e6f7f6] rounded-full flex items-center justify-center text-primary mb-6">
                    <span class="material-symbols-outlined text-[34px]">stethoscope</span>
                </div>
                <h3 class="text-lg font-bold text-on-background mb-2">Poli Umum</h3>
                <p class="text-sm text-on-surface-variant leading-relaxed mb-4">Penanganan penyakit umum, konsultasi keluhan kesehatan, dan surat keterangan medis.</p>
                <a href="{{ route('spesialis') }}" class="text-xs font-bold text-primary hover:text-dark-teal inline-flex items-center gap-1">
                    Selengkapnya <span class="material-symbols-outlined text-sm">arrow_forward</span>
                </a>
            </div>

            <!-- Card 2 -->
            <div class="bg-surface-container-lowest rounded-2xl p-8 text-center soft-shadow bento-card scroll-reveal">
                <div class="w-16 h-16 mx-auto bg-primary rounded-full flex items-center justify-center text-on-primary mb-6 shadow-md">
                    <span class="material-symbols-outlined text-[34px]">emergency</span>
                </div>
                <h3 class="text-lg font-bold text-primary mb-2">UGD 24 Jam</h3>
                <p class="text-sm text-on-surface-variant leading-relaxed mb-4">Pelayanan tindakan medis darurat siap siaga 24 jam dengan fasilitas penanganan cepat.</p>
                <a href="{{ route('kontak') }}" class="text-xs font-bold text-primary hover:text-dark-teal inline-flex items-center gap-1">
                    Kontak Darurat <span class="material-symbols-outlined text-sm">arrow_forward</span>
                </a>
            </div>

            <!-- Card 3 -->
            <div class="bg-surface-container-lowest rounded-2xl p-8 text-center soft-shadow bento-card scroll-reveal">
                <div class="w-16 h-16 mx-auto bg-[#e6f7f6] rounded-full flex items-center justify-center text-primary mb-6">
                    <span class="material-symbols-outlined text-[34px]">child_care</span>
                </div>
                <h3 class="text-lg font-bold text-on-background mb-2">KIA & Imunisasi</h3>
                <p class="text-sm text-on-surface-variant leading-relaxed mb-4">Pemeriksaan kehamilan, vaksinasi balita, KB, dan konsultasi tumbuh kembang anak.</p>
                <a href="{{ route('spesialis') }}" class="text-xs font-bold text-primary hover:text-dark-teal inline-flex items-center gap-1">
                    Selengkapnya <span class="material-symbols-outlined text-sm">arrow_forward</span>
                </a>
            </div>

            <!-- Card 4 -->
            <div class="bg-surface-container-lowest rounded-2xl p-8 text-center soft-shadow bento-card scroll-reveal">
                <div class="w-16 h-16 mx-auto bg-[#e6f7f6] rounded-full flex items-center justify-center text-primary mb-6">
                    <span class="material-symbols-outlined text-[34px]">dentistry</span>
                </div>
                <h3 class="text-lg font-bold text-on-background mb-2">Poli Gigi</h3>
                <p class="text-sm text-on-surface-variant leading-relaxed mb-4">Pemeriksaan kesehatan gigi, perawatan karang gigi, penambalan, dan pencabutan gigi.</p>
                <a href="{{ route('spesialis') }}" class="text-xs font-bold text-primary hover:text-dark-teal inline-flex items-center gap-1">
                    Selengkapnya <span class="material-symbols-outlined text-sm">arrow_forward</span>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Facilities & Services Interactive Section -->
<section class="py-section-padding px-margin-mobile md:px-margin-desktop bg-surface">
    <div class="max-w-[1300px] mx-auto">
        <div class="text-center mb-12 scroll-reveal">
            <span class="text-xs font-bold text-primary tracking-widest uppercase mb-2 block">Pilihan Layanan</span>
            <h2 class="text-3xl md:text-[40px] font-extrabold text-on-background">
                <span class="text-primary">Fasilitas</span> dan Pelayanan
            </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 items-start">
            <!-- Sidebar Navigation -->
            <div class="md:col-span-1 flex flex-col gap-2.5 scroll-reveal">
                <button onclick="switchTab(0)" id="tab-btn-0" class="tab-btn bg-primary text-on-primary px-6 py-4 text-left rounded-xl font-bold text-sm shadow-md transition-all">
                    Poli Umum
                </button>
                <button onclick="switchTab(1)" id="tab-btn-1" class="tab-btn text-on-surface-variant hover:bg-surface-container-low px-6 py-4 text-left rounded-xl font-semibold text-sm transition-all">
                    Poli Gigi & Mulut
                </button>
                <button onclick="switchTab(2)" id="tab-btn-2" class="tab-btn text-on-surface-variant hover:bg-surface-container-low px-6 py-4 text-left rounded-xl font-semibold text-sm transition-all">
                    Kesehatan Ibu & Anak (KIA)
                </button>
                <button onclick="switchTab(3)" id="tab-btn-3" class="tab-btn text-on-surface-variant hover:bg-surface-container-low px-6 py-4 text-left rounded-xl font-semibold text-sm transition-all">
                    Laboratorium Medis
                </button>
                <button onclick="switchTab(4)" id="tab-btn-4" class="tab-btn text-on-surface-variant hover:bg-surface-container-low px-6 py-4 text-left rounded-xl font-semibold text-sm transition-all">
                    Layanan Farmasi
                </button>
            </div>

            <!-- Display Area -->
            <div class="md:col-span-3 bg-surface-container-lowest rounded-3xl p-6 md:p-8 soft-shadow border border-gray-100 scroll-reveal">
                <!-- Content 0: Poli Umum -->
                <div id="tab-content-0" class="tab-content flex flex-col md:flex-row gap-8 items-center">
                    <img class="w-full md:w-1/2 h-72 object-cover rounded-2xl shadow-sm" src="{{ asset('assets/images/konsultasi.jpg') }}" alt="Poli Umum Puskesmas Jagapura" />
                    <div class="flex flex-col gap-4 md:w-1/2">
                        <span class="text-xs font-bold text-primary uppercase">Pelayanan Medik Dasar</span>
                        <h3 class="text-2xl font-bold text-on-background">Poli Pengobatan Umum</h3>
                        <p class="text-sm text-on-surface-variant leading-relaxed">
                            Pemeriksaan dan diagnosis penyakit umum oleh dokter berpengalaman. Menyediakan konsultasi pola hidup sehat, pengobatan penyakit akut dan kronis, serta rujukan BPJS Kesehatan jika diperlukan.
                        </p>
                        <a href="{{ route('login') }}" class="bg-primary text-on-primary px-7 py-3 rounded-full w-max font-bold text-sm hover:bg-dark-teal transition-colors mt-2 soft-shadow flex items-center gap-2">
                            <span>Ambil Antrian Poli Umum</span>
                            <span class="material-symbols-outlined text-base">arrow_forward</span>
                        </a>
                    </div>
                </div>

                <!-- Content 1: Poli Gigi -->
                <div id="tab-content-1" class="tab-content hidden flex flex-col md:flex-row gap-8 items-center">
                    <img class="w-full md:w-1/2 h-72 object-cover rounded-2xl shadow-sm" src="{{ asset('assets/images/gigi.jpg') }}" alt="Poli Gigi Puskesmas Jagapura" />
                    <div class="flex flex-col gap-4 md:w-1/2">
                        <span class="text-xs font-bold text-primary uppercase">Kesehatan Gigi & Mulut</span>
                        <h3 class="text-2xl font-bold text-on-background">Poli Gigi & Mulut</h3>
                        <p class="text-sm text-on-surface-variant leading-relaxed">
                            Layanan kesehatan gigi komprehensif mencakup pencabutan gigi, penambalan, pembersihan karang gigi (scaling), dan pencegahan masalah kesehatan mulut bagi anak maupun dewasa.
                        </p>
                        <a href="{{ route('login') }}" class="bg-primary text-on-primary px-7 py-3 rounded-full w-max font-bold text-sm hover:bg-dark-teal transition-colors mt-2 soft-shadow flex items-center gap-2">
                            <span>Ambil Antrian Poli Gigi</span>
                            <span class="material-symbols-outlined text-base">arrow_forward</span>
                        </a>
                    </div>
                </div>

                <!-- Content 2: KIA -->
                <div id="tab-content-2" class="tab-content hidden flex flex-col md:flex-row gap-8 items-center">
                    <img class="w-full md:w-1/2 h-72 object-cover rounded-2xl shadow-sm" src="{{ asset('assets/images/anak.jpg') }}" alt="KIA Puskesmas Jagapura" />
                    <div class="flex flex-col gap-4 md:w-1/2">
                        <span class="text-xs font-bold text-primary uppercase">Ibu & Anak</span>
                        <h3 class="text-2xl font-bold text-on-background">Kesehatan Ibu & Anak (KIA)</h3>
                        <p class="text-sm text-on-surface-variant leading-relaxed">
                            Pemeriksaan kehamilan berkala (ANC), imunisasi rutin balita, penimbangan & pemantauan gizi, pelayanan Keluarga Berencana (KB), serta konsultasi tumbuh kembang anak.
                        </p>
                        <a href="{{ route('login') }}" class="bg-primary text-on-primary px-7 py-3 rounded-full w-max font-bold text-sm hover:bg-dark-teal transition-colors mt-2 soft-shadow flex items-center gap-2">
                            <span>Ambil Antrian KIA</span>
                            <span class="material-symbols-outlined text-base">arrow_forward</span>
                        </a>
                    </div>
                </div>

                <!-- Content 3: Laboratorium -->
                <div id="tab-content-3" class="tab-content hidden flex flex-col md:flex-row gap-8 items-center">
                    <img class="w-full md:w-1/2 h-72 object-cover rounded-2xl shadow-sm" src="{{ asset('assets/images/jantung.jpg') }}" alt="Laboratorium Puskesmas Jagapura" />
                    <div class="flex flex-col gap-4 md:w-1/2">
                        <span class="text-xs font-bold text-primary uppercase">Pemeriksaan Penunjang</span>
                        <h3 class="text-2xl font-bold text-on-background">Laboratorium Medis</h3>
                        <p class="text-sm text-on-surface-variant leading-relaxed">
                            Pengujian spesimen medis secara cepat dan akurat, termasuk cek kadar gula darah, kolesterol, asam urat, hemoglobin, tes urin, dan pemeriksaan laboratorium rutin lainnya.
                        </p>
                        <a href="{{ route('spesialis') }}" class="bg-primary text-on-primary px-7 py-3 rounded-full w-max font-bold text-sm hover:bg-dark-teal transition-colors mt-2 soft-shadow flex items-center gap-2">
                            <span>Informasi Lab</span>
                            <span class="material-symbols-outlined text-base">arrow_forward</span>
                        </a>
                    </div>
                </div>

                <!-- Content 4: Farmasi -->
                <div id="tab-content-4" class="tab-content hidden flex flex-col md:flex-row gap-8 items-center">
                    <img class="w-full md:w-1/2 h-72 object-cover rounded-2xl shadow-sm" src="{{ asset('assets/images/medical-facility.jpg') }}" alt="Farmasi Puskesmas Jagapura" />
                    <div class="flex flex-col gap-4 md:w-1/2">
                        <span class="text-xs font-bold text-primary uppercase">Obat & Konsultasi</span>
                        <h3 class="text-2xl font-bold text-on-background">Pelayanan Farmasi</h3>
                        <p class="text-sm text-on-surface-variant leading-relaxed">
                            Penyiapan dan penyerahan resep obat oleh apoteker berlisensi. Pasien mendapatkan informasi lengkap mengenai aturan minum obat, dosis, dan petunjuk penyimpanannya.
                        </p>
                        <a href="{{ route('tentang') }}" class="bg-primary text-on-primary px-7 py-3 rounded-full w-max font-bold text-sm hover:bg-dark-teal transition-colors mt-2 soft-shadow flex items-center gap-2">
                            <span>Pelajari Lebih Lanjut</span>
                            <span class="material-symbols-outlined text-base">arrow_forward</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Why Puskesmas Jagapura / Advantages Section -->
<section class="py-section-padding px-margin-mobile md:px-margin-desktop bg-surface-container-low">
    <div class="max-w-[1300px] mx-auto flex flex-col md:flex-row gap-12 items-center">
        <div class="flex-1 scroll-reveal">
            <img class="rounded-3xl shadow-2xl w-full h-[420px] object-cover border-4 border-surface" src="{{ asset('assets/images/team.jpg') }}" alt="Tim Medis Puskesmas Jagapura" />
        </div>

        <div class="flex-1 scroll-reveal">
            <span class="text-xs font-bold text-primary tracking-widest uppercase mb-2 block">Alasan Memilih Kami</span>
            <h2 class="text-3xl md:text-[40px] font-extrabold leading-tight text-on-background mb-8">
                Mengapa Memilih <span class="text-primary">Puskesmas Jagapura?</span>
            </h2>

            <div class="space-y-6">
                <!-- Advantage 1 -->
                <div class="flex gap-5 items-start p-4 rounded-2xl bg-surface hover:shadow-md transition-all border border-gray-100">
                    <div class="w-12 h-12 rounded-full bg-primary/10 text-primary flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-2xl">app_registration</span>
                    </div>
                    <div>
                        <h4 class="text-lg font-bold text-on-background mb-1">Pendaftaran Antrian Online</h4>
                        <p class="text-sm text-on-surface-variant">Ambil nomor tiket antrian langsung melalui HP dari mana saja tanpa perlu datang subuh ke lokasi.</p>
                    </div>
                </div>

                <!-- Advantage 2 -->
                <div class="flex gap-5 items-start p-4 rounded-2xl bg-surface hover:shadow-md transition-all border border-gray-100">
                    <div class="w-12 h-12 rounded-full bg-primary/10 text-primary flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-2xl">update</span>
                    </div>
                    <div>
                        <h4 class="text-lg font-bold text-on-background mb-1">Pantau Antrian Real-Time</h4>
                        <p class="text-sm text-on-surface-variant">Ketahui estimasi waktu panggil dan nomor antrian yang sedang diperiksa secara live.</p>
                    </div>
                </div>

                <!-- Advantage 3 -->
                <div class="flex gap-5 items-start p-4 rounded-2xl bg-surface hover:shadow-md transition-all border border-gray-100">
                    <div class="w-12 h-12 rounded-full bg-primary/10 text-primary flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-2xl">integration_instructions</span>
                    </div>
                    <div>
                        <h4 class="text-lg font-bold text-on-background mb-1">Integrasi BPJS & Rekam Medis</h4>
                        <p class="text-sm text-on-surface-variant">Proses pendaftaran terhubung secara cepat dengan status BPJS dan rekam medis pasien.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Consultation & Queue CTA Banner -->
<section class="py-stack-lg px-margin-mobile md:px-margin-desktop bg-surface pb-24">
    <div class="max-w-[1300px] mx-auto bg-primary rounded-[2.5rem] p-8 md:p-14 flex flex-col md:flex-row items-center justify-between relative overflow-hidden soft-shadow text-on-primary">
        <!-- Decorative background crosses -->
        <span class="material-symbols-outlined absolute text-white/10 text-[160px] -top-10 -left-10 select-none">add</span>
        <span class="material-symbols-outlined absolute text-white/10 text-[120px] -bottom-10 right-1/3 select-none">add</span>

        <div class="z-10 mb-8 md:mb-0 md:w-3/5 md:pr-6 scroll-reveal">
            <span class="inline-block px-4 py-1.5 bg-white/20 text-white rounded-full text-xs font-bold mb-4 tracking-wide uppercase">Layanan Antrian Digital</span>
            <h2 class="text-3xl md:text-[42px] leading-tight font-extrabold mb-6">
                Kemudahan Antrian Online &<br/>Informasi Dokter 24/7
            </h2>
            <p class="text-body-md font-body-md opacity-90 mb-8 max-w-xl leading-relaxed">
                Nikmati waktu Anda lebih efisien. Ambil tiket antrian online sekarang dan pantau nomor antrian secara fleksibel.
            </p>
            <div class="flex flex-wrap gap-4">
                <a href="{{ route('login') }}" class="bg-surface-container-lowest text-on-background px-8 py-3.5 rounded-full font-bold text-sm hover:bg-gray-100 transition-colors shadow-md flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary">confirmation_number</span>
                    <span>Ambil Antrian Sekarang</span>
                </a>
                <a href="{{ route('kontak') }}" class="bg-primary-dark/30 border border-white/40 text-white px-8 py-3.5 rounded-full font-bold text-sm hover:bg-white/20 transition-colors flex items-center gap-2">
                    <span class="material-symbols-outlined">call</span>
                    <span>Hubungi Puskesmas</span>
                </a>
            </div>
        </div>

        <div class="z-10 md:w-2/5 flex justify-end relative h-64 md:h-80 w-full scroll-reveal">
            <img class="h-full w-full object-cover object-top rounded-2xl shadow-lg border-2 border-white/20" src="{{ asset('assets/images/team.jpg') }}" alt="Tenaga Kesehatan Puskesmas Jagapura" />
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    function switchTab(index) {
        // Hide all tab contents
        document.querySelectorAll('.tab-content').forEach(el => {
            el.classList.add('hidden');
        });
        // Reset all tab button styles
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.className = 'tab-btn text-on-surface-variant hover:bg-surface-container-low px-6 py-4 text-left rounded-xl font-semibold text-sm transition-all';
        });

        // Show selected tab content
        const targetContent = document.getElementById(`tab-content-${index}`);
        if (targetContent) {
            targetContent.classList.remove('hidden');
        }

        // Active tab button style
        const activeBtn = document.getElementById(`tab-btn-${index}`);
        if (activeBtn) {
            activeBtn.className = 'tab-btn bg-primary text-on-primary px-6 py-4 text-left rounded-xl font-bold text-sm shadow-md transition-all';
        }
    }
</script>
@endpush
