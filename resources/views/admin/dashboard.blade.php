<x-layouts.app title="Admin Dashboard">
    <h1 class="m1-4">Halo Selamat Datang Admin</h1>

    <div class="card bg-base-100 shadow-md rounded-2xl border border-slate-200 max-w-xl mt-6">
        <div class="card-body">
            <h3 class="font-bold text-lg mb-2">
                <i class="fas fa-pills text-primary"></i> Obat Perlu Restok
            </h3>
            @forelse ($obatPerluRestok as $obat)
            <div class="flex items-center justify-between py-2 border-b border-slate-100 last:border-0">
                <span class="text-sm font-semibold text-slate-700">{{ $obat->nama_obat }}</span>
                <span class="text-sm">
                    Stok: {{ $obat->stok }}
                    @if ($obat->status_stok === 'habis')
                    <span class="ml-2 px-2 py-0.5 text-xs font-semibold rounded-full bg-red-100 text-red-600">Habis</span>
                    @else
                    <span class="ml-2 px-2 py-0.5 text-xs font-semibold rounded-full bg-amber-100 text-amber-600">Menipis</span>
                    @endif
                </span>
            </div>
            @empty
            <p class="text-sm text-slate-400">Semua stok obat aman.</p>
            @endforelse
        </div>
    </div>
</x-layouts.app>