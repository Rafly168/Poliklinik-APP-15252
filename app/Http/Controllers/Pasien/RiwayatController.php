<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;

class RiwayatController extends Controller
{
    private function milikSaya()
    {
        return DaftarPoli::where('id_pasien', auth()->id())
            ->with(['jadwalPeriksa.dokter.poli', 'periksas.detailPeriksas.obat']);
    }

    public function index()
    {
        $riwayat = $this->milikSaya()->latest()->latest('id')->get();

        return view('pasien.riwayat.index', compact('riwayat'));
    }

    public function show($id)
    {
        $daftar = $this->milikSaya()->whereHas('periksas')->findOrFail($id);

        return view('pasien.riwayat.show', compact('daftar'));
    }
}
