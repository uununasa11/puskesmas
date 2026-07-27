<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $driver = DB::connection()->getDriverName();

        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE antrians MODIFY COLUMN status ENUM('menunggu', 'check_in', 'dipanggil', 'dilayani', 'selesai', 'batal', 'siap_pemeriksaan', 'dipanggil_dokter') DEFAULT 'menunggu'");
        } else {
            DB::statement("ALTER TABLE antrians DROP CONSTRAINT IF EXISTS antrians_status_check");
            Schema::table('antrians', function (Blueprint $table) {
                $table->string('status')->default('menunggu')->change();
            });
        }
    }

    public function down(): void
    {
        $driver = DB::connection()->getDriverName();

        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE antrians MODIFY COLUMN status ENUM('menunggu', 'check_in', 'dipanggil', 'dilayani', 'selesai', 'batal') DEFAULT 'menunggu'");
        } else {
        }
    }
};
