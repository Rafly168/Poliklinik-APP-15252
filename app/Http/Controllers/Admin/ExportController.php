<?php

namespace App\Http\Controllers\Admin;

use App\Exports\DataExport;
use App\Http\Controllers\Controller;
use App\Models\Obat;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class ExportController extends Controller
{
    public function __invoke(string $jenis, string $format)
    {
        [$judul, $kolom, $baris] = match ($jenis) {
            'dokter' => ['Data Dokter',
                ['Nama', 'Email', 'No. KTP', 'No. HP', 'Alamat', 'Poli'],
                User::where('role', 'dokter')->with('poli')->get()->map(fn ($u) => [
                    $u->nama, $u->email, $u->no_ktp, $u->no_hp, $u->alamat, $u->poli->nama_poli ?? '-',
                ])],
            'pasien' => ['Data Pasien',
                ['No. RM', 'Nama', 'Email', 'No. KTP', 'No. HP', 'Alamat'],
                User::where('role', 'pasien')->get()->map(fn ($u) => [
                    $u->no_rm ?? '-', $u->nama, $u->email, $u->no_ktp, $u->no_hp, $u->alamat,
                ])],
            'obat' => ['Data Obat',
                ['Nama Obat', 'Kemasan', 'Stok', 'Harga (Rp)'],
                Obat::all()->map(fn ($o) => [$o->nama_obat, $o->kemasan ?? '-', $o->stok, $o->harga])],
        };

        $file = str($judul)->slug() . '-' . now()->format('Ymd');

        if ($format === 'excel') {
            return Excel::download(new DataExport($kolom, $baris), "$file.xlsx");
        }

        return Pdf::loadView('exports.table', compact('judul', 'kolom', 'baris'))
            ->setPaper('a4', 'landscape')
            ->download("$file.pdf");
    }
}
