<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Antrian;
use App\Models\LaporanKunjungan;
use App\Models\JadwalDokter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

use Illuminate\Support\Facades\Storage;

class DokterDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        $today = Carbon::today();
        $hariIni = strtolower($today->locale('id')->dayName);
        
        $dokterData = \App\Models\Dokter::where('user_id', $user->id)->first();
        $poli_id = $dokterData ? $dokterData->poli_id : null;

        $jadwalHariIni = JadwalDokter::where('dokter_id', $user->id)
            ->where('hari', $hariIni)
            ->where('is_active', true)
            ->first();

        if (!$poli_id) {
            return view('dokter.dashboard', [
                'totalPatientsToday' => 0,
                'finishedPatients' => 0,
                'avgConsultation' => 0,
                'nowServing' => null,
                'todaysPatients' => collect(),
                'upcomingToday' => collect(),
                'poli' => null,
                'jadwalHariIni' => null,
                'queueCount' => 0
            ]);
        }

        $poli = \App\Models\Poli::find($poli_id);

        $doctorStatuses = ['siap_pemeriksaan', 'dipanggil_dokter', 'selesai'];

        $totalPatientsToday = Antrian::where('poli_id', $poli_id)
            ->whereDate('tanggal', $today)
            ->whereIn('status', $doctorStatuses)
            ->count();
            
        $finishedPatients = Antrian::where('poli_id', $poli_id)
            ->whereDate('tanggal', $today)
            ->where('status', 'selesai')
            ->count();
            
        $avgConsultation = $this->calculateAvgConsultation($poli_id, $today);

        // Now Serving = first patient waiting for doctor (siap_pemeriksaan)
        // Doctor clicks "Mulai Periksa" to start examining
        $nowServing = Antrian::with('pasien')
            ->where('poli_id', $poli_id)
            ->whereDate('tanggal', $today)
            ->where('status', 'siap_pemeriksaan')
            ->orderBy('nomor_urut', 'asc')
            ->first();

        // Today's Patients
        $todaysPatients = Antrian::with('pasien')
            ->where('poli_id', $poli_id)
            ->whereDate('tanggal', $today)
            ->whereIn('status', $doctorStatuses)
            ->orderByRaw("CASE 
                WHEN status = 'siap_pemeriksaan' THEN 1
                WHEN status = 'dipanggil_dokter' THEN 2
                WHEN status = 'selesai' THEN 3
                ELSE 4 END")
            ->orderBy('nomor_urut', 'asc')
            ->get();

        // Upcoming (waiting for doctor)
        $upcomingToday = Antrian::with('pasien')
            ->where('poli_id', $poli_id)
            ->whereDate('tanggal', $today)
            ->where('status', 'siap_pemeriksaan')
            ->orderBy('nomor_urut', 'asc')
            ->take(2)
            ->get();

        // Queue count for doctor
        $queueCount = Antrian::where('poli_id', $poli_id)
            ->whereDate('tanggal', $today)
            ->where('status', 'siap_pemeriksaan')
            ->count();

        // Statistics by category (BPJS vs Umum)
        $bpjsCount = Antrian::where('poli_id', $poli_id)
            ->whereDate('tanggal', $today)
            ->whereIn('status', $doctorStatuses)
            ->where('kategori', 'bpjs')
            ->count();
        
        $umumCount = Antrian::where('poli_id', $poli_id)
            ->whereDate('tanggal', $today)
            ->whereIn('status', $doctorStatuses)
            ->where('kategori', 'umum')
            ->count();

        // Pending prescriptions count
        $pendingPrescriptions = Antrian::where('poli_id', $poli_id)
            ->whereDate('tanggal', $today)
            ->where('status', 'selesai')
            ->whereDoesntHave('resep')
            ->count();

        return view('dokter.dashboard', compact(
            'totalPatientsToday', 
            'finishedPatients', 
            'avgConsultation',
            'nowServing', 
            'todaysPatients', 
            'upcomingToday',
            'poli',
            'jadwalHariIni',
            'queueCount',
            'bpjsCount',
            'umumCount',
            'pendingPrescriptions'
        ));
    }

    private function calculateAvgConsultation($poli_id, $date)
    {
        $completedAntrian = Antrian::where('poli_id', $poli_id)
            ->whereDate('tanggal', $date)
            ->whereNotNull('dipanggil_at')
            ->whereNotNull('selesai_at')
            ->get();
            
        if ($completedAntrian->count() === 0) {
            return 0;
        }
        
        $totalMinutes = 0;
        foreach ($completedAntrian as $a) {
            $totalMinutes += $a->dipanggil_at->diffInMinutes($a->selesai_at);
        }
        
        return round($totalMinutes / $completedAntrian->count());
    }

    public function myPatients(Request $request)
    {
        $user = Auth::user();
        
        $dokterData = \App\Models\Dokter::where('user_id', $user->id)->first();
        $poli_id = $dokterData ? $dokterData->poli_id : null;

        $jadwalHariIni = JadwalDokter::where('dokter_id', $user->id)
            ->where('hari', strtolower(Carbon::today()->locale('id')->dayName))
            ->where('is_active', true)
            ->first();

        $selectedDateString = $request->query('date', Carbon::today()->format('Y-m-d'));
        try {
            $selectedDate = Carbon::parse($selectedDateString);
        } catch (\Exception $e) {
            $selectedDate = Carbon::today();
        }

        $totalPatientsMonth = 0;
        $currentPatient = null;
        $riwayatMedis = collect();
        $lastTinggi = '';
        $lastBerat = '';
        $calendarDays = [];
        
        if ($poli_id) {
            $totalPatientsMonth = Antrian::where('poli_id', $poli_id)
                ->whereMonth('tanggal', today()->month)
                ->whereYear('tanggal', today()->year)
                ->where('status', 'selesai')
                ->count();
                
            // Current patient = being examined (dipanggil_dokter) OR waiting for doctor (siap_pemeriksaan)
            $currentPatient = Antrian::with(['pasien', 'laporanKunjungan'])
                ->where('poli_id', $poli_id)
                ->whereDate('tanggal', Carbon::today())
                ->whereIn('status', ['dipanggil_dokter', 'siap_pemeriksaan'])
                ->orderByRaw("CASE WHEN status = 'dipanggil_dokter' THEN 1 ELSE 2 END")
                ->orderBy('nomor_urut', 'asc')
                ->first();
                
            if ($currentPatient) {
                $riwayatMedis = LaporanKunjungan::with('antrian.resep')
                    ->where('pasien_id', $currentPatient->pasien_id)
                    ->whereDate('tanggal', '<', Carbon::today())
                    ->orderBy('tanggal', 'desc')
                    ->get();
                    
                if ($riwayatMedis->isNotEmpty()) {
                    $lastLaporan = $riwayatMedis->first();
                    if ($lastLaporan->catatan && preg_match('/TB: (\d+)/', $lastLaporan->catatan, $matches)) {
                        $lastTinggi = $matches[1];
                    }
                    if ($lastLaporan->catatan && preg_match('/BB: (\d+)/', $lastLaporan->catatan, $matches)) {
                        $lastBerat = $matches[1];
                    }
                }
            }
        }
            
        $mostPrescribed = "Amoxicillin";
        $avgDailyVisits = 0;
        $visits = collect();

        if ($poli_id) {
            for ($i = 0; $i < 7; $i++) {
                $loopDate = Carbon::today()->subDays($i);
                $patientsCount = Antrian::where('poli_id', $poli_id)
                    ->whereDate('tanggal', $loopDate)
                    ->where('status', 'selesai')
                    ->count();
                
                $calendarDays[] = [
                    'date' => $loopDate,
                    'count' => $patientsCount,
                    'is_selected' => $loopDate->isSameDay($selectedDate)
                ];
            }

            $visits = Antrian::with(['pasien', 'resep.detailResep', 'laporanKunjungan'])
                ->where('poli_id', $poli_id)
                ->where('status', 'selesai')
                ->whereDate('tanggal', $selectedDate)
                ->orderByDesc('selesai_at')
                ->paginate(10)
                ->withQueryString();
                
            $avgDailyVisits = round($totalPatientsMonth / max(1, today()->day), 1);
            
            $allReseps = \App\Models\Resep::whereHas('antrian', function($q) use ($poli_id) {
                    $q->where('poli_id', $poli_id)
                      ->whereMonth('tanggal', today()->month)
                      ->whereYear('tanggal', today()->year);
                })->get();
            
            $drugCounts = [];
            foreach ($allReseps as $r) {
                if ($r->obat) {
                    $lines = explode("\n", $r->obat);
                    foreach ($lines as $line) {
                        $parts = explode(" - ", trim($line));
                        if(isset($parts[0]) && strlen(trim($parts[0])) > 0) {
                            $drugName = trim($parts[0]);
                            $drugCounts[$drugName] = ($drugCounts[$drugName] ?? 0) + 1;
                        }
                    }
                }
            }
            
            if (!empty($drugCounts)) {
                arsort($drugCounts);
                $mostPrescribed = array_key_first($drugCounts);
            } else {
                $mostPrescribed = "-";
            }
        }

        return view('dokter.my_patients', compact(
            'totalPatientsMonth', 'mostPrescribed', 'avgDailyVisits', 'visits', 'poli_id', 'currentPatient', 'riwayatMedis', 'lastTinggi', 'lastBerat', 'calendarDays', 'selectedDate'
        ));
    }

    // Mulai Periksa - set status ke dipanggil_dokter
    public function startExamining(Request $request)
    {
        $user = Auth::user();
        $dokterData = \App\Models\Dokter::where('user_id', $user->id)->first();
        $poli_id = $dokterData ? $dokterData->poli_id : null;

        $jadwalHariIni = JadwalDokter::where('dokter_id', $user->id)
            ->where('hari', strtolower(Carbon::today()->locale('id')->dayName))
            ->where('is_active', true)
            ->first();
            
        if (!$poli_id) {
            return response()->json(['error' => 'Anda tidak terdaftar di poli manapun'], 403);
        }
        
        $today = Carbon::today();
        
        // Get next patient (siap_pemeriksaan)
        $nextPatient = Antrian::where('poli_id', $poli_id)
            ->whereDate('tanggal', $today)
            ->where('status', 'siap_pemeriksaan')
            ->orderBy('nomor_urut', 'asc')
            ->first();
        
        if (!$nextPatient) {
            return response()->json(['error' => 'Tidak ada antrian yang siap diperiksa'], 404);
        }
        
        // Set to dipanggil_dokter (doctor is examining)
        $nextPatient->panggilDokter();
        $nextPatient->update(['jadwal_dokter_id' => $jadwalHariIni ? $jadwalHariIni->id : null]);
        
        $pasienName = $nextPatient->pasien->name ?? 'Pasien';

        return response()->json([
            'success' => true,
            'message' => "Mulai memeriksa antrian {$nextPatient->nomor_antrian} - {$pasienName}",
            'patient' => [
                'id' => $nextPatient->id,
                'nomor_antrian' => $nextPatient->nomor_antrian,
                'nama_pasien' => $pasienName,
                'status' => $nextPatient->status
            ],
            'speak_nomor' => $nextPatient->nomor_antrian,
            'speak_nama' => $pasienName,
            'speak_poli' => $nextPatient->poli?->nama_poli ?? 'Poli',
            
            'queue_count' => Antrian::where('poli_id', $poli_id)
                ->whereDate('tanggal', $today)
                ->where('status', 'siap_pemeriksaan')
                ->count()
        ]);
    }
    
    // Finish current patient
    public function finishCurrent(Request $request)
    {
        $user = Auth::user();
        
        $dokterData = \App\Models\Dokter::where('user_id', $user->id)->first();
        $poli_id = $dokterData ? $dokterData->poli_id : null;

        if (!$poli_id) {
            $msg = 'Anda tidak terdaftar di poli manapun';
            return $request->wantsJson() ? response()->json(['error' => $msg], 403) : back()->with('error', $msg);
        }
        
        // Find current patient being examined (dipanggil_dokter) or waiting (siap_pemeriksaan)
        $currentServing = Antrian::where('poli_id', $poli_id)
            ->whereDate('tanggal', Carbon::today())
            ->whereIn('status', ['dipanggil_dokter', 'siap_pemeriksaan'])
            ->orderByRaw("CASE WHEN status = 'dipanggil_dokter' THEN 1 ELSE 2 END")
            ->orderBy('nomor_urut', 'asc')
            ->first();
        
        if (!$currentServing) {
            $msg = 'Tidak ada pasien yang sedang dilayani';
            return $request->wantsJson() ? response()->json(['error' => $msg], 404) : back()->with('error', $msg);
        }
        
        // Save Medical Record (LaporanKunjungan) if data is provided
        if ($request->has('diagnosa') || $request->has('catatan') || $request->has('tinggi_badan') || $request->has('obat')) {
            $catatan = $request->catatan;

            LaporanKunjungan::updateOrCreate(
                ['antrian_id' => $currentServing->id],
                [
                    'tanggal'          => $currentServing->tanggal,
                    'poli_id'          => $poli_id,
                    'pasien_id'        => $currentServing->pasien_id,
                    'dokter_id'        => $user->id,
                    'waktu_check_in'   => $currentServing->check_in_at ?? $currentServing->created_at,
                    'waktu_dipanggil'  => $currentServing->dipanggil_at,
                    'waktu_selesai'    => now(),
                    'lama_pelayanan'   => $currentServing->dipanggil_at ? (int) abs(now()->diffInMinutes($currentServing->dipanggil_at)) : 0,
                    'status_pelayanan' => 'selesai',
                    'diagnosa'         => $request->diagnosa ?? 'Selesai',
                    'catatan'          => $catatan,
                    'tinggi_badan'     => $request->tinggi_badan ?: null,
                    'berat_badan'      => $request->berat_badan ?: null,
                    'kadar_gula'       => $request->kadar_gula ?: null,
                    'detak_jantung'    => $request->detak_jantung ?: null,
                    'suhu_tubuh'       => $request->suhu_tubuh ?: null,
                    'tekanan_darah'    => $request->tekanan_darah ?: null,
                    'saturasi_oksigen' => $request->saturasi_oksigen ?: null,
                ]
            );

            // Save Prescription if drugs are given
            if ($request->has('obat') && count($request->obat) > 0) {
                $obatList = [];
                for ($i = 0; $i < count($request->obat); $i++) {
                    if (!empty($request->obat[$i])) {
                        $obatList[] = $request->obat[$i] . " - " . ($request->dosis[$i] ?? '') . " - " . ($request->instruksi[$i] ?? '');
                    }
                }
                
                if (count($obatList) > 0) {
                    $resepData = [
                        'status' => 'pending',
                        'dokter_id' => $user->id,
                        'pasien_id' => $currentServing->pasien_id,
                        'poli_id' => $poli_id,
                        'diagnosa' => $request->diagnosa ?? 'Tanpa diagnosa',
                        'catatan' => $catatan,
                        'obat' => implode("\n", $obatList)
                    ];

                    $resep = \App\Models\Resep::where('antrian_id', $currentServing->id)->first();
                    
                    if (!$resep) {
                        $resepData['antrian_id'] = $currentServing->id;
                        $resepData['nomor_resep'] = \App\Models\Resep::generateNomor();
                        $resep = \App\Models\Resep::create($resepData);
                    } else {
                        $resep->update($resepData);
                    }

                    $resep->detailResep()->delete();
                    for ($i = 0; $i < count($request->obat); $i++) {
                        if (!empty($request->obat[$i])) {
                            \App\Models\DetailResep::create([
                                'resep_id' => $resep->id,
                                'nama_obat' => $request->obat[$i],
                                'dosis' => $request->dosis[$i] ?? '',
                                'aturan_pakai' => $request->instruksi[$i] ?? '',
                                'jumlah' => $request->jumlah[$i] ?? 1,
                            ]);
                        }
                    }
                }
            }
        } else {
             LaporanKunjungan::updateOrCreate(
                ['antrian_id' => $currentServing->id],
                [
                    'tanggal' => $currentServing->tanggal,
                    'poli_id' => $poli_id,
                    'pasien_id' => $currentServing->pasien_id,
                    'dokter_id' => $user->id,
                    'waktu_check_in' => $currentServing->check_in_at ?? $currentServing->created_at,
                    'waktu_dipanggil' => $currentServing->dipanggil_at,
                    'waktu_selesai' => now(),
                    'status_pelayanan' => 'selesai',
                    'diagnosa' => 'Selesai tanpa catatan detail'
                ]
            );
        }
        
        $currentServing->selesai();
        
        $msg = "Pasien dengan antrian {$currentServing->nomor_antrian} telah selesai dilayani";
        
        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $msg
            ]);
        }
        
        return back()->with('success', $msg);
    }

    public function exportReport(Request $request)
    {
        $user = Auth::user();
        $dokterData = \App\Models\Dokter::where('user_id', $user->id)->first();
        $poli_id = $dokterData ? $dokterData->poli_id : null;

        if (!$poli_id) {
            return redirect()->back()->with('error', 'Poli tidak ditemukan');
        }

        $dateStr = $request->query('date', Carbon::today()->format('Y-m-d'));
        try {
            $date = Carbon::parse($dateStr);
        } catch (\Exception $e) {
            $date = Carbon::today();
        }

        $visits = Antrian::with(['pasien', 'laporanKunjungan', 'resep'])
            ->where('poli_id', $poli_id)
            ->where('status', 'selesai')
            ->whereDate('tanggal', $date)
            ->orderBy('selesai_at')
            ->get();

        $fileName = 'Visit_Report_' . $date->format('Y-m-d') . '.csv';

        $headers = array(
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        );

        $columns = array('No', 'Waktu Selesai', 'Nama Pasien', 'No. RM', 'Diagnosa', 'Tanda Vital/Catatan', 'Resep Obat');

        $callback = function() use($visits, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($visits as $index => $visit) {
                fputcsv($file, array(
                    $index + 1,
                    $visit->selesai_at ? $visit->selesai_at->format('H:i') : '-',
                    $visit->pasien->name ?? '-',
                    '#'.(90000 + $visit->pasien_id),
                    $visit->laporanKunjungan?->diagnosa ?? '-',
                    $visit->laporanKunjungan?->catatan ?? '-',
                    str_replace("\n", "; ", $visit->resep?->obat ?? '-')
                ));
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function history(Request $request)
    {
        $user = Auth::user();
        $dokterData = \App\Models\Dokter::where('user_id', $user->id)->first();
        $poli_id = $dokterData ? $dokterData->poli_id : null;

        if (!$poli_id) {
            return redirect()->back()->with('error', 'Poli tidak ditemukan');
        }

        $search = $request->query('search');

        $history = Antrian::with(['pasien', 'laporanKunjungan.dokter', 'resep', 'poli'])
            ->where('poli_id', $poli_id)
            ->where('status', 'selesai')
            ->when($search, function($query) use ($search) {
                $query->where(function($q) use ($search) {
                    $q->whereHas('pasien', function($pq) use ($search) {
                        $pq->where('name', 'like', "%$search%")
                           ->orWhere('id', 'like', "%".str_replace('PID: #', '', $search)."%");
                    })
                    ->orWhereHas('laporanKunjungan.dokter', function($dq) use ($search) {
                        $dq->where('name', 'like', "%$search%");
                    })
                    ->orWhereHas('laporanKunjungan', function($lq) use ($search) {
                        $lq->where('diagnosa', 'like', "%$search%");
                    });
                });
            })
            ->orderBy('tanggal', 'desc')
            ->orderBy('selesai_at', 'desc')
            ->paginate(15)
            ->withQueryString();

        return view('dokter.history', compact('history', 'search', 'poli_id'));
    }

    public function settings()
    {
        $user = Auth::user();
        $dokter = \App\Models\Dokter::with('poli')->where('user_id', $user->id)->first();
        return view('dokter.settings', compact('user', 'dokter'));
    }

    public function updateSettings(Request $request)
    {
        $user = Auth::user();
        $dokter = \App\Models\Dokter::where('user_id', $user->id)->first();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'nip' => 'nullable|string|max:30',
            'keahlian' => 'nullable|string|max:255',
            'alumni' => 'nullable|string|max:255',
            'pengalaman_tahun' => 'nullable|integer|min:0',
            'bio' => 'nullable|string',
        ]);

        $userData = [
            'name' => $request->name,
            'email' => $request->email,
        ];

        if ($request->hasFile('photo')) {
            if ($user->photo) {
                Storage::disk('public')->delete($user->photo);
            }
            
            $file = $request->file('photo');
            $path = $file->store('doctors/photos', 'public');
            $userData['photo'] = $path;
        }

        $user->update($userData);

        if ($dokter) {
            $dokter->update([
                'nip' => $request->nip,
                'keahlian' => $request->keahlian,
                'alumni' => $request->alumni,
                'pengalaman_tahun' => $request->pengalaman_tahun,
                'bio' => $request->bio,
            ]);
        }

        return redirect()->back()->with('success', 'Profil berhasil diperbarui!');
    }

    public function reExamine(Request $request)
    {
        $id = $request->id;
        $user = Auth::user();
        $dokterData = \App\Models\Dokter::where('user_id', $user->id)->first();
        $poli_id = $dokterData ? $dokterData->poli_id : null;

        if (!$poli_id) return response()->json(['error' => 'Poli tidak ditemukan'], 403);

        $currentServing = Antrian::where('poli_id', $poli_id)
            ->whereDate('tanggal', Carbon::today())
            ->where('status', 'dipanggil_dokter')
            ->first();

        if ($currentServing) {
            return response()->json(['error' => 'Selesaikan pasien yang sedang aktif terlebih dahulu.'], 400);
        }

        $antrian = Antrian::where('poli_id', $poli_id)
            ->whereDate('tanggal', Carbon::today())
            ->findOrFail($id);

        if ($antrian->status !== 'selesai') {
            return response()->json(['error' => 'Pasien belum selesai.'], 400);
        }

        $antrian->update([
            'status' => 'siap_pemeriksaan',
            'selesai_at' => null
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Sesi pemeriksaan dibuka kembali',
            'redirect' => route('dokter.my-patients')
        ]);
    }

    public function downloadVisitPdf($id)
    {
        $visit = \App\Models\Antrian::with(['pasien', 'poli', 'laporanKunjungan.dokter.dokter', 'resep'])->findOrFail($id);

        $user = Auth::user();

        $allowed = $user->role === 'admin';
        $dokterId = $visit->laporanKunjungan?->dokter_id;
        if ($dokterId !== null && $user->id === $dokterId) {
            $allowed = true;
        }

        if (!$allowed && $dokterId === null) {
            $dokter = \App\Models\Dokter::where('user_id', $user->id)->first();
            if ($dokter && $dokter->poli_id === $visit->poli_id) {
                $allowed = true;
            }
        }

        if (!$allowed) {
            abort(403);
        }

        return view('dokter.visit_pdf', compact('visit'));
    }

    // ── Schedule Management ──
    public function manageSchedule()
    {
        $user = Auth::user();
        $dokter = \App\Models\Dokter::with('poli')->where('user_id', $user->id)->first();
        
        $schedules = \App\Models\JadwalDokter::with('poli')
            ->where('dokter_id', $user->id)
            ->orderByRaw("CASE hari 
                WHEN 'senin' THEN 1 
                WHEN 'selasa' THEN 2 
                WHEN 'rabu' THEN 3 
                WHEN 'kamis' THEN 4 
                WHEN 'jumat' THEN 5 
                WHEN 'sabtu' THEN 6 
                WHEN 'minggu' THEN 7 
                END")
            ->orderBy('jam_mulai')
            ->get();

        $polis = \App\Models\Poli::where('is_active', true)->get();

        return view('dokter.schedule', compact('user', 'dokter', 'schedules', 'polis'));
    }

    public function storeSchedule(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'poli_id' => 'required|exists:polis,id',
            'hari' => 'required|string|in:senin,selasa,rabu,kamis,jumat,sabtu,minggu',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required|after:jam_mulai',
            'kuota' => 'nullable|integer|min:1|max:100',
        ]);

        // Check if schedule already exists for same day and poli
        $exists = \App\Models\JadwalDokter::where('dokter_id', $user->id)
            ->where('poli_id', $request->poli_id)
            ->where('hari', $request->hari)
            ->where('is_active', true)
            ->exists();

        if ($exists) {
            return back()->with('error', 'Jadwal untuk hari ini di poli yang sama sudah ada.');
        }

        \App\Models\JadwalDokter::create([
            'dokter_id' => $user->id,
            'poli_id' => $request->poli_id,
            'hari' => $request->hari,
            'jam_mulai' => $request->jam_mulai,
            'jam_selesai' => $request->jam_selesai,
            'kuota' => $request->kuota ?? 20,
            'is_active' => true,
        ]);

        return back()->with('success', 'Jadwal praktik berhasil ditambahkan.');
    }

    public function deleteSchedule($id)
    {
        $user = Auth::user();
        
        $schedule = \App\Models\JadwalDokter::where('dokter_id', $user->id)->findOrFail($id);
        $schedule->delete();

        return back()->with('success', 'Jadwal praktik berhasil dihapus.');
    }

    public function toggleSchedule($id)
    {
        $user = Auth::user();
        
        $schedule = \App\Models\JadwalDokter::where('dokter_id', $user->id)->findOrFail($id);
        $schedule->update(['is_active' => !$schedule->is_active]);

        return back()->with('success', 'Status jadwal berhasil diubah.');
    }
}
