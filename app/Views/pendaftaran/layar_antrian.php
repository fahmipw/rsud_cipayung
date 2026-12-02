<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Layar Antrian | Fahmi-Klinik</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #0d9488;
            --accent: #2dd4bf;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background: linear-gradient(160deg, #0b1220 0%, #0f2a2a 55%, #134e4a 100%);
            color: #f1f5f9;
            min-height: 100vh;
        }

        .top-bar {
            background: rgba(255, 255, 255, 0.06);
            border-bottom: 1px solid rgba(255, 255, 255, 0.12);
        }

        .brand-badge {
            background: var(--primary-color);
            border-radius: 10px;
            padding: 6px 10px;
        }

        .hero-card {
            background: rgba(255, 255, 255, 0.07);
            border: 1px solid rgba(45, 212, 191, 0.35);
            border-radius: 24px;
            box-shadow: 0 20px 60px -20px rgba(0, 0, 0, 0.6);
        }

        .hero-label {
            letter-spacing: 0.25em;
            font-size: 0.95rem;
            color: var(--accent);
        }

        .hero-nomor {
            font-size: clamp(7rem, 20vw, 13rem);
            font-weight: 800;
            line-height: 1;
            color: #ffffff;
            text-shadow: 0 0 60px rgba(45, 212, 191, 0.45);
        }

        .hero-nama {
            font-size: clamp(1.4rem, 3.5vw, 2.4rem);
            font-weight: 600;
        }

        @keyframes heroFlash {
            0% { background: rgba(45, 212, 191, 0.45); }
            100% { background: rgba(255, 255, 255, 0.07); }
        }

        .hero-card.flash {
            animation: heroFlash 1.6s ease-out;
        }

        .poli-card {
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 20px;
            height: 100%;
        }

        .poli-nama {
            font-size: 1.25rem;
            font-weight: 700;
        }

        .poli-sedang {
            font-size: clamp(3rem, 7vw, 4.5rem);
            font-weight: 800;
            line-height: 1;
            color: var(--accent);
        }

        .antrian-chip {
            background: rgba(45, 212, 191, 0.14);
            border: 1px solid rgba(45, 212, 191, 0.35);
            border-radius: 12px;
            padding: 8px 12px;
        }

        .antrian-chip .nomor {
            font-size: 1.5rem;
            font-weight: 800;
        }

        .btn-layar {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.25);
            color: #f1f5f9;
        }

        .btn-layar:hover,
        .btn-layar:focus {
            background: rgba(255, 255, 255, 0.2);
            color: #ffffff;
        }

        .btn-layar.aktif {
            background: var(--primary-color);
            border-color: var(--primary-color);
            color: #ffffff;
        }
    </style>
</head>

