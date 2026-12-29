<?php

namespace App\Http\Controllers\Dokter;

use App\Exceptions\StokObatHabisException;
use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use App\Models\DetailPeriksa;
use App\Models\Obat;
use App\Models\Periksa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PeriksaPasienController extends Controller
{
    public function index()
    {
        $dokterId = Auth::id();

        $daftarPasien = DaftarPoli::with(['pasien', 'jadwalPeriksa', 'periksas'])
            ->whereHas('jadwalPeriksa', function ($query) use ($dokterId) {
                $query->where('id_dokter', $dokterId);
            })
            ->orderBy('no_antrian')
            ->get();

        return view('dokter.periksa-pasien.index', compact('daftarPasien'));
    }

    public function create($id)
    {
        $obats = Obat::all();
        return view('dokter.periksa-pasien.create', compact('obats', 'id'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_daftar_poli' => 'required|exists:daftar_poli,id',
            'obat_json' => 'required',
            'catatan' => 'nullable|string',
            'diagnosa' => 'nullable|string|max:255',
        ]);

        // Pasien harus milik dokter yang login dan belum pernah diperiksa
        $daftar = DaftarPoli::whereHas('jadwalPeriksa', fn ($q) => $q->where('id_dokter', Auth::id()))
            ->whereDoesntHave('periksas')
            ->find($request->id_daftar_poli);

        if (! $daftar) {
            return redirect()
                ->route('periksa-pasien.index')
                ->with('error', 'Pasien tidak ditemukan atau sudah diperiksa.');
        }

        $obatIds = collect(json_decode($request->obat_json, true))
            ->filter(fn ($id) => is_numeric($id))
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();

        try {
            DB::transaction(function () use ($request, $daftar, $obatIds) {
                // Kunci baris obat supaya dua dokter tidak mengurangi stok yang sama bersamaan
                $obats = Obat::whereIn('id', $obatIds)->lockForUpdate()->get();

                foreach ($obats as $obat) {
                    if ($obat->stok < 1) {
                        throw new StokObatHabisException($obat->nama_obat);
                    }
                }

                $periksa = Periksa::create([
                    'id_daftar_poli' => $daftar->id,
                    'tgl_periksa' => now(),
                    'catatan' => $request->catatan,
                    'diagnosa' => $request->diagnosa,
                    // Biaya dihitung di server: jasa dokter + harga obat
                    'biaya_periksa' => 150000 + $obats->sum('harga'),
                ]);

                foreach ($obats as $obat) {
                    DetailPeriksa::create([
                        'id_periksa' => $periksa->id,
                        'id_obat' => $obat->id,
                    ]);

                    $obat->decrement('stok');
                }
            });
        } catch (StokObatHabisException $e) {
            return back()
                ->withInput()
                ->with('error', 'Stok obat "' . $e->getMessage() . '" sudah habis. Pilih obat lain.');
        }

        return redirect()
            ->route('periksa-pasien.index')
            ->with('success', 'Data periksa berhasil disimpan dan stok obat diperbarui.');
    }
}
