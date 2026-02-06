<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB; // ⬅️ INI YANG KURANG

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            ALTER TABLE pajaks 
            MODIFY denda DECIMAL(15,2) NOT NULL DEFAULT 0
        ");
    }

    public function down(): void
    {
        DB::statement("
            ALTER TABLE pajaks 
            MODIFY denda INT NOT NULL DEFAULT 0
        ");
    }
};
