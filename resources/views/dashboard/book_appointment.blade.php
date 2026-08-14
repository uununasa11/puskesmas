@extends('layouts.pasien')

@section('title', 'Buat Janji Temu')

@push('styles')
<style>
    .poli-card {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
        position: relative;
    }
    
    /* Visual selection state when a poli is chosen */
    .poli-card.card-selected {
        border-color: #16a34a !important;
        background-color: #f0fdf4 !important;
        box-shadow: 0 0 0 4px rgba(22, 163, 74, 0.3), 0 20px 25px -5px rgba(0, 0, 0, 0.1) !important;
        transform: translateY(-4px) scale(1.02) !important;
    }
    
    .poli-card.card-selected h3 {
        color: #16a34a !important;
    }

    .poli-card.card-selected .btn-action-poli {
        background-color: #15803d !important;
        box-shadow: 0 10px 20px rgba(21, 128, 61, 0.4) !important;
    }
</style>
@endpush

@section('content')
<div class="max-w-[1000px] mx-auto pb-12">
    @if(session('popup_error'))
        <div class="mb-6 bg-red-50 text-red-700 border border-red-200 rounded-2xl p-4 flex items-center justify-between shadow-sm">
            <div class="flex items-center gap-3">
                <span class="material-symbols-outlined text-red-600">error</span>
                <p class="text-sm font-bold">{{ session('popup_error') }}</p>
            </div>
            <button onclick="this.parentElement.style.display='none'" class="text-red-600 hover:text-red-800"><span class="material-symbols-outlined">close</span></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-6 bg-red-50 text-red-700 border border-red-200 rounded-2xl p-4 flex items-start gap-3 shadow-sm">
            <span class="material-symbols-outlined text-red-600 shrink-0 mt-0.5">error</span>
            <div class="flex-1 text-sm font-bold">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            <button onclick="this.parentElement.style.display='none'" class="text-red-600 hover:text-red-800"><span class="material-symbols-outlined">close</span></button>
        </div>
    @endif

    @if(session('popup_success'))
        <div class="mb-6 bg-green-50 text-green-700 border border-green-200 rounded-2xl p-4 flex items-center justify-between shadow-sm">
            <div class="flex items-center gap-3">
                <span class="material-symbols-outlined text-green-600">check_circle</span>
                <p class="text-sm font-bold">{{ session('popup_success') }}</p>
            </div>
            <button onclick="this.parentElement.style.display='none'" class="text-green-600 hover:text-green-800"><span class="material-symbols-outlined">close</span></button>
        </div>
    @endif

    @if($hasActiveTicket && $activeTicket)
        <div class="mb-8 bg-amber-50 border border-amber-200 rounded-[2rem] p-6 flex items-start gap-4 shadow-sm">
            <div class="w-12 h-12 rounded-full bg-amber-100 text-amber-600 flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined">info</span>
            </div>
            <div class="flex-1">
                <h3 class="font-black text-amber-800">Anda sudah memiliki tiket aktif</h3>
                <p class="text-sm text-amber-700 font-medium mt-1">
                    Tiket <span class="font-black">{{ $activeTicket->nomor_antrian }}</span> untuk poli
                    {{ $activeTicket->poli->nama_poli }}
                    @if(\Carbon\Carbon::parse($activeTicket->tanggal)->isToday())
                        hari ini
                    @else
                        pada {{ \Carbon\Carbon::parse($activeTicket->tanggal)->format('d M Y') }}
                    @endif.
                    Anda tidak dapat mengambil tiket baru hingga tiket tersebut selesai atau kedaluwarsa.
                </p>
                <a href="{{ route('pasien.checkin.page', ['ticket_id' => $activeTicket->id]) }}"
                    class="inline-flex items-center gap-2 mt-3 bg-amber-500 hover:bg-amber-600 text-white px-6 py-2.5 rounded-full font-bold text-sm transition shadow-md">
                    Cek Status & Check-in <span class="material-symbols-outlined text-lg">arrow_forward</span>
                </a>
            </div>
        </div>
    @else
        <div class="mb-8 bg-[#e1f5fe]/60 border border-[#b3e5fc] rounded-[2rem] p-6 flex items-start gap-4 shadow-sm">
            <div class="w-12 h-12 rounded-full bg-[#b3e5fc]/60 text-[#0288d1] flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined">info</span>
            </div>
            <div class="flex-1">
                <h3 class="font-black text-[#01579b]">Cara mengambil tiket antrian</h3>
                <ol class="text-sm text-[#0277bd] font-medium mt-1 list-decimal list-inside space-y-1">
                    <li>Klik pada <b>Klinik / Poli tujuan</b> Anda di bawah ini hingga muncul tanda <b>TERPILIH ✓</b>.</li>
                    <li>Isi tanggal kunjungan dan keluhan Anda pada pop-up konfirmasi.</li>
                    <li>Klik <b>Ambil Tiket Antrian</b> untuk mendapatkan nomor antrian.</li>
                </ol>
            </div>
        </div>
    @endif

    <div class="text-center mb-12">
        <h2 class="text-4xl font-black text-gray-900 leading-tight">Pilih Poli Tujuan</h2>
        <p class="text-[15px] text-[#16a34a] font-medium mt-3">Silahkan pilih poliklinik yang ingin Anda tuju untuk pengambilan tiket antrian.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-2 gap-8">
        @foreach($polis as $index => $poli)
            <div id="poli-card-{{ $poli->id }}"
                 onclick="handlePoliClick({{ $hasActiveTicket ? 'true' : 'false' }}, '{{ $activeTicket->nomor_antrian ?? '' }}', '{{ $poli->id }}', '{{ addslashes($poli->nama_poli) }}', this)"
                 class="poli-card bg-white rounded-[2.5rem] p-8 border-2 border-green-50 hover:border-green-300 transition-all duration-300 shadow-sm hover:shadow-xl group cursor-pointer relative overflow-hidden {{ $hasActiveTicket ? 'opacity-70' : '' }}">
                
                {{-- Selected Badge Indicator --}}
                <div id="selected-badge-{{ $poli->id }}" class="selected-badge hidden absolute top-5 right-5 bg-[#16a34a] text-white text-xs font-black px-3.5 py-1.5 rounded-full shadow-md items-center gap-1.5 z-20">
                    <span class="material-symbols-outlined text-sm">check_circle</span> TERPILIH
                </div>

                <div class="flex justify-between items-start mb-8">
                    <div class="w-16 h-16 rounded-2xl {{ $index % 2 == 0 ? 'bg-[#dcfce7] text-[#16a34a]' : 'bg-emerald-50 text-emerald-600' }} flex items-center justify-center shrink-0 shadow-inner">
                        <i class="{{ $poli->icon ?? 'fa-solid fa-hospital' }} text-3xl"></i>
                    </div>
                    <span class="bg-green-50 text-[#16a34a] text-[10px] font-black uppercase tracking-widest px-4 py-1.5 rounded-full border border-green-100">
                        {{ $poli->is_active ? 'TERSEDIA' : 'TUTUP' }}
                    </span>
                </div>

                <h3 class="text-2xl font-black text-gray-900 mb-6 group-hover:text-[#16a34a] transition-colors">{{ $poli->nama_poli }}</h3>

                <div class="flex flex-col gap-4 mb-8">
                    <div class="flex justify-between items-center text-[13px]">
                        <span class="text-gray-400 font-bold uppercase tracking-wider">Antrian Aktif</span>
                        <span class="text-[#16a34a] font-black bg-green-50 px-3 py-1 rounded-lg border border-green-100">{{ $poli->current_queue_count }} Pasien</span>
                    </div>
                    
                    <div class="flex justify-between items-center text-[13px]">
                        <span class="text-gray-400 font-bold uppercase tracking-wider">Sisa Kuota Hari Ini</span>
                        @php
                            $kuota = $poli->kuotaHariIni();
                            $sisa = $kuota ? $kuota->sisaKuota() : ($poli->kuota_harian_default ?? 0);
                        @endphp
                        <span class="text-emerald-600 font-black bg-emerald-50 px-3 py-1 rounded-lg border border-emerald-100">{{ $sisa }} Slot</span>
                    </div>

                    {{-- Progress bar --}}
                    <div class="mt-2">
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Kapasitas Poli</span>
                            <span class="text-[10px] font-black text-gray-400">{{ round(($poli->current_queue_count / max(1, ($kuota->kuota ?? 20))) * 100) }}%</span>
                        </div>
                        <div class="w-full h-2 bg-gray-100 rounded-full overflow-hidden">
                            @php
                                $percentage = $kuota ? min(100, ($poli->current_queue_count / max(1, $kuota->kuota)) * 100) : 10;
                            @endphp
                            <div class="h-full {{ $index % 2 == 0 ? 'bg-[#16a34a]' : 'bg-emerald-500' }} rounded-full transition-all duration-1000" style="width: {{ $percentage }}%"></div>
                        </div>
                    </div>
                </div>

                {{-- Action Button --}}
                <button type="button" class="btn-action-poli w-full bg-[#16a34a] text-white py-4 rounded-full font-black text-sm group-hover:bg-[#15803d] transition shadow-lg shadow-green-500/20 flex items-center justify-center gap-2 uppercase tracking-widest {{ $hasActiveTicket ? 'opacity-50 cursor-not-allowed shadow-none' : '' }}">
                    <span class="btn-text">{{ $hasActiveTicket ? 'Tiket Aktif Tersedia' : 'Pilih Poli Ini' }}</span>
                    <span class="material-symbols-outlined text-lg">{{ $hasActiveTicket ? 'lock' : 'arrow_forward' }}</span>
                </button>
            </div>
        @endforeach
    </div>
