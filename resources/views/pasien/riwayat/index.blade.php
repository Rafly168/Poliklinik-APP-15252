<x-layouts.app title="Riwayat Pendaftaran">
    <h2 class="text-2xl font-bold text-slate-800 mb-6">Riwayat Pendaftaran Poli</h2>

    <div class="card bg-base-100 shadow-md rounded-2xl border border-slate-200">
        <div class="overflow-x-auto">
            <table class="table w-full">
                <thead class="bg-slate-50 text-slate-500 uppercase text-xs">
                    <tr><th>Poli</th><th>Dokter</th><th>Tanggal Jadwal</th><th>No. Antrean</th><th>Status</th><th class="text-right">Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse($riwayat as $d)
                    <tr>
                        <td>{{ $d->jadwalPeriksa->dokter->poli->nama_poli ?? '-' }}</td>
                        <td>{{ $d->jadwalPeriksa->dokter->nama ?? '-' }}</td>
                        <td>{{ $d->jadwalPeriksa->hari ?? '-' }}, {{ $d->tanggal_periksa?->format('d-m-Y') }}</td>
                        <td class="font-bold">{{ $d->no_antrian }}</td>
                        <td>
                            @if($d->periksas->isNotEmpty())
                            <span class="badge badge-success">Sudah diperiksa</span>
                            @else
                            <span class="badge badge-warning">Belum diperiksa</span>
                            @endif
                        </td>
                        <td class="text-right">
                            @if($d->periksas->isNotEmpty())
                            <a href="{{ route('riwayat.show', $d->id) }}" class="inline-flex items-center gap-2 px-4 py-2 bg-primary hover:bg-primary/90 text-white text-xs font-semibold rounded-lg transition">Detail</a>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center py-12 text-slate-400">Belum ada riwayat pendaftaran</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.app>
