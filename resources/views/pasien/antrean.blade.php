<x-layouts.app title="Antrean Saya">
    <h2 class="text-2xl font-bold text-slate-800 mb-1">Nomor Antrean Saya</h2>
    <p class="text-sm text-slate-500 mb-6">Diperbarui otomatis setiap 10 detik.</p>

    @if(session('message'))
    <div class="alert alert-success mb-4">{{ session('message') }}</div>
    @endif

    <div id="antreanList" class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @forelse($antrean as $a)
        <div class="card bg-base-100 shadow-md rounded-2xl border border-slate-200" data-id="{{ $a['id'] }}">
            <div class="card-body text-center">
                <p class="font-semibold">{{ $a['poli'] }} &middot; {{ $a['dokter'] }}</p>
                <p class="text-sm text-slate-500">{{ $a['jadwal'] }}</p>
                <p data-giliran class="{{ $a['giliran'] ? '' : 'hidden' }} text-sm font-bold text-green-600">
                    <i class="fas fa-bullhorn"></i> Giliran Anda! Silakan menuju ruang periksa.
                </p>
                <p class="text-6xl font-extrabold text-primary my-2">{{ $a['nomor'] }}</p>
                <p>Sedang dilayani: <b data-dilayani>{{ $a['hari_ini'] ? ($a['dilayani'] ?? '-') : '-' }}</b></p>
                <p>Antrean di depan Anda: <b data-depan>{{ $a['di_depan'] }}</b></p>
            </div>
        </div>
        @empty
        <p class="text-slate-400">Tidak ada antrean aktif.</p>
        @endforelse
    </div>

    @push('scripts')
    <script>
        setInterval(async () => {
            const res = await fetch("{{ route('antrean.data') }}", { headers: { Accept: 'application/json' } });
            if (!res.ok) return;
            const data = await res.json();
            const cards = document.querySelectorAll('#antreanList [data-id]');
            if (data.length !== cards.length) return location.reload();
            data.forEach(a => {
                const card = document.querySelector(`#antreanList [data-id="${a.id}"]`);
                if (!card) return location.reload();
                card.querySelector('[data-dilayani]').textContent = a.hari_ini ? (a.dilayani ?? '-') : '-';
                card.querySelector('[data-giliran]').classList.toggle('hidden', !a.giliran);
                card.querySelector('[data-depan]').textContent = a.di_depan;
            });
        }, 10000);
    </script>
    @endpush
</x-layouts.app>
