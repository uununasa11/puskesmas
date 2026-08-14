@extends('layouts.admin')

@section('title', 'Kelola Tips Kesehatan')

@section('content')
<div class="px-4 sm:px-6 lg:px-8 py-8">
    <div class="sm:flex sm:items-center justify-between mb-8">
        <div class="sm:flex-auto">
            <h1 class="text-2xl font-black text-gray-900">Manajemen Tips Kesehatan</h1>
            <p class="mt-2 text-sm text-gray-700">Kelola tips dan saran kesehatan yang ditampilkan di dashboard pasien.</p>
        </div>
        <div class="mt-4 sm:mt-0 sm:ml-16 sm:flex-none">
            <button onclick="openModal('addModal')" class="inline-flex items-center justify-center rounded-full bg-[#16a34a] px-6 py-3 text-sm font-bold text-white shadow-md hover:bg-[#15803d] transition">
                <span class="material-symbols-outlined mr-2">add</span> Tambah Tips Baru
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($tips as $tip)
        <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden flex flex-col hover:shadow-md transition">
            <div class="p-6">
                <div class="flex justify-between items-start mb-4">
                    <span class="bg-[#dcfce7] text-[#16a34a] text-[10px] font-black px-3 py-1 rounded-full uppercase tracking-wider">
                        {{ $tip->category }}
                    </span>
                    <div class="flex gap-2">
                        <button onclick="editTip(@json($tip))" class="text-blue-500 hover:bg-blue-50 p-2 rounded-full transition">
                            <span class="material-symbols-outlined text-[20px]">edit</span>
                        </button>
                        <form action="{{ route('admin.health-tips.destroy', $tip) }}" method="POST" onsubmit="return confirm('Hapus tips ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-500 hover:bg-red-50 p-2 rounded-full transition">
                                <span class="material-symbols-outlined text-[20px]">delete</span>
                            </button>
                        </form>
                    </div>
                </div>
                
                <h3 class="mt-4 text-base font-black text-gray-900 leading-snug">{{ $tip->tip }}</h3>
                <p class="mt-2 text-sm text-gray-500 line-clamp-3 leading-relaxed">{{ $tip->content }}</p>
            </div>
            
            <div class="mt-auto px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-between items-center">
                <form action="{{ route('admin.health-tips.toggle', $tip) }}" method="POST">
                    @csrf
                    <button type="submit" class="flex items-center gap-2">
                        <div class="w-10 h-5 rounded-full relative transition {{ $tip->is_active ? 'bg-green-500' : 'bg-gray-300' }}">
                            <div class="absolute top-1 left-1 w-3 h-3 bg-white rounded-full transition-transform {{ $tip->is_active ? 'translate-x-5' : '' }}"></div>
                        </div>
                        <span class="text-[11px] font-bold text-gray-500">{{ $tip->is_active ? 'Aktif' : 'Draft' }}</span>
                    </button>
                </form>
                <div class="text-[10px] font-bold text-gray-400">Urutan: {{ $tip->order }}</div>
            </div>
        </div>
        @endforeach
    </div>
</div>

{{-- Add Modal --}}
<div id="addModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-[2rem] w-full max-w-lg overflow-hidden animate-in fade-in zoom-in duration-200">
        <div class="p-8 border-b border-gray-100 flex justify-between items-center">
            <h3 class="text-xl font-black text-gray-900">Tambah Tips Kesehatan Baru</h3>
            <button onclick="closeModal('addModal')" class="text-gray-400 hover:text-gray-600">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <form action="{{ route('admin.health-tips.store') }}" method="POST" class="p-8 space-y-5">
            @csrf
            <div>
                <label class="block text-xs font-black text-gray-500 uppercase tracking-widest mb-2">Kategori</label>
                <input type="text" name="category" required class="w-full bg-gray-50 border border-gray-100 rounded-2xl px-5 py-3.5 text-sm focus:ring-2 focus:ring-green-500/20 outline-none transition" placeholder="mis. Kesehatan Mental">
                <input type="hidden" name="icon" value="lightbulb">
            </div>
            <div>
                <label class="block text-xs font-black text-gray-500 uppercase tracking-widest mb-2">Tips Utama (Singkat)</label>
                <input type="text" name="tip" required class="w-full bg-gray-50 border border-gray-100 rounded-2xl px-5 py-3.5 text-sm focus:ring-2 focus:ring-green-500/20 outline-none transition" placeholder="mis. Coba tarik napas penuh selama 5 menit">
            </div>
            <div>
                <label class="block text-xs font-black text-gray-500 uppercase tracking-widest mb-2">Isi Lengkap / Penjelasan</label>
                <textarea name="content" rows="4" class="w-full bg-gray-50 border border-gray-100 rounded-2xl px-5 py-3.5 text-sm focus:ring-2 focus:ring-green-500/20 outline-none transition resize-none"></textarea>
            </div>
            <button type="submit" class="w-full bg-[#16a34a] text-white py-4 rounded-2xl font-black shadow-lg shadow-green-500/20 hover:bg-[#15803d] transition">Simpan Tips Kesehatan</button>
        </form>
    </div>
</div>

{{-- Edit Modal --}}
<div id="editModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-[2rem] w-full max-w-lg overflow-hidden">
        <div class="p-8 border-b border-gray-100 flex justify-between items-center">
            <h3 class="text-xl font-black text-gray-900">Ubah Tips Kesehatan</h3>
            <button onclick="closeModal('editModal')" class="text-gray-400 hover:text-gray-600">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <form id="editForm" method="POST" class="p-8 space-y-5">
            @csrf @method('PUT')
            <div>
                <label class="block text-xs font-black text-gray-500 uppercase tracking-widest mb-2">Kategori</label>
                <input type="text" name="category" id="edit_category" required class="w-full bg-gray-50 border border-gray-100 rounded-2xl px-5 py-3.5 text-sm focus:ring-2 focus:ring-green-500/20 transition outline-none">
            </div>
            <div>
                <label class="block text-xs font-black text-gray-500 uppercase tracking-widest mb-2">Tips Utama</label>
                <input type="text" name="tip" id="edit_tip" required class="w-full bg-gray-50 border border-gray-100 rounded-2xl px-5 py-3.5 text-sm focus:ring-2 focus:ring-green-500/20 transition outline-none">
            </div>
            <div>
                <label class="block text-xs font-black text-gray-500 uppercase tracking-widest mb-2">Isi Lengkap</label>
                <textarea name="content" id="edit_content" rows="4" class="w-full bg-gray-50 border border-gray-100 rounded-2xl px-5 py-3.5 text-sm focus:ring-2 focus:ring-green-500/20 transition outline-none resize-none"></textarea>
            </div>
            <button type="submit" class="w-full bg-gray-900 text-white py-4 rounded-2xl font-black hover:bg-gray-800 transition">Perbarui Tips Kesehatan</button>
        </form>
    </div>
</div>

<script>
    function openModal(id) { document.getElementById(id).classList.remove('hidden'); }
    function closeModal(id) { document.getElementById(id).classList.add('hidden'); }
    
    function editTip(tip) {
        document.getElementById('editForm').action = "/dashboard/admin/health-tips/" + tip.id;
        document.getElementById('edit_category').value = tip.category;
        document.getElementById('edit_tip').value = tip.tip;
        document.getElementById('edit_content').value = tip.content;
        openModal('editModal');
    }
</script>
@endsection
