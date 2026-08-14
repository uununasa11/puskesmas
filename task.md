# Task Plan - Aplikasi Puskesmas Jagapura

## Prioritas: KRITIKAL

---

### Task 1: Ubah Format Nomor Antrian (U-01 → U.02)
**Status:** ✅ SELESAI
**Priority:** KRITIKAL

**Deskripsi:**
Format nomor antrian diubah dari strip (`U-01`) menjadi titik (`U.02`). Nomor urut tetap 2 digit.

**File yang diubah:**
- `app/Http/Controllers/Dashboard/PasienDashboardController.php` (line 172)
  - `$prefix . '-' . str_pad($nomorUrut, 2, '0', STR_PAD_LEFT)` → `$prefix . '.' . str_pad($nomorUrut, 2, '0', STR_PAD_LEFT)`
- `app/Http/Controllers/Dashboard/PasienDashboardController.php` (line 167)
  - Update query `like` dari `$prefix . '-%'` → `$prefix . '.%'`

**Testing:**
- Ambil tiket baru, pastikan format nomor `U.01`, `G.01`, dll
- Pastikan tidak ada conflict dengan poli yang sama

---

### Task 2: Sederhanakan Sistem Pemanggilan (Admin Saja di Loket)
**Status:** ✅ SELESAI
**Priority:** KRITIKAL

**Deskripsi:**
Hapus stage pemanggilan dokter. Alur baru:
```
Pasien ambil tiket → Check-in → Admin panggil → Admin selesai → status 'siap_pemeriksaan' → Dokter periksa
```

Dokter TIDAK perlu tombol "Panggil" lagi. Dokter langsung melihat pasien yang siap diperiksa.

**File yang diubah:**

**A. Controller:**
- `app/Http/Controllers/Admin/QueueControlController.php`
  - Method `handleAction` action `call_next`: Set status ke `siap_pemeriksaan` (bukan `dipanggil_dokter`)
  - Hapus logic yang trigger `dipanggil_dokter` dari admin
- `app/Http/Controllers/Dashboard/DokterDashboardController.php`
  - Hapus method: `callNext`, `callPrev`, `callSpecific`, `recall`, `skipPatient`
  - Method `index`: `$nowServing` = cari pasien status `siap_pemeriksaan` pertama
  - Method `myPatients`: `$currentPatient` = cari pasien `siap_pemeriksaan` pertama
  - Method `finishCurrent`: Set status ke `selesai` (bukan perlu cek `dipanggil_dokter`)
- `app/Models/Antrian.php`
  - Pertahankan method `panggilDokter()` untuk backward compatibility, tapi tidak dipanggil lagi dari admin
  - Method `siapPemeriksaan()` jadi method utama setelah admin selesai

**B. Views:**
- `resources/views/admin/queue_control/index.blade.php`
  - Tombol "Admin Selesai" langsung set status `siap_pemeriksaan`
  - Hapus referensi ke `current_doctor` (dokter sedang periksa)
  - Tampilkan pasien di status `siap_pemeriksaan` sebagai antrian berikutnya untuk dokter
- `resources/views/dokter/dashboard.blade.php`
  - Hapus tombol "Panggil Berikutnya", "Mundur", "Panggil Ulang"
  - "Now Serving" card: tampilkan pasien `siap_pemeriksaan` pertama
  - Tambah tombol "Mulai Periksa" (set status ke `dipanggil_dokter`) dan "Selesai"
- `resources/views/dokter/my_patients.blade.php`
  - Simplify: pasien `siap_pemeriksaan` = siap diperiksa, langsung bisa isi form
- `resources/views/dashboard/admin/display.blade.php`
  - Simplify: hanya tampilkan 1 stage (nomor dipanggil admin → nomor berikutnya)
  - Gabungkan atau hapus `display_pemeriksaan.blade.php`
- `resources/views/dashboard/admin/display_pemeriksaan.blade.php`
  - Hapus atau gabung ke `display.blade.php`

**C. Routes:**
- `routes/web.php`
  - Hapus route: `call-next`, `call-prev`, `recall`, `call-specific`, `skip-patient`
  - Pertahankan: `finish-current`, `re-examine`

**D. API:**
- `app/Http/Controllers/Admin/QueueDisplayController.php`
  - Method `getStatus`: Simplify - hanya 1 current_number (admin panggil), tidak perlu `current_number` (dokter) terpisah

---

### Task 3: Fix Bug Role Dokter
**Status:** ✅ SELESAI
**Priority:** KRITIKAL

**Deskripsi:**
Perbaiki bug dan edge case di role dokter.

