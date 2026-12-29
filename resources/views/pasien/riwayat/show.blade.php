<x-layouts.app title="Detail Pemeriksaan">
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('riwayat.index') }}" class="flex items-center justify-center w-9 h-9 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-600"><i class="fas fa-arrow-left text-sm"></i></a>
        <h2 class="text-2xl font-bold text-slate-800">Detail Pemeriksaan</h2>
    </div>

    @php $d = $daftar; @endphp
    <div class="card bg-base-100 shadow-md rounded-2xl border border-slate-200">
        <div class="card-body">
            <p class="font-bold">{{ $d->tanggal_periksa?->format('d-m-Y') }} &middot; {{ $d->jadwalPeriksa->dokter->poli->nama_poli ?? '-' }} &middot; {{ $d->jadwalPeriksa->dokter->nama ?? '-' }}</p>
            <p><b>Keluhan:</b> {{ $d->keluhan ?: '-' }}</p>
            @foreach($d->periksas as $p)
            <p><b>Diagnosa:</b> {{ $p->diagnosa ?: '-' }}</p>
            <p><b>Catatan dokter:</b> {{ $p->catatan ?: '-' }}</p>
            <p><b>Obat:</b></p>
            <ul class="list-disc pl-5">
                @forelse($p->detailPeriksas as $detail)
                <li>{{ $detail->obat->nama_obat }} ({{ $detail->obat->kemasan ?? '-' }}) - Rp {{ number_format($detail->obat->harga, 0, ',', '.') }}</li>
                @empty
                <li>Tidak ada obat</li>
                @endforelse
            </ul>
            <p class="font-bold mt-2">Total biaya: Rp {{ number_format($p->biaya_periksa, 0, ',', '.') }}</p>
            @endforeach
        </div>
    </div>
</x-layouts.app>
