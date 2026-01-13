<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pajaks', function (Blueprint $table) {

            // ubah enum → string
            $table->string('status', 50)
                ->default('BELUM LUNAS')
                ->change();

            // pastikan kolom jatuh tempo ada
            if (!Schema::hasColumn('pajaks', 'tanggal_jatuh_tempo')) {
                $table->date('tanggal_jatuh_tempo')
                    ->after('nominal');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pajaks', function (Blueprint $table) {
            $table->string('status', 50)->change();
        });
    }
};
