<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Layar Antrean - Poliklinik</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #0f172a; color: #e2e8f0; min-height: 100vh; padding: 28px; }
        header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 28px; }
        h1 { font-size: 32px; font-weight: 800; color: #fff; }
        .tanggal { font-size: 20px; color: #94a3b8; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(340px, 1fr)); gap: 24px; }
        .card { background: #1e293b; border: 3px solid #334155; border-radius: 24px; padding: 28px; text-align: center; transition: .3s; }
        .card.baru { border-color: #818cf8; background: #312e81; animation: kedip 1s ease-in-out 6; }
        @keyframes kedip { 50% { transform: scale(1.03); } }
        .poli { font-size: 28px; font-weight: 800; color: #fff; }
        .dokter { font-size: 18px; color: #a5b4fc; margin-top: 4px; }
        .jam { font-size: 15px; color: #94a3b8; margin-bottom: 12px; }
        .label { font-size: 15px; text-transform: uppercase; letter-spacing: .15em; color: #94a3b8; }
        .nomor { font-size: 120px; line-height: 1.1; font-weight: 800; color: #fff; }
        .nomor.kosong { color: #475569; }
        .menunggu { font-size: 17px; color: #cbd5e1; }
        .kosong-semua { text-align: center; font-size: 24px; color: #64748b; padding: 80px 0; grid-column: 1 / -1; }
        #overlay { position: fixed; inset: 0; background: rgba(15, 23, 42, .96); display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 16px; z-index: 10; }
        #overlay p { color: #94a3b8; }
        button { font-family: inherit; cursor: pointer; border: 0; border-radius: 14px; font-weight: 700; }
        #btnAktif { background: #4f46e5; color: #fff; font-size: 22px; padding: 18px 36px; }
        #btnAktif:hover { background: #4338ca; }
        .tools { position: fixed; right: 20px; bottom: 20px; display: flex; gap: 10px; align-items: center; }
        .tools button { background: #1e293b; color: #cbd5e1; padding: 10px 16px; font-size: 14px; border: 1px solid #334155; }
        .tools span { font-size: 13px; color: #64748b; }
    </style>
</head>

<body>

    <div id="overlay">
        <h1><i class="fas fa-tv"></i> Layar Antrean</h1>
        <p>Klik sekali untuk mengaktifkan suara panggilan.</p>
        <button id="btnAktif"><i class="fas fa-volume-high"></i> Aktifkan Suara</button>
    </div>

    <header>
        <h1><i class="fas fa-hospital"></i> Antrean Poliklinik</h1>
        <div class="tanggal" id="tanggal">-</div>
    </header>

    <div class="grid" id="grid"></div>

    <div class="tools">
        <span id="infoSuara"></span>
        <button id="btnTes"><i class="fas fa-bullhorn"></i> Tes Suara</button>
    </div>

    <script>
        const URL_DATA = "{{ route('layar-antrean.data') }}";
        const POLL_MS = 3000;

        let suaraAktif = false;
        let pertama = true;
        const terakhirDilihat = {};   // id jadwal -> stamp panggilan terakhir
        const sorotSampai = {};       // id jadwal -> waktu sorotan berakhir
        let renderTerakhir = '';

        // ---- angka -> kata (bahasa Indonesia), supaya terbaca benar di suara apa pun
        function terbilang(n) {
            const s = ['', 'satu', 'dua', 'tiga', 'empat', 'lima', 'enam', 'tujuh', 'delapan', 'sembilan', 'sepuluh', 'sebelas'];
            if (n < 12) return s[n];
            if (n < 20) return terbilang(n - 10) + ' belas';
            if (n < 100) return terbilang(Math.floor(n / 10)) + ' puluh' + (n % 10 ? ' ' + terbilang(n % 10) : '');
            if (n < 200) return 'seratus' + (n % 100 ? ' ' + terbilang(n % 100) : '');
            if (n < 1000) return terbilang(Math.floor(n / 100)) + ' ratus' + (n % 100 ? ' ' + terbilang(n % 100) : '');
            return String(n);
        }

        function pilihSuara() {
            const daftar = speechSynthesis.getVoices();
            return daftar.find(v => v.lang.toLowerCase().startsWith('id')) || null;
        }

        function ucapkan(teks) {
            if (!suaraAktif || !('speechSynthesis' in window)) return;
            const u = new SpeechSynthesisUtterance(teks);
            u.lang = 'id-ID';
            u.rate = 0.9;
            const v = pilihSuara();
            if (v) u.voice = v;
            speechSynthesis.speak(u);   // antrean ucapan diurus browser, jadi tidak saling menimpa
        }

        function umumkan(j) {
            ucapkan(`Nomor antrean ${terbilang(j.nomor)}, silakan menuju ${j.poli}`);
        }

        document.getElementById('btnAktif').onclick = () => {
            suaraAktif = true;
            document.getElementById('overlay').style.display = 'none';
            if ('speechSynthesis' in window) {
                speechSynthesis.getVoices();
                const u = new SpeechSynthesisUtterance(' ');
                u.volume = 0;
                speechSynthesis.speak(u);
            }
            cekSuara();
        };

        document.getElementById('btnTes').onclick = () => {
            suaraAktif = true;
            ucapkan('Nomor antrean lima, silakan menuju Poli Umum');
        };

        function cekSuara() {
            const el = document.getElementById('infoSuara');
            if (!('speechSynthesis' in window)) { el.textContent = 'Browser tidak mendukung suara'; return; }
            el.textContent = pilihSuara() ? '' : 'Suara bahasa Indonesia tidak ditemukan di perangkat ini';
        }
        if ('speechSynthesis' in window) speechSynthesis.onvoiceschanged = cekSuara;

        function esc(t) {
            const d = document.createElement('div');
            d.textContent = t ?? '';
            return d.innerHTML;
        }

        function gambar(data) {
            document.getElementById('tanggal').textContent = data.hari;
            const grid = document.getElementById('grid');

            if (!data.jadwal.length) {
                renderTerakhir = '';
                grid.innerHTML = '<div class="kosong-semua">Tidak ada jadwal praktik hari ini.</div>';
                return;
            }

            const kunci = JSON.stringify(data) + data.jadwal.map(j => Date.now() < (sorotSampai[j.id] || 0)).join();
            if (kunci === renderTerakhir) return;
            renderTerakhir = kunci;

            grid.innerHTML = data.jadwal.map(j => `
                <div class="card ${Date.now() < (sorotSampai[j.id] || 0) ? 'baru' : ''}">
                    <div class="poli">${esc(j.poli)}</div>
                    <div class="dokter">${esc(j.dokter)}</div>
                    <div class="jam">${esc(j.jam)}</div>
                    <div class="label">Nomor dipanggil</div>
                    <div class="nomor ${j.nomor === null ? 'kosong' : ''}">${j.nomor ?? '-'}</div>
                    <div class="menunggu">Menunggu: <b>${j.menunggu}</b> pasien</div>
                </div>`).join('');
        }

        async function perbarui() {
            try {
                const res = await fetch(URL_DATA, { headers: { Accept: 'application/json' }, cache: 'no-store' });
                if (!res.ok) return;
                const data = await res.json();

                data.jadwal.forEach(j => {
                    // Saat halaman pertama dibuka hanya merekam kondisi, tanpa mengumumkan ulang
                    if (!pertama && j.stamp && terakhirDilihat[j.id] !== j.stamp) {
                        sorotSampai[j.id] = Date.now() + 6000;
                        umumkan(j);
                    }
                    terakhirDilihat[j.id] = j.stamp;
                });
                pertama = false;

                gambar(data);
            } catch (e) { /* koneksi putus sebentar, coba lagi di putaran berikutnya */ }
        }

        perbarui();
        setInterval(perbarui, POLL_MS);
    </script>
</body>

</html>
