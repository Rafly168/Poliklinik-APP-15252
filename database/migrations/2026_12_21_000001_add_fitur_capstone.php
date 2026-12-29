<?php

use App\Models\DaftarPoli;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $this->tambah('daftar_poli', 'id_pasien', fn (Blueprint $t) => $t->foreignId('id_pasien')->nullable()->constrained('users')->cascadeOnDelete());
        $this->tambah('daftar_poli', 'id_jadwal', fn (Blueprint $t) => $t->foreignId('id_jadwal')->nullable()->constrained('jadwal_periksa')->cascadeOnDelete());
        $this->tambah('daftar_poli', 'keluhan', fn (Blueprint $t) => $t->text('keluhan')->nullable());
        $this->tambah('daftar_poli', 'no_antrian', fn (Blueprint $t) => $t->integer('no_antrian')->default(0));
        $this->tambah('daftar_poli', 'tanggal_periksa', fn (Blueprint $t) => $t->date('tanggal_periksa')->nullable());
        $this->tambah('periksa', 'diagnosa', fn (Blueprint $t) => $t->string('diagnosa')->nullable());
        $this->tambah('obat', 'stok', fn (Blueprint $t) => $t->unsignedInteger('stok')->default(0));

        // Isi tanggal periksa untuk pendaftaran lama
        DaftarPoli::with('jadwalPeriksa')->whereNull('tanggal_periksa')->get()->each(function ($d) {
            if ($d->jadwalPeriksa) {
                $d->tanggal_periksa = $d->jadwalPeriksa->tanggalBerikutnya($d->created_at);
                $d->save();
            }
        });
    }

    private function tambah(string $tabel, string $kolom, Closure $definisi): void
    {
        if (! Schema::hasColumn($tabel, $kolom)) {
            Schema::table($tabel, $definisi);
        }
    }

    public function down(): void
    {
        // Sengaja dikosongkan supaya data lama tidak terhapus
    }
};
