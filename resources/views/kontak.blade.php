@extends('layouts.landing')

@section('title', 'Kontak Kami | Puskesmas Jagapura')

@section('content')
<!-- Hero Section -->
<section class="bg-white py-16 px-margin-mobile md:px-margin-desktop">
    <div class="max-w-[1300px] mx-auto text-center scroll-reveal">
        <span class="inline-flex items-center gap-2 px-4 py-2 bg-secondary-container text-on-secondary-fixed-variant rounded-full text-xs font-bold mb-4">
            <span class="material-symbols-outlined text-sm text-primary">call</span> Hubungi Kami
        </span>
        <h1 class="text-3xl md:text-5xl font-extrabold text-on-background tracking-tight mb-4">Kami Siap Membantu Anda</h1>
        <p class="text-on-surface-variant max-w-2xl mx-auto text-base md:text-lg leading-relaxed">
            Punya pertanyaan atau butuh bantuan mengenai layanan kesehatan? Hubungi tim Puskesmas Jagapura.
        </p>
    </div>
</section>

<!-- Info Kontak Grid -->
<section class="py-8 px-margin-mobile md:px-margin-desktop bg-surface-container-low">
    <div class="max-w-[1300px] mx-auto grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Alamat -->
        <div class="bg-surface p-6 rounded-2xl soft-shadow bento-card border border-gray-100 text-center scroll-reveal">
            <div class="w-14 h-14 mx-auto rounded-full bg-[#e6f7f6] text-primary flex items-center justify-center mb-4">
                <span class="material-symbols-outlined text-2xl">location_on</span>
            </div>
            <h3 class="text-base font-bold text-on-background mb-2">Alamat Puskesmas</h3>
            <p class="text-xs text-on-surface-variant leading-relaxed">Jl. Puskesmas Jagapura No. 1, Kec. Jagapura, Kab. Cirebon, Jawa Barat</p>
        </div>

        <!-- Telepon -->
        <div class="bg-surface p-6 rounded-2xl soft-shadow bento-card border border-gray-100 text-center scroll-reveal">
            <div class="w-14 h-14 mx-auto rounded-full bg-[#e6f7f6] text-primary flex items-center justify-center mb-4">
                <span class="material-symbols-outlined text-2xl">call</span>
            </div>
            <h3 class="text-base font-bold text-on-background mb-2">Nomor Telepon</h3>
            <p class="text-xs text-on-surface-variant leading-relaxed">(0231) 123-456<br>+62 812-3456-7890</p>
        </div>

        <!-- Email -->
        <div class="bg-surface p-6 rounded-2xl soft-shadow bento-card border border-gray-100 text-center scroll-reveal">
            <div class="w-14 h-14 mx-auto rounded-full bg-[#e6f7f6] text-primary flex items-center justify-center mb-4">
                <span class="material-symbols-outlined text-2xl">mail</span>
            </div>
            <h3 class="text-base font-bold text-on-background mb-2">Email Resmi</h3>
            <p class="text-xs text-on-surface-variant leading-relaxed">info@puskesmasjagapura.id<br>layanan@puskesmasjagapura.id</p>
        </div>

        <!-- Jam Operasional -->
        <div class="bg-surface p-6 rounded-2xl soft-shadow bento-card border border-gray-100 text-center scroll-reveal">
            <div class="w-14 h-14 mx-auto rounded-full bg-[#e6f7f6] text-primary flex items-center justify-center mb-4">
                <span class="material-symbols-outlined text-2xl">schedule</span>
            </div>
            <h3 class="text-base font-bold text-on-background mb-2">Jam Operasional</h3>
            <p class="text-xs text-on-surface-variant leading-relaxed">Senin – Jumat: 08.00 – 16.00 WIB<br>Sabtu: 08.00 – 12.00 WIB</p>
        </div>
    </div>
</section>

