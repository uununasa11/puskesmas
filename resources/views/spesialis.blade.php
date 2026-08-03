@extends('layouts.landing')

@section('title', 'Spesialis & Dokter | Puskesmas Jagapura')

@section('content')
    <!-- Hero -->
    <section class="relative px-6 py-20 md:py-24 overflow-hidden">
        <div class="absolute top-20 left-10 w-72 h-72 bg-primary/20 rounded-full blur-[80px] -z-5 animate-pulse"></div>
        <div class="absolute bottom-20 right-10 w-80 h-80 bg-tertiary/20 rounded-full blur-[90px] -z-5 animate-pulse" style="animation-delay: 1s;"></div>
        <div class="max-w-7xl mx-auto text-center scroll-reveal">
            <span class="inline-flex items-center gap-2 px-5 py-2 bg-secondary-container text-on-secondary-container rounded-full text-sm font-bold mb-6 tracking-wide backdrop-blur-sm border border-white/40 shadow-sm floating-badge">
                <span class="material-symbols-outlined text-lg">stethoscope</span> Tim Medis Kami
            </span>
            <h1 class="text-4xl md:text-6xl font-black leading-tight mb-5">Spesialis & Dokter Kami</h1>
            <p class="text-on-surface-variant max-w-2xl mx-auto text-lg">Dokter berpengalaman dan terpercaya siap melayani Anda di setiap poliklinik Puskesmas Jagapura.</p>
        </div>
    </section>

    <!-- Daftar Poli & Dokter -->
    <section class="px-6 pb-24">
        <div class="max-w-7xl mx-auto flex flex-col gap-16">
            @forelse($polis as $poli)
                <div class="scroll-reveal">
                    <div class="flex items-center gap-4 mb-8">
                        <div class="w-14 h-14 rounded-2xl bg-primary-container text-on-primary-container flex items-center justify-center shadow-sm">
                            <i class="{{ $poli->icon ?? 'fa-solid fa-hospital' }} text-2xl"></i>
                        </div>
                        <div>
                            <h2 class="text-3xl font-black text-on-surface">{{ $poli->nama_poli }}</h2>
                            <p class="text-on-surface-variant font-medium text-sm mt-1">{{ $poli->deskripsi ?? 'Pelayanan kesehatan terpadu untuk kebutuhan Anda.' }}</p>
                        </div>
                    </div>

                    @if($poli->dokter->isNotEmpty())
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach($poli->dokter as $dokter)
                                @php $user = $dokter->user; @endphp
                                <div class="bg-white rounded-[2rem] p-6 shadow-md hover:shadow-2xl transition-all duration-500 bento-card group border border-pink-100 relative overflow-hidden">
                                    <div class="absolute -top-8 -right-8 w-24 h-24 bg-pink-50 rounded-full blur-2xl opacity-60 group-hover:opacity-100 transition-opacity"></div>
                                    <div class="flex items-center gap-4 mb-5 relative z-10">
                                        @if($user && $user->photo)
                                            <img src="{{ asset('storage/' . $user->photo) }}" alt="{{ $user->name }}" class="w-16 h-16 rounded-full object-cover border-4 border-primary-container shadow-md group-hover:scale-105 transition-transform">
                                        @else
                                            <div class="w-16 h-16 rounded-full bg-primary-container text-on-primary-container flex items-center justify-center border-4 border-white shadow-md group-hover:scale-105 transition-transform">
                                                <span class="material-symbols-outlined text-3xl">person</span>
                                            </div>
                                        @endif
                                        <div class="min-w-0">
                                            <h3 class="text-lg font-black text-on-surface truncate">dr. {{ $user->name ?? 'Dokter' }}</h3>
                                            <p class="text-xs font-bold text-primary uppercase tracking-wider">{{ $dokter->keahlian ?? 'Dokter Umum' }}</p>
                                        </div>
                                    </div>

                                    <div class="flex flex-wrap gap-2 mb-4 relative z-10">
                                        @if($dokter->pengalaman_tahun)
                                            <span class="text-[10px] font-bold text-on-surface-variant bg-surface-container px-3 py-1 rounded-full flex items-center gap-1">
                                                <span class="material-symbols-outlined text-[12px]">work</span> {{ $dokter->pengalaman_tahun }} th pengalaman
                                            </span>
                                        @endif
                                        @if($dokter->alumni)
                                            <span class="text-[10px] font-bold text-on-surface-variant bg-surface-container px-3 py-1 rounded-full flex items-center gap-1 truncate max-w-full">
                                                <span class="material-symbols-outlined text-[12px]">school</span> {{ $dokter->alumni }}
                                            </span>
                                        @endif
                                    </div>

                                    @if($dokter->bio)
                                        <p class="text-sm text-on-surface-variant leading-relaxed mb-5 relative z-10 line-clamp-3">{{ $dokter->bio }}</p>
                                    @endif

                                    <a href="{{ route('login') }}" class="inline-flex items-center gap-2 text-[13px] font-black text-primary hover:text-primary-dim transition group-hover:gap-3 relative z-10">
                                        Ambil Antrian di Poli Ini <span class="material-symbols-outlined text-lg transition-all">arrow_forward</span>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="bg-white rounded-[2rem] p-10 border border-dashed border-pink-200 text-center">
                            <span class="material-symbols-outlined text-4xl text-outline-variant mb-3 block">medical_services</span>
                            <p class="text-sm font-bold text-on-surface-variant">Belum ada dokter yang terdaftar pada poli ini. Mohon kembali lagi nanti.</p>
                        </div>
                    @endif
                </div>
            @empty
                <div class="bg-white rounded-[2rem] p-14 border border-dashed border-pink-200 text-center scroll-reveal">
                    <span class="material-symbols-outlined text-5xl text-outline-variant mb-4 block">health_and_safety</span>
                    <h3 class="text-2xl font-black text-on-surface mb-2">Belum Ada Poli Aktif</h3>
                    <p class="text-on-surface-variant font-medium">Mohon hubungi kami untuk informasi lebih lanjut.</p>
                    <a href="{{ route('kontak') }}" class="inline-block mt-6 bg-primary text-on-primary px-8 py-3.5 rounded-full font-bold hover:shadow-xl transition-all hover:-translate-y-1">
                        Hubungi Kami
                    </a>
                </div>
            @endforelse
        </div>
    </section>

    <!-- CTA -->
    <section class="px-6 pb-24">
        <div class="max-w-7xl mx-auto animated-bg-cta rounded-3xl p-12 md:p-20 relative overflow-hidden text-center text-white shadow-2xl">
            <div class="absolute top-0 right-0 w-64 h-64 bg-white/15 rounded-full -translate-y-1/2 translate-x-1/2 blur-3xl animate-pulse"></div>
            <div class="absolute bottom-0 left-0 w-64 h-64 bg-black/10 rounded-full translate-y-1/2 -translate-x-1/2 blur-3xl"></div>
            <h2 class="text-4xl md:text-5xl font-black mb-6 relative z-10">Siap Bertemu Dokter Kami?</h2>
            <p class="text-xl text-white/90 mb-10 max-w-2xl mx-auto relative z-10">Ambil nomor antrian sekarang dan dapatkan pelayanan dari dokter terbaik kami.</p>
            <a href="{{ route('login') }}" class="relative z-10 bg-white text-primary px-12 py-5 rounded-full text-xl font-bold shadow-2xl hover:shadow-white/30 transition-all duration-300 hover:scale-105 inline-flex items-center gap-3 decoration-transparent">
                <span>Ambil Antrian Sekarang</span>
            </a>
        </div>
    </section>
@endsection
