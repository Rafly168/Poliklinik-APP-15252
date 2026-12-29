<x-layouts.app title="Rekam Medis">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-slate-800">Rekam Medis Elektronik</h2>
        <a href="{{ auth()->user()->role === 'dokter' ? route('rekam-medis.show.pdf', $pasien->id) : route('rekam-medis.saya.pdf') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-primary hover:bg-primary/90 text-white text-xs font-semibold rounded-lg transition">
            <i class="fas fa-file-pdf"></i> Unduh PDF
        </a>
    </div>

    <div class="card bg-base-100 shadow-md rounded-2xl border border-slate-200 mb-6">
        <div class="card-body">
            <p class="font-bold text-lg">{{ $pasien->nama }}</p>
            <p>No. RM: {{ $pasien->no_rm ?: '-' }} &middot; No. KTP: {{ $pasien->no_ktp ?: '-' }}</p>
            <p>No. HP: {{ $pasien->no_hp ?: '-' }} &middot; Alamat: {{ $pasien->alamat ?: '-' }}</p>
            <p>Total kunjungan: {{ $kunjungan->count() }}</p>
        </div>
    </div>

    @forelse($kunjungan as $d)
    <div class="card bg-base-100 shadow-md rounded-2xl border border-slate-200 mb-4">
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
    @empty
    <p class="text-slate-400">Belum ada riwayat pemeriksaan.</p>
    @endforelse
</x-layouts.app>
