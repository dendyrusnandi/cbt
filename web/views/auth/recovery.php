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
            line-height: 1.55;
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
            margin-bottom: 18px;
        }
        .auth-input-icon {
            position: absolute;
            left: 13px;
            top: 22px;
            transform: translateY(-50%);
            color: #94a3b8;
            pointer-events: none;
            display: flex;
        }
        .auth-input {
            width: 100%;
            height: 44px;
            padding: 10px 14px 10px 40px;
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
        }
        .auth-btn:hover {
            background: #1d4ed8;
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(37, 99, 235, 0.25);
        }
        .auth-back {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-top: 18px;
            font-size: 13.5px;
            font-weight: 600;
            color: #475569;
            text-decoration: none;
        }
        .auth-back:hover { color: #2563eb; }
        .auth-err {
            font-size: 12px;
            color: #dc2626;
            margin-top: 5px;
        }
        .auth-footer {
            margin-top: 36px;
            font-size: 12px;
            color: #94a3b8;
        }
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
            max-width: 420px;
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
            font-size: 28px;
            font-weight: 800;
            line-height: 1.25;
            letter-spacing: -0.03em;
            color: #ffffff;
            margin-bottom: 12px;
        }
        .auth-showcase p {
            font-size: 14px;
            line-height: 1.65;
            color: #cbd5e1;
            margin-bottom: 24px;
        }
        .auth-info-box {
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 12px;
            padding: 16px 18px;
            font-size: 13px;
            line-height: 1.6;
            color: #cbd5e1;
        }
        .auth-info-box strong { color: #ffffff; display: block; margin-bottom: 4px; }
        @media (max-width: 991px) {
            .auth-right { display: none; }
            .auth-left { background: #f8fafc; }
            .auth-card {
                background: #ffffff;
                border: 1px solid #e2e8f0;
                border-radius: 16px;
                padding: 32px 24px;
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
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                        </svg>
                    </div>
                    <span class="auth-brand-name">Computer Based Test</span>
                </div>

                <h1 class="auth-title">Lupa Kata Sandi?</h1>
                <p class="auth-sub">Masukkan alamat email akun Anda yang terdaftar, kami akan mengirimkan tautan untuk mengatur ulang kata sandi.</p>

                <form action="<?= e(url('/recovery')) ?>" method="POST">
                    <?= csrf_field() ?>

                    <label class="auth-label" for="email">Email Terdaftar</label>
                    <div class="auth-input-wrap">
                        <span class="auth-input-icon">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                                <polyline points="22,6 12,13 2,6"></polyline>
                            </svg>
                        </span>
                        <input type="email" id="email" name="email" class="auth-input" value="<?= e(old('email')) ?>" placeholder="nama@sekolah.sch.id" required autofocus>
                        <?php if (has_error('email')): ?>
                            <div class="auth-err"><?= e(validation_error('email')) ?></div>
                        <?php endif; ?>
                    </div>

                    <button type="submit" class="auth-btn">Kirim Tautan Reset Password</button>
                </form>

                <div>
                    <a href="<?= e(url('/')) ?>" class="auth-back">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="19" y1="12" x2="5" y2="12"></line>
                            <polyline points="12 19 5 12 12 5"></polyline>
                        </svg>
                        Kembali ke Halaman Login
                    </a>
                </div>

                <div class="auth-footer">
                    &copy; <?= date('Y') ?> Computer Based Test &middot; All Rights Reserved.
                </div>
            </div>
        </div>

        <div class="auth-right">
            <div class="auth-showcase">
                <div class="auth-pill">
                    <span class="auth-pill-dot"></span>
                    Pemulihan Akun Aman
                </div>
                <h2>Akses Kembali Akun Anda dengan Cepat</h2>
                <p>Tautan pemulihan bersifat sementara dan hanya dikirim ke email resmi yang terdaftar pada sistem sekolah.</p>
                <div class="auth-info-box">
                    <strong>Tidak menerima email reset?</strong>
                    Periksa folder Spam/Junk atau hubungi Admin/Operator CBT sekolah untuk bantuan reset kata sandi secara langsung.
                </div>
            </div>
        </div>
    </div>

    <script src="<?= e(url('/assets/cbt')) ?>/bootstrap/js/popper.min.js"></script>
    <script src="<?= e(url('/assets/cbt')) ?>/bootstrap/js/bootstrap.min.js"></script>
    <?= session('pesan') ?>
</body>

</html>
