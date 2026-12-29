<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;

class PanggilAntreanController extends Controller
{
    // Panggil pasien berikutnya (nomor terkecil hari ini yang belum pernah dipanggil)
    public function berikutnya()
    {
        $next = $this->antreanHariIni()
            ->whereNull('dipanggil_at')
            ->with('jadwalPeriksa')
            ->get()
            ->sortBy([
                fn ($a, $b) => $a->jadwalPeriksa->jam_mulai <=> $b->jadwalPeriksa->jam_mulai,
                fn ($a, $b) => $a->no_antrian <=> $b->no_antrian,
            ])
            ->first();

        if (! $next) {
            return back()->with('message', 'Tidak ada antrean yang menunggu untuk dipanggil.')->with('type', 'warning');
        }

        $next->update(['dipanggil_at' => now()]);

        return back()->with('message', 'Memanggil nomor antrean ' . $next->no_antrian)->with('type', 'success');
    }

    // Panggil ulang / panggil manual satu pasien
    public function panggil($id)
    {
        $daftar = $this->antreanHariIni()->findOrFail($id);
        $daftar->update(['dipanggil_at' => now()]);

        return back()->with('message', 'Memanggil nomor antrean ' . $daftar->no_antrian)->with('type', 'success');
    }

    // Hanya antrean milik dokter yang login, jadwal hari ini, dan belum diperiksa
    private function antreanHariIni()
    {
        return DaftarPoli::whereHas('jadwalPeriksa', fn ($q) => $q->where('id_dokter', auth()->id()))
            ->whereDate('tanggal_periksa', today())
            ->whereDoesntHave('periksas');
    }
}