**Issue yang ditemukan:**

1. **Null poli_id** - `DokterDashboardController` akses `$dokterData->poli_id` tanpa null check yang memadai
   - File: `app/Http/Controllers/Dashboard/DokterDashboardController.php`
   - Fix: Tambah guard clause di setiap method, return error jika poli_id null

2. **Null birth_date access** - View `my_patients.blade.php` akses `$currentPatient->pasien->birth_date` tanpa null check
   - File: `resources/views/dokter/my_patients.blade.php` (line 76)
   - Fix: Tambah `?? '1990-01-01'` fallback atau gunakan optional()

3. **Jadwal hari ini null** - Method `callNext` tidak cek apakah dokter punya jadwal hari ini
   - File: `app/Http/Controllers/Dashboard/DokterDashboardController.php`
   - Fix: Handle case where `jadwalHariIni` is null

4. **Race condition di skipPatient** - Method `skipPatient` bisa race condition jika 2 request bersamaan
   - File: `app/Http/Controllers/Dashboard/DokterDashboardController.php`
   - Fix: Gunakan `lockForUpdate()` atau atomic update

---

## Prioritas: SEDANG

---

### Task 4: Kategori Umum/BPJS Konsisten di UI
**Status:** ✅ SELESAI
**Priority:** SEDANG

**Deskripsi:**
Pastikan badge kategori (Umum/BPJS) tampil di semua UI yang relevan.

**File yang perlu diverifikasi/diubah:**
- `resources/views/dashboard/book_appointment.blade.php` - Sudah ada select ✅
- `resources/views/admin/queue_control/index.blade.php` - Tambah badge kategori di list antrian
- `resources/views/dokter/dashboard.blade.php` - Tambah badge kategori di tabel pasien
- `resources/views/dokter/my_patients.blade.php` - Sudah ada badge ✅
- `resources/views/dashboard/admin/display.blade.php` - Tampilkan kategori di display (opsional)
- `resources/views/dashboard/pasien.blade.php` - Badge kategori di dashboard pasien

---

### Task 5: Verifikasi Warna Hijau Konsisten
**Status:** ✅ SELESAI
**Priority:** SEDANG

**Deskripsi:**
Pastikan semua layout menggunakan warna hijau (#16a34a) secara konsisten. Tidak ada warna dominan lain.

**File yang diperiksa:**
- `resources/views/layouts/admin.blade.php`
- `resources/views/layouts/dokter.blade.php`
- `resources/views/layouts/pasien.blade.php`
- `resources/views/layouts/apoteker.blade.php`
- `resources/views/layouts/landing.blade.php`
- `resources/views/layouts/guest.blade.php`

**Status saat ini:** Aplikasi sudah dominan hijau. Perlu dipastikan tidak ada komponen dengan warna biru/teal yang masih dominan.

---

## Prioritas: RENDAH

---

### Task 6: Dokter Kelola Jadwal Sendiri
**Status:** ✅ SELESAI
**Priority:** RENDAH

**Deskripsi:**
Dokter bisa melihat dan mengelola jadwal praktik sendiri dari dashboard-nya.

**File yang diubah:**
- `app/Http/Controllers/Dashboard/DokterDashboardController.php`
  - Tambah method: `manageSchedule()`, `storeSchedule()`, `deleteSchedule()`
- `resources/views/dokter/settings.blade.php`
  - Tambah section "Jadwal Praktik Saya" dengan tabel jadwal + form tambah
- `routes/web.php`
  - Tambah route: `GET /dokter/schedules`, `POST /dokter/schedules`, `DELETE /dokter/schedules/{id}`

---

### Task 7: Dashboard Statistik Dokter Lebih Lengkap
**Status:** ✅ SELESAI
**Priority:** RENDAH

**Deskripsi:**
Tambah widget statistik di dashboard dokter.

**File yang diubah:**
- `app/Http/Controllers/Dashboard/DokterDashboardController.php`
  - Tambah: rata-rata pasien per hari, total pasien minggu ini, jam praktik hari ini
- `resources/views/dokter/dashboard.blade.php`
  - Tambah widget: grafik kunjungan mingguan (opsional), info jadwal hari ini

---

## Catatan Eksekusi

1. **Task 1-3 harus diselesaikan dulu** (kritikal)
2. Task 4-5 bisa dikerjakan paralel
3. Task 6-7 bisa dikerjakan setelah task kritikal selesai
4. Setelah setiap task, jalankan `php artisan route:clear` dan `php artisan view:clear`
5. Test manual setelah perubahan untuk memastikan tidak ada regression
