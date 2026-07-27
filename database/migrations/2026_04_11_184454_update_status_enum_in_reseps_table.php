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
            DB::statement("ALTER TABLE reseps MODIFY COLUMN status ENUM('pending', 'diproses', 'siap_ambil', 'diambil', 'selesai', 'batal') DEFAULT 'pending'");
        } else {
            DB::statement('ALTER TABLE reseps DROP CONSTRAINT IF EXISTS reseps_status_check');
            DB::statement("ALTER TABLE reseps ADD CONSTRAINT reseps_status_check 
                CHECK (status IN ('pending', 'diproses', 'siap_ambil', 'diambil', 'selesai', 'batal'))");
        }
    }

    public function down(): void
    {
        $driver = DB::connection()->getDriverName();

        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE reseps MODIFY COLUMN status ENUM('pending', 'diproses', 'selesai') DEFAULT 'pending'");
        } else {
            DB::statement('ALTER TABLE reseps DROP CONSTRAINT IF EXISTS reseps_status_check');
            DB::statement("ALTER TABLE reseps ADD CONSTRAINT reseps_status_check 
                CHECK (status IN ('pending', 'diproses', 'selesai'))");
        }
    }
};
