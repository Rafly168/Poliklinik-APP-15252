<?php

namespace App\Http\Controllers;

use App\Models\DaftarPoli;
use App\Models\JadwalPeriksa;

class LayarAntreanController extends Controller
{
    public function index()
    {
        return view('layar-antrean');
    }

    // Sengaja tidak memuat nama pasien: layar ini publik
    public function data()
    {
        $hari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'][now()->dayOfWeek];

        $jadwal = JadwalPeriksa::where('hari', $hari)
            ->with('dokter.poli')
            ->orderBy('jam_mulai')
            ->get()
            ->map(function ($j) {
                $hariIni = DaftarPoli::where('id_jadwal', $j->id)->whereDate('tanggal_periksa', today());
                $terakhir = (clone $hariIni)->whereNotNull('dipanggil_at')->orderByDesc('dipanggil_at')->orderByDesc('id')->first();

                return [
                    'id' => $j->id,
                    'poli' => $j->dokter->poli->nama_poli ?? '-',
                    'dokter' => $j->dokter->nama ?? '-',
                    'jam' => substr($j->jam_mulai, 0, 5) . ' - ' . substr($j->jam_selesai, 0, 5),
                    'nomor' => $terakhir?->no_antrian,
                    'stamp' => $terakhir ? $terakhir->id . '-' . $terakhir->dipanggil_at->format('Uu') : null,
                    'menunggu' => (clone $hariIni)->whereDoesntHave('periksas')->count(),
                ];
            });

        return response()->json([
            'hari' => $hari . ', ' . now()->format('d-m-Y'),
            'jadwal' => $jadwal,
        ]);
    }
}
