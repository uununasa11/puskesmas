@extends('layouts.apoteker')
@section('title', 'Resep Masuk')

@section('content')
<div class="flex gap-6 h-full">
    {{-- LEFT: LIST --}}
    <div class="w-[380px] shrink-0 flex flex-col gap-4">
        {{-- Header --}}
        <div class="flex items-start justify-between">
            <div>
                <h2 class="text-2xl font-black text-gray-900">Resep Masuk</h2>
                <p class="text-xs text-gray-400 font-medium mt-0.5">Kelola dan proses permintaan obat aktif.</p>
            </div>
        </div>

        {{-- Search --}}
        <form method="GET" action="{{ route('apoteker.incoming') }}" class="relative">
            <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-gray-300 text-[18px]">search</span>
            <input type="text" name="search" value="{{ $search }}" placeholder="Cari Pasien..."
                   class="w-full pl-11 pr-4 py-3 bg-white border border-gray-100 rounded-2xl text-xs font-medium focus:ring-2 focus:ring-green-200 focus:border-green-300 outline-none shadow-sm">
        </form>

        @if(session('success'))
        <div class="bg-green-50 border border-green-100 text-green-600 px-4 py-3 rounded-2xl text-xs font-bold flex items-center gap-2">
            <span class="material-symbols-outlined text-[16px]">check_circle</span>{{ session('success') }}
        </div>
        @endif

        {{-- Incoming List --}}
        <div class="flex flex-col gap-2 overflow-y-auto flex-1 pr-1">
            @forelse($incoming as $r)
            @php
                $isSelected = $selectedResep && $selectedResep->id === $r->id;
                $initials = strtoupper(substr($r->pasien->name ?? 'P', 0, 2));
                $statusColor = match($r->status) {
                    'pending'    => 'bg-orange-100 text-orange-600',
                    'diproses'   => 'bg-blue-100 text-blue-600',
                    default      => 'bg-green-100 text-green-600'
                };
                $statusLabel = match($r->status) {
                    'pending'    => 'MENUNGGU',
                    'diproses'   => 'DIPROSES',
                    default      => 'SIAP'
                };
            @endphp
            <a href="{{ route('apoteker.incoming', ['selected' => $r->id, 'search' => $search]) }}"
               class="flex items-center gap-4 p-4 bg-white rounded-2xl border {{ $isSelected ? 'border-green-300 shadow-lg shadow-green-100' : 'border-green-100' }} hover:border-green-200 transition group cursor-pointer">
                <div class="w-10 h-10 rounded-full bg-green-100 text-green-600 font-black text-sm flex items-center justify-center shrink-0">
                    {{ $initials }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="font-black text-gray-900 text-sm truncate">{{ $r->pasien->name ?? 'Tidak Dikenal' }}</p>
                    <p class="text-[10px] text-gray-400 font-medium truncate">{{ $r->dokter->name ?? '-' }} &bull; {{ $r->antrian->poli->nama_poli ?? 'Umum' }}</p>
                </div>
                <div class="flex flex-col items-end gap-2 shrink-0">
                    <span class="text-[10px] font-bold text-gray-400">{{ $r->created_at->format('h:i A') }}</span>
                    <span class="px-2 py-0.5 {{ $statusColor }} rounded-full text-[9px] font-black uppercase tracking-widest">{{ $statusLabel }}</span>
                </div>
                <span class="material-symbols-outlined text-gray-200 group-hover:text-green-400 transition text-[20px]">chevron_right</span>
            </a>
            @empty
            <div class="flex flex-col items-center justify-center py-16 text-center">
                <span class="material-symbols-outlined text-5xl text-gray-200 mb-3">inbox</span>
                <p class="text-sm font-bold text-gray-400">Tidak ada resep masuk</p>
            </div>
            @endforelse
        </div>
    </div>

    {{-- RIGHT: DETAIL PANEL --}}
    <div class="flex-1 animate-fadein">
        @if($selectedResep)
        @php
            $patient = $selectedResep->pasien;
            $initials = strtoupper(substr($patient->name ?? 'P', 0, 2));
        @endphp
        <div class="bg-white rounded-[2rem] shadow-sm border border-green-50 h-full flex flex-col overflow-hidden">

            {{-- Header --}}
            <div class="p-6 border-b border-green-50 flex items-center justify-between">
                <h3 class="text-lg font-black text-gray-900">Detail Resep</h3>
                <span class="bg-green-50 text-[#16a34a] px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest border border-green-100">
                    ID: #{{ $selectedResep->nomor_resep ?? 'DRAFT-' . $selectedResep->id }}
                </span>
            </div>

            <div class="flex-1 overflow-y-auto p-6 flex flex-col gap-6">

                {{-- Patient Card --}}
                <div class="flex items-center gap-4 p-4 bg-green-50/40 rounded-2xl border border-green-100">
                    <div class="w-12 h-12 rounded-full bg-[#16a34a] text-white font-black text-lg flex items-center justify-center shrink-0">
                        {{ $initials }}
                    </div>
                    <div>
                        <p class="font-black text-gray-900 text-base">{{ $patient->name ?? 'Tidak Dikenal' }}</p>
                        <p class="text-[10px] text-gray-400 font-medium">
                            Poli: {{ $selectedResep->antrian->poli->nama_poli ?? '-' }}
                            &bull; Dr. {{ $selectedResep->dokter->name ?? '-' }}
                        </p>
                    </div>
                </div>

                {{-- Diagnosa --}}
                @if($selectedResep->diagnosa)
                <div>
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Diagnosa</p>
                    <p class="text-sm text-gray-700 font-medium bg-gray-50 rounded-xl px-4 py-3">{{ $selectedResep->diagnosa }}</p>
                </div>
                @endif

                {{-- Medicines --}}
                <div>
                    <div class="flex items-center gap-2 mb-3">
                        <span class="material-symbols-outlined text-[#16a34a] text-[18px]">medication</span>
                        <p class="text-[10px] font-black text-gray-900 uppercase tracking-widest">Obat-obatan</p>
                    </div>
                    <div class="flex flex-col gap-2">
                        @foreach($selectedResep->detailResep as $item)
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-xl border border-green-100">
                            <div>
                                <p class="text-sm font-black text-[#16a34a]">{{ $item->nama_obat }}</p>
                                <p class="text-[10px] text-gray-400 font-medium">
                                    Instruksi: {{ $item->aturan_pakai }}
                                    @if($item->keterangan) &bull; {{ $item->keterangan }}@endif
                                </p>
                            </div>
                            <span class="text-[10px] font-black text-gray-500 bg-white px-2 py-1 rounded-lg border">Jml: {{ $item->jumlah }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>

                {{-- Catatan Apoteker --}}
                <form action="{{ route('apoteker.resep.catatan', $selectedResep->id) }}" method="POST">
                    @csrf
                    <div class="flex items-center gap-2 mb-3">
                        <span class="material-symbols-outlined text-[18px] text-gray-400">edit_note</span>
                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Catatan Apoteker</p>
                    </div>
                    <textarea name="catatan_apoteker" rows="3" placeholder="Tambahkan catatan untuk asisten atau pasien..."
                              class="w-full bg-gray-50 border border-gray-100 rounded-xl px-4 py-3 text-xs font-medium focus:ring-2 focus:ring-green-200 focus:border-green-300 outline-none resize-none">{{ $selectedResep->catatan_apoteker }}</textarea>
                    <button type="submit" class="mt-2 text-[10px] font-black text-[#16a34a] hover:underline">Simpan Catatan</button>
                </form>
            </div>

            {{-- Actions --}}
            <div class="p-6 border-t border-green-50 flex gap-3">
                @if($selectedResep->status === 'pending')
                <form action="{{ route('apoteker.resep.hold', $selectedResep->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="flex-1 border-2 border-green-200 text-green-700 py-3 px-6 rounded-2xl text-xs font-black uppercase tracking-widest hover:border-green-300 transition">
                        Tahan Tiket
                    </button>
                </form>
                <form action="{{ route('apoteker.resep.start', $selectedResep->id) }}" method="POST" class="flex-1">
                    @csrf
                    <button type="submit" class="w-full bg-[#16a34a] text-white py-3 px-6 rounded-2xl text-xs font-black uppercase tracking-widest shadow-lg shadow-green-200 hover:bg-[#15803d] transition">
                        Mulai Proses
                    </button>
                </form>
                @elseif($selectedResep->status === 'diproses')
                <a href="{{ route('apoteker.in-process', ['selected' => $selectedResep->id]) }}"
                   class="flex-1 bg-blue-500 text-white py-3 px-6 rounded-2xl text-xs font-black uppercase tracking-widest text-center hover:bg-blue-600 transition">
                    Lihat In Process
                </a>
                @endif
            </div>
        </div>
        @else
        <div class="h-full flex flex-col items-center justify-center text-center bg-white rounded-[2rem] border border-dashed border-green-100">
            <span class="material-symbols-outlined text-6xl text-green-100 mb-4">prescriptions</span>
            <p class="text-sm font-black text-gray-400">Pilih resep untuk lihat detail</p>
        </div>
        @endif
    </div>
</div>
@endsection
