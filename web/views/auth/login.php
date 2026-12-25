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
    <link href="<?= e(url('/assets/cbt')) ?>/plugins/sweetalerts/sweetalert2.min.css" rel="stylesheet" type="text/css" />
    <link href="<?= e(url('/assets/cbt')) ?>/plugins/sweetalerts/sweetalert.css" rel="stylesheet" type="text/css" />
    <script src="<?= e(url('/assets/cbt')) ?>/assets/js/libs/jquery-3.1.1.min.js"></script>
    <script src="<?= e(url('/assets/cbt')) ?>/plugins/sweetalerts/sweetalert2.min.js"></script>
    <script src="<?= e(url('/assets/cbt')) ?>/plugins/sweetalerts/custom-sweetalert.js"></script>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: #f8fafc;
            color: #0f172a;
            -webkit-font-smoothing: antialiased;
            min-height: 100vh;
        }
        .auth-shell {
            display: flex;
            min-height: 100vh;
            width: 100%;
        }
        .auth-left {
            flex: 1 1 50%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 36px 24px;
            background: #ffffff;
        }
        .auth-card {
            width: 100%;
            max-width: 400px;
        }
        .auth-brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 28px;
        }
        .auth-brand-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #2563eb;
        }
        .auth-brand-name {
            font-size: 16px;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: -0.02em;
        }
        .auth-title {
            font-size: 26px;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: -0.03em;
            margin-bottom: 6px;
        }
        .auth-sub {
            font-size: 14px;
            color: #64748b;
            margin-bottom: 26px;
        }
        .auth-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 6px;
        }
        .auth-input-wrap {
            position: relative;
            margin-bottom: 16px;
        }
        .auth-input-icon {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            pointer-events: none;
            display: flex;
        }
        .auth-input {
            width: 100%;
            height: 44px;
            padding: 10px 42px 10px 40px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            font-size: 14px;
            color: #0f172a;
            background: #ffffff;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }
        .auth-input:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }
        .auth-eye-btn {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: #64748b;
            padding: 4px 6px;
            cursor: pointer;
            border-radius: 6px;
        }
        .auth-eye-btn:hover { color: #0f172a; background: #f1f5f9; }
        .auth-btn {
            width: 100%;
            height: 44px;
            border: none;
            border-radius: 10px;
            background: #2563eb;
            color: #ffffff;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.15s ease;
            margin-top: 6px;
        }
        .auth-btn:hover {
            background: #1d4ed8;
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(37, 99, 235, 0.25);
        }
        .auth-btn-outline {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            width: 100%;
            height: 42px;
            margin-top: 10px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            background: #ffffff;
            color: #334155;
            font-size: 13.5px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.15s ease;
        }
        .auth-btn-outline:hover {
            background: #f8fafc;
            border-color: #2563eb;
            color: #2563eb;
            text-decoration: none;
        }
        .auth-showcase-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-top: 22px;
            padding: 10px 18px;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.22);
            color: #ffffff;
            font-size: 13.5px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.15s ease;
        }
        .auth-showcase-btn:hover {
            background: rgba(255, 255, 255, 0.2);
            color: #ffffff;
            text-decoration: none;
            transform: translateY(-1px);
        }
        .auth-links {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 16px;
            font-size: 13px;
            color: #64748b;
        }
        .auth-links a {
            color: #2563eb;
            font-weight: 600;
            text-decoration: none;
        }
        .auth-links a:hover { text-decoration: underline; }
        .auth-footer {
            margin-top: 34px;
            font-size: 12px;
            color: #94a3b8;
        }
        /* Right Showcase Panel */
        .auth-right {
            flex: 1 1 50%;
            background: linear-gradient(145deg, #0f172a 0%, #1e293b 60%, #1e3a8a 100%);
            color: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 48px;
            position: relative;
            overflow: hidden;
        }
        .auth-right::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: radial-gradient(rgba(255,255,255,0.08) 1px, transparent 1px);
            background-size: 24px 24px;
            pointer-events: none;
        }
        .auth-showcase {
            position: relative;
            z-index: 1;
            max-width: 440px;
            width: 100%;
        }
        .auth-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.16);
            border-radius: 999px;
            padding: 5px 14px;
            font-size: 12px;
            font-weight: 600;
            color: #e2e8f0;
            margin-bottom: 20px;
        }
        .auth-pill-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #38bdf8;
        }
        .auth-showcase h2 {
            font-size: 30px;
            font-weight: 800;
            line-height: 1.2;
            letter-spacing: -0.03em;
            color: #ffffff;
            margin-bottom: 12px;
        }
        .auth-showcase p {
            font-size: 14.5px;
            line-height: 1.65;
            color: #cbd5e1;
            margin-bottom: 28px;
        }
        .auth-feat-list {
            display: grid;
            gap: 12px;
        }
        .auth-feat {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.11);
            border-radius: 12px;
            padding: 13px 16px;
            backdrop-filter: blur(8px);
        }
        .auth-feat-ic {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: rgba(37, 99, 235, 0.25);
            border: 1px solid rgba(96, 165, 250, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #93c5fd;
            flex-shrink: 0;
        }
        .auth-feat strong {
            display: block;
            font-size: 13.5px;
            font-weight: 700;
            color: #f8fafc;
            margin-bottom: 2px;
        }
        .auth-feat span {
            font-size: 12.5px;
            color: #94a3b8;
        }
        @media (max-width: 991px) {
            .auth-right { display: none; }
            .auth-left { background: #f8fafc; }
            .auth-card {
                background: #ffffff;
                border: 1px solid #e2e8f0;
                border-radius: 16px;
                padding: 32px 26px;
                box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
            }
        }
    </style>
</head>

<body>
    <div class="auth-shell">
        <div class="auth-left">
            <div class="auth-card">
                <div class="auth-brand">
                    <div class="auth-brand-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 10v6M2 10l10-5 10 5-10 5z"></path>
                            <path d="M6 12v5c3 3 9 3 12 0v-5"></path>
                        </svg>
                    </div>
                    <span class="auth-brand-name">Computer Based Test</span>
                </div>

                <h1 class="auth-title">Masuk ke Akun</h1>
                <p class="auth-sub">Gunakan email dan kata sandi akun Admin, Guru, atau Siswa Anda.</p>

                <?php if (count($admin) == 0): ?>
                    <div class="alert alert-light border mb-3" style="font-size:13px; border-radius:10px;">
                        Admin belum terdaftar. <a href="<?= e(url('/install')) ?>" style="font-weight:700;">Buat akun Admin dulu &rarr;</a>
                    </div>
                <?php endif; ?>

                <form action="<?= e(url('/login')) ?>" method="POST">
                    <?= csrf_field() ?>

                    <label class="auth-label" for="username">Email</label>
                    <div class="auth-input-wrap">
                        <span class="auth-input-icon">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                                <polyline points="22,6 12,13 2,6"></polyline>
                            </svg>
                        </span>
                        <input type="email" id="username" name="email" class="auth-input" value="<?= e(old('email')) ?>" placeholder="nama@sekolah.sch.id" required autofocus>
                    </div>

                    <label class="auth-label" for="password">Kata Sandi</label>
                    <div class="auth-input-wrap">
                        <span class="auth-input-icon">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                            </svg>
                        </span>
                        <input type="password" id="password" name="password" class="auth-input" placeholder="Masukkan kata sandi" required>
                        <button type="button" id="toggle-pass-btn" class="auth-eye-btn" title="Tampilkan / Sembunyikan Password">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                    </div>

                    <button type="submit" class="auth-btn">Masuk</button>

                    <a href="<?= e(url('/fitur')) ?>" class="auth-btn-outline">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="3" width="7" height="7"></rect>
                            <rect x="14" y="3" width="7" height="7"></rect>
                            <rect x="14" y="14" width="7" height="7"></rect>
                            <rect x="3" y="14" width="7" height="7"></rect>
                        </svg>
                        <span>Lihat Semua Fitur Sistem</span>
                    </a>

                    <div class="auth-links">
                        <?php if (count($admin) > 0): ?>
                            <span>Belum punya akun? <a href="<?= e(url('/register')) ?>">Daftar</a></span>
                        <?php else: ?>
                            <span></span>
                        <?php endif; ?>
                        <a href="<?= e(url('/recovery')) ?>">Lupa Password?</a>
                    </div>
                </form>

                <div class="auth-footer">
                    &copy; <?= date('Y') ?> Computer Based Test &middot; All Rights Reserved.
                </div>
            </div>
        </div>

        <div class="auth-right">
            <div class="auth-showcase">
                <div class="auth-pill">
                    <span class="auth-pill-dot"></span>
                    Platform Ujian Digital Modern
                </div>
                <h2>Ujian Cepat, Real-Time, &amp; Penilaian AI Otomatis</h2>
                <p>Dirancang untuk pelaksanaan ujian serentak yang stabil, terpantau langsung oleh proktor, dan dilengkapi koreksi essai otomatis berbasis AI.</p>
                <div class="auth-feat-list">
                    <div class="auth-feat">
                        <div class="auth-feat-ic">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="4" y="4" width="16" height="16" rx="2" ry="2"></rect><rect x="9" y="9" width="6" height="6"></rect><line x1="9" y1="1" x2="9" y2="4"></line><line x1="15" y1="1" x2="15" y2="4"></line><line x1="9" y1="20" x2="9" y2="23"></line><line x1="15" y1="20" x2="15" y2="23"></line><line x1="20" y1="9" x2="23" y2="9"></line><line x1="20" y1="14" x2="23" y2="14"></line><line x1="1" y1="9" x2="4" y2="9"></line><line x1="1" y1="14" x2="4" y2="14"></line></svg>
                        </div>
                        <div>
                            <strong>Penilaian Essai AI Otomatis</strong>
                            <span>Koreksi jawaban essai cerdas &amp; cepat dalam satu klik dengan failover API otomatis.</span>
                        </div>
                    </div>
                    <div class="auth-feat">
                        <div class="auth-feat-ic">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 11 12 14 22 4"></polyline><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path></svg>
                        </div>
                        <div>
                            <strong>Format Soal 5-in-1 Terpadu</strong>
                            <span>Pilihan Ganda, Multi PG, Benar/Salah, Mencocokan, dan Essai dalam 1 lembar ujian.</span>
                        </div>
                    </div>
                    <div class="auth-feat">
                        <div class="auth-feat-ic">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                        </div>
                        <div>
                            <strong>Live Monitoring &amp; Simpan Otomatis</strong>
                            <span>Pengawasan proktor real-time, mode layar penuh, dan antrean sinkronisasi anti-putus.</span>
                        </div>
                    </div>
                </div>
                <a href="<?= e(url('/fitur')) ?>" class="auth-showcase-btn">
                    <span>Jelajahi Semua Fitur Lengkap</span>
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                </a>
            </div>
        </div>
    </div>

    <script src="<?= e(url('/assets/cbt')) ?>/bootstrap/js/popper.min.js"></script>
    <script src="<?= e(url('/assets/cbt')) ?>/bootstrap/js/bootstrap.min.js"></script>
    <script>
        $('#toggle-pass-btn').on('click', function () {
            var $p = $('#password');
            $p.attr('type', $p.attr('type') === 'password' ? 'text' : 'password');
        });
    </script>
    <?= session('pesan') ?>
</body>

</html>
