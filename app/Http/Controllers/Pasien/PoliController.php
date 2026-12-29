<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use App\Models\JadwalPeriksa;
use App\Models\Poli;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PoliController extends Controller
{
    public function get()
    {
        $user = Auth::user();
        $polis = Poli::all();
        $jadwal = JadwalPeriksa::with('dokter', 'dokter.poli')->get();

        return view('pasien.daftar', [
            'user' => $user,
            'polis' => $polis,
            'jadwals' => $jadwal,
        ]);
    }

    public function submit(Request $request)
    {
        $request->validate([
            'id_poli' => 'required|exists:poli,id',
            'id_jadwal' => 'required|exists:jadwal_periksa,id',
            'keluhan' => 'nullable|string',
        ]);

        $tanggal = JadwalPeriksa::findOrFail($request->id_jadwal)->tanggalBerikutnya();

        // Nomor antrean dihitung ulang untuk setiap jadwal dan tanggal
        $nomorTerakhir = (int) DaftarPoli::where('id_jadwal', $request->id_jadwal)
            ->whereDate('tanggal_periksa', $tanggal)
            ->max('no_antrian');

        DaftarPoli::create([
            'id_pasien' => Auth::id(),
            'id_jadwal' => $request->id_jadwal,
            'keluhan' => $request->keluhan,
            'no_antrian' => $nomorTerakhir + 1,
            'tanggal_periksa' => $tanggal,
        ]);

        return redirect()
            ->route('antrean.index')
            ->with('message', 'Berhasil Mendaftar ke Poli')
            ->with('type', 'success');
    }
}