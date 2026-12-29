<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('daftar_poli', 'dipanggil_at')) {
            Schema::table('daftar_poli', function (Blueprint $table) {
                $table->timestamp('dipanggil_at', 6)->nullable();
            });
        }
    }

    public function down(): void
    {
        // Sengaja dikosongkan supaya data lama tidak terhapus
    }
};
