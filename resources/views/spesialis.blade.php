@extends('layouts.landing')

@section('title', 'Spesialis & Dokter | Puskesmas Jagapura')

@section('content')
<!-- Hero Section -->
<section class="bg-white py-16 px-margin-mobile md:px-margin-desktop">
    <div class="max-w-[1300px] mx-auto text-center scroll-reveal">
        <span class="inline-flex items-center gap-2 px-4 py-2 bg-secondary-container text-on-secondary-fixed-variant rounded-full text-xs font-bold mb-4">
            <span class="material-symbols-outlined text-sm text-primary">stethoscope</span> Tim Medis Kami
        </span>
        <h1 class="text-3xl md:text-5xl font-extrabold text-on-background tracking-tight mb-4">Spesialis & Dokter Kami</h1>
        <p class="text-on-surface-variant max-w-2xl mx-auto text-base md:text-lg leading-relaxed">
            Dokter berpengalaman dan terpercaya siap melayani Anda di setiap poliklinik Puskesmas Jagapura.
        </p>
    </div>
</section>

<!-- Daftar Poli & Dokter -->
<section class="py-12 px-margin-mobile md:px-margin-desktop bg-surface-container-low">
    <div class="max-w-[1300px] mx-auto flex flex-col gap-14">
        @forelse($polis as $poli)
            <div class="scroll-reveal">
                <div class="flex items-center gap-4 mb-6">
                    <div class="w-12 h-12 rounded-xl bg-primary text-on-primary flex items-center justify-center shadow-sm">
                        <i class="{{ $poli->icon ?? 'fa-solid fa-hospital' }} text-xl"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-on-background">{{ $poli->nama_poli }}</h2>
                        <p class="text-on-surface-variant font-medium text-sm mt-0.5">{{ $poli->deskripsi ?? 'Pelayanan kesehatan terpadu untuk kebutuhan Anda.' }}</p>
                    </div>
                </div>

                @if($poli->dokter->isNotEmpty())
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($poli->dokter as $dokter)
                            @php $user = $dokter->user; @endphp
                            <div class="bg-surface rounded-2xl p-6 soft-shadow bento-card border border-gray-100 relative">
                                <div class="flex items-center gap-4 mb-4">
                                    @if($user && $user->photo)
                                        <img src="{{ asset('storage/' . $user->photo) }}" alt="{{ $user->name }}" class="w-14 h-14 rounded-full object-cover border-2 border-primary shadow-sm">
                                    @else
                                        <div class="w-14 h-14 rounded-full bg-primary-container text-on-primary flex items-center justify-center border-2 border-white shadow-sm">
                                            <span class="material-symbols-outlined text-2xl">person</span>
                                        </div>
                                    @endif
                                    <div class="min-w-0">
                                        <h3 class="text-base font-bold text-on-background truncate">dr. {{ $user->name ?? 'Dokter' }}</h3>
                                        <p class="text-xs font-bold text-primary uppercase tracking-wider">{{ $dokter->keahlian ?? 'Dokter Umum' }}</p>
                                    </div>
                                </div>

                                <div class="flex flex-wrap gap-2 mb-4">
                                    @if($dokter->pengalaman_tahun)
                                        <span class="text-[11px] font-bold text-on-surface-variant bg-surface-container px-3 py-1 rounded-full flex items-center gap-1">
                                            <span class="material-symbols-outlined text-[13px]">work</span> {{ $dokter->pengalaman_tahun }} th pengalaman
                                        </span>
                                    @endif
                                    @if($dokter->alumni)
                                        <span class="text-[11px] font-bold text-on-surface-variant bg-surface-container px-3 py-1 rounded-full flex items-center gap-1 truncate max-w-full">
                                            <span class="material-symbols-outlined text-[13px]">school</span> {{ $dokter->alumni }}
                                        </span>
                                    @endif
                                </div>

                                @if($dokter->bio)
                                    <p class="text-xs text-on-surface-variant leading-relaxed mb-4 line-clamp-3">{{ $dokter->bio }}</p>
                                @endif

                                <a href="{{ auth()->check() ? route('pasien.book-appointment') : route('login') }}" class="inline-flex items-center gap-2 text-xs font-bold text-primary hover:text-dark-teal transition">
                                    Ambil Antrian di Poli Ini <span class="material-symbols-outlined text-sm">arrow_forward</span>
                                </a>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="bg-surface rounded-2xl p-8 border border-dashed border-gray-200 text-center">
                        <span class="material-symbols-outlined text-3xl text-outline mb-2 block">medical_services</span>
                        <p class="text-sm font-bold text-on-surface-variant">Belum ada dokter yang terdaftar pada poli ini.</p>
                    </div>
                @endif
            </div>
        @empty
            <div class="bg-surface rounded-2xl p-12 border border-dashed border-gray-200 text-center scroll-reveal">
                <span class="material-symbols-outlined text-4xl text-outline mb-3 block">health_and_safety</span>
                <h3 class="text-xl font-bold text-on-background mb-2">Belum Ada Poli Aktif</h3>
                <p class="text-on-surface-variant text-sm">Mohon hubungi kami untuk informasi lebih lanjut.</p>
                <a href="{{ route('kontak') }}" class="inline-block mt-4 bg-primary text-on-primary px-7 py-3 rounded-full font-bold text-sm hover:bg-dark-teal transition-all">
                    Hubungi Kami
                </a>
            </div>
        @endforelse
    </div>
</section>

<!-- CTA Section -->
<section class="py-16 px-margin-mobile md:px-margin-desktop bg-surface">
    <div class="max-w-[1300px] mx-auto bg-primary rounded-3xl p-10 md:p-14 text-center text-on-primary shadow-xl">
        <h2 class="text-2xl md:text-4xl font-extrabold mb-4">Siap Bertemu Dokter Kami?</h2>
        <p class="text-base text-on-primary/90 mb-8 max-w-xl mx-auto">Ambil nomor antrian sekarang dan dapatkan pelayanan dari dokter terbaik kami.</p>
        <a href="{{ route('login') }}" class="bg-surface-container-lowest text-on-background px-9 py-4 rounded-full text-sm font-bold shadow-md hover:bg-gray-100 transition-all inline-flex items-center gap-2">
            <span class="material-symbols-outlined text-primary">confirmation_number</span>
            <span>Ambil Antrian Sekarang</span>
        </a>
    </div>
</section>
@endsection
