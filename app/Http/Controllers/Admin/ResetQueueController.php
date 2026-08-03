<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ResetQueueController extends Controller
{
    public function index()
    {
        return view('admin.reset_queues.index');
    }

    public function store(Request $request)
    {
        $today = now()->toDateString();

        // Hapus seluruh antrian aktif/menunggu hari ini di semua poli
        \App\Models\Antrian::whereDate('tanggal', $today)
            ->whereNotIn('status', ['selesai', 'batal'])
            ->delete();

        // Perbaiki jumlah terpakai kuota agar konsisten dengan antrian selesai yang tersisa
        foreach (\App\Models\Poli::all() as $poli) {
            $selesaiCount = \App\Models\Antrian::where('poli_id', $poli->id)
                ->whereDate('tanggal', $today)
                ->where('status', 'selesai')
                ->count();

            \App\Models\KuotaHarianPoli::where('poli_id', $poli->id)
                ->whereDate('tanggal', $today)
                ->update(['terpakai' => $selesaiCount]);
        }

        return redirect()->route('admin.reset-queues.index')
            ->with('success', 'Seluruh antrian aktif hari ini berhasil direset.');
    }
}