</div>

{{-- SINGLE BOOKING MODAL --}}
<div id="modal-booking" class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-[2.5rem] w-full max-w-md shadow-2xl overflow-hidden relative transform transition-all border border-green-100">
        <div class="p-8 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-green-50 text-[#16a34a] border border-green-100 flex items-center justify-center shadow-sm">
                    <span class="material-symbols-outlined text-2xl">local_hospital</span>
                </div>
                <div>
                    <h3 class="text-xl font-black text-gray-900" id="modal-poli-name">Buat Janji Temu</h3>
                    <p class="text-xs font-medium text-gray-500">Pilih tanggal kunjungan Anda</p>
                </div>
            </div>
            <button type="button" onclick="closeBookingModal()" class="w-10 h-10 rounded-full bg-white hover:bg-rose-50 flex items-center justify-center transition border border-gray-100 text-gray-400 hover:text-rose-500 shadow-sm">
                <span class="material-symbols-outlined text-[20px]">close</span>
            </button>
        </div>

        <form action="{{ route('pasien.ambil-tiket') }}" method="POST" class="p-8 flex flex-col gap-6">
            @csrf
            <input type="hidden" name="poli_id" id="modal-poli-id">

            {{-- Kategori Pasien --}}
            <div>
                <label class="block text-[11px] font-black text-gray-400 uppercase tracking-[0.2em] mb-3">Kategori Pasien</label>
                <div class="relative">
                    <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none">badge</span>
                    <select name="kategori" required
                        class="w-full bg-gray-50 border border-gray-100 rounded-2xl pl-12 pr-4 py-4 focus:outline-none focus:ring-4 focus:ring-[#16a34a]/10 focus:border-[#16a34a] text-gray-800 font-bold text-sm transition-all appearance-none cursor-pointer">
                        <option value="umum">Umum</option>
                        <option value="bpjs">BPJS</option>
                    </select>
                </div>
            </div>

            {{-- Select Date --}}
            <div>
                <label class="block text-[11px] font-black text-gray-400 uppercase tracking-[0.2em] mb-3">Tanggal Kunjungan</label>
                <div class="relative">
                    <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none">calendar_month</span>
                    <input type="date" name="tanggal" required min="{{ date('Y-m-d') }}" value="{{ date('Y-m-d') }}" 
                        class="w-full bg-gray-50 border border-gray-100 rounded-2xl pl-12 pr-4 py-4 focus:outline-none focus:ring-4 focus:ring-[#16a34a]/10 focus:border-[#16a34a] text-gray-800 font-bold text-sm transition-all appearance-none cursor-pointer">
                </div>
                <p class="text-[10px] text-gray-400 mt-2 italic font-medium">Layanan buka mulai pukul 08:00 - 15:00 WIB.</p>
            </div>

            {{-- Keluhan --}}
            <div>
                <label class="block text-[11px] font-black text-gray-400 uppercase tracking-[0.2em] mb-3">Keluhan</label>
                <div class="relative">
                    <span class="material-symbols-outlined absolute left-4 top-4 text-gray-400 pointer-events-none">notes</span>
                    <textarea name="keluhan" rows="3" maxlength="500" placeholder="Contoh: Sakit kepala, kontrol rutin, atau konsultasi..."
                        class="w-full bg-gray-50 border border-gray-100 rounded-2xl pl-12 pr-4 py-4 focus:outline-none focus:ring-4 focus:ring-[#16a34a]/10 focus:border-[#16a34a] text-gray-800 font-bold text-sm transition-all resize-none"></textarea>
                </div>
            </div>

            <button type="submit" class="w-full mt-2 bg-[#16a34a] text-white py-4.5 rounded-full font-black text-sm hover:bg-[#15803d] transition shadow-xl shadow-green-500/30 flex items-center justify-center gap-2 uppercase tracking-[0.15em]">
                Ambil Tiket Antrian <span class="material-symbols-outlined text-xl">confirmation_number</span>
            </button>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function handlePoliClick(hasActiveTicket, activeNumber, poliId, poliName, cardElem) {
        if (hasActiveTicket) {
            Swal.fire({
                icon: 'warning',
                title: 'Perhatian',
                text: 'Anda masih memiliki tiket antrian aktif (' + activeNumber + '). Silakan selesaikan atau check-in antrian Anda terlebih dahulu.',
                confirmButtonColor: '#16a34a',
                customClass: { popup: 'rounded-3xl', confirmButton: 'rounded-full px-6 py-2.5 font-bold' }
            });
            return;
        }
        openBookingModal(poliId, poliName, cardElem);
    }

    function openBookingModal(poliId, poliName, cardElem) {
        // Reset all cards visual state
        document.querySelectorAll('.poli-card').forEach(card => {
            card.classList.remove('card-selected');
        });
        document.querySelectorAll('.selected-badge').forEach(badge => {
            badge.style.display = 'none';
        });
        document.querySelectorAll('.btn-text').forEach(btnText => {
            btnText.innerText = 'Pilih Poli Ini';
        });

        // Highlight selected card using pure CSS class
        const selectedCard = document.getElementById('poli-card-' + poliId);
        if (selectedCard) {
            selectedCard.classList.add('card-selected');
            
            const badge = document.getElementById('selected-badge-' + poliId);
            if (badge) {
                badge.style.display = 'inline-flex';
            }

            const btnText = selectedCard.querySelector('.btn-text');
            if (btnText) {
                btnText.innerText = '✓ POLI TERPILIH';
            }
        }

        // Fill modal values
        document.getElementById('modal-poli-id').value = poliId;
        document.getElementById('modal-poli-name').innerText = 'Poli: ' + poliName;

        // Show modal
        const modal = document.getElementById('modal-booking');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeBookingModal() {
        const modal = document.getElementById('modal-booking');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    // Close on overlay click
    document.getElementById('modal-booking').addEventListener('click', function(e) {
        if (e.target === this) closeBookingModal();
    });
</script>
@endpush
@endsection
