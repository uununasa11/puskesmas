<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('laporan_kunjungans', function (Blueprint $table) {
            $table->timestamp('waktu_check_in')->nullable()->change();
            $table->timestamp('waktu_dipanggil')->nullable()->change();
            $table->timestamp('waktu_selesai')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('laporan_kunjungans', function (Blueprint $table) {
            $table->time('waktu_check_in')->change();
            $table->time('waktu_dipanggil')->nullable()->change();
            $table->time('waktu_selesai')->nullable()->change();
        });
    }
};
