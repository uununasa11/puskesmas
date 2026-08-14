@extends('layouts.pasien')

@section('title', 'Check-in Kedatangan')

@section('content')

    @if (session('popup_success'))
        <div
            class="mb-6 bg-green-50 text-green-700 border border-green-200 rounded-2xl p-4 flex items-center justify-between shadow-sm">
            <div class="flex items-center gap-3">
                <span class="material-symbols-outlined text-green-600">check_circle</span>
                <p class="text-sm font-bold">{{ session('popup_success') }}</p>
            </div>
            <button onclick="this.parentElement.style.display='none'" class="text-green-600 hover:text-green-800"><span
                    class="material-symbols-outlined">close</span></button>
        </div>
    @endif

    @if (session('popup_error'))
        <div
            class="mb-6 bg-red-50 text-red-700 border border-red-200 rounded-2xl p-4 flex items-center justify-between shadow-sm">
            <div class="flex items-center gap-3">
                <span class="material-symbols-outlined text-red-600">error</span>
                <p class="text-sm font-bold">{{ session('popup_error') }}</p>
            </div>
            <button onclick="this.parentElement.style.display='none'" class="text-red-600 hover:text-red-800"><span
                    class="material-symbols-outlined">close</span></button>
        </div>
    @endif

    <div
        class="max-w-[1200px] mx-auto flex flex-col lg:flex-row gap-6 items-start h-[calc(100vh-140px)] overflow-hidden pb-4">

        @if (!$activeTicket)
            {{-- EMPTY STATE --}}
            <div
                class="flex-1 bg-white rounded-[2.5rem] shadow-[0_4px_25px_rgba(22,163,74,0.03)] border border-green-50 flex flex-col items-center justify-center h-full text-center p-12">
                <div class="w-32 h-32 rounded-full bg-gray-50 flex items-center justify-center mb-6">
                    <span class="material-symbols-outlined text-gray-300 text-[80px]">location_off</span>
                </div>
                <h2 class="text-2xl font-black text-gray-900 mb-2">Tidak Ada Tiket Aktif Hari Ini</h2>
                <p class="text-gray-500 font-medium max-w-sm mb-6">Anda tidak memiliki janji temu hari ini yang
                    memerlukan check-in.</p>
                <a href="{{ route('pasien.book-appointment') }}"
                    class="bg-[#16a34a] text-white px-8 py-3.5 rounded-full font-bold text-sm hover:bg-[#15803d] transition shadow-lg shadow-green-500/30">
                    Buat Janji Temu
                </a>
            </div>
        @else
            {{-- LEFT COLUMN --}}
            <div class="flex-1 flex flex-col gap-6 h-full overflow-y-auto pr-2 custom-scrollbar">

                {{-- Ticket Selector --}}
                @if ($allTickets->count() > 1)
                    <div class="flex gap-3 overflow-x-auto pb-2 custom-scrollbar shrink-0">
                        @foreach ($allTickets as $ticket)
                            <a href="?ticket_id={{ $ticket->id }}"
                                class="flex items-center gap-3 bg-white p-3 pr-5 rounded-2xl border-2 transition whitespace-nowrap {{ $activeTicket->id == $ticket->id ? 'border-[#16a34a] shadow-md ring-1 ring-green-50' : 'border-green-50/50 hover:border-green-200 opacity-80 hover:opacity-100' }}">
                                <div
                                    class="w-10 h-10 rounded-xl {{ \Carbon\Carbon::parse($ticket->tanggal)->isToday() ? 'bg-[#dcfce7] text-[#16a34a]' : 'bg-gray-100 text-gray-500' }} flex flex-col items-center justify-center shrink-0 leading-none">
                                    <span
                                        class="text-[9px] font-black tracking-widest uppercase mb-0.5">{{ \Carbon\Carbon::parse($ticket->tanggal)->format('M') }}</span>
                                    <span
                                        class="text-[14px] font-black">{{ \Carbon\Carbon::parse($ticket->tanggal)->format('d') }}</span>
                                </div>
                                <div>
                                    <p class="text-[13px] font-black text-gray-900">
                                        {{ explode(' ', $ticket->poli->nama_poli)[0] }}</p>
                                    <p class="text-[10px] font-bold text-gray-500 uppercase">{{ $ticket->nomor_antrian }}
                                    </p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif

                {{-- Ticket Info Card --}}
                <div
                    class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100 flex flex-col relative overflow-hidden shrink-0">
                    @if (\Carbon\Carbon::parse($activeTicket->tanggal)->isToday())
                        <div
                            class="absolute top-6 right-6 bg-[#dcfce7] text-[#16a34a] text-[10px] font-black tracking-widest px-3 py-1 rounded-full uppercase">
                            HARI INI
                        </div>
                    @else
                        <div
                            class="absolute top-6 right-6 bg-blue-100 text-blue-600 text-[10px] font-black tracking-widest px-3 py-1 rounded-full uppercase">
                            {{ \Carbon\Carbon::parse($activeTicket->tanggal)->format('d M') }}
                        </div>
                    @endif

                    <div class="flex items-start gap-4 mb-8">
                        <div
                            class="w-14 h-14 rounded-xl bg-green-50 border border-green-100 text-[#16a34a] flex items-center justify-center shrink-0">
                            <i class="{{ $activeTicket->poli->icon ?? 'fa-solid fa-stethoscope' }} text-2xl"></i>
                        </div>
                        <div>
                            <h2 class="text-xl font-black text-gray-900 mb-1">{{ $activeTicket->poli->nama_poli }}</h2>
                            <p class="text-xs font-bold text-gray-500 flex items-center gap-1">
                                <span class="material-symbols-outlined text-[14px]">person</span>
                                Dr. {{ $activeTicket->jadwalDokter->dokter->name ?? 'Belum ditentukan' }}
                            </p>
                        </div>
                    </div>

                    <div class="flex gap-12 mb-6 ml-[72px]">
                        <div>
                            <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Jam</p>
                            <p class="text-sm font-black text-gray-900">
                                {{ $activeTicket->jadwalDokter ? \Carbon\Carbon::parse($activeTicket->jadwalDokter->jam_mulai)->format('H:i') : 'Antrian' }}
                            </p>
                        </div>
                        <div class="h-8 w-px bg-gray-200"></div>
                        <div>
                            <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Ruang</p>
                            <p class="text-sm font-black text-gray-900">Studio {{ $activeTicket->poli->kode_poli ?? '1A' }}
                            </p>
                        </div>
                    </div>

                    <div class="mt-2 pt-6 border-t border-gray-100 flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            @if ($activeTicket->status == 'check_in')
                                <div class="w-2.5 h-2.5 bg-green-500 rounded-full animate-pulse"></div>
                                <span class="text-xs font-black text-green-600">Status: Sudah Check-in</span>
                            @elseif (in_array($activeTicket->status, ['dipanggil', 'dipanggil_dokter', 'dilayani', 'siap_pemeriksaan']))
                                <div class="w-2.5 h-2.5 bg-[#16a34a] rounded-full animate-pulse"></div>
                                <span class="text-xs font-black text-[#16a34a]">Status: {{ $activeTicket->status == 'dilayani' ? 'Sedang Dilayani' : 'Sedang Dipanggil' }}</span>
                            @else
                                <div class="w-2.5 h-2.5 bg-amber-400 rounded-full animate-pulse"></div>
                                <span class="text-xs font-black text-amber-600">Status: Menunggu Kedatangan</span>
                            @endif
                        </div>
                        @if ($activeTicket->status == 'menunggu')
                            <p class="text-[11px] font-medium text-gray-400 italic">Silakan check-in setelah Anda tiba di
                                lokasi.</p>
                        @endif
                    </div>
                </div>

                {{-- Check-in Action Card --}}
                <div
                    class="bg-white rounded-[2.5rem] shadow-[0_4px_25px_rgba(22,163,74,0.03)] border border-green-50 p-10 flex flex-col items-center justify-center text-center flex-1 relative overflow-hidden">

                    @if ($activeTicket->status == 'check_in')
                        {{-- Checked in state --}}
                        <div
                            class="w-24 h-24 rounded-full bg-green-50 text-green-500 border border-green-100 flex items-center justify-center mb-6 ring-[12px] ring-green-50/50">
                            <span class="material-symbols-outlined text-[48px]">where_to_vote</span>
                        </div>
                        <h3 class="text-2xl font-black text-gray-900 mb-2">Anda sudah check-in!</h3>
                        <p class="text-gray-500 font-medium mb-8 max-w-[280px]">Silakan menunggu dengan nyaman di area yang
                            telah ditentukan. Dokter akan memanggil nomor antrian Anda sebentar lagi.</p>
                        <p class="text-xs font-bold text-gray-400 border border-gray-100 px-4 py-2 rounded-full">Antrian
                            Anda:
                            <span class="text-green-600">{{ $activeTicket->nomor_antrian }}</span></p>
                    @elseif (in_array($activeTicket->status, ['dipanggil', 'dipanggil_dokter', 'dilayani', 'siap_pemeriksaan']))
                        {{-- Called / Being served state --}}
                        <div
                            class="w-24 h-24 rounded-full bg-[#dcfce7] text-[#16a34a] flex items-center justify-center mb-6 border-4 border-white shadow-[0_0_0_8px_rgba(22,163,74,0.05)]">
                            <span class="material-symbols-outlined text-[48px]">campaign</span>
                        </div>

                        @if ($activeTicket->status == 'dilayani')
                            <h3 class="text-2xl font-black text-gray-900 mb-2">Anda sedang dilayani!</h3>
                            <p class="text-gray-500 font-medium mb-8 max-w-[280px]">Dokter sedang memeriksa Anda. Mohon
                                ikuti arahan petugas medis.</p>
                        @else
                            <h3 class="text-2xl font-black text-gray-900 mb-2">Giliran Anda sudah dipanggil!</h3>
                            <p class="text-gray-500 font-medium mb-8 max-w-[280px]">Silakan menuju ruang poli
                                {{ $activeTicket->poli->nama_poli }} dan tunggu instruksi dokter.</p>
                        @endif
                        <p class="text-xs font-bold text-gray-400 border border-gray-100 px-4 py-2 rounded-full">Antrian
                            Anda:
                            <span class="text-[#16a34a]">{{ $activeTicket->nomor_antrian }}</span></p>
                    @else
                        {{-- Default Waiting State --}}
                        <div
                            class="w-24 h-24 rounded-full bg-[#dcfce7] text-[#15803d] flex items-center justify-center mb-6 border-4 border-white shadow-[0_0_0_8px_rgba(22,163,74,0.05)]">
                            <span class="material-symbols-outlined text-[48px]">location_on</span>
                        </div>

                        <h3 class="text-2xl font-black text-gray-900 mb-2">Konfirmasi Kehadiran Anda</h3>

                        @if (!\Carbon\Carbon::parse($activeTicket->tanggal)->isToday())
                            <p class="text-gray-500 font-medium mb-8 max-w-[280px]">Jadwal kunjungan Anda bukan hari ini
                                melainkan pada <span
                                    class="font-black text-[#16a34a]">{{ \Carbon\Carbon::parse($activeTicket->tanggal)->format('d M Y') }}</span>.
                                Check-in hanya dapat dilakukan pada hari H.</p>
                            <button disabled
                                class="w-full max-w-[320px] bg-gray-100 text-gray-400 py-4 rounded-full font-black text-[15px] flex items-center justify-center gap-2 cursor-not-allowed">
                                <span class="material-symbols-outlined">event_upcoming</span> Check-in Belum Tersedia
                            </button>
                        @else
                            <div id="location-status"
                                class="text-gray-500 font-medium mb-8 max-w-[320px] flex flex-col items-center gap-2">
                                <span id="location-spinner"
                                    class="material-symbols-outlined text-[22px] text-[#16a34a] animate-spin">progress_activity</span>
                                <span id="location-text">Memeriksa lokasi Anda...</span>
                            </div>
                            <form action="{{ route('pasien.checkin') }}" method="POST" class="w-full max-w-[320px]">
                                @csrf
                                <input type="hidden" name="antrian_id" value="{{ $activeTicket->id }}">
                                <input type="hidden" name="latitude" id="checkin-lat">
                                <input type="hidden" name="longitude" id="checkin-lng">
                                <button type="submit" id="checkin-btn" disabled
                                    class="w-full bg-gradient-to-r from-[#15803d] to-[#16a34a] hover:from-[#15803d] hover:to-[#15803d] text-white py-4 rounded-full font-black text-[15px] shadow-lg shadow-green-900/20 flex items-center justify-center gap-2 transition transform hover:scale-[1.02] disabled:opacity-40 disabled:cursor-not-allowed disabled:hover:scale-100 disabled:shadow-none">
                                    <span class="material-symbols-outlined">check_circle</span>
                                    <span id="checkin-btn-text">Check-in Sekarang</span>
                                </button>
                            </form>
                        @endif
                    @endif

                </div>

            </div>


        @endif
    </div>

    @push('styles')
        <style>
            .custom-scrollbar::-webkit-scrollbar {
                width: 4px;
            }

            .custom-scrollbar::-webkit-scrollbar-track {
                background: transparent;
            }

            .custom-scrollbar::-webkit-scrollbar-thumb {
                background: #e0e0e0;
                border-radius: 99px;
            }

            .custom-scrollbar:hover::-webkit-scrollbar-thumb {
                background: #bdbdbd;
            }
        </style>
    @endpush

    @push('scripts')
        <script>
            const checkinLocation = @json($checkinLocation);
            const latInput = document.getElementById('checkin-lat');
            const lngInput = document.getElementById('checkin-lng');
            const checkinBtn = document.getElementById('checkin-btn');
            const btnText = document.getElementById('checkin-btn-text');
            const locText = document.getElementById('location-text');
            const locSpinner = document.getElementById('location-spinner');

            const EARTH_RADIUS_M = 6371000;

            function distanceMeters(lat1, lng1, lat2, lng2) {
                const dLat = (lat2 - lat1) * Math.PI / 180;
                const dLng = (lng2 - lng1) * Math.PI / 180;
                const a = Math.sin(dLat / 2) ** 2 +
                    Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) * Math.sin(dLng / 2) ** 2;
                return EARTH_RADIUS_M * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
            }

            function setStatus(text, ok) {
                locText.textContent = text;
                locText.classList.remove('text-green-600', 'text-red-500');
                if (ok === true) locText.classList.add('text-green-600');
                if (ok === false) locText.classList.add('text-red-500');
                if (locSpinner) locSpinner.style.display = 'none';
            }

            function enableCheckin() {
                checkinBtn.disabled = false;
                btnText.textContent = 'Check-in Sekarang';
            }

            if (checkinBtn) {
                const lat = parseFloat(checkinLocation.lat);
                const lng = parseFloat(checkinLocation.lng);
                const radius = parseFloat(checkinLocation.radius);

                if (!lat || !lng || !radius) {
                    setStatus('Check-in tersedia tanpa verifikasi lokasi.', true);
                    enableCheckin();
                } else if (!navigator.geolocation) {
                    setStatus('Perangkat Anda tidak mendukung geolokasi.', false);
                } else {
                    navigator.geolocation.getCurrentPosition(
                        (pos) => {
                            const userLat = pos.coords.latitude;
                            const userLng = pos.coords.longitude;
                            latInput.value = userLat;
                            lngInput.value = userLng;

                            const dist = distanceMeters(userLat, userLng, lat, lng);
                            if (dist <= radius) {
                                setStatus('Lokasi terverifikasi. Anda berada di area Puskesmas.', true);
                                enableCheckin();
                            } else {
                                setStatus('Anda berada ' + Math.round(dist) +
                                    ' m dari Puskesmas. Check-in hanya bisa dilakukan di dalam area Puskesmas (radius ' +
                                    Math.round(radius) + ' m).', false);
                            }
                        },
                        (err) => {
                            setStatus('Lokasi tidak dapat diakses. Mohon izinkan akses lokasi, lalu muat ulang halaman.', false);
                        }, {
                            enableHighAccuracy: true,
                            timeout: 10000,
                            maximumAge: 30000
                        }
                    );
                }
            }
        </script>
    @endpush

@endsection
