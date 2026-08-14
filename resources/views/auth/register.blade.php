@extends('layouts.guest')

@section('title', 'Daftar Akun Pasien')

@section('header')
<div class="mb-6 text-center lg:text-left">
    <h2 class="text-2xl lg:text-3xl font-extrabold text-on-background tracking-tight mb-1">Buat Akun Baru</h2>
    <p class="text-sm text-on-surface-variant font-medium">Daftarkan diri Anda sebagai pasien untuk pendaftaran antrian online.</p>
</div>
@endsection

@section('tabs')
<div class="flex border-b border-gray-100 bg-surface-container-low">
    <div class="flex-1 py-3.5 text-center text-sm font-extrabold text-primary border-b-2 border-primary bg-surface cursor-default">
        Pendaftaran Baru
    </div>
    <a href="{{ route('login') }}" class="flex-1 py-3.5 text-center text-sm font-bold text-secondary hover:text-primary transition-colors decoration-transparent">
        Masuk Akun
    </a>
</div>
@endsection

@section('content')
<form method="POST" action="{{ route('register') }}" class="space-y-4">
    @csrf

    <div>
        <label class="block text-xs font-bold text-on-background mb-1.5" for="name">Nama Lengkap</label>
        <div class="relative">
            <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-primary text-lg">person</span>
            <input
                class="w-full pl-11 pr-4 py-3 bg-surface-container-low border border-gray-200 rounded-2xl focus:ring-2 focus:ring-primary focus:border-primary focus:bg-white transition-all outline-none text-sm text-on-background font-medium"
                id="name"
                name="name"
                type="text"
                value="{{ old('name') }}"
                required
                autofocus
                placeholder="Nama lengkap sesuai KTP"
            />
        </div>
    </div>

    <div>
        <label class="block text-xs font-bold text-on-background mb-1.5" for="nik">NIK (16 Digit)</label>
        <div class="relative">
            <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-primary text-lg">badge</span>
            <input
                class="w-full pl-11 pr-4 py-3 bg-surface-container-low border border-gray-200 rounded-2xl focus:ring-2 focus:ring-primary focus:border-primary focus:bg-white transition-all outline-none text-sm text-on-background font-medium"
                id="nik"
                name="nik"
                type="text"
                value="{{ old('nik') }}"
                required
                maxlength="16"
                placeholder="16 digit Nomor Induk Kependudukan"
            />
        </div>
    </div>

    <div>
        <label class="block text-xs font-bold text-on-background mb-1.5" for="tanggal_lahir">Tanggal Lahir</label>
        <div class="relative">
            <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-primary text-lg">cake</span>
            <input
                class="w-full pl-11 pr-4 py-3 bg-surface-container-low border border-gray-200 rounded-2xl focus:ring-2 focus:ring-primary focus:border-primary focus:bg-white transition-all outline-none text-sm text-on-background font-medium"
                id="tanggal_lahir"
                name="tanggal_lahir"
                type="date"
                value="{{ old('tanggal_lahir') }}"
                required
            />
        </div>
    </div>

    <div>
        <label class="block text-xs font-bold text-on-background mb-1.5" for="email">Alamat Email</label>
        <div class="relative">
            <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-primary text-lg">mail</span>
            <input
                class="w-full pl-11 pr-4 py-3 bg-surface-container-low border border-gray-200 rounded-2xl focus:ring-2 focus:ring-primary focus:border-primary focus:bg-white transition-all outline-none text-sm text-on-background font-medium"
                id="email"
                name="email"
                type="email"
                value="{{ old('email') }}"
                required
                placeholder="nama@email.com"
            />
        </div>
    </div>

    <div>
        <label class="block text-xs font-bold text-on-background mb-1.5" for="password">Password</label>
        <div class="relative">
            <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-primary text-lg">lock</span>
            <input
                class="w-full pl-11 pr-11 py-3 bg-surface-container-low border border-gray-200 rounded-2xl focus:ring-2 focus:ring-primary focus:border-primary focus:bg-white transition-all outline-none text-sm text-on-background font-medium"
                id="password"
                name="password"
                type="password"
                required
                placeholder="Minimal 8 karakter"
            />
            <button type="button" onclick="togglePassword('password', this)" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-primary transition">
                <span class="material-symbols-outlined text-lg">visibility</span>
            </button>
        </div>
    </div>

    <div>
        <label class="block text-xs font-bold text-on-background mb-1.5" for="password_confirmation">Konfirmasi Password</label>
        <div class="relative">
            <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-primary text-lg">lock</span>
            <input
                class="w-full pl-11 pr-11 py-3 bg-surface-container-low border border-gray-200 rounded-2xl focus:ring-2 focus:ring-primary focus:border-primary focus:bg-white transition-all outline-none text-sm text-on-background font-medium"
                id="password_confirmation"
                name="password_confirmation"
                type="password"
                required
                placeholder="Ulangi password Anda"
            />
            <button type="button" onclick="togglePassword('password_confirmation', this)" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-primary transition">
                <span class="material-symbols-outlined text-lg">visibility</span>
            </button>
        </div>
    </div>

    <div class="pt-2">
        <button class="w-full py-3.5 bg-primary text-on-primary font-bold text-sm rounded-full hover:bg-dark-teal transition-all soft-shadow flex items-center justify-center gap-2" type="submit">
            <span>Daftar Akun Sekarang</span>
            <span class="material-symbols-outlined text-base">arrow_forward</span>
        </button>
    </div>
</form>
@endsection

@section('footer_text')
<p class="text-xs font-medium text-on-surface-variant">
    Sudah punya akun? <a class="text-primary font-bold hover:underline" href="{{ route('login') }}">Masuk di sini</a>
</p>
@endsection

@push('scripts')
<script>
    function togglePassword(fieldId, btn) {
        const field = document.getElementById(fieldId);
        const icon = btn.querySelector('.material-symbols-outlined');
        if (field.type === 'password') {
            field.type = 'text';
            icon.textContent = 'visibility_off';
        } else {
            field.type = 'password';
            icon.textContent = 'visibility';
        }
    }
</script>
@endpush
