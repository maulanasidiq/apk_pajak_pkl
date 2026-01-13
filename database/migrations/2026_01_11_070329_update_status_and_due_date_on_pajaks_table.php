<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

return new class extends Migration
{
    public function up(): void
    {
        // Tambah jatuh tempo jika belum ada
        if (!Schema::hasColumn('pajaks', 'tanggal_jatuh_tempo')) {
            Schema::table('pajaks', function (Blueprint $table) {
                $table->date('tanggal_jatuh_tempo')->after('nominal');
            });
        }

        // UBAH ENUM VIA RAW SQL (INI KUNCINYA)
        DB::statement("
            ALTER TABLE pajaks 
            MODIFY status ENUM(
                'BELUM LUNAS',
                'TERLAMBAT',
                'MENUNGGU VERIFIKASI',
                'LUNAS',
                'DITOLAK'
            ) DEFAULT 'BELUM LUNAS'
        ");
    }

    public function down(): void
    {
        DB::statement("
            ALTER TABLE pajaks 
            MODIFY status ENUM(
                'BELUM LUNAS',
                'MENUNGGU VERIFIKASI',
                'LUNAS',
                'DITOLAK'
            ) DEFAULT 'BELUM LUNAS'
        ");
    }
};
