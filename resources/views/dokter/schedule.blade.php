@extends('layouts.dokter')

@section('title', 'Jadwal Praktik')

@section('content')
<div class="max-w-[1200px] mx-auto flex flex-col gap-6">

    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-black text-gray-900">Jadwal Praktik Saya</h2>
            <p class="text-sm text-gray-500 mt-1">Kelola jadwal praktik Anda di setiap poli.</p>
        </div>
    </div>

    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl text-sm font-medium flex items-center gap-2">
            <span class="material-symbols-outlined text-green-500 text-[18px]">check_circle</span>
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm font-medium flex items-center gap-2">
            <span class="material-symbols-outlined text-red-500 text-[18px]">error</span>
            {{ session('error') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Left: Add Schedule Form --}}
        <div class="lg:col-span-1">
            <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100">
                <h3 class="text-lg font-black text-gray-900 mb-4 flex items-center gap-2">
                    <span class="material-symbols-outlined text-[#16a34a]">add_circle</span>
                    Tambah Jadwal
                </h3>
                
                <form action="{{ route('dokter.schedules.store') }}" method="POST" class="space-y-4">
                    @csrf
                    
                    {{-- Poli --}}
                    <div>
                        <label class="text-[10px] font-black tracking-widest text-[#16a34a] uppercase mb-1.5 block">Poli</label>
                        <select name="poli_id" required class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 text-sm font-bold text-gray-800 focus:outline-none focus:ring-2 focus:ring-green-200 focus:border-green-400">
                            <option value="">Pilih Poli</option>
                            @foreach($polis as $poli)
                                <option value="{{ $poli->id }}">{{ $poli->nama_poli }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Hari --}}
                    <div>
                        <label class="text-[10px] font-black tracking-widest text-[#16a34a] uppercase mb-1.5 block">Hari</label>
                        <select name="hari" required class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 text-sm font-bold text-gray-800 focus:outline-none focus:ring-2 focus:ring-green-200 focus:border-green-400">
                            <option value="senin">Senin</option>
                            <option value="selasa">Selasa</option>
                            <option value="rabu">Rabu</option>
                            <option value="kamis">Kamis</option>
                            <option value="jumat">Jumat</option>
                            <option value="sabtu">Sabtu</option>
                            <option value="minggu">Minggu</option>
                        </select>
                    </div>

                    {{-- Jam --}}
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="text-[10px] font-black tracking-widest text-[#16a34a] uppercase mb-1.5 block">Jam Mulai</label>
                            <input type="time" name="jam_mulai" required value="08:00" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 text-sm font-bold text-gray-800 focus:outline-none focus:ring-2 focus:ring-green-200 focus:border-green-400">
                        </div>
                        <div>
                            <label class="text-[10px] font-black tracking-widest text-[#16a34a] uppercase mb-1.5 block">Jam Selesai</label>
                            <input type="time" name="jam_selesai" required value="12:00" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 text-sm font-bold text-gray-800 focus:outline-none focus:ring-2 focus:ring-green-200 focus:border-green-400">
                        </div>
                    </div>

                    {{-- Kuota --}}
                    <div>
                        <label class="text-[10px] font-black tracking-widest text-[#16a34a] uppercase mb-1.5 block">Kuota Pasien</label>
                        <input type="number" name="kuota" value="20" min="1" max="100" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 text-sm font-bold text-gray-800 focus:outline-none focus:ring-2 focus:ring-green-200 focus:border-green-400">
                    </div>

                    <button type="submit" class="w-full bg-[#16a34a] text-white py-3 rounded-xl text-sm font-bold hover:bg-[#15803d] transition shadow-md flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-[18px]">add</span> Tambah Jadwal
                    </button>
                </form>
            </div>
        </div>

        {{-- Right: Schedule List --}}
        <div class="lg:col-span-2">
            <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100">
                <h3 class="text-lg font-black text-gray-900 mb-4 flex items-center gap-2">
                    <span class="material-symbols-outlined text-[#16a34a]">calendar_month</span>
                    Daftar Jadwal
                </h3>

                @if($schedules->isEmpty())
                    <div class="text-center py-12">
                        <span class="material-symbols-outlined text-5xl text-gray-300 mb-3">event_busy</span>
                        <p class="text-sm font-bold text-gray-400">Belum ada jadwal praktik</p>
                        <p class="text-xs text-gray-400 mt-1">Tambahkan jadwal menggunakan form di sebelah kiri</p>
                    </div>
                @else
                    <div class="space-y-3">
                        @foreach($schedules as $schedule)
                            <div class="flex items-center justify-between p-4 rounded-xl border {{ $schedule->is_active ? 'border-green-200 bg-green-50/50' : 'border-gray-200 bg-gray-50 opacity-60' }}">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-xl {{ $schedule->is_active ? 'bg-[#dcfce7] text-[#16a34a]' : 'bg-gray-200 text-gray-500' }} flex items-center justify-center shrink-0">
                                        <span class="material-symbols-outlined text-xl">schedule</span>
                                    </div>
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <p class="text-sm font-black text-gray-900 capitalize">{{ $schedule->hari }}</p>
                                            @if(!$schedule->is_active)
                                                <span class="px-2 py-0.5 bg-gray-200 text-gray-600 rounded-full text-[8px] font-black uppercase">Nonaktif</span>
                                            @endif
                                        </div>
                                        <p class="text-xs text-gray-500 mt-0.5">
                                            {{ $schedule->jam_mulai }} - {{ $schedule->jam_selesai }} • 
                                            <span class="font-bold">{{ $schedule->poli->nama_poli ?? '-' }}</span>
                                        </p>
                                        <p class="text-[10px] text-gray-400 mt-0.5">Kuota: {{ $schedule->kuota }} pasien</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2">
                                    <form action="{{ route('dokter.schedules.toggle', $schedule->id) }}" method="POST" class="m-0">
                                        @csrf
                                        <button type="submit" class="px-3 py-1.5 rounded-lg text-[10px] font-bold {{ $schedule->is_active ? 'bg-amber-100 text-amber-700 hover:bg-amber-200' : 'bg-green-100 text-green-700 hover:bg-green-200' }} transition">
                                            {{ $schedule->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                    <form action="{{ route('dokter.schedules.delete', $schedule->id) }}" method="POST" class="m-0" id="delete-schedule-{{ $schedule->id }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" onclick="confirmDeleteSchedule('delete-schedule-{{ $schedule->id }}')" class="px-3 py-1.5 rounded-lg text-[10px] font-bold bg-red-100 text-red-700 hover:bg-red-200 transition">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function confirmDeleteSchedule(formId) {
        Swal.fire({
            title: 'Hapus Jadwal',
            text: 'Apakah Anda yakin ingin menghapus jadwal ini?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal',
            customClass: { popup: 'rounded-3xl', confirmButton: 'rounded-full px-6 py-2.5 font-bold', cancelButton: 'rounded-full px-6 py-2.5 font-bold' }
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById(formId).submit();
            }
        });
    }
</script>
@endpush
@endsection
