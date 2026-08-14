<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('laporan_kunjungans', function (Blueprint $table) {
            $table->decimal('tinggi_badan', 5, 1)->nullable()->after('catatan');
            $table->decimal('berat_badan', 5, 1)->nullable()->after('tinggi_badan');
            $table->decimal('kadar_gula', 6, 1)->nullable()->after('berat_badan');
        });
    }

    public function down(): void
    {
        Schema::table('laporan_kunjungans', function (Blueprint $table) {
            $table->dropColumn(['tinggi_badan', 'berat_badan', 'kadar_gula']);
        });
    }
};
