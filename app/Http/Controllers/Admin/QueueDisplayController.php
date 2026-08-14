<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Antrian;
use App\Models\Poli;
use Illuminate\Http\Request;

class QueueDisplayController extends Controller
{
    public function index(Request $request)
    {
        $polis = Poli::where('is_active', true)->get();
        $selectedPoliId = $request->poli_id;
        $type = $request->type === 'pemeriksaan' ? 'pemeriksaan' : 'loket';
        
        return view('dashboard.admin.display', compact('polis', 'selectedPoliId', 'type'));
    }

    public function displayPemeriksaan(Request $request)
    {
        $polis = Poli::where('is_active', true)->get();
        $selectedPoliId = $request->poli_id;
        $type = 'pemeriksaan';
        
        return view('dashboard.admin.display_pemeriksaan', compact('polis', 'selectedPoliId', 'type'));
    }

    public function getStatus(Request $request)
    {
        $polis = Poli::where('is_active', true)->get()->map(function($p) {
            // Yang sedang dipanggil oleh ADMIN (Loket Registrasi)
            $admin = Antrian::where('poli_id', $p->id)
                ->whereDate('tanggal', today())
                ->where('status', 'dipanggil')
                ->orderByDesc('dipanggil_at')
                ->first();

            // Sisa antrian (yang sudah di-check-in, menunggu admin)
            $remaining = Antrian::where('poli_id', $p->id)
                ->whereDate('tanggal', today())
                ->whereIn('status', ['check_in'])
                ->count();

            // 5 Antrian berikutnya (yang sudah di-check-in)
            $nextQueues = Antrian::where('poli_id', $p->id)
                ->whereDate('tanggal', today())
                ->where('status', 'check_in')
                ->orderBy('nomor_urut', 'asc')
                ->limit(5)
                ->pluck('nomor_antrian');

            // Jumlah menunggu dokter
            $waitingForDoctor = Antrian::where('poli_id', $p->id)
                ->whereDate('tanggal', today())
                ->where('status', 'siap_pemeriksaan')
                ->count();

            return [
                'id' => $p->id,
                'name' => $p->nama_poli,
                'code' => $p->kode_poli,
                
                'admin_number' => $admin->nomor_antrian ?? '-',
                'admin_name' => $admin ? ($admin->pasien->name ?? 'Pasien') : null,
                'admin_update' => $admin ? $admin->dipanggil_at->format('H:i:s') : null,
                'admin_status' => $admin ? 'admin' : 'idle',

                'remaining' => $remaining,
                'next_queues' => $nextQueues,
                'waiting_for_doctor' => $waitingForDoctor,
            ];
        });

        return response()->json([
            'polis' => $polis,
            'time' => now()->format('H:i'),
            'date' => now()->translatedFormat('l, d F Y')
        ]);
    }
}
