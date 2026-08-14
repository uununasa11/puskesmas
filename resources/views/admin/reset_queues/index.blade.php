@extends('layouts.admin')

@section('title', 'Reset Antrian')
@section('page-title', 'Reset Antrian')

@section('content')
<div class="bg-white rounded-2xl p-6 shadow-sm border border-green-50 max-w-2xl mx-auto mt-8">
    <div class="flex flex-col items-center justify-center text-center">
        <div class="w-20 h-20 bg-red-50 rounded-full flex items-center justify-center mb-6">
            <span class="material-symbols-outlined text-4xl text-red-500">history</span>
        </div>
        <h2 class="text-2xl font-black text-gray-900 mb-2">Reset Antrian Harian</h2>
        <p class="text-sm font-medium text-gray-500 mb-8 max-w-md">Peringatan: Tindakan ini akan menghapus seluruh pasien aktif dan menunggu dari antrian hari ini di semua poli. Tindakan ini tidak dapat dibatalkan.</p>
        
        <form action="{{ route('admin.reset-queues.store') }}" method="POST" onsubmit="return confirm('Yakin ingin mereset seluruh antrian aktif hari ini? Tindakan ini tidak dapat dibatalkan.')">
            @csrf
            <div class="flex gap-4">
                <a href="{{ route('admin.dashboard') }}" class="bg-gray-100 text-gray-700 px-6 py-3 rounded-full text-sm font-bold hover:bg-gray-200 transition">
                    Batal
                </a>
                <button type="submit" class="bg-red-500 text-white px-6 py-3 rounded-full text-sm font-bold flex items-center gap-2 hover:bg-red-600 transition shadow-md">
                    <span class="material-symbols-outlined text-sm">warning</span> Konfirmasi Reset
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
