<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;

class AntreanController extends Controller
{
    public function index()
    {
        return view('pasien.antrean', ['antrean' => $this->ambil()]);
    }

    public function data()
    {
        return response()->json($this->ambil());
    }

    private function ambil()
    {
        return DaftarPoli::where('id_pasien', auth()->id())
            ->whereDate('tanggal_periksa', '>=', today())
            ->whereDoesntHave('periksas')
            ->with('jadwalPeriksa.dokter.poli')
            ->orderBy('tanggal_periksa')
            ->get()
            ->map(function ($d) {
                $menunggu = DaftarPoli::where('id_jadwal', $d->id_jadwal)
                    ->whereDate('tanggal_periksa', $d->tanggal_periksa)
                    ->whereDoesntHave('periksas');

                return [
                    'id' => $d->id,
                    'nomor' => $d->no_antrian,
                    'dilayani' => DaftarPoli::where('id_jadwal', $d->id_jadwal)
                        ->whereDate('tanggal_periksa', $d->tanggal_periksa)
                        ->whereNotNull('dipanggil_at')
                        ->orderByDesc('dipanggil_at')
                        ->orderByDesc('id')
                        ->value('no_antrian'),
                    'giliran' => $d->dipanggil_at !== null,
                    'di_depan' => (clone $menunggu)->where('no_antrian', '<', $d->no_antrian)->count(),
                    'poli' => $d->jadwalPeriksa->dokter->poli->nama_poli ?? '-',
                    'dokter' => $d->jadwalPeriksa->dokter->nama ?? '-',
                    'jadwal' => $d->jadwalPeriksa->hari . ', ' . $d->tanggal_periksa->format('d-m-Y'),
                    'hari_ini' => $d->tanggal_periksa->isToday(),
                ];
            });
    }
}
