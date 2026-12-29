<?php

namespace App\Http\Controllers;

use App\Models\DaftarPoli;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;

class RekamMedisController extends Controller
{
    public function saya()
    {
        return view('rekam-medis.show', $this->data(auth()->user()));
    }

    public function sayaPdf()
    {
        return $this->pdf(auth()->user());
    }

    public function show($id)
    {
        return view('rekam-medis.show', $this->data($this->pasienDokter($id)));
    }

    public function showPdf($id)
    {
        return $this->pdf($this->pasienDokter($id));
    }

    // Dokter hanya boleh membuka rekam medis pasien yang terdaftar di jadwalnya
    private function pasienDokter($id): User
    {
        abort_unless(
            DaftarPoli::where('id_pasien', $id)
                ->whereHas('jadwalPeriksa', fn ($q) => $q->where('id_dokter', auth()->id()))
                ->exists(),
            403
        );

        return User::where('role', 'pasien')->findOrFail($id);
    }

    private function data(User $pasien): array
    {
        $kunjungan = DaftarPoli::where('id_pasien', $pasien->id)
            ->whereHas('periksas')
            ->with(['jadwalPeriksa.dokter.poli', 'periksas.detailPeriksas.obat'])
            ->latest()
            ->get();

        return compact('pasien', 'kunjungan');
    }

    private function pdf(User $pasien)
    {
        return Pdf::loadView('rekam-medis.pdf', $this->data($pasien))
            ->download('rekam-medis-' . ($pasien->no_rm ?: $pasien->id) . '.pdf');
    }
}
