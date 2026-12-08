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
            --primary-hover: #0f766e;
            --bg-base: #f8fafc;
            --text-main: #1e293b;
            --border: #e2e8f0;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--bg-base);
            color: var(--text-main);
            min-height: 100vh;
        }

        .top-bar {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border);
        }

        .brand-badge {
            background: var(--primary-color);
            border-radius: 10px;
            padding: 6px 10px;
        }

        .hero-card {
            background: #ffffff;
            border: 1px solid var(--border);
            border-top: 6px solid var(--primary-color);
            border-radius: 24px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.06);
        }

        .hero-label {
            letter-spacing: 0.25em;
            font-size: 1.25rem;
            color: var(--primary-color);
        }

        .hero-nomor {
            font-size: clamp(9rem, 24vw, 16rem);
            font-weight: 800;
            line-height: 1;
            color: var(--primary-color);
        }

        .hero-nama {
            font-size: clamp(2rem, 4.5vw, 3.2rem);
            font-weight: 600;
        }

        .hero-poli {
            font-size: 1.5rem;
        }

        @keyframes heroFlash {
            0% { background: rgba(13, 148, 136, 0.12); }
            100% { background: #ffffff; }
        }

        .hero-card.flash {
            animation: heroFlash 1.6s ease-out;
        }

        .poli-card {
            background: #ffffff;
            border: 1px solid var(--border);
            border-top: 5px solid var(--primary-color);
            border-radius: 20px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05);
            height: 100%;
        }

        .poli-nama {
            font-size: 1.6rem;
            font-weight: 700;
        }

        .poli-label {
            font-size: 1rem;
            letter-spacing: 0.12em;
            font-weight: 600;
        }

        .poli-sedang {
            font-size: clamp(4rem, 8vw, 5.5rem);
            font-weight: 800;
            line-height: 1;
            color: var(--primary-color);
        }

        .sedang-nama {
            font-size: 1.5rem;
            font-weight: 600;
        }

        .chip-nama {
            font-size: 1.4rem;
        }

        .antrian-chip {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 10px 14px;
        }

        .antrian-chip .nomor {
            font-size: 2rem;
            font-weight: 800;
        }

        /* Jam + tanggal di tengah atas — tanggal di atas, jam di bawah,
           keduanya sama besar dan mudah dibaca dari jauh. */
        .jam-besar {
            font-size: clamp(1.8rem, 3vw, 2.6rem);
            font-weight: 800;
            line-height: 1.15;
            letter-spacing: 0.02em;
        }

        .tanggal-besar {
            font-size: clamp(1.8rem, 3vw, 2.6rem);
            font-weight: 800;
            line-height: 1.15;
        }

        /* Mode layar penuh: tampil bersih, tombol disembunyikan.
           :fullscreen untuk browser modern, class mode-layar-penuh
           sebagai cadangan lewat event fullscreenchange. */
        :fullscreen .tombol-layar,
        :-webkit-full-screen .tombol-layar,
        body.mode-layar-penuh .tombol-layar {
            display: none !important;
        }

        :fullscreen .kaki-layar,
        :-webkit-full-screen .kaki-layar,
        body.mode-layar-penuh .kaki-layar {
            display: none !important;
        }

        .btn-layar {
            background: #ffffff;
            border: 1px solid #cbd5e1;
            color: #334155;
        }

        .btn-layar:hover,
        .btn-layar:focus {
            background: #f1f5f9;
            color: #0f172a;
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
            <div class="d-flex align-items-center gap-2">
                <span class="brand-badge"><i class="bi bi-heart-pulse text-white fs-4"></i></span>
                <div>
                    <div class="fw-bold fs-5 lh-1">FAHMI-KLINIK</div>
                    <small class="text-muted" style="letter-spacing: 0.2em;">LAYAR ANTRIAN</small>
                </div>
            </div>
            <div class="flex-grow-1 text-center">
                <div class="tanggal-besar" id="tanggal">Memuat tanggal...</div>
                <div class="jam-besar" id="jam">--:--:-- WIB</div>
            </div>
            <div class="d-flex gap-2 tombol-layar">
                <button type="button" class="btn btn-layar" id="btnSuara" title="Bunyi dan suara saat nomor baru dipanggil">
                    <i class="bi bi-volume-mute"></i> Suara: Mati
                </button>
                <button type="button" class="btn btn-layar" id="btnUlangiSuara" title="Ulangi panggilan suara terakhir">
                    <i class="bi bi-megaphone"></i> Ulangi Panggilan
                </button>
                <button type="button" class="btn btn-layar" id="btnLayarPenuh" title="Tampilkan layar penuh">
                    <i class="bi bi-arrows-fullscreen"></i> Layar Penuh
                </button>
            </div>
        </div>
    </header>

    <main class="container-fluid px-3 px-md-4 py-4">
        <!-- Nomor yang terakhir dipanggil (paling besar, untuk dilihat dari jauh) -->
        <section class="hero-card text-center py-4 px-3 mb-4" id="heroCard">
            <div class="hero-label fw-bold" id="heroLabel">SEDANG DIPANGGIL</div>
            <div class="hero-nomor" id="heroNomor">&mdash;</div>
            <div class="hero-nama" id="heroNama">Belum ada nomor yang dipanggil</div>
            <div class="mt-2" id="heroPrioritas" style="display: none;">
                <span class="badge rounded-pill px-3 py-2" style="background-color: #fef3c7; color: #92400e;">JALUR PRIORITAS</span>
            </div>
            <div class="text-muted hero-poli" id="heroPoli">Silakan menunggu — nomor akan muncul di sini saat dipanggil petugas.</div>
        </section>

        <!-- Per poliklinik: sedang dilayani + daftar tunggu -->
        <section>
            <div class="row g-4" id="poliGrid">
                <div class="col-12 text-center text-muted py-5">Memuat antrian hari ini...</div>
            </div>
        </section>

        <footer class="kaki-layar text-center text-muted small mt-4">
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
        let panggilanTerakhir = null;

        const heroCard = document.getElementById('heroCard');
        const heroLabel = document.getElementById('heroLabel');
        const heroNomor = document.getElementById('heroNomor');
        const heroNama = document.getElementById('heroNama');
        const heroPoli = document.getElementById('heroPoli');
        const heroPrioritas = document.getElementById('heroPrioritas');
        const poliGrid = document.getElementById('poliGrid');
        const terakhirUpdate = document.getElementById('terakhirUpdate');
        const btnSuara = document.getElementById('btnSuara');
        const btnUlangiSuara = document.getElementById('btnUlangiSuara');

        // Jam + tanggal berjalan — format Indonesia: "14:26:10 WIB",
        // tanggal "Selasa, 8 Desember 2026".
        function formatJamWIB(tanggal) {
            const dua = (n) => String(n).padStart(2, '0');
            return dua(tanggal.getHours()) + ':' + dua(tanggal.getMinutes()) + ':' + dua(tanggal.getSeconds()) + ' WIB';
        }
        function tickJam() {
            const kini = new Date();
            document.getElementById('jam').textContent = formatJamWIB(kini);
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
            if (suaraAktif) {
                matikanSuara();
            } else {
                aktifkanSuara();
                bunyiPanggilan();
            }
        });

        function aktifkanSuara() {
            suaraAktif = true;
            if (!audioCtx) audioCtx = new (window.AudioContext || window.webkitAudioContext)();
            if (audioCtx.state === 'suspended') audioCtx.resume();
            btnSuara.classList.add('aktif');
            btnSuara.innerHTML = '<i class="bi bi-volume-up"></i> Suara: Nyala';
        }

        function matikanSuara() {
            suaraAktif = false;
            if ('speechSynthesis' in window) window.speechSynthesis.cancel();
            btnSuara.classList.remove('aktif');
            btnSuara.innerHTML = '<i class="bi bi-volume-mute"></i> Suara: Mati';
        }

        // Panggilan suara (Text-to-Speech Bahasa Indonesia): setelah bunyi
        // dua nada, sebutkan nomor + nama depan + poli tujuan. Nama yang
        // diucapkan hanya nama depan, sama seperti yang tampil di layar.
        // Nomor diucapkan huruf + tiap digit ("A 0 0 1") supaya TTS
        // membacanya "A nol nol satu", bukan "A seribu satu".
        function umumkanSuara(nomorSuara, nama, poliNama) {
            if (!suaraAktif || !('speechSynthesis' in window)) return;
            window.speechSynthesis.cancel();
            const teks = 'Nomor antrean ' + nomorSuara + ', atas nama ' + nama + ', silakan menuju ke ' + poliNama + '.';
            const ucap = new SpeechSynthesisUtterance(teks);
            ucap.lang = 'id-ID';
            ucap.rate = 0.95;
            window.speechSynthesis.speak(ucap);
        }

        // Ulangi panggilan terakhir (bunyi + suara). Kalau suara masih
        // mati, tombol ini sekaligus menyalakannya — karena menekan tombol
        // ini memang berarti petugas/pasien ingin mendengar panggilan.
        btnUlangiSuara.addEventListener('click', () => {
            if (!panggilanTerakhir) return;
            if (!suaraAktif) aktifkanSuara();
            bunyiPanggilan();
            const p = panggilanTerakhir;
            setTimeout(() => umumkanSuara(p.nomorSuara, p.nama, p.poli), 1100);
        });

        document.getElementById('btnLayarPenuh').addEventListener('click', () => {
            if (document.fullscreenElement) {
                document.exitFullscreen();
            } else {
                document.documentElement.requestFullscreen();
            }
        });

        // Mode layar penuh: sembunyikan tombol (cadangan CSS :fullscreen).
        document.addEventListener('fullscreenchange', () => {
            document.body.classList.toggle('mode-layar-penuh', !!document.fullscreenElement);
        });

        function el(tag, cls, teks) {
            const node = document.createElement(tag);
            if (cls) node.className = cls;
            if (teks !== undefined && teks !== null) node.textContent = teks;
            return node;
        }

        // Warna tiap poliklinik — sama dengan badge poli di halaman
        // pendaftaran, supaya warnanya konsisten di seluruh aplikasi.
        // POL-001 -> teal, POL-002 -> biru, POL-003 -> kuning, dst.
        const POLI_WARNA = [
            { bg: '#f0fdfa', fg: '#0f766e', border: '#ccfbf1' },
            { bg: '#eff6ff', fg: '#1d4ed8', border: '#dbeafe' },
            { bg: '#fffbeb', fg: '#b45309', border: '#fde68a' },
            { bg: '#f5f3ff', fg: '#6d28d9', border: '#ddd6fe' },
            { bg: '#fff1f2', fg: '#be123c', border: '#fecdd3' },
            { bg: '#f1f5f9', fg: '#334155', border: '#e2e8f0' },
        ];
        function poliWarna(kode) {
            const m = String(kode || '').match(/(\d+)$/);
            let i;
            if (m) { i = (parseInt(m[1], 10) - 1) % POLI_WARNA.length; }
            else { let h = 0; for (const c of String(kode || '')) h += c.charCodeAt(0); i = h % POLI_WARNA.length; }
            return POLI_WARNA[i];
        }

        function render(data) {
            const terakhir = data.terakhir_dipanggil;
            // Kunci berubah kalau nomor berganti ATAU nomor yang sama
            // dipanggil ulang (waktu panggil berubah) — keduanya memicu
            // kedipan + bunyi di layar.
            const kodeBaru = terakhir ? terakhir.kode_poliklinik + '-' + terakhir.nomor_antrian + '-' + (terakhir.dipanggil_pada || '') : null;

            if (terakhir) {
                // Hero mengikuti warna poli yang sedang dipanggil.
                const wHero = poliWarna(terakhir.kode_poliklinik);
                heroCard.style.borderTopColor = wHero.fg;
                heroLabel.style.color = wHero.fg;
                heroNomor.style.color = wHero.fg;
                heroNomor.textContent = terakhir.nomor_tampil || '—';
                heroNama.textContent = terakhir.nama;
                heroPoli.textContent = 'Silakan menuju ' + terakhir.nama_poliklinik + '.';
                heroPrioritas.style.display = terakhir.prioritas ? 'block' : 'none';
                panggilanTerakhir = {
                    nomor: terakhir.nomor_tampil || '',
                    nomorSuara: terakhir.nomor_suara || '',
                    nama: terakhir.nama,
                    poli: terakhir.nama_poliklinik
                };
                if (nomorTerakhir !== null && kodeBaru !== nomorTerakhir) {
                    heroCard.classList.remove('flash');
                    void heroCard.offsetWidth; // restart animasi
                    heroCard.classList.add('flash');
                    bunyiPanggilan();
                    const p = panggilanTerakhir;
                    setTimeout(() => umumkanSuara(p.nomorSuara, p.nama, p.poli), 1100);
                }
            } else {
                heroCard.style.borderTopColor = '';
                heroLabel.style.color = '';
                heroNomor.style.color = '';
                heroNomor.textContent = '—';
                heroNama.textContent = 'Belum ada nomor yang dipanggil';
                heroPoli.textContent = 'Silakan menunggu — nomor akan muncul di sini saat dipanggil petugas.';
                heroPrioritas.style.display = 'none';
            }
            nomorTerakhir = kodeBaru;

            poliGrid.innerHTML = '';
            if (!data.poli || data.poli.length === 0) {
                poliGrid.appendChild(el('div', 'col-12 text-center text-muted py-5', 'Belum ada poliklinik aktif.'));
                return;
            }

            data.poli.forEach((poli) => {
                const w = poliWarna(poli.kode_poliklinik);
                const col = el('div', 'col-12 col-md-6 col-xl-4');
                const card = el('div', 'poli-card p-4');
                card.style.borderTopColor = w.fg;

                const kepala = el('div', 'd-flex justify-content-between align-items-center mb-3');
                kepala.appendChild(el('div', 'poli-nama', poli.nama_poliklinik));
                kepala.appendChild(el('span', 'badge rounded-pill', poli.kode_poliklinik));
                kepala.lastChild.style.cssText = 'background: ' + w.bg + '; color: ' + w.fg + '; border: 1px solid ' + w.border + ';';
                card.appendChild(kepala);

                card.appendChild(el('div', 'poli-label text-muted', 'SEDANG DILAYANI'));
                const sedang = el('div', 'poli-sedang mb-1',
                    poli.sedang_dipanggil ? (poli.sedang_dipanggil.nomor_tampil || '—') : '—');
                sedang.style.color = w.fg;
                card.appendChild(sedang);
                const sedangNama = el('div', 'sedang-nama mb-3',
                    poli.sedang_dipanggil ? poli.sedang_dipanggil.nama : 'Belum ada yang dipanggil');
                if (poli.sedang_dipanggil && poli.sedang_dipanggil.prioritas) {
                    const prio = el('span', '', 'PRIORITAS');
                    prio.style.cssText = 'font-size: 0.8rem; letter-spacing: 0.1em; background-color: #fef3c7; color: #92400e; border-radius: 999px; padding: 2px 8px; font-weight: 700; vertical-align: middle; margin-left: 8px;';
                    sedangNama.appendChild(prio);
                }
                card.appendChild(sedangNama);

                card.appendChild(el('div', 'poli-label text-muted mb-2', 'BERIKUTNYA'));
                if (poli.menunggu && poli.menunggu.length > 0) {
                    poli.menunggu.forEach((item) => {
                        const chip = el('div', 'antrian-chip d-flex justify-content-between align-items-center mb-2');
                        const nomorEl = el('span', 'nomor', item.nomor_tampil || '—');
                        nomorEl.style.color = w.fg;
                        chip.appendChild(nomorEl);
                        const kanan = el('div', 'd-flex align-items-center gap-2');
                        kanan.appendChild(el('span', 'chip-nama', item.nama));
                        if (item.prioritas) {
                            const prio = el('span', '', 'PRIORITAS');
                            prio.style.cssText = 'font-size: 0.8rem; letter-spacing: 0.1em; background-color: #fef3c7; color: #92400e; border-radius: 999px; padding: 2px 8px; font-weight: 700;';
                            kanan.appendChild(prio);
                        }
                        chip.appendChild(kanan);
                        card.appendChild(chip);
                    });
                } else {
                    card.appendChild(el('div', 'text-muted', 'Tidak ada yang menunggu.'));
                }

                const kaki = el('div', 'd-flex gap-3 text-muted small mt-3');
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
                    terakhirUpdate.textContent = formatJamWIB(new Date());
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
