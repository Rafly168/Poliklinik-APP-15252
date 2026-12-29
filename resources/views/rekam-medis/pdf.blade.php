<!DOCTYPE html>
<html><head><meta charset="utf-8"><style>body{font-family:DejaVu Sans,sans-serif;font-size:11px}table{width:100%;border-collapse:collapse}th,td{border:1px solid #999;padding:5px;text-align:left}th{background:#eee}</style></head><body>
    <h2>Rekam Medis - Poliklinik</h2>
    <p>{{ $pasien->nama }} | No. RM: {{ $pasien->no_rm ?: '-' }} | No. KTP: {{ $pasien->no_ktp ?: '-' }}</p>
    <p>Alamat: {{ $pasien->alamat ?: '-' }}</p>
    @forelse($kunjungan as $d)
        <hr>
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
    @empty
        <p>Belum ada riwayat pemeriksaan.</p>
    @endforelse
</body></html>
