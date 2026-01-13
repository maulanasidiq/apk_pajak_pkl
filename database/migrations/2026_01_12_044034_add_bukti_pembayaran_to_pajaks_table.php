<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('pajaks', function (Blueprint $table) {
            $table->string('bukti_pembayaran')->nullable()->after('ntpd');
        });
    }

    public function down(): void
    {
        Schema::table('pajaks', function (Blueprint $table) {
            $table->dropColumn('bukti_pembayaran');
        });
    }
};
