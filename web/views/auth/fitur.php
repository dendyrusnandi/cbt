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
            padding: 46px 0 40px;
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
            margin-bottom: 14px;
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
            max-width: 560px;
        }
        @media (max-width: 767px) {
            .ft-hero h1 { font-size: 24px; }
        }

        .ft-grid-sec {
            padding: 36px 0 48px;
        }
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

        .ft-bottom {
            text-align: center;
            padding-bottom: 44px;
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
        $checkSvg = '<span class="ft-check"><svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg></span>';

        $categories = [
            [
                'title' => 'Format Soal & Ujian',
                'icon' => '<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line></svg>',
                'items' => [
                    'Pilihan Ganda (PG)',
                    'PG Multiple Choice (Multi Jawaban)',
                    'Benar / Salah',
                    'Mencocokan Pernyataan + Pengecoh',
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

            <a href="<?= e(url('/')) ?>" class="ft-btn ft-btn-primary">
                <span>Masuk ke Login</span>
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
            </a>
        </div>
    </nav>

    <header class="ft-hero">
        <div class="ft-wrap">
            <div class="ft-pill">Daftar Fitur Sistem</div>
            <h1>Fitur Lengkap Computer Based Test</h1>
            <p>Ringkasan seluruh fungsi utama yang tersedia untuk Admin, Guru, dan Siswa.</p>
        </div>
    </header>

    <main class="ft-grid-sec">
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
    </main>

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
</body>

</html>
