@extends('layouts.dokter')

@section('title', 'Dokter Dashboard')

@section('content')
<div class="max-w-[1200px] mx-auto flex flex-col gap-6">

    {{-- Stats Row --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
        {{-- Total Patients Today --}}
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-50 flex items-center gap-5">
            <div class="w-14 h-14 rounded-[1.2rem] bg-[#dcfce7] text-[#16a34a] flex items-center justify-center shrink-0">
                 <span class="material-symbols-outlined text-3xl">people</span>
            </div>
            <div>
                <p class="text-[12px] font-bold text-gray-500 mb-0.5">Total Pasien Hari Ini</p>
                <div class="text-3xl font-black text-gray-900 leading-none">{{ $totalPatientsToday }}</div>
            </div>
        </div>

        {{-- Queue Waiting --}}
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-50 flex items-center gap-5">
            <div class="w-14 h-14 rounded-[1.2rem] bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                 <span class="material-symbols-outlined text-3xl">queue</span>
            </div>
            <div>
                <p class="text-[12px] font-bold text-gray-500 mb-0.5">Menunggu Diperiksa</p>
                <div class="text-3xl font-black text-gray-900 leading-none">{{ $queueCount ?? 0 }}</div>
            </div>
        </div>

        {{-- Finished Patients --}}
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-50 flex items-center gap-5">
            <div class="w-14 h-14 rounded-[1.2rem] bg-green-50 text-green-600 flex items-center justify-center shrink-0">
                 <span class="material-symbols-outlined text-3xl">check_circle</span>
            </div>
            <div>
                <p class="text-[12px] font-bold text-gray-500 mb-0.5">Selesai Dilayani</p>
                <div class="text-3xl font-black text-gray-900 leading-none">{{ $finishedPatients }}</div>
            </div>
        </div>

        {{-- Pending Prescriptions --}}
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-50 flex items-center gap-5">
            <div class="w-14 h-14 rounded-[1.2rem] bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
                 <span class="material-symbols-outlined text-3xl">description</span>
            </div>
            <div>
                <p class="text-[12px] font-bold text-gray-500 mb-0.5">Resep Pending</p>
                <div class="text-3xl font-black text-gray-900 leading-none">{{ $pendingPrescriptions }}</div>
            </div>
        </div>
    </div>

    {{-- Secondary Stats --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        {{-- Avg Consultation --}}
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-50 flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                 <span class="material-symbols-outlined text-xl">timer</span>
            </div>
            <div>
                <p class="text-[10px] font-bold text-gray-500">Rata-rata Konsultasi</p>
                <div class="text-lg font-black text-gray-900 leading-none">{{ $avgConsultation }} <span class="text-[10px] font-bold">mnt</span></div>
            </div>
        </div>

        {{-- BPJS --}}
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-50 flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                 <span class="material-symbols-outlined text-xl">badge</span>
            </div>
            <div>
                <p class="text-[10px] font-bold text-gray-500">Pasien BPJS</p>
                <div class="text-lg font-black text-gray-900 leading-none">{{ $bpjsCount }}</div>
            </div>
        </div>

        {{-- Umum --}}
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-50 flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-green-50 text-green-600 flex items-center justify-center shrink-0">
                 <span class="material-symbols-outlined text-xl">person</span>
            </div>
            <div>
                <p class="text-[10px] font-bold text-gray-500">Pasien Umum</p>
                <div class="text-lg font-black text-gray-900 leading-none">{{ $umumCount }}</div>
            </div>
        </div>

        {{-- Schedule --}}
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-50 flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
                 <span class="material-symbols-outlined text-xl">event_available</span>
            </div>
            <div>
                <p class="text-[10px] font-bold text-gray-500">Jadwal Hari Ini</p>
                <div class="text-lg font-black text-gray-900 leading-none">{{ $jadwalHariIni ? $jadwalHariIni->jam_mulai . '-' . $jadwalHariIni->jam_selesai : 'Libur' }}</div>
            </div>
        </div>
    </div>

    {{-- Main Content Grid --}}
    <div class="flex flex-col lg:flex-row gap-6 mt-2">
        
        {{-- Left Column: Now Serving --}}
        <div class="w-full lg:w-[380px] shrink-0 flex flex-col gap-6">
            
            {{-- Now Serving Card --}}
            <div class="bg-white rounded-[2.5rem] p-8 pb-10 border border-gray-100 shadow-[0_10px_40px_rgba(22,163,74,0.06)] relative overflow-hidden flex flex-col items-center min-h-[460px]">
                
                {{-- Poli Info --}}
                <div class="absolute top-6 right-6">
                    <span class="bg-[#dcfce7] text-[#16a34a] text-[10px] font-black px-3 py-1.5 rounded-full">
                        {{ $poli->nama_poli ?? 'Poli' }}
                    </span>
                </div>

                <div class="w-full flex justify-center mb-4">
                    <span class="bg-[#dcfce7] text-[#16a34a] text-[10px] uppercase font-black tracking-widest px-4 py-1.5 rounded-full">
                        {{ $nowServing ? 'MENUNGGU DIPERIKSA' : 'STATUS STANDBY' }}
                    </span>
                </div>

                @if($nowServing)
                    <h1 class="now-serving-number text-7xl font-black text-[#16a34a] tracking-tight mb-2" style="text-shadow: 0 4px 20px rgba(22,163,74,0.15)">
                        {{ $nowServing->nomor_antrian }}
                    </h1>
                    
                    <div class="text-center w-full mb-8">
                        <h2 class="text-xl font-black text-gray-900 mb-1 truncate px-4">{{ $nowServing->pasien->name ?? 'Pasien' }}</h2>
                        <p class="text-sm font-bold text-gray-400">Antrian ke-{{ $nowServing->nomor_urut }} • {{ $nowServing->pasien->phone ?? '-' }}</p>
                        
                        @if($nowServing->keluhan)
                        <div class="mt-4 px-4 py-3 bg-green-50/50 border border-green-100 rounded-2xl text-left">
                            <p class="text-[10px] font-black text-[#16a34a] uppercase tracking-widest mb-1 flex items-center gap-1">
                                <span class="material-symbols-outlined text-[14px]">medical_information</span> Keluhan Pasien
                            </p>
                            <p class="text-xs text-gray-600 font-medium leading-relaxed italic line-clamp-2">"{{ $nowServing->keluhan }}"</p>
                        </div>
                        @endif
                        
                        <div class="mt-6 flex flex-col gap-2 px-4">
                            <button onclick="startExamining()" class="w-full inline-flex items-center justify-center gap-2 bg-[#16a34a] text-white px-6 py-4 rounded-2xl text-sm font-black uppercase tracking-widest hover:bg-[#15803d] transition shadow-lg shadow-green-500/20">
                                <span class="material-symbols-outlined text-[20px]">medical_services</span> Mulai Periksa
                            </button>
                            <p class="text-[10px] text-gray-400 font-bold italic mt-1">* Klik untuk mulai memeriksa pasien ini</p>
                        </div>
                    </div>
                @else
                    <div class="w-24 h-24 rounded-full bg-gray-100 flex items-center justify-center mb-4 mt-6">
                        <span class="material-symbols-outlined text-5xl text-gray-300">person_off</span>
                    </div>
                    <h1 class="text-4xl font-black text-gray-300 tracking-tight mb-2">Tidak Ada Pasien</h1>
                    <div class="text-center w-full mb-10 px-6">
                        <h2 class="text-lg font-black text-gray-400 mb-1 leading-tight">Belum ada pasien yang menunggu</h2>
                        <p class="text-sm font-semibold text-gray-300">Admin akan mengirim pasien ke pemeriksaan dokter.</p>
                    </div>
                @endif
            </div>

        </div>

        {{-- Right Column: Today's Patients List --}}
        <div class="flex-1 bg-white border border-gray-100 rounded-[2.5rem] shadow-sm flex flex-col h-[680px]">
            <div class="p-8 pb-4 flex justify-between items-center border-b border-gray-50">
                <div>
                    <h3 class="text-lg font-black text-gray-900">Daftar Pasien Hari Ini</h3>
                    <p class="text-xs text-gray-500 mt-1">{{ $poli->nama_poli ?? 'Poli' }} • {{ now()->format('d F Y') }}</p>
                </div>
                <div class="flex gap-2">
                    <button onclick="refreshData()" class="w-8 h-8 rounded-full bg-gray-50 hover:bg-gray-100 flex items-center justify-center text-gray-500 transition">
                        <span class="material-symbols-outlined text-[18px]">refresh</span>
                    </button>
                </div>
            </div>

            <div class="flex-1 overflow-y-auto w-full">
                <table class="w-full text-left border-collapse">
                    <thead class="sticky top-0 bg-white/90 backdrop-blur border-b border-gray-100/50 z-10">
                        <tr>
                            <th class="py-4 px-8 text-[10px] font-black tracking-widest text-gray-400 uppercase w-32">No. Antrian</th>
                            <th class="py-4 px-4 text-[10px] font-black tracking-widest text-gray-400 uppercase">Nama Pasien</th>
                            <th class="py-4 px-4 text-[10px] font-black tracking-widest text-gray-400 uppercase">No. Urut</th>
                            <th class="py-4 px-8 text-[10px] font-black tracking-widest text-gray-400 uppercase text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody id="patientsTableBody">
                        @forelse($todaysPatients as $patient)
                        <tr class="group hover:bg-green-50/30 transition border-b border-gray-50/50 last:border-0" data-id="{{ $patient->id }}">
                            <td class="py-4 px-8 text-[14px] font-black text-[#16a34a]">{{ $patient->nomor_antrian }}</td>
                            <td class="py-4 px-4">
                                <div class="flex items-center gap-2">
                                    <span class="text-[14px] font-black text-gray-900">{{ $patient->pasien->name ?? 'Tidak Dikenal' }}</span>
                                    @if(($patient->kategori ?? 'umum') === 'bpjs')
                                        <span class="px-2 py-0.5 bg-blue-100 text-blue-600 rounded-full text-[8px] font-black uppercase">BPJS</span>
                                    @else
                                        <span class="px-2 py-0.5 bg-green-100 text-green-600 rounded-full text-[8px] font-black uppercase">Umum</span>
                                    @endif
                                </div>
                            </td>
                            <td class="py-4 px-4 text-[13px] font-medium text-gray-500">{{ $patient->nomor_urut }}</td>
                            <td class="py-4 px-8 text-right">
                                 @if($patient->status == 'dipanggil_dokter')
                                     <span class="bg-[#dcfce7] text-[#16a34a] text-[9px] font-black uppercase tracking-widest px-3 py-1 rounded-full">Sedang Dilayani</span>
                                 @elseif($patient->status == 'selesai')
                                     <div class="flex items-center justify-end gap-2">
                                         <span class="bg-green-50 text-green-600 text-[9px] font-black uppercase tracking-widest px-3 py-1 rounded-full">Selesai</span>
                                         <button onclick="reExamine({{ $patient->id }})" class="bg-blue-50 text-blue-600 border border-blue-100 px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-widest hover:bg-blue-100 transition" title="Buka kembali untuk edit obat/diagnosa">
                                             Ubah
                                         </button>
                                     </div>
                                 @elseif($patient->status == 'siap_pemeriksaan')
                                     <span class="bg-amber-50 text-amber-600 text-[9px] font-black uppercase tracking-widest px-3 py-1 rounded-full">Menunggu Diperiksa</span>
                                 @else
                                     <span class="bg-gray-50 text-gray-400 text-[9px] font-black uppercase tracking-widest px-3 py-1 rounded-full">{{ ucfirst(str_replace('_', ' ', $patient->status)) }}</span>
                                 @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="py-12 text-center text-sm font-bold text-gray-400">Tidak ada pasien untuk hari ini.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

@push('scripts')
<script>
    let autoRefreshInterval = null;
    const POLI_NAME = "{{ $poli->nama_poli ?? 'Poli' }}";

    function speakQueue(nomorAntrian) {
        if (!('speechSynthesis' in window)) return;
        const synth = window.speechSynthesis;
        synth.cancel();
        const formattedNomor = nomorAntrian.split('').join(' ');
        const message = `Nomor antrian... ${formattedNomor}... silakan menuju... ${POLI_NAME}`;
        const utter = new SpeechSynthesisUtterance(message);
        utter.lang = 'id-ID';
        utter.rate = 0.85;
        utter.pitch = 1;
        const setVoice = () => {
            const voices = synth.getVoices();
            let voice = voices.find(v => v.name.toLowerCase().includes('google') && v.lang.toLowerCase().includes('id'));
            if (!voice) voice = voices.find(v => v.lang.toLowerCase().includes('id'));
            if (!voice) voice = voices.find(v => v.lang.toLowerCase().includes('en'));
            if (voice) utter.voice = voice;
            synth.speak(utter);
        };
        if (synth.getVoices().length > 0) { setVoice(); } else { synth.onvoiceschanged = setVoice; }
    }

    window.addEventListener('load', () => {
        const urlParams = new URLSearchParams(window.location.search);
        const speakParam = urlParams.get('speak');
        if (speakParam) {
            const newUrl = window.location.pathname;
            window.history.replaceState({}, document.title, newUrl);
            setTimeout(() => { speakQueue(speakParam); }, 500);
        }
    });

    function startExamining() {
        Swal.fire({
            title: 'Konfirmasi',
            text: 'Mulai memeriksa pasien ini?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#16a34a',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Mulai',
            cancelButtonText: 'Batal',
            customClass: { popup: 'rounded-3xl', confirmButton: 'rounded-full px-6 py-2.5 font-bold', cancelButton: 'rounded-full px-6 py-2.5 font-bold' }
        }).then((result) => {
            if (result.isConfirmed) {
                document.querySelectorAll('button').forEach(b => b.disabled = true);
                fetch('{{ route("dokter.start-examining") }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        window.location.href = '{{ route("dokter.my-patients") }}';
                    } else {
                        Swal.fire({ icon: 'error', title: 'Gagal', text: data.error || 'Gagal memulai pemeriksaan', confirmButtonColor: '#16a34a', customClass: { popup: 'rounded-3xl', confirmButton: 'rounded-full px-6 py-2.5 font-bold' } }).then(() => location.reload());
                    }
                })
                .catch(() => location.reload());
            }
        });
    }

    function reExamine(id) {
        Swal.fire({
            title: 'Konfirmasi',
            text: 'Buka kembali sesi pemeriksaan ini?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#16a34a',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Buka Kembali',
            cancelButtonText: 'Batal',
            customClass: { popup: 'rounded-3xl', confirmButton: 'rounded-full px-6 py-2.5 font-bold', cancelButton: 'rounded-full px-6 py-2.5 font-bold' }
        }).then((result) => {
            if (result.isConfirmed) {
                document.querySelectorAll('button').forEach(b => b.disabled = true);
                fetch('{{ route("dokter.re-examine") }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: JSON.stringify({ id: id })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        if (data.redirect) { window.location.href = data.redirect; } else { location.reload(); }
                    } else {
                        Swal.fire({ icon: 'error', title: 'Gagal', text: data.error || 'Gagal membuka kembali sesi', confirmButtonColor: '#16a34a', customClass: { popup: 'rounded-3xl', confirmButton: 'rounded-full px-6 py-2.5 font-bold' } }).then(() => location.reload());
                    }
                })
                .catch(() => location.reload());
            }
        });
    }

    function refreshData() { location.reload(); }

    if (autoRefreshInterval) clearInterval(autoRefreshInterval);
    autoRefreshInterval = setInterval(() => {
        fetch('{{ route("dokter.dashboard") }}', { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
        .then(response => response.text())
        .then(html => {
            const parser = new DOMParser();
            const newDoc = parser.parseFromString(html, 'text/html');
            const newNowServing = newDoc.querySelector('.now-serving-number');
            const currentNowServing = document.querySelector('.now-serving-number');
            if (newNowServing && currentNowServing && newNowServing.textContent !== currentNowServing.textContent) {
                location.reload();
            }
        })
        .catch(() => {});
    }, 30000);
</script>
@endpush

@push('styles')
<style>
    .custom-scrollbar::-webkit-scrollbar { width: 4px; } 
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; } 
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #e0e0e0; border-radius: 99px; }
    .custom-scrollbar:hover::-webkit-scrollbar-thumb { background: #bdbdbd; }
    button:disabled { opacity: 0.6; cursor: not-allowed; }
</style>
@endpush
@endsection
