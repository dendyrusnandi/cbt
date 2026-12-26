<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no">
    <title><?= e($title) ?></title>
    <link rel="icon" type="image/x-icon" href="<?= e(url('/assets/img')) ?>/cbt.png" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="<?= e(url('/assets/cbt')) ?>/bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <style>
        :root {
            --bg: #f8fafc;
            --surface: #ffffff;
            --border: #e2e8f0;
            --border-strong: #cbd5e1;
            --ink: #0f172a;
            --body: #334155;
            --muted: #64748b;
            --primary: #2563eb;
            --primary-hover: #1d4ed8;
            --primary-soft: #eff6ff;
            --primary-border: #bfdbfe;
        }
        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            margin: 0;
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: var(--bg);
            color: var(--body);
            -webkit-font-smoothing: antialiased;
        }
        a { text-decoration: none; }

        .ft-nav {
            position: sticky;
            top: 0;
            z-index: 100;
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border);
        }
        .ft-nav-inner {
            max-width: 1120px;
            margin: 0 auto;
            padding: 13px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }
        .ft-brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: var(--ink);
            font-weight: 800;
            font-size: 15.5px;
            letter-spacing: -0.02em;
        }
        .ft-brand-ic {
            width: 34px;
            height: 34px;
            border-radius: 9px;
            background: var(--primary-soft);
            border: 1px solid var(--primary-border);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
        }
        .ft-nav-links {
            display: flex;
            align-items: center;
            gap: 18px;
        }
        .ft-nav-links a {
            font-size: 13.5px;
            font-weight: 600;
            color: var(--muted);
        }
        .ft-nav-links a:hover { color: var(--ink); }
        @media (max-width: 767px) { .ft-nav-links { display: none; } }

        .ft-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 9px 18px;
            border-radius: 9px;
            font-size: 13.5px;
            font-weight: 700;
            transition: all 0.15s ease;
            border: 1px solid transparent;
        }
        .ft-btn-primary {
            background: var(--primary);
            color: #ffffff;
        }
        .ft-btn-primary:hover {
            background: var(--primary-hover);
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(37, 99, 235, 0.22);
        }
        .ft-btn-ghost {
            background: #ffffff;
            color: var(--ink);
            border-color: var(--border-strong);
        }
        .ft-btn-ghost:hover {
            background: #f8fafc;
            border-color: var(--primary);
            color: var(--primary);
        }

        .ft-wrap {
            max-width: 1120px;
            margin: 0 auto;
            padding: 0 20px;
        }
        .ft-hero {
            background: #ffffff;
            border-bottom: 1px solid var(--border);
            padding: 44px 0 38px;
            text-align: center;
        }
        .ft-pill {
            display: inline-block;
            padding: 4px 13px;
            border-radius: 999px;
            background: var(--primary-soft);
            border: 1px solid var(--primary-border);
            color: var(--primary-hover);
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 12px;
        }
        .ft-hero h1 {
            font-size: 32px;
            font-weight: 800;
            color: var(--ink);
            letter-spacing: -0.03em;
            margin-bottom: 8px;
        }
        .ft-hero p {
            font-size: 14.5px;
            color: var(--muted);
            margin: 0 auto;
            max-width: 580px;
        }
        @media (max-width: 767px) { .ft-hero h1 { font-size: 24px; } }

        .ft-grid-sec { padding: 36px 0 20px; }
        .ft-card {
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 22px 22px 18px;
            height: 100%;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03);
        }
        .ft-card-head {
            display: flex;
            align-items: center;
            gap: 11px;
            padding-bottom: 14px;
            margin-bottom: 14px;
            border-bottom: 1px solid #f1f5f9;
        }
        .ft-ic {
            width: 34px;
            height: 34px;
            border-radius: 9px;
            background: var(--primary-soft);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .ft-card-head h5 {
            font-size: 15.5px;
            font-weight: 700;
            color: var(--ink);
            margin: 0;
            letter-spacing: -0.01em;
        }
        .ft-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .ft-list li {
            display: flex;
            align-items: center;
            gap: 9px;
            font-size: 13.5px;
            font-weight: 500;
            color: var(--body);
            padding: 6px 0;
            border-bottom: 1px solid #f8fafc;
        }
        .ft-list li:last-child { border-bottom: 0; }
        .ft-check {
            width: 17px;
            height: 17px;
            border-radius: 50%;
            background: var(--primary-soft);
            color: var(--primary);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        /* ==================== DEMO 10 SOAL MATEMATIKA ==================== */
        .demo-sec {
            padding: 40px 0 48px;
            border-top: 1px solid var(--border);
            background: #ffffff;
        }
        .demo-head {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: flex-end;
            gap: 16px;
            margin-bottom: 22px;
        }
        .demo-head h2 {
            font-size: 24px;
            font-weight: 800;
            color: var(--ink);
            letter-spacing: -0.03em;
            margin: 4px 0 4px;
        }
        .demo-head p {
            font-size: 13.5px;
            color: var(--muted);
            margin: 0;
        }
        .demo-tabs {
            display: flex;
            flex-wrap: wrap;
            gap: 7px;
            margin-bottom: 22px;
        }
        .demo-tab {
            border: 1px solid var(--border-strong);
            background: #ffffff;
            color: var(--body);
            font-size: 12.5px;
            font-weight: 600;
            padding: 6px 13px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.15s ease;
        }
        .demo-tab:hover {
            border-color: var(--primary);
            color: var(--primary);
        }
        .demo-tab.active {
            background: var(--primary);
            border-color: var(--primary);
            color: #ffffff;
        }

        .q-card {
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 20px 22px;
            margin-bottom: 16px;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03);
        }
        .q-top {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            padding-bottom: 12px;
            margin-bottom: 14px;
            border-bottom: 1px solid #f1f5f9;
        }
        .q-no {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-weight: 700;
            font-size: 14px;
            color: var(--ink);
        }
        .q-no-badge {
            background: var(--primary-soft);
            color: var(--primary-hover);
            border: 1px solid var(--primary-border);
            border-radius: 6px;
            padding: 2px 9px;
            font-size: 12.5px;
            font-weight: 700;
        }
        .q-type-pill {
            background: #f1f5f9;
            color: var(--body);
            border: 1px solid var(--border);
            border-radius: 6px;
            padding: 3px 9px;
            font-size: 11.5px;
            font-weight: 600;
        }
        .q-text {
            font-size: 14.5px;
            color: var(--ink);
            line-height: 1.65;
            margin-bottom: 14px;
        }
        .q-img {
            display: block;
            max-width: 100%;
            height: auto;
            margin: 12px 0;
        }

        /* PG / Multi / BS Options */
        .opt-list {
            display: grid;
            gap: 8px;
        }
        .opt-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 13px;
            border: 1px solid var(--border);
            border-radius: 9px;
            font-size: 13.5px;
            color: var(--body);
            background: #ffffff;
        }
        .opt-item.correct {
            background: #ecfdf5;
            border-color: #6ee7b7;
            color: #065f46;
            font-weight: 600;
        }
        .opt-key {
            width: 24px;
            height: 24px;
            border-radius: 6px;
            border: 1px solid var(--border-strong);
            background: #f8fafc;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 700;
            flex-shrink: 0;
        }
        .opt-item.correct .opt-key {
            background: #059669;
            border-color: #059669;
            color: #ffffff;
        }
        .q-ans-foot {
            margin-top: 12px;
            padding: 9px 13px;
            border-radius: 8px;
            background: #f8fafc;
            border: 1px solid var(--border);
            font-size: 12.5px;
            color: var(--body);
        }

        /* Matching Preview with Colors & SVG Lines */
        .dm-match-host {
            position: relative;
        }
        .dm-match-svg {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 2;
            overflow: visible;
        }
        .dm-match-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 64px;
        }
        @media (max-width: 640px) {
            .dm-match-grid { grid-template-columns: 1fr; gap: 14px; }
        }
        .dm-col {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .dm-box {
            position: relative;
            z-index: 3;
            padding: 10px 14px;
            border-radius: 9px;
            border: 1.5px solid var(--border-strong);
            font-size: 13.5px;
            font-weight: 600;
            color: #0f172a;
            background: #ffffff;
        }
        .dm-left { text-align: right; }
        .dm-p1 { background: #dbeafe; border-color: #2563eb; }
        .dm-p2 { background: #dcfce7; border-color: #16a34a; }
        .dm-p3 { background: #fef3c7; border-color: #d97706; }
        .dm-p4 { background: #f3e8ff; border-color: #9333ea; }
        .dm-decoy { background: #f8fafc; border-style: dashed; color: #64748b; font-weight: 500; }

        /* Essay Sample Boxes */
        .essay-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }
        @media (max-width: 767px) { .essay-grid { grid-template-columns: 1fr; } }
        .essay-box {
            padding: 13px 15px;
            border-radius: 10px;
            border: 1px solid var(--border);
            background: #f8fafc;
            font-size: 13px;
            line-height: 1.6;
        }
        .essay-box.ai-box {
            background: #eff6ff;
            border-color: var(--primary-border);
        }
        .essay-box-lbl {
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: var(--muted);
            margin-bottom: 6px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .ai-score-pill {
            background: #2563eb;
            color: #ffffff;
            padding: 2px 8px;
            border-radius: 6px;
            font-size: 11.5px;
            font-weight: 700;
        }

        .ft-bottom {
            text-align: center;
            padding: 36px 0 44px;
            background: var(--bg);
            border-top: 1px solid var(--border);
        }
        .ft-footer {
            border-top: 1px solid var(--border);
            background: #ffffff;
            padding: 18px 0;
            font-size: 12.5px;
            color: var(--muted);
            text-align: center;
        }
    </style>
</head>

<body>
    <?php
        $imgBase = url('/assets/img/soal_mtk');
        $checkSvg = '<span class="ft-check"><svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg></span>';

        $categories = [
            [
                'title' => 'Format Soal & Ujian',
                'icon' => '<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line></svg>',
                'items' => [
                    'Pilihan Ganda (PG)',
                    'PG Multiple Choice (Multi Jawaban)',
                    'Benar / Salah',
                    'Mencocokan Pernyataan + Garis Penghubung',
                    'Essai Subjektif',
                    'Ujian Campuran 5-in-1 (Objektif + Essai dalam 1 Lembar)',
                    'Acak Urutan Soal',
                    'Gambar Soal & Rumus Matematika',
                    'Bank Soal Terpadu (Semua Format)',
                    'Impor & Ekspor Excel (.xlsx)',
                    'Cetak Rekap Nilai',
                    'Edit Soal Cepat & Reset Ujian',
                ],
            ],
            [
                'title' => 'Penilaian Otomatis & AI',
                'icon' => '<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="4" y="4" width="16" height="16" rx="2"></rect><rect x="9" y="9" width="6" height="6"></rect><line x1="9" y1="1" x2="9" y2="4"></line><line x1="15" y1="1" x2="15" y2="4"></line><line x1="9" y1="20" x2="9" y2="23"></line><line x1="15" y1="20" x2="15" y2="23"></line></svg>',
                'items' => [
                    'Koreksi Otomatis Soal Objektif',
                    'Penilaian Essai AI Otomatis',
                    'Penilaian Essai AI di Ujian Campuran',
                    'Nilai 1 Siswa & Nilai Semua Siswa Otomatis',
                    'Failover 2 API Key Otomatis',
                    'Hemat Kuota (1 Siswa = 1 Request)',
                    'Fallback Penilaian Lokal Otomatis',
                    'Catatan Hasil Penilaian AI',
                    'Koreksi / Ubah Nilai Manual Guru',
                    'Skor Akhir Gabungan Otomatis',
                ],
            ],
            [
                'title' => 'Anti-Cheat & Proktor',
                'icon' => '<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>',
                'items' => [
                    'Mode Layar Penuh Wajib (Fullscreen)',
                    'Deteksi Pindah Tab & Pindah Aplikasi',
                    'Deteksi Multi-Tab Browser',
                    'Blokir Copy, Cut, Paste, & Drag',
                    'Blokir Klik Kanan & DevTools',
                    'Batas Pelanggaran Otomatis (Auto-Stop)',
                    'Log Aktivitas & Pelanggaran + IP Siswa',
                    'Live Monitoring Proktor Real-Time',
                    'Tambah Waktu & Paksa Selesai Ujian',
                    'Jadwal Buka & Tutup Ujian',
                    'Tampilkan / Sembunyikan Nilai & Pembahasan',
                    'Auto-Submit Waktu Habis & Sembunyikan Materi',
                ],
            ],
            [
                'title' => 'Performa & Akses Serentak',
                'icon' => '<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon></svg>',
                'items' => [
                    'Siap 300+ Siswa Bersamaan',
                    'Simpan Jawaban Otomatis (Batch Save)',
                    'Antrean Masuk Ujian Otomatis',
                    'Antrean Auto-Submit Otomatis',
                    'Indikator Status Koneksi Real-Time',
                    'Auto-Retry Offline (Anti Hilang Jawaban)',
                    'Optimasi Database & Caching Ringan',
                    'Cocok untuk Shared Hosting & VPS',
                ],
            ],
            [
                'title' => 'Pembelajaran & Interaksi',
                'icon' => '<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path></svg>',
                'items' => [
                    'Manajemen Materi Pembelajaran',
                    'Lampiran File & Media Materi',
                    'Manajemen Tugas & Tenggat Waktu',
                    'Pengumpulan & Penilaian Tugas Siswa',
                    'Status Ketepatan Waktu Pengumpulan',
                    'Diskusi / Chat Materi & Tugas',
                    'Notifikasi Materi, Tugas, & Ujian',
                ],
            ],
            [
                'title' => 'Manajemen Sekolah & Role',
                'icon' => '<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>',
                'items' => [
                    'Multi-Role (Admin, Guru, Siswa)',
                    'Dashboard Statistik Admin, Guru, & Siswa',
                    'Monitoring Semua Ujian & Ringkasan Kelas',
                    'Kelola Siswa, Guru, Kelas, & Mapel',
                    'Relasi Guru – Kelas – Mapel',
                    'Impor & Ekspor Data Siswa & Guru (Excel)',
                    'Pengaturan Profil, Password, & Email Reset',
                    'Tampilan UI/UX Modern & Responsif',
                ],
            ],
        ];
    ?>

    <nav class="ft-nav">
        <div class="ft-nav-inner">
            <a href="<?= e(url('/')) ?>" class="ft-brand">
                <span class="ft-brand-ic">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 10v6M2 10l10-5 10 5-10 5z"></path>
                        <path d="M6 12v5c3 3 9 3 12 0v-5"></path>
                    </svg>
                </span>
                <span>Computer Based Test</span>
            </a>

            <div class="ft-nav-links">
                <a href="#daftar-fitur">Daftar Fitur</a>
                <a href="#contoh-soal">Contoh 10 Soal Matematika</a>
            </div>

            <a href="<?= e(url('/')) ?>" class="ft-btn ft-btn-primary">
                <span>Masuk ke Login</span>
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
            </a>
        </div>
    </nav>

    <header class="ft-hero">
        <div class="ft-wrap">
            <div class="ft-pill">Daftar Fitur &amp; Contoh Soal</div>
            <h1>Fitur Lengkap Computer Based Test</h1>
            <p>Ringkasan seluruh fungsi sistem beserta contoh tampilan 10 soal Matematika (PG, Multi PG, Benar/Salah, Mencocokan bergaris, &amp; Essai AI bergambar).</p>
        </div>
    </header>

    <!-- Daftar Fitur Ringkas -->
    <section id="daftar-fitur" class="ft-grid-sec">
        <div class="ft-wrap">
            <div class="row">
                <?php foreach ($categories as $cat): ?>
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="ft-card">
                            <div class="ft-card-head">
                                <span class="ft-ic"><?= $cat['icon'] ?></span>
                                <h5><?= e($cat['title']) ?></h5>
                            </div>
                            <ul class="ft-list">
                                <?php foreach ($cat['items'] as $item): ?>
                                    <li><?= $checkSvg ?><span><?= e($item) ?></span></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Contoh 10 Soal Matematika (Semua 5 Format + Gambar + Garis Mencocokan + Essai AI) -->
    <section id="contoh-soal" class="demo-sec">
        <div class="ft-wrap">
            <div class="demo-head">
                <div>
                    <div class="ft-pill" style="margin-bottom:6px;">Contoh Tampilan Ujian 5-in-1</div>
                    <h2>Contoh 10 Soal Matematika (Semua Format)</h2>
                    <p>Dilengkapi gambar diagram, kunci jawaban, garis penghubung soal mencocokan, serta contoh jawaban &amp; penilaian essai otomatis AI.</p>
                </div>
            </div>

            <div class="demo-tabs" id="demoTabs">
                <button type="button" class="demo-tab active" data-filter="all">Semua (10)</button>
                <button type="button" class="demo-tab" data-filter="pg">Pilihan Ganda (2)</button>
                <button type="button" class="demo-tab" data-filter="multi">Multi PG (2)</button>
                <button type="button" class="demo-tab" data-filter="bs">Benar / Salah (1)</button>
                <button type="button" class="demo-tab" data-filter="match">Mencocokan + Garis (2)</button>
                <button type="button" class="demo-tab" data-filter="essay">Essai + Gambar + AI (3)</button>
            </div>

            <!-- SOAL 1: PG Bergambar -->
            <div class="q-card" data-cat="pg">
                <div class="q-top">
                    <div class="q-no"><span class="q-no-badge">Soal 1</span> Segitiga Pythagoras</div>
                    <span class="q-type-pill">Pilihan Ganda</span>
                </div>
                <div class="q-text">
                    Perhatikan segitiga siku-siku ABC berikut! Jika panjang sisi alas <strong>a = 6 cm</strong> dan tinggi <strong>b = 8 cm</strong>, maka panjang sisi miring <strong>c</strong> adalah ...
                    <img src="<?= e($imgBase . '/segitiga_pythagoras.svg') ?>" alt="Segitiga Pythagoras" class="q-img" style="max-width:340px;">
                </div>
                <div class="opt-list">
                    <div class="opt-item"><span class="opt-key">A</span> 9 cm</div>
                    <div class="opt-item correct"><span class="opt-key">B</span> 10 cm &nbsp; &#10003; Jawaban Benar</div>
                    <div class="opt-item"><span class="opt-key">C</span> 12 cm</div>
                    <div class="opt-item"><span class="opt-key">D</span> 14 cm</div>
                </div>
                <div class="q-ans-foot"><strong>Kunci:</strong> B &middot; <strong>Pembahasan singkat:</strong> c = &radic;(6&sup2; + 8&sup2;) = &radic;(36 + 64) = &radic;100 = 10 cm.</div>
            </div>

            <!-- SOAL 2: PG -->
            <div class="q-card" data-cat="pg">
                <div class="q-top">
                    <div class="q-no"><span class="q-no-badge">Soal 2</span> Operasi Hitung Campuran</div>
                    <span class="q-type-pill">Pilihan Ganda</span>
                </div>
                <div class="q-text">Hasil dari <strong>3&sup2; + 4 &times; 5 &minus; &radic;49</strong> adalah ...</div>
                <div class="opt-list">
                    <div class="opt-item"><span class="opt-key">A</span> 20</div>
                    <div class="opt-item"><span class="opt-key">B</span> 21</div>
                    <div class="opt-item correct"><span class="opt-key">C</span> 22 &nbsp; &#10003; Jawaban Benar</div>
                    <div class="opt-item"><span class="opt-key">D</span> 24</div>
                </div>
                <div class="q-ans-foot"><strong>Kunci:</strong> C &middot; 9 + 20 &minus; 7 = 22.</div>
            </div>

            <!-- SOAL 3: Multi PG -->
            <div class="q-card" data-cat="multi">
                <div class="q-top">
                    <div class="q-no"><span class="q-no-badge">Soal 3</span> Bilangan Prima</div>
                    <span class="q-type-pill">PG Multiple Choice (Multi Jawaban)</span>
                </div>
                <div class="q-text">Pilihlah <strong>semua bilangan prima</strong> dari pilihan berikut ini!</div>
                <div class="opt-list">
                    <div class="opt-item correct"><span class="opt-key">&#10003;</span> A. 2</div>
                    <div class="opt-item"><span class="opt-key">B</span> B. 9</div>
                    <div class="opt-item correct"><span class="opt-key">&#10003;</span> C. 11</div>
                    <div class="opt-item"><span class="opt-key">D</span> D. 15</div>
                    <div class="opt-item correct"><span class="opt-key">&#10003;</span> E. 17</div>
                </div>
                <div class="q-ans-foot"><strong>Kunci Jawaban:</strong> A, C, E (lebih dari satu pilihan benar).</div>
            </div>

            <!-- SOAL 4: Multi PG -->
            <div class="q-card" data-cat="multi">
                <div class="q-top">
                    <div class="q-no"><span class="q-no-badge">Soal 4</span> Sifat Bangun Persegi</div>
                    <span class="q-type-pill">PG Multiple Choice (Multi Jawaban)</span>
                </div>
                <div class="q-text">Manakah pernyataan yang merupakan <strong>sifat bangun persegi</strong>?</div>
                <div class="opt-list">
                    <div class="opt-item correct"><span class="opt-key">&#10003;</span> A. Keempat sisinya sama panjang</div>
                    <div class="opt-item"><span class="opt-key">B</span> B. Memiliki 3 buah sudut</div>
                    <div class="opt-item correct"><span class="opt-key">&#10003;</span> C. Semua sudutnya siku-siku (90&deg;)</div>
                    <div class="opt-item correct"><span class="opt-key">&#10003;</span> D. Diagonalnya saling berpotongan tegak lurus</div>
                </div>
                <div class="q-ans-foot"><strong>Kunci Jawaban:</strong> A, C, D.</div>
            </div>

            <!-- SOAL 5: Benar / Salah -->
            <div class="q-card" data-cat="bs">
                <div class="q-top">
                    <div class="q-no"><span class="q-no-badge">Soal 5</span> Sudut Dalam Segitiga</div>
                    <span class="q-type-pill">Benar / Salah</span>
                </div>
                <div class="q-text">Jumlah ketiga sudut dalam pada setiap segitiga selalu sama dengan <strong>180&deg;</strong>.</div>
                <div class="opt-list" style="grid-template-columns: 1fr 1fr;">
                    <div class="opt-item correct"><span class="opt-key">B</span> Benar &nbsp; &#10003;</div>
                    <div class="opt-item"><span class="opt-key">S</span> Salah</div>
                </div>
                <div class="q-ans-foot"><strong>Kunci Jawaban:</strong> Benar (B).</div>
            </div>

            <!-- SOAL 6: Mencocokan Pernyataan 1 (dengan Garis SVG Berwarna!) -->
            <div class="q-card" data-cat="match">
                <div class="q-top">
                    <div class="q-no"><span class="q-no-badge">Soal 6</span> Bangun Datar &amp; Rumus Luas</div>
                    <span class="q-type-pill">Mencocokan Pernyataan &middot; 4 Pasangan + Pengecoh</span>
                </div>
                <div class="q-text">Pasangkan <strong>nama bangun datar</strong> di kolom kiri dengan <strong>rumus luasnya</strong> di kolom kanan!</div>
                <div class="dm-match-host" data-match-demo="1">
                    <div class="dm-match-grid">
                        <div class="dm-col">
                            <div class="dm-box dm-left dm-p1" data-pair="1" data-side="L">Persegi</div>
                            <div class="dm-box dm-left dm-p2" data-pair="2" data-side="L">Persegi Panjang</div>
                            <div class="dm-box dm-left dm-p3" data-pair="3" data-side="L">Segitiga</div>
                            <div class="dm-box dm-left dm-p4" data-pair="4" data-side="L">Lingkaran</div>
                        </div>
                        <div class="dm-col">
                            <div class="dm-box dm-p3" data-pair="3" data-side="R">&frac12; &times; a &times; t</div>
                            <div class="dm-box dm-p1" data-pair="1" data-side="R">s &times; s</div>
                            <div class="dm-box dm-p4" data-pair="4" data-side="R">&pi; &times; r&sup2;</div>
                            <div class="dm-box dm-p2" data-pair="2" data-side="R">p &times; l</div>
                            <div class="dm-box dm-decoy">4 &times; s &nbsp; <em>(Pengecoh)</em></div>
                        </div>
                    </div>
                </div>
                <div class="q-ans-foot"><strong>Pasangan Benar:</strong> Persegi &rarr; s &times; s &middot; Persegi Panjang &rarr; p &times; l &middot; Segitiga &rarr; &frac12; &times; a &times; t &middot; Lingkaran &rarr; &pi; &times; r&sup2;.</div>
            </div>

            <!-- SOAL 7: Mencocokan Pernyataan 2 (dengan Garis SVG Berwarna!) -->
            <div class="q-card" data-cat="match">
                <div class="q-top">
                    <div class="q-no"><span class="q-no-badge">Soal 7</span> Akar &amp; Perpangkatan</div>
                    <span class="q-type-pill">Mencocokan Pernyataan &middot; 4 Pasangan + Pengecoh</span>
                </div>
                <div class="q-text">Pasangkan <strong>operasi hitung akar &amp; pangkat</strong> di kolom kiri dengan <strong>hasil yang tepat</strong> di kolom kanan!</div>
                <div class="dm-match-host" data-match-demo="2">
                    <div class="dm-match-grid">
                        <div class="dm-col">
                            <div class="dm-box dm-left dm-p1" data-pair="1" data-side="L">&radic;144</div>
                            <div class="dm-box dm-left dm-p2" data-pair="2" data-side="L">5&sup3;</div>
                            <div class="dm-box dm-left dm-p3" data-pair="3" data-side="L">&radic;225</div>
                            <div class="dm-box dm-left dm-p4" data-pair="4" data-side="L">2&#8310;</div>
                        </div>
                        <div class="dm-col">
                            <div class="dm-box dm-p2" data-pair="2" data-side="R">125</div>
                            <div class="dm-box dm-p4" data-pair="4" data-side="R">64</div>
                            <div class="dm-box dm-p1" data-pair="1" data-side="R">12</div>
                            <div class="dm-box dm-p3" data-pair="3" data-side="R">15</div>
                            <div class="dm-box dm-decoy">36 &nbsp; <em>(Pengecoh)</em></div>
                        </div>
                    </div>
                </div>
                <div class="q-ans-foot"><strong>Pasangan Benar:</strong> &radic;144 &rarr; 12 &middot; 5&sup3; &rarr; 125 &middot; &radic;225 &rarr; 15 &middot; 2&#8310; &rarr; 64.</div>
            </div>

            <!-- SOAL 8: Essai 1 Bergambar + Contoh Jawaban & Nilai AI -->
            <div class="q-card" data-cat="essay">
                <div class="q-top">
                    <div class="q-no"><span class="q-no-badge">Soal 8</span> Lingkaran &amp; Juring 90&deg;</div>
                    <span class="q-type-pill">Essai Subjektif &middot; Bobot 10 &middot; Penilaian AI</span>
                </div>
                <div class="q-text">
                    Perhatikan gambar lingkaran di bawah ini! Hitunglah <strong>luas lingkaran penuh</strong> dan <strong>luas juring yang diarsir (90&deg;)</strong> dengan &pi; = 22/7, tuliskan langkah pengerjaannya!
                    <img src="<?= e($imgBase . '/esai1_lingkaran.svg') ?>" alt="Lingkaran Juring 90 Derajat" class="q-img" style="max-width:350px;">
                </div>
                <div class="essay-grid">
                    <div class="essay-box">
                        <div class="essay-box-lbl"><span>Contoh Jawaban Siswa</span></div>
                        Luas lingkaran = 22/7 &times; 14 &times; 14 = 616 cm&sup2;.<br>
                        Luas juring 90&deg; = (90/360) &times; 616 = &frac14; &times; 616 = 154 cm&sup2;.
                    </div>
                    <div class="essay-box ai-box">
                        <div class="essay-box-lbl">
                            <span>Hasil Penilaian Otomatis AI</span>
                            <span class="ai-score-pill">10 / 10</span>
                        </div>
                        <strong>Catatan AI:</strong> Rumus, langkah substitusi r = 14 cm, luas lingkaran (616 cm&sup2;), dan luas juring 90&deg; (154 cm&sup2;) semuanya tepat dan lengkap.
                    </div>
                </div>
            </div>

            <!-- SOAL 9: Essai 2 Bergambar + Contoh Jawaban & Nilai AI -->
            <div class="q-card" data-cat="essay">
                <div class="q-top">
                    <div class="q-no"><span class="q-no-badge">Soal 9</span> Volume &amp; Luas Permukaan Balok</div>
                    <span class="q-type-pill">Essai Subjektif &middot; Bobot 10 &middot; Penilaian AI</span>
                </div>
                <div class="q-text">
                    Perhatikan gambar balok dengan panjang <strong>12 cm</strong>, lebar <strong>8 cm</strong>, dan tinggi <strong>5 cm</strong>. Hitunglah <strong>volume balok</strong> dan <strong>luas permukaan balok</strong> tersebut!
                    <img src="<?= e($imgBase . '/esai2_balok.svg') ?>" alt="Balok 12x8x5" class="q-img" style="max-width:360px;">
                </div>
                <div class="essay-grid">
                    <div class="essay-box">
                        <div class="essay-box-lbl"><span>Contoh Jawaban Siswa</span></div>
                        Volume = 12 &times; 8 &times; 5 = 480 cm&sup3;.<br>
                        Luas permukaan = 2 &times; (12&times;8 + 12&times;5 + 8&times;5) = 2 &times; 196 = 392 cm&sup2;.
                    </div>
                    <div class="essay-box ai-box">
                        <div class="essay-box-lbl">
                            <span>Hasil Penilaian Otomatis AI</span>
                            <span class="ai-score-pill">10 / 10</span>
                        </div>
                        <strong>Catatan AI:</strong> Perhitungan volume (480 cm&sup3;) dan luas permukaan (392 cm&sup2;) benar sesuai kunci referensi.
                    </div>
                </div>
            </div>

            <!-- SOAL 10: Essai 3 Bergambar + Contoh Jawaban & Nilai AI -->
            <div class="q-card" data-cat="essay">
                <div class="q-top">
                    <div class="q-no"><span class="q-no-badge">Soal 10</span> Diagram Batang (Modus &amp; Mean)</div>
                    <span class="q-type-pill">Essai Subjektif &middot; Bobot 10 &middot; Penilaian AI</span>
                </div>
                <div class="q-text">
                    Perhatikan diagram batang nilai ulangan Matematika berikut! Tentukan <strong>jumlah seluruh siswa</strong>, <strong>modus</strong>, dan <strong>nilai rata-rata (mean)</strong> kelas tersebut!
                    <img src="<?= e($imgBase . '/esai4_diagram_batang.svg') ?>" alt="Diagram Batang Nilai" class="q-img" style="max-width:390px;">
                </div>
                <div class="essay-grid">
                    <div class="essay-box">
                        <div class="essay-box-lbl"><span>Contoh Jawaban Siswa</span></div>
                        Jumlah siswa = 4 + 8 + 5 + 3 = 20 siswa.<br>
                        Modus = 80 (paling banyak, 8 siswa).<br>
                        Rata-rata = (280 + 640 + 450 + 300) / 20 = 1670 / 20 = 83,5.
                    </div>
                    <div class="essay-box ai-box">
                        <div class="essay-box-lbl">
                            <span>Hasil Penilaian Otomatis AI</span>
                            <span class="ai-score-pill">10 / 10</span>
                        </div>
                        <strong>Catatan AI:</strong> Ketiga komponen (jumlah 20 siswa, modus 80, dan mean 83,5) dijawab benar beserta cara hitung yang jelas.
                    </div>
                </div>
            </div>

        </div>
    </section>

    <div class="ft-bottom">
        <div class="ft-wrap d-inline-flex flex-wrap justify-content-center" style="gap:10px;">
            <a href="<?= e(url('/')) ?>" class="ft-btn ft-btn-primary">Kembali ke Halaman Login</a>
            <a href="<?= e(url('/register')) ?>" class="ft-btn ft-btn-ghost">Daftar Akun</a>
        </div>
    </div>

    <footer class="ft-footer">
        <div class="ft-wrap">
            &copy; <?= date('Y') ?> Computer Based Test &middot; All Rights Reserved.
        </div>
    </footer>

    <script>
        (function () {
            var COLORS = ['#2563eb', '#16a34a', '#d97706', '#9333ea'];

            function drawDemoMatchLines() {
                document.querySelectorAll('.dm-match-host').forEach(function (host) {
                    if (host.offsetParent === null) return;
                    var svg = host.querySelector('svg.dm-match-svg');
                    if (!svg) {
                        svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
                        svg.setAttribute('class', 'dm-match-svg');
                        host.insertBefore(svg, host.firstChild);
                    }
                    while (svg.firstChild) svg.removeChild(svg.firstChild);

                    var hRect = host.getBoundingClientRect();
                    if (hRect.width <= 0) return;

                    for (var k = 1; k <= 4; k++) {
                        var leftEl = host.querySelector('[data-pair="' + k + '"][data-side="L"]');
                        var rightEl = host.querySelector('[data-pair="' + k + '"][data-side="R"]');
                        if (!leftEl || !rightEl) continue;

                        var rL = leftEl.getBoundingClientRect();
                        var rR = rightEl.getBoundingClientRect();
                        if (rR.left < rL.right - 10) continue; // stacked on mobile

                        var x1 = rL.right - hRect.left;
                        var y1 = (rL.top + rL.height / 2) - hRect.top;
                        var x2 = rR.left - hRect.left;
                        var y2 = (rR.top + rR.height / 2) - hRect.top;
                        var dx = Math.max(24, (x2 - x1) * 0.5);
                        var col = COLORS[k - 1];

                        var path = document.createElementNS('http://www.w3.org/2000/svg', 'path');
                        path.setAttribute('d', 'M ' + x1 + ' ' + y1 + ' C ' + (x1 + dx) + ' ' + y1 + ', ' + (x2 - dx) + ' ' + y2 + ', ' + x2 + ' ' + y2);
                        path.setAttribute('fill', 'none');
                        path.setAttribute('stroke', col);
                        path.setAttribute('stroke-width', '2.5');
                        path.setAttribute('stroke-linecap', 'round');
                        svg.appendChild(path);

                        [ [x1, y1], [x2, y2] ].forEach(function (pt) {
                            var c = document.createElementNS('http://www.w3.org/2000/svg', 'circle');
                            c.setAttribute('cx', pt[0]);
                            c.setAttribute('cy', pt[1]);
                            c.setAttribute('r', '4.5');
                            c.setAttribute('fill', col);
                            c.setAttribute('stroke', '#ffffff');
                            c.setAttribute('stroke-width', '1.5');
                            svg.appendChild(c);
                        });
                    }
                });
            }

            // Category filter tabs
            document.querySelectorAll('.demo-tab').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    document.querySelectorAll('.demo-tab').forEach(function (b) { b.classList.remove('active'); });
                    btn.classList.add('active');
                    var f = btn.getAttribute('data-filter');
                    document.querySelectorAll('.q-card').forEach(function (card) {
                        card.style.display = (f === 'all' || card.getAttribute('data-cat') === f) ? '' : 'none';
                    });
                    setTimeout(drawDemoMatchLines, 30);
                });
            });

            window.addEventListener('load', drawDemoMatchLines);
            window.addEventListener('resize', drawDemoMatchLines);
            setTimeout(drawDemoMatchLines, 120);
        })();
    </script>
</body>

</html>
