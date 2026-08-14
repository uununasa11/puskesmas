@extends('layouts.pasien')

@section('title', 'Dashboard Pasien')

@section('content')
<div class="flex flex-col lg:flex-row gap-8 max-w-[1200px] mx-auto">
    
    {{-- ===================== LEFT COLUMN ===================== --}}
    <div class="flex-1 flex flex-col gap-6 min-w-0">

        {{-- 1. Hero / Live Queue Card --}}
        <div class="bg-white rounded-[2rem] p-8 border border-gray-100 shadow-sm relative overflow-hidden flex flex-col sm:flex-row justify-between items-center sm:items-start gap-6">
            {{-- Decorative circles --}}
            <div class="absolute -top-10 -left-10 w-32 h-32 bg-green-50 rounded-full blur-3xl opacity-60"></div>
            <div class="absolute -bottom-10 -right-10 w-40 h-40 bg-blue-50 rounded-full blur-3xl opacity-60"></div>

            <div class="z-10 w-full sm:w-auto text-center sm:text-left flex-1">
                <div class="flex items-center justify-center sm:justify-start gap-2 mb-4">
                    <span class="bg-[#dcfce7] text-[#16a34a] font-bold text-[10px] px-3 py-1 rounded-full uppercase tracking-wider animate-pulse">
                        PEMANTAUAN LANGSUNG
                    </span>
                    @if($antrianAktif && in_array($antrianAktif->status, ['dipanggil', 'dipanggil_dokter']))
                        <span class="bg-green-100 text-green-700 font-bold text-[10px] px-3 py-1 rounded-full uppercase tracking-wider">
                            GILIRAN ANDA!
                        </span>
                    @endif
                </div>
                
                @if($antrianAktif)
                    <div class="mb-6">
                        <p class="text-[11px] font-black text-gray-400 uppercase tracking-widest mb-1">Status Tiket Anda</p>
                        <h2 class="text-3xl font-black text-gray-900 leading-tight">
                            {{ $antrianAktif->nomor_antrian }}
                            <span class="text-xs font-bold text-[#16a34a] bg-green-50 px-2 py-0.5 rounded-md ml-1">{{ $antrianAktif->poli->nama_poli }}</span>
                        </h2>
                        <div class="flex items-center justify-center sm:justify-start gap-4 mt-2">
                             <div class="flex items-center gap-1 text-[11px] font-bold text-gray-500">
                                <span class="material-symbols-outlined text-[14px] text-teal-500">schedule</span>
                                <span id="wait-time-text">{{ $peopleAhead * 5 }}</span> menit tunggu
                            </div>
                            <div class="flex items-center gap-1 text-[11px] font-bold text-gray-500">
                                <span class="material-symbols-outlined text-[14px] text-blue-500">groups</span>
                                <span id="people-ahead-text">{{ $peopleAhead }}</span> orang di depan
                            </div>
                        </div>
                    </div>
                @else
                    <div class="mb-6">
                        <h2 class="text-2xl font-black text-gray-900 leading-tight">Selamat Datang di Pantau Antrian</h2>
                        <p class="text-sm text-gray-400 mt-1 font-medium">Pantau pemanggilan pasien secara real-time dari semua poli.</p>
                    </div>
                @endif

                <div id="polis-live-feed" class="flex flex-wrap items-center justify-center sm:justify-start gap-2 mt-4">
                    @foreach($allPolisLive->take(3) as $lp)
                        <div class="px-3 py-1.5 bg-white border border-gray-100 rounded-xl shadow-sm flex items-center gap-2 live-poli-item" data-poli-id="{{ $lp->id }}">
                            <span class="text-[9px] font-black text-gray-400 uppercase">{{ $lp->kode_poli }}</span>
                            <span class="text-xs font-black text-[#16a34a] live-poli-number">{{ $lp->current_number }}</span>
                        </div>
                    @endforeach
                    <a href="{{ route('pasien.live-queue') }}" class="w-8 h-8 rounded-full bg-gray-50 text-gray-400 flex items-center justify-center hover:bg-[#dcfce7] hover:text-[#16a34a] transition">
                        <span class="material-symbols-outlined text-lg">more_horiz</span>
                    </a>
                </div>
            </div>

            {{-- Right Circle: Now Serving Focus --}}
            <div class="z-10 shrink-0 group relative cursor-pointer" onclick="window.location.href='{{ route('pasien.live-queue') }}'">
                <div class="w-40 h-40 sm:w-48 sm:h-48 rounded-full bg-gradient-to-tr from-[#15803d] via-[#16a34a] to-[#22c55e] flex flex-col items-center justify-center text-white ring-[15px] ring-[#dcfce7]/50 shadow-[0_20px_40px_rgba(22,163,74,0.3)] border border-white/20 relative transition-transform hover:scale-105 duration-300">
                    <div class="absolute -top-2 -right-2 bg-white text-[#16a34a] px-3 py-1 rounded-full text-[9px] font-black shadow-md border border-green-100 uppercase tracking-tighter">
                        @if($antrianAktif) {{ $antrianAktif->poli->kode_poli }} Poli @else Umum @endif
                    </div>
                    
                    <p class="text-[10px] font-black uppercase tracking-[0.2em] mb-1 opacity-80">SEDANG DILAYANI</p>
                    <p id="now-serving-number" class="text-6xl font-black leading-none drop-shadow-lg">{{ $nowServing ?? '-' }}</p>
                    
                    <div id="serving-status-container">
                        @if($nowServing && $antrianAktif && ($nowServing == $antrianAktif->nomor_antrian || in_array($antrianAktif->status, ['dipanggil', 'dipanggil_dokter'])))
                            <div class="mt-2 px-3 py-0.5 bg-white/20 backdrop-blur-md rounded-full">
                                <p class="text-[9px] font-bold">MENUJU RUANG POLI</p>
                            </div>
                        @else
                            <p class="text-[10px] mt-2 font-bold opacity-70">Status Langsung</p>
                        @endif
                    </div>
                </div>
                
                {{-- Decorative pulse --}}
                <div class="absolute inset-0 rounded-full bg-green-400 blur-xl opacity-20 group-hover:opacity-40 transition-opacity"></div>
            </div>
        </div>

        {{-- 2. Quick Actions --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            @if($antrianAktif)
                <a href="{{ route('pasien.checkin.page') }}" class="bg-white border border-blue-50 rounded-[1.5rem] p-5 flex items-center gap-4 hover:shadow-md transition shadow-sm group text-left w-full cursor-pointer focus:outline-none block w-full">
                    <div class="w-12 h-12 rounded-full bg-[#e1f5fe] text-[#0288d1] flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform shadow-[0_4px_10px_rgba(2,136,209,0.15)]">
                        <span class="material-symbols-outlined text-2xl">confirmation_number</span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <h3 class="text-[15px] font-black text-gray-900 truncate">Tiket Anda: {{ $antrianAktif->nomor_antrian }}</h3>
                        <p class="text-xs text-gray-400 mt-0.5 truncate">{{ $antrianAktif->poli->nama_poli }} • {{ in_array($antrianAktif->status, ['dipanggil', 'dipanggil_dokter']) ? 'Sedang dipanggil' : 'Aktif' }}</p>
                    </div>
                    <span class="material-symbols-outlined text-[#0288d1] bg-blue-50 p-1.5 rounded-full group-hover:bg-[#0288d1] group-hover:text-white transition">arrow_forward</span>
                </a>
            @else
                <a href="{{ route('pasien.book-appointment') }}" class="bg-white border border-green-50 rounded-[1.5rem] p-5 flex items-center gap-4 hover:shadow-md transition shadow-sm group text-left w-full cursor-pointer focus:outline-none block">
                    <div class="w-12 h-12 rounded-full bg-[#dcfce7] text-[#16a34a] flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform shadow-[0_4px_10px_rgba(22,163,74,0.15)]">
                        <span class="material-symbols-outlined text-2xl">confirmation_number</span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <h3 class="text-[15px] font-black text-gray-900 truncate">Ambil Nomor Antrian</h3>
                        <p class="text-xs text-gray-400 mt-0.5 truncate">Ambil tiket antrian baru</p>
                    </div>
                    <span class="material-symbols-outlined text-[#16a34a] bg-green-50 p-1.5 rounded-full group-hover:bg-[#16a34a] group-hover:text-white transition">arrow_forward</span>
                </a>
            @endif

            <a href="{{ route('pasien.checkin.page') }}" class="bg-white border border-blue-50 rounded-[1.5rem] p-5 flex items-center gap-4 hover:shadow-md transition shadow-sm group text-left w-full cursor-pointer focus:outline-none block w-full">
                <div class="w-12 h-12 rounded-full bg-[#e1f5fe] text-[#0288d1] flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform shadow-[0_4px_10px_rgba(2,136,209,0.15)]">
                    <span class="material-symbols-outlined text-2xl">where_to_vote</span>
                </div>
                <div class="flex-1 min-w-0">
                    <h3 class="text-[15px] font-black text-gray-900 truncate">Check-in</h3>
                    <p class="text-xs text-gray-400 mt-0.5 truncate">Sudah tiba di puskesmas?</p>
                </div>
                <span class="material-symbols-outlined text-[#0288d1] bg-blue-50 p-1.5 rounded-full group-hover:bg-[#0288d1] group-hover:text-white transition">check_circle</span>
            </a>
        </div>

        {{-- Pharmacy / Medicine Status Notification Card --}}
        @php
            $todayResep = \App\Models\Resep::with(['poli', 'detailResep'])
                ->where('pasien_id', auth()->id())
                ->whereDate('created_at', today())
                ->whereIn('status', ['pending', 'diproses', 'proses', 'siap_ambil'])
                ->latest()
                ->first();
        @endphp

        @if($todayResep)
            <div id="pharmacy-status-card" class="bg-white border-2 {{ $todayResep->status === 'siap_ambil' ? 'border-green-500 bg-green-50/60 shadow-xl ring-4 ring-green-400/20 animate-pulse' : 'border-emerald-200 shadow-sm' }} rounded-[2rem] p-6 mb-6 mt-6 transition-all duration-300">
                <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 rounded-2xl {{ $todayResep->status === 'siap_ambil' ? 'bg-[#16a34a] text-white' : 'bg-emerald-100 text-emerald-700' }} flex items-center justify-center shrink-0 shadow-md">
                            <span class="material-symbols-outlined text-3xl">{{ $todayResep->status === 'siap_ambil' ? 'medication' : 'hourglass_top' }}</span>
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="text-[10px] font-black uppercase tracking-wider text-gray-400">STATUS FARMASI / APOTIK</span>
                                <span id="live-resep-badge" class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase {{ $todayResep->status === 'siap_ambil' ? 'bg-green-600 text-white' : 'bg-amber-100 text-amber-800' }}">
                                    {{ $todayResep->status === 'siap_ambil' ? 'SIAP DIAMBIL' : ($todayResep->status === 'diproses' || $todayResep->status === 'proses' ? 'SEDANG DIRACIK' : 'MENUNGGU APOTIK') }}
                                </span>
                            </div>
                            <h3 class="text-lg font-black text-gray-900 mt-1">Resep #{{ $todayResep->nomor_resep }} ({{ $todayResep->poli->nama_poli ?? 'Poli' }})</h3>
                            <p class="text-xs text-gray-600 font-bold mt-0.5">
                                @if($todayResep->status === 'siap_ambil')
                                    Obat Anda sudah selesai diracik! Silakan menuju <span class="text-green-700 font-extrabold">Loket Apotik</span> untuk mengambil obat.
                                @elseif($todayResep->status === 'diproses' || $todayResep->status === 'proses')
                                    Tim Apoteker sedang meracik / menyiapkan obat Anda. Mohon menunggu panggilan.
                                @else
                                    Pemeriksaan selesai. Resep telah diterima oleh Apotik dan sedang menunggu giliran racik.
                                @endif
                            </p>
                        </div>
                    </div>
                    @if($todayResep->status === 'siap_ambil')
                        <button onclick="Swal.fire({icon: 'success', title: 'Obat Siap Diambil!', text: 'Silakan menuju Loket Apotik dengan menyebutkan Nomor Resep: {{ $todayResep->nomor_resep }}', confirmButtonColor: '#16a34a', customClass: { popup: 'rounded-3xl', confirmButton: 'rounded-full px-6 py-2.5 font-bold' }})" class="px-6 py-3 rounded-full font-black text-xs bg-[#16a34a] text-white hover:bg-[#15803d] shadow-lg transition flex items-center gap-2 uppercase tracking-wider shrink-0">
                            <span class="material-symbols-outlined text-base">check_circle</span> Ambil Obat
                        </button>
                    @endif
                </div>
            </div>
        @endif

        {{-- 3. Tiket Antrian Anda --}}
        <div class="mt-2">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-black text-gray-900">Tiket Antrian Anda</h3>
                <a href="#" class="text-xs font-bold text-[#16a34a] hover:underline">Lihat Semua</a>
            </div>

            <div class="flex flex-col gap-4">
                @forelse($upcomingAppointments as $apt)
                <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm flex flex-col sm:flex-row items-center gap-5 hover:shadow-md transition relative overflow-hidden">
                    {{-- Side color indicator --}}
                    <div class="absolute left-0 top-0 bottom-0 w-1 {{ $apt->status == 'dipanggil' ? 'bg-[#16a34a]' : 'bg-gray-200' }}"></div>
                    
                    {{-- Date --}}
                    <div class="w-16 h-16 rounded-xl {{ $apt->status == 'dipanggil' ? 'bg-green-50' : 'bg-[#f3e8f8]' }} flex flex-col items-center justify-center shrink-0 ml-2">
                        <span class="text-[10px] font-bold {{ $apt->status == 'dipanggil' ? 'text-[#16a34a]' : 'text-[#16a34a]' }} uppercase mb-0.5">
                            {{ \Carbon\Carbon::parse($apt->tanggal)->format('M') }}
                        </span>
                        <span class="text-xl font-black {{ $apt->status == 'dipanggil' ? 'text-gray-900' : 'text-[#5e3881]' }} leading-none">
                            {{ \Carbon\Carbon::parse($apt->tanggal)->format('d') }}
                        </span>
                    </div>
                    
                    {{-- Info --}}
                    <div class="flex-1 min-w-0 text-center sm:text-left">
                        <h4 class="text-[15px] font-black {{ $apt->status == 'dipanggil' ? 'text-[#16a34a]' : 'text-gray-900' }} truncate mb-1">
                            Nomor: {{ $apt->nomor_antrian }}
                        </h4>
                        <div class="flex items-center justify-center sm:justify-start gap-1 text-xs text-gray-500">
                            <span class="material-symbols-outlined text-[14px]">local_hospital</span>
                            <span class="truncate font-bold">{{ $apt->poli->nama_poli ?? 'Poli Klinik' }}</span>
                        </div>
                    </div>

                    {{-- Actions / Status --}}
                    <div class="flex items-center gap-4 w-full sm:w-auto justify-between sm:justify-end mt-2 sm:mt-0">
                        <div class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-[11px] font-bold uppercase tracking-widest border
                            {{ $apt->status == 'dipanggil' ? 'bg-[#dcfce7] text-[#16a34a] border-green-200' : 
                              ($apt->status == 'check_in' ? 'bg-blue-50 text-[#0288d1] border-blue-100' : 'bg-gray-50 text-gray-500 border-gray-200') }}">
                            @if($apt->status == 'dipanggil')
                                <span class="material-symbols-outlined text-[14px]">campaign</span> Sedang Dipanggil
                            @elseif($apt->status == 'check_in')
                                <span class="material-symbols-outlined text-[14px]">where_to_vote</span> Sudah Check-in
                            @else
                                <span class="material-symbols-outlined text-[14px]">schedule</span> Menunggu
                            @endif
                        </div>
                    </div>
                </div>
                @empty
                <div class="bg-white rounded-2xl p-8 border border-dashed border-gray-200 text-center">
                    <p class="text-sm font-bold text-gray-400">Belum ada tiket antrian untuk mendatang.</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>


    {{-- ===================== RIGHT COLUMN ===================== --}}
    <div class="w-full lg:w-80 shrink-0 flex flex-col gap-6">
        
        {{-- Health Tips (Solid Green) --}}
        <div class="bg-[#16a34a] rounded-[2rem] p-6 text-white shadow-md relative overflow-hidden">
            <div class="absolute -bottom-8 -right-8 opacity-10">
                <span class="material-symbols-outlined text-9xl">medical_services</span>
            </div>

            <h3 class="text-[15px] font-black flex items-center gap-2 mb-5 relative z-10">
                <span class="material-symbols-outlined">lightbulb</span> Tips Kesehatan Terbaru
            </h3>

            <div class="flex flex-col gap-3 relative z-10">
                @foreach($healthTips as $tip)
                <div onclick="showTipDetail({{ json_encode($tip) }})" class="bg-white/10 p-4 rounded-2xl hover:bg-white/20 transition cursor-pointer border border-white/10 group">
                    <p class="text-[9px] font-bold uppercase tracking-wider text-green-100 mb-1 flex items-center gap-1">
                        {{ $tip->category }}
                    </p>
                    <p class="text-xs leading-snug font-medium mb-2">{{ $tip->tip }}</p>
                    <div class="text-[9px] flex items-center gap-1 text-green-100 group-hover:text-white font-bold opacity-90">
                        Baca selengkapnya <span class="material-symbols-outlined text-[12px]">arrow_forward</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>



        {{-- Quick Vitals (Now: Last Health History) --}}
        <div class="bg-white rounded-[2rem] p-6 border border-green-50 shadow-sm relative">
            <h3 class="text-sm font-black text-gray-900 mb-1 flex items-center justify-between">
                {{ $lastVisit ? 'Riwayat Kesehatan Terakhir' : 'Ringkasan Kesehatan' }}
                <span class="material-symbols-outlined text-[#0288d1] text-lg bg-blue-50 p-1 rounded-full">equalizer</span>
            </h3>
            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-4">
                {{ $lastVisit ? 'Pemeriksaan pada ' . $lastVisit->tanggal->format('d M Y') : 'Data kesehatan umum pasen' }}
            </p>

            <div class="grid grid-cols-2 gap-4">
                @php
                    $lastBerat = $lastVisit ? (preg_match('/BB:\s*([\d.]+)/', $lastVisit->catatan ?? '', $m) ? $m[1] : null) : null;
                @endphp
                <div class="bg-[#f0fbfa] rounded-2xl p-4 flex flex-col justify-center items-center text-center">
                    <p class="text-[9px] font-bold text-[#00897b] uppercase tracking-wider mb-1">Detak Jantung</p>
                    <p class="text-2xl font-black text-gray-900 flex items-baseline gap-1">
                        {{ $lastVisit->detak_jantung ?? '—' }} <span class="text-[10px] text-gray-500 font-bold">bpm</span>
                    </p>
                </div>
                <div class="bg-[#fff1f2] rounded-2xl p-4 flex flex-col justify-center items-center text-center">
                    <p class="text-[9px] font-bold text-[#e91e63] uppercase tracking-wider mb-1">Berat Badan</p>
                    <p class="text-2xl font-black text-gray-900 flex items-baseline gap-1">
                        {{ $lastBerat ?? '—' }} <span class="text-[10px] text-gray-500 font-bold">kg</span>
                    </p>
                </div>
                <div class="bg-[#f0fdf4] rounded-2xl p-4 flex flex-col justify-center items-center text-center">
                    <p class="text-[9px] font-bold text-[#16a34a] uppercase tracking-wider mb-1">Suhu Tubuh</p>
                    <p class="text-2xl font-black text-gray-900 flex items-baseline gap-1">
                        {{ $lastVisit->suhu_tubuh ?? '—' }} <span class="text-[10px] text-gray-500 font-bold">°C</span>
                    </p>
                </div>
                <div class="bg-[#e1f5fe] rounded-2xl p-4 flex flex-col justify-center items-center text-center">
                    <p class="text-[9px] font-bold text-[#0288d1] uppercase tracking-wider mb-1">Tensi Darah</p>
                    <p class="text-[15px] font-black text-gray-900 flex items-baseline gap-1">
                        {{ $lastVisit->tekanan_darah ?? '—' }}
                    </p>
                </div>
            </div>
            
            @if(!$lastVisit)
            <div class="mt-4 p-3 bg-gray-50 rounded-xl">
                <p class="text-[10px] text-gray-400 font-medium italic text-center">Belum ada riwayat pemeriksaan medis sebelumnya.</p>
            </div>
            @endif
        </div>

    </div>
</div>

{{-- ===================== MODALS ===================== --}}
{{-- 1. Modal Pilih Poli --}}
<div id="modal-ambil-tiket" class="fixed inset-0 bg-gray-900/40 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4 opacity-0 transition-opacity duration-300">
    <div class="bg-white rounded-[2rem] w-full max-w-lg shadow-2xl overflow-hidden scale-95 transition-transform duration-300">
        <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gradient-to-r from-green-50/50 to-white">
            <div>
                <h3 class="text-xl font-black text-gray-900">Ambil Nomor Antrian</h3>
                <p class="text-xs text-gray-500 mt-1">Pilih klinik/poli tujuan anda hari ini</p>
            </div>
            <button type="button" onclick="closeModal('modal-ambil-tiket')" class="w-10 h-10 rounded-full bg-white border border-gray-100 hover:bg-green-50 flex items-center justify-center transition focus:outline-none">
                <span class="material-symbols-outlined text-gray-600 text-xl">close</span>
            </button>
        </div>
        
        <form action="{{ route('pasien.ambil-tiket') }}" method="POST" class="p-6">
            @csrf
            
            <div class="mb-4">
                <label class="block text-xs font-bold text-gray-700 mb-2">Kategori Pasien</label>
                <div class="relative">
                    <select name="kategori" required class="w-full border-2 border-gray-100 rounded-xl px-4 py-3 text-sm focus:border-green-300 focus:ring-0 outline-none text-gray-700 font-medium transition cursor-pointer appearance-none">
                        <option value="umum">Umum</option>
                        <option value="bpjs">BPJS</option>
                    </select>
                    <span class="material-symbols-outlined absolute right-4 top-3 text-gray-400 pointer-events-none">badge</span>
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-xs font-bold text-gray-700 mb-2">Pilih Tanggal Kunjungan</label>
                <div class="relative">
                    <input type="date" name="tanggal" min="{{ date('Y-m-d') }}" value="{{ date('Y-m-d') }}" required
                           class="w-full border-2 border-gray-100 rounded-xl px-4 py-3 text-sm focus:border-green-300 focus:ring-0 outline-none text-gray-700 font-medium transition cursor-pointer">
                    <span class="material-symbols-outlined absolute right-4 top-3 text-gray-400 pointer-events-none">calendar_month</span>
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-xs font-bold text-gray-700 mb-2">Keluhan Utama</label>
                <div class="relative">
                    <textarea name="keluhan" rows="2" maxlength="500" placeholder="Contoh: Sakit kepala, demam, atau konsultasi..."
                              class="w-full border-2 border-gray-100 rounded-xl px-4 py-3 text-sm focus:border-green-300 focus:ring-0 outline-none text-gray-700 font-medium transition resize-none"></textarea>
                    <span class="material-symbols-outlined absolute right-4 top-3 text-gray-400 pointer-events-none">medical_information</span>
                </div>
            </div>

            <label class="block text-xs font-bold text-gray-700 mb-2">Pilih Klinik / Poli</label>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-6 max-h-[35vh] overflow-y-auto pr-2" id="poli-selection-container">
                @foreach($polis as $poli)
                <label class="cursor-pointer group relative">
                    <input type="radio" name="poli_id" value="{{ $poli->id }}" class="sr-only" required>
                    <div class="p-4 rounded-2xl border-2 border-gray-100 group-has-checked:border-[#16a34a] group-has-checked:bg-[#dcfce7] hover:border-green-200 hover:bg-green-50 transition w-full text-left">
                        <div class="w-10 h-10 rounded-xl bg-white shadow-sm flex items-center justify-center mb-3 text-[#16a34a]">
                            <i class="{{ $poli->icon ?? 'fa-solid fa-hospital' }} text-xl"></i>
                        </div>
                        <h4 class="font-black text-gray-900 text-[14px] leading-tight mb-1 group-hover:text-[#16a34a] group-has-checked:text-[#16a34a]">{{ $poli->nama_poli }}</h4>
                        <p class="text-[10px] text-gray-500 uppercase tracking-widest font-bold">{{ $poli->kode_poli }}</p>
                        
                        <div class="absolute top-4 right-4 w-5 h-5 rounded-full border-2 border-gray-200 group-has-checked:border-[#16a34a] group-has-checked:bg-[#16a34a] flex items-center justify-center transition">
                            <span class="material-symbols-outlined text-white text-[12px] opacity-0 group-has-checked:opacity-100">check</span>
                        </div>
                    </div>
                </label>
                @endforeach
            </div>
            
            <button type="submit" class="w-full bg-[#16a34a] text-white py-3.5 rounded-full font-bold text-sm hover:bg-[#15803d] transition shadow-lg shadow-green-500/30 flex justify-center items-center gap-2">
                Ambil Tiket Sekarang <span class="material-symbols-outlined text-lg">arrow_forward</span>
            </button>
        </form>
    </div>
</div>

{{-- 2. Modal Error (Popup Maaf Kuota Habis dll) --}}
@if(session('popup_error'))
<div id="modal-error" class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-[2rem] p-8 max-w-sm w-full shadow-2xl text-center">
        <div class="w-20 h-20 rounded-full bg-red-50 flex items-center justify-center mx-auto mb-5 relative">
            <div class="absolute inset-0 rounded-full bg-red-100 animate-ping opacity-50"></div>
            <span class="material-symbols-outlined text-red-500 text-5xl relative z-10">sentiment_dissatisfied</span>
        </div>
        <h3 class="text-xl font-black text-gray-900 mb-2">Mohon Maaf</h3>
        <p class="text-[14px] text-gray-600 mb-8 leading-relaxed">{{ session('popup_error') }}</p>
        <button onclick="document.getElementById('modal-error').style.display='none'" class="w-full bg-gray-100 text-gray-800 py-3 rounded-full font-bold text-[13px] hover:bg-gray-200 transition">
            Tutup & Mengerti
        </button>
    </div>
</div>
@endif

{{-- 3. Modal Success --}}
@if(session('popup_success'))
<div id="modal-success" class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-[2rem] p-8 max-w-sm w-full shadow-2xl text-center">
        <div class="w-20 h-20 rounded-full bg-green-50 flex items-center justify-center mx-auto mb-5 relative">
            <div class="absolute inset-0 rounded-full bg-green-100 animate-ping opacity-20"></div>
            <span class="material-symbols-outlined text-green-500 text-5xl relative z-10">check_circle</span>
        </div>
        <h3 class="text-xl font-black text-gray-900 mb-2">Berhasil!</h3>
        <p class="text-[14px] text-gray-600 mb-8 leading-relaxed">{{ session('popup_success') }}</p>
        <button onclick="document.getElementById('modal-success').style.display='none'" class="w-full bg-[#16a34a] text-white py-3 rounded-full font-bold text-[13px] hover:bg-[#15803d] transition shadow-md shadow-green-500/20">
            Tutup
        </button>
    </div>
</div>
@endif



{{-- Tip Detail Modal --}}
<div id="modal-tip-detail" class="fixed inset-0 bg-gray-900/40 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-[2rem] w-full max-w-md shadow-2xl overflow-hidden animate-in fade-in zoom-in duration-200">
        <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-purple-50">
            <span id="tip-detail-category" class="bg-purple-100 text-[#634289] text-[10px] font-black px-3 py-1 rounded-full uppercase tracking-wider"></span>
            <button onclick="closeModal('modal-tip-detail')" class="w-8 h-8 rounded-full bg-white flex items-center justify-center text-gray-400 hover:text-gray-600 transition">
                <span class="material-symbols-outlined text-lg">close</span>
            </button>
        </div>
        <div class="p-8">
            <h3 id="tip-detail-title" class="text-xl font-black text-gray-900 leading-tight mb-4"></h3>
            <div class="w-12 h-1 bg-purple-200 rounded-full mb-6"></div>
            <p id="tip-detail-content" class="text-gray-600 text-sm leading-relaxed mb-8"></p>
            <button onclick="closeModal('modal-tip-detail')" class="w-full bg-[#634289] text-white py-4 rounded-2xl font-black shadow-lg shadow-purple-500/20 hover:scale-[1.02] transition">
                Saya Mengerti
            </button>
        </div>
    </div>
</div>

@push('scripts')
<script>
    window.activePoli_id = "{{ $antrianAktif->poli_id ?? '' }}";
    window.userTicket = "{{ $antrianAktif->nomor_antrian ?? '' }}";

    function showTipDetail(tip) {
        document.getElementById('tip-detail-category').innerText = tip.category;
        document.getElementById('tip-detail-title').innerText = tip.tip;
        document.getElementById('tip-detail-content').innerText = tip.content || 'Informasi detail belum tersedia.';
        
        const modal = document.getElementById('modal-tip-detail');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        
        // Lock Scroll
        const main = document.querySelector('main');
        if(main) main.style.overflowY = 'hidden';
    }

    function closeModal(id) {
        const modal = document.getElementById(id);
        if (!modal) return;
        
        const modalContent = modal.querySelector('div');
        
        if (modalContent) {
            modalContent.classList.remove('scale-100');
            modalContent.classList.add('scale-95');
        }
        modal.classList.remove('opacity-100');
        modal.classList.add('opacity-0');
        modal.style.pointerEvents = 'none';
        
        setTimeout(() => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            modal.style.pointerEvents = '';
            
            // Unlock Scroll
            const main = document.querySelector('main');
            if(main) main.style.overflowY = 'auto';
        }, 300);
    }

    // Custom Open logic with animation for forms
    function setupModalTrigger(modalId) {
        document.getElementById(modalId).addEventListener('click', function(e) {
            if(e.target === this) closeModal(modalId);
        });

        const orgClick = document.querySelector(`[onclick="document.getElementById('${modalId}').classList.remove('hidden')"]`);
        if (orgClick) {
            orgClick.onclick = function(e) {
                e.preventDefault();
                const modal = document.getElementById(modalId);
                const modalContent = modal.querySelector('div.scale-95');
                
                // Lock Scroll
                const main = document.querySelector('main');
                if(main) main.style.overflowY = 'hidden';

                modal.classList.remove('hidden');
                
                // Trigger reflow
                void modal.offsetWidth;
                
                modal.classList.remove('opacity-0');
                modal.classList.add('opacity-100');
                if(modalContent) {
                    modalContent.classList.remove('scale-95');
                    modalContent.classList.add('scale-100');
                }
            };
        }
    }

    setupModalTrigger('modal-ambil-tiket');
</script>
@endpush

@endsection
