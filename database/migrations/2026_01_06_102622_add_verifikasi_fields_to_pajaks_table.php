<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pajaks', function (Blueprint $table) {

            // UBAH status (jika sudah ada)
            if (Schema::hasColumn('pajaks', 'status')) {
                $table->enum('status', [
                    'BELUM LUNAS',
                    'MENUNGGU VERIFIKASI',
                    'LUNAS',
                    'DITOLAK'
                ])->default('BELUM LUNAS')->change();
            } else {
                $table->enum('status', [
                    'BELUM LUNAS',
                    'MENUNGGU VERIFIKASI',
                    'LUNAS',
                    'DITOLAK'
                ])->default('BELUM LUNAS');
            }

            // Tambahan kolom verifikasi
            if (!Schema::hasColumn('pajaks', 'tanggal_bayar')) {
                $table->date('tanggal_bayar')->nullable();
            }

            if (!Schema::hasColumn('pajaks', 'verified_by')) {
                $table->foreignId('verified_by')
                    ->nullable()
                    ->constrained('users')
                    ->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('pajaks', function (Blueprint $table) {

            if (Schema::hasColumn('pajaks', 'verified_by')) {
                $table->dropForeign(['verified_by']);
                $table->dropColumn('verified_by');
            }

            if (Schema::hasColumn('pajaks', 'tanggal_bayar')) {
                $table->dropColumn('tanggal_bayar');
            }

            // status dikembalikan (opsional, tergantung versi lama)
            // biasanya cukup dibiarkan
        });
    }
};
