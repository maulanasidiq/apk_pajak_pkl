<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pajaks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kendaraan_id')->constrained()->cascadeOnDelete();
            $table->year('tahun_pajak');
            $table->integer('nominal');
            $table->integer('denda')->default(0);
            $table->date('tanggal_jatuh_tempo');
            $table->date('tanggal_bayar')->nullable();
            $table->enum('status', ['BELUM', 'LUNAS'])->default('BELUM');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pajaks');
    }
};
