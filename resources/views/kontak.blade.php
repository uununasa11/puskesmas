@extends('layouts.landing')

@section('title', 'Kontak Kami | Puskesmas Jagapura')

@section('content')
    <!-- Hero -->
    <section class="relative px-6 py-20 md:py-24 overflow-hidden">
        <div class="absolute top-20 left-10 w-72 h-72 bg-primary/20 rounded-full blur-[80px] -z-5 animate-pulse"></div>
        <div class="absolute bottom-20 right-10 w-80 h-80 bg-tertiary/20 rounded-full blur-[90px] -z-5 animate-pulse" style="animation-delay: 1s;"></div>
        <div class="max-w-7xl mx-auto text-center scroll-reveal">
            <span class="inline-flex items-center gap-2 px-5 py-2 bg-secondary-container text-on-secondary-container rounded-full text-sm font-bold mb-6 tracking-wide backdrop-blur-sm border border-white/40 shadow-sm floating-badge">
                <span class="material-symbols-outlined text-lg">call</span> Hubungi Kami
            </span>
            <h1 class="text-4xl md:text-6xl font-black leading-tight mb-5">Kami Siap Membantu Anda</h1>
            <p class="text-on-surface-variant max-w-2xl mx-auto text-lg">Punya pertanyaan atau butuh bantuan? Jangan ragu untuk menghubungi kami melalui berbagai saluran berikut.</p>
        </div>
    </section>

    <!-- Info Kontak -->
    <section class="px-6 pb-20">
        <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-white p-8 rounded-[2rem] shadow-md hover:shadow-2xl transition-all duration-500 bento-card border border-pink-100 scroll-reveal text-center">
                <div class="w-14 h-14 mx-auto rounded-full bg-primary/10 text-primary flex items-center justify-center mb-5">
                    <span class="material-symbols-outlined text-3xl">location_on</span>
                </div>
                <h3 class="text-lg font-bold text-on-surface mb-2">Alamat</h3>
                <p class="text-on-surface-variant">Jl. Puskesmas Jagapura No. 1, Kec. Jagapura, Kab. Cirebon, Jawa Barat</p>
            </div>
            <div class="bg-white p-8 rounded-[2rem] shadow-md hover:shadow-2xl transition-all duration-500 bento-card border border-pink-100 scroll-reveal text-center">
                <div class="w-14 h-14 mx-auto rounded-full bg-secondary/10 text-secondary flex items-center justify-center mb-5">
                    <span class="material-symbols-outlined text-3xl">call</span>
                </div>
                <h3 class="text-lg font-bold text-on-surface mb-2">Telepon</h3>
                <p class="text-on-surface-variant">(0231) 123-456<br>+62 812-3456-7890</p>
            </div>
            <div class="bg-white p-8 rounded-[2rem] shadow-md hover:shadow-2xl transition-all duration-500 bento-card border border-pink-100 scroll-reveal text-center">
                <div class="w-14 h-14 mx-auto rounded-full bg-tertiary/10 text-tertiary flex items-center justify-center mb-5">
                    <span class="material-symbols-outlined text-3xl">mail</span>
                </div>
                <h3 class="text-lg font-bold text-on-surface mb-2">Email</h3>
                <p class="text-on-surface-variant">halo@puskesmasjagapura.id<br>info@puskesmasjagapura.id</p>
            </div>
            <div class="bg-white p-8 rounded-[2rem] shadow-md hover:shadow-2xl transition-all duration-500 bento-card border border-pink-100 scroll-reveal text-center">
                <div class="w-14 h-14 mx-auto rounded-full bg-primary-container/60 text-primary flex items-center justify-center mb-5">
                    <span class="material-symbols-outlined text-3xl">schedule</span>
                </div>
                <h3 class="text-lg font-bold text-on-surface mb-2">Jam Operasional</h3>
                <p class="text-on-surface-variant">Senin – Jumat: 08.00 – 16.00<br>Sabtu: 08.00 – 12.00</p>
            </div>
        </div>
    </section>

    <!-- Form + Info -->
    <section class="px-6 pb-24">
        <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-5 gap-10 items-start">
            <div class="lg:col-span-3 bg-white rounded-[2.5rem] p-8 md:p-12 shadow-lg border border-pink-50 scroll-reveal">
                <h2 class="text-3xl font-black text-on-surface mb-2">Kirim Pesan</h2>
                <p class="text-on-surface-variant mb-8">Isi formulir di bawah ini, tim kami akan menghubungi Anda secepatnya.</p>
                <form id="contact-form" class="flex flex-col gap-6">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-bold text-on-surface mb-2" for="nama">Nama Lengkap</label>
                            <input id="nama" name="nama" type="text" required placeholder="Nama Anda"
                                class="w-full border-2 border-gray-100 rounded-2xl px-5 py-3.5 text-sm focus:border-primary focus:ring-0 outline-none text-on-surface font-medium transition">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-on-surface mb-2" for="email">Email</label>
                            <input id="email" name="email" type="email" required placeholder="nama@email.com"
                                class="w-full border-2 border-gray-100 rounded-2xl px-5 py-3.5 text-sm focus:border-primary focus:ring-0 outline-none text-on-surface font-medium transition">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-on-surface mb-2" for="subjek">Subjek</label>
                        <input id="subjek" name="subjek" type="text" required placeholder="Apa yang ingin Anda tanyakan?"
                            class="w-full border-2 border-gray-100 rounded-2xl px-5 py-3.5 text-sm focus:border-primary focus:ring-0 outline-none text-on-surface font-medium transition">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-on-surface mb-2" for="pesan">Pesan</label>
                        <textarea id="pesan" name="pesan" rows="5" required placeholder="Tulis pesan Anda di sini..."
                            class="w-full border-2 border-gray-100 rounded-2xl px-5 py-3.5 text-sm focus:border-primary focus:ring-0 outline-none text-on-surface font-medium transition resize-none"></textarea>
                    </div>
                    <button type="submit"
                        class="bg-primary text-on-primary px-10 py-4 rounded-full text-base font-black shadow-[0_12px_24px_-8px_rgba(151,65,105,0.4)] hover:shadow-[0_20px_30px_-10px_rgba(151,65,105,0.5)] transition-all duration-300 hover:-translate-y-1 flex items-center gap-2 justify-center">
                        <span class="material-symbols-outlined text-lg">send</span> Kirim Pesan
                    </button>
                    <p id="contact-feedback" class="hidden text-sm font-bold text-green-600 bg-green-50 border border-green-200 rounded-2xl px-5 py-4">Terima kasih! Pesan Anda telah terkirim. Kami akan segera menghubungi Anda.</p>
                </form>
            </div>

            <div class="lg:col-span-2 flex flex-col gap-6 scroll-reveal">
                <div class="bg-white rounded-[2rem] p-8 shadow-md border border-pink-50">
                    <h3 class="text-xl font-black text-on-surface mb-5 flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary">emergency</span> Layanan Darurat
                    </h3>
                    <p class="text-on-surface-variant mb-5">Untuk keadaan darurat medis, segera hubungi layanan gawat darurat kami yang tersedia 24 jam.</p>
                    <a href="tel:+6281234567890" class="inline-flex items-center gap-2 bg-red-50 text-red-500 border border-red-100 px-6 py-3 rounded-full font-black text-sm hover:bg-red-100 transition">
                        <span class="material-symbols-outlined">phone_in_talk</span> 24/7 Darurat: 119
                    </a>
                </div>
                <div class="bg-gradient-to-br from-primary to-secondary rounded-[2rem] p-8 text-white shadow-lg relative overflow-hidden">
                    <div class="absolute -bottom-8 -right-8 opacity-10">
                        <span class="material-symbols-outlined text-9xl">support_agent</span>
                    </div>
                    <h3 class="text-xl font-black mb-3 relative z-10">Butuh Bantuan Cepat?</h3>
                    <p class="text-white/90 mb-6 relative z-10">Tim layanan pelanggan kami siap membantu Anda pada jam operasional.</p>
                    <a href="tel:+6281234567890" class="relative z-10 inline-flex items-center gap-2 bg-white text-primary px-6 py-3 rounded-full font-black text-sm hover:scale-105 transition-transform">
                        <span class="material-symbols-outlined">call</span> Hubungi Sekarang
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