<!-- Form & Emergency Card Section -->
<section class="py-16 px-margin-mobile md:px-margin-desktop bg-surface">
    <div class="max-w-[1300px] mx-auto grid grid-cols-1 lg:grid-cols-5 gap-10 items-start">
        <!-- Form Pesan -->
        <div class="lg:col-span-3 bg-surface-container-lowest rounded-3xl p-8 md:p-10 soft-shadow border border-gray-100 scroll-reveal">
            <h2 class="text-2xl font-bold text-on-background mb-2">Kirim Pesan & Pertanyaan</h2>
            <p class="text-sm text-on-surface-variant mb-6">Isi formulir di bawah ini, tim pelayanan kami akan merespon secepatnya.</p>
            
            <form id="contact-form" class="flex flex-col gap-5">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-bold text-on-background mb-2" for="nama">Nama Lengkap</label>
                        <input id="nama" name="nama" type="text" required placeholder="Nama Anda"
                            class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:border-primary focus:ring-0 outline-none text-on-background transition">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-on-background mb-2" for="email">Email</label>
                        <input id="email" name="email" type="email" required placeholder="nama@email.com"
                            class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:border-primary focus:ring-0 outline-none text-on-background transition">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-on-background mb-2" for="subjek">Subjek Pesan</label>
                    <input id="subjek" name="subjek" type="text" required placeholder="Topik atau pertanyaan Anda"
                        class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:border-primary focus:ring-0 outline-none text-on-background transition">
                </div>
                <div>
                    <label class="block text-xs font-bold text-on-background mb-2" for="pesan">Pesan Anda</label>
                    <textarea id="pesan" name="pesan" rows="4" required placeholder="Tuliskan pesan Anda..."
                        class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:border-primary focus:ring-0 outline-none text-on-background transition resize-none"></textarea>
                </div>
                <button type="submit"
                    class="bg-primary text-on-primary px-8 py-3.5 rounded-full text-sm font-bold hover:bg-dark-teal transition-all soft-shadow flex items-center justify-center gap-2 w-max">
                    <span class="material-symbols-outlined text-base">send</span> Kirim Pesan
                </button>
                <p id="contact-feedback" class="hidden text-sm font-bold text-green-700 bg-green-50 border border-green-200 rounded-xl px-4 py-3">
                    Terima kasih! Pesan Anda telah terkirim. Tim kami akan segera menghubungi Anda.
                </p>
            </form>
        </div>

        <!-- Sidebar Callouts -->
        <div class="lg:col-span-2 flex flex-col gap-6 scroll-reveal">
            <!-- Layanan Darurat -->
            <div class="bg-surface-container-lowest rounded-3xl p-7 soft-shadow border border-gray-100">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 rounded-full bg-red-100 text-red-600 flex items-center justify-center">
                        <span class="material-symbols-outlined">emergency</span>
                    </div>
                    <h3 class="text-lg font-bold text-on-background">Layanan Gawat Darurat</h3>
                </div>
                <p class="text-xs text-on-surface-variant leading-relaxed mb-5">Untuk kondisi darurat medis, segera hubungi layanan UGD 24 jam Puskesmas Jagapura.</p>
                <a href="tel:+6281234567890" class="inline-flex items-center gap-2 bg-red-600 text-white px-6 py-3 rounded-full font-bold text-xs hover:bg-red-700 transition">
                    <span class="material-symbols-outlined text-base">phone_in_talk</span> Hubungi 119 / UGD
                </a>
            </div>

            <!-- Solid Teal Card -->
            <div class="bg-primary rounded-3xl p-7 text-on-primary soft-shadow relative overflow-hidden">
                <h3 class="text-lg font-bold mb-2">Butuh Bantuan Pendaftaran?</h3>
                <p class="text-xs opacity-90 leading-relaxed mb-5">Tim customer service Puskesmas Jagapura siap membantu proses registrasi antrian online Anda.</p>
                <a href="tel:+6281234567890" class="inline-flex items-center gap-2 bg-surface-container-lowest text-on-background px-6 py-3 rounded-full font-bold text-xs hover:bg-gray-100 transition">
                    <span class="material-symbols-outlined text-primary text-base">call</span> Hubungi CS Puskesmas
                </a>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    document.getElementById('contact-form').addEventListener('submit', function (e) {
        e.preventDefault();
        this.style.display = 'none';
        document.getElementById('contact-feedback').classList.remove('hidden');
    });
</script>
@endpush
