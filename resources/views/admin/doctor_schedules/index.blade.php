@extends('layouts.admin')

@section('title', 'Jadwal Dokter')
@section('page-title', 'Jadwal Dokter')

@section('content')
<div class="bg-white rounded-2xl p-6 shadow-sm border border-green-50">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-xl font-black text-gray-900">Kelola Jadwal</h2>
            <p class="text-xs font-medium text-gray-500">Ubah, tambah, atau hapus jam kerja dokter</p>
        </div>
        <button class="bg-[#16a34a] text-white px-4 py-2 rounded-full text-xs font-bold flex items-center gap-1 hover:bg-[#16a34a] transition shadow-sm">
            <span class="material-symbols-outlined text-sm">add_circle</span> Tambah Jadwal
        </button>
    </div>

    <div class="flex flex-col items-center justify-center py-16 text-center border-2 border-dashed border-gray-200 rounded-xl">
        <span class="material-symbols-outlined text-5xl text-gray-300 mb-3">calendar_month</span>
        <h3 class="text-base font-bold text-gray-900">Belum Ada Jadwal</h3>
        <p class="text-xs text-gray-500 mt-1 max-w-sm">Saat ini belum ada jadwal dokter yang aktif. Klik tombol di atas untuk membuat jadwal.</p>
    </div>
</div>
@endsection
