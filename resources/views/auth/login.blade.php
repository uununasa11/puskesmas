@extends('layouts.guest')

@section('title', 'Masuk Pasien')

@section('header')
<div class="mb-6 text-center lg:text-left">
    <h2 class="text-2xl lg:text-3xl font-extrabold text-on-background tracking-tight mb-1">Selamat Datang Kembali!</h2>
    <p class="text-sm text-on-surface-variant font-medium">Silakan masuk ke akun Anda untuk melanjutkan antrian.</p>
</div>
@endsection

@section('tabs')
<!-- Tab Switcher -->
<div class="flex border-b border-gray-100 bg-surface-container-low">
    <a href="{{ route('register') }}" class="flex-1 py-3.5 text-center text-sm font-bold text-secondary hover:text-primary transition-colors decoration-transparent">
        Pendaftaran Baru
    </a>
    <div class="flex-1 py-3.5 text-center text-sm font-extrabold text-primary border-b-2 border-primary bg-surface cursor-default">
        Masuk Akun
    </div>
</div>
@endsection

@section('content')
<form method="POST" action="{{ route('login') }}" class="space-y-4">
    @csrf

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
                autofocus
                placeholder="nama@email.com" 
            />
        </div>
    </div>
    
    <div>
        <label class="block text-xs font-bold text-on-background mb-1.5" for="password">
            <div class="flex justify-between items-center">
                <span>Password</span>
                @if(Route::has('password.request'))
                    <a class="text-xs text-primary hover:underline font-bold" href="{{ route('password.request') }}">Lupa Password?</a>
                @endif
            </div>
        </label>
        <div class="relative">
            <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-primary text-lg">lock</span>
            <input 
                class="w-full pl-11 pr-11 py-3 bg-surface-container-low border border-gray-200 rounded-2xl focus:ring-2 focus:ring-primary focus:border-primary focus:bg-white transition-all outline-none text-sm text-on-background font-medium" 
                id="password" 
                name="password"
                type="password" 
                required
                placeholder="••••••••" 
            />
            <button type="button" onclick="togglePassword('password', this)" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-primary transition">
                <span class="material-symbols-outlined text-lg">visibility</span>
            </button>
        </div>
    </div>

    <!-- Remember Me -->
    <div class="flex items-center gap-2 px-1 pt-1">
        <input id="remember_me" type="checkbox" name="remember" class="w-4 h-4 rounded text-primary focus:ring-primary border-gray-300">
        <label for="remember_me" class="text-xs font-bold text-on-surface-variant cursor-pointer">Ingat akun saya di perangkat ini</label>
    </div>

    <div class="pt-2">
        <button class="w-full py-3.5 bg-primary text-on-primary font-bold text-sm rounded-full hover:bg-dark-teal transition-all soft-shadow flex items-center justify-center gap-2" type="submit">
            <span>Masuk Sekarang</span>
            <span class="material-symbols-outlined text-base">arrow_forward</span>
        </button>
    </div>
</form>
@endsection

@section('footer_text')
<p class="text-xs font-medium text-on-surface-variant">
    Belum punya akun? <a class="text-primary font-bold hover:underline" href="{{ route('register') }}">Daftar akun di sini</a>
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