<body>
    <header class="top-bar sticky-top">
        <div class="container-fluid px-3 px-md-4 py-3 d-flex flex-wrap align-items-center gap-3">
            <div class="d-flex align-items-center gap-2 me-auto">
                <span class="brand-badge"><i class="bi bi-heart-pulse text-white fs-4"></i></span>
                <div>
                    <div class="fw-bold fs-5 lh-1">FAHMI-KLINIK</div>
                    <small class="text-white-50" style="letter-spacing: 0.2em;">LAYAR ANTRIAN</small>
                </div>
            </div>
            <div class="text-end me-2">
                <div class="fw-bold fs-5 lh-1" id="jam">--:--:--</div>
                <small class="text-white-50" id="tanggal">Memuat tanggal...</small>
            </div>
            <button type="button" class="btn btn-layar" id="btnSuara" title="Bunyi saat nomor baru dipanggil">
                <i class="bi bi-volume-mute"></i> Suara: Mati
            </button>
            <button type="button" class="btn btn-layar" id="btnLayarPenuh" title="Tampilkan layar penuh">
                <i class="bi bi-arrows-fullscreen"></i> Layar Penuh
            </button>
        </div>
    </header>

    <main class="container-fluid px-3 px-md-4 py-4">
        <!-- Nomor yang terakhir dipanggil (paling besar, untuk dilihat dari jauh) -->
        <section class="hero-card text-center py-4 px-3 mb-4" id="heroCard">
            <div class="hero-label fw-bold">SEDANG DIPANGGIL</div>
            <div class="hero-nomor" id="heroNomor">&mdash;</div>
            <div class="hero-nama" id="heroNama">Belum ada nomor yang dipanggil</div>
            <div class="text-white-50 fs-5" id="heroPoli">Silakan menunggu — nomor akan muncul di sini saat dipanggil petugas.</div>
        </section>

        <!-- Per poliklinik: sedang dilayani + daftar tunggu -->
        <section>
            <div class="row g-4" id="poliGrid">
                <div class="col-12 text-center text-white-50 py-5">Memuat antrian hari ini...</div>
            </div>
        </section>

        <footer class="text-center text-white-50 small mt-4">
            <span>Diperbarui otomatis tiap 5 detik &bull; Terakhir diperbarui: <span id="terakhirUpdate">-</span></span>
            <span class="d-block mt-1">Halaman ini tidak perlu login &mdash; tampilkan di TV / monitor ruang tunggu.</span>
        </footer>
    </main>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const DATA_URL = '<?= base_url("layar-antrian/data") ?>';
        const REFRESH_MS = 5000;

        let suaraAktif = false;
        let audioCtx = null;
        let nomorTerakhir = null;

        const heroCard = document.getElementById('heroCard');
        const heroNomor = document.getElementById('heroNomor');
        const heroNama = document.getElementById('heroNama');
        const heroPoli = document.getElementById('heroPoli');
        const poliGrid = document.getElementById('poliGrid');
        const terakhirUpdate = document.getElementById('terakhirUpdate');
        const btnSuara = document.getElementById('btnSuara');

        // Jam + tanggal berjalan
        function tickJam() {
            const kini = new Date();
            document.getElementById('jam').textContent = kini.toLocaleTimeString('id-ID');
            document.getElementById('tanggal').textContent =
                kini.toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
        }
        tickJam();
        setInterval(tickJam, 1000);

        // Bunyi panggilan: dua nada (do-mi) lewat Web Audio API.
        // AudioContext hanya boleh dibuat setelah interaksi pengguna,
        // jadi bunyi hanya aktif kalau tombol Suara ditekan.
        function bunyiPanggilan() {
            if (!suaraAktif || !audioCtx) return;
            const nada = [880, 1174.66];
            let t = audioCtx.currentTime;
            nada.forEach((freq) => {
                const osc = audioCtx.createOscillator();
                const gain = audioCtx.createGain();
                osc.type = 'sine';
                osc.frequency.value = freq;
                gain.gain.setValueAtTime(0.0001, t);
                gain.gain.exponentialRampToValueAtTime(0.25, t + 0.03);
                gain.gain.exponentialRampToValueAtTime(0.0001, t + 0.45);
                osc.connect(gain).connect(audioCtx.destination);
                osc.start(t);
                osc.stop(t + 0.5);
                t += 0.5;
            });
        }

        btnSuara.addEventListener('click', () => {
            suaraAktif = !suaraAktif;
            if (suaraAktif) {
                if (!audioCtx) audioCtx = new (window.AudioContext || window.webkitAudioContext)();
                if (audioCtx.state === 'suspended') audioCtx.resume();
                btnSuara.classList.add('aktif');
                btnSuara.innerHTML = '<i class="bi bi-volume-up"></i> Suara: Nyala';
                bunyiPanggilan();
            } else {
                btnSuara.classList.remove('aktif');
                btnSuara.innerHTML = '<i class="bi bi-volume-mute"></i> Suara: Mati';
            }
        });

        document.getElementById('btnLayarPenuh').addEventListener('click', () => {
            if (document.fullscreenElement) {
                document.exitFullscreen();
            } else {
                document.documentElement.requestFullscreen();
            }
        });

        function el(tag, cls, teks) {
            const node = document.createElement(tag);
            if (cls) node.className = cls;
            if (teks !== undefined && teks !== null) node.textContent = teks;
            return node;
        }

        function render(data) {
            const terakhir = data.terakhir_dipanggil;
            const kodeBaru = terakhir ? terakhir.kode_poliklinik + '-' + terakhir.nomor_antrian : null;

            if (terakhir) {
                heroNomor.textContent = String(terakhir.nomor_antrian).padStart(3, '0');
                heroNama.textContent = terakhir.nama;
                heroPoli.textContent = 'Silakan menuju ' + terakhir.nama_poliklinik + '.';
                if (nomorTerakhir !== null && kodeBaru !== nomorTerakhir) {
                    heroCard.classList.remove('flash');
                    void heroCard.offsetWidth; // restart animasi
                    heroCard.classList.add('flash');
                    bunyiPanggilan();
                }
            } else {
                heroNomor.textContent = '—';
                heroNama.textContent = 'Belum ada nomor yang dipanggil';
                heroPoli.textContent = 'Silakan menunggu — nomor akan muncul di sini saat dipanggil petugas.';
            }
            nomorTerakhir = kodeBaru;

            poliGrid.innerHTML = '';
            if (!data.poli || data.poli.length === 0) {
                poliGrid.appendChild(el('div', 'col-12 text-center text-white-50 py-5', 'Belum ada poliklinik aktif.'));
                return;
            }

            data.poli.forEach((poli) => {
                const col = el('div', 'col-12 col-md-6 col-xl-4');
                const card = el('div', 'poli-card p-4');

                const kepala = el('div', 'd-flex justify-content-between align-items-center mb-3');
                kepala.appendChild(el('div', 'poli-nama', poli.nama_poliklinik));
                kepala.appendChild(el('span', 'badge rounded-pill', poli.kode_poliklinik));
                kepala.lastChild.style.cssText = 'background: rgba(45,212,191,.18); color: #2dd4bf;';
                card.appendChild(kepala);

                card.appendChild(el('div', 'text-white-50 small', 'SEDANG DILAYANI'));
                const sedang = el('div', 'poli-sedang mb-1',
                    poli.sedang_dipanggil ? String(poli.sedang_dipanggil.nomor_antrian).padStart(3, '0') : '—');
                card.appendChild(sedang);
                card.appendChild(el('div', 'fs-5 mb-3',
                    poli.sedang_dipanggil ? poli.sedang_dipanggil.nama : 'Belum ada yang dipanggil'));

                card.appendChild(el('div', 'text-white-50 small mb-2', 'BERIKUTNYA'));
                if (poli.menunggu && poli.menunggu.length > 0) {
                    poli.menunggu.forEach((item) => {
                        const chip = el('div', 'antrian-chip d-flex justify-content-between align-items-center mb-2');
                        chip.appendChild(el('span', 'nomor', String(item.nomor_antrian).padStart(3, '0')));
                        chip.appendChild(el('span', 'fs-5', item.nama));
                        card.appendChild(chip);
                    });
                } else {
                    card.appendChild(el('div', 'text-white-50', 'Tidak ada yang menunggu.'));
                }

                const kaki = el('div', 'd-flex gap-3 text-white-50 small mt-3');
                kaki.appendChild(el('span', '', 'Menunggu: ' + poli.jumlah_menunggu));
                kaki.appendChild(el('span', '', 'Selesai: ' + poli.jumlah_selesai));
                card.appendChild(kaki);

                col.appendChild(card);
                poliGrid.appendChild(col);
            });
        }

        async function muatData() {
            try {
                const res = await fetch(DATA_URL);
                const hasil = await res.json();
                if (res.ok && hasil.data) {
                    render(hasil.data);
                    terakhirUpdate.textContent = new Date().toLocaleTimeString('id-ID');
                }
            } catch (e) {
                // Biarkan tampilan terakhir tetap tampil; coba lagi 5 detik berikutnya.
                console.error('Gagal memuat data antrian:', e);
            }
        }

        muatData();
        setInterval(muatData, REFRESH_MS);
    </script>
</body>

</html>
