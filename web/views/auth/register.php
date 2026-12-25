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
            flex: 1 1 52%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 36px 24px;
            background: #ffffff;
        }
        .auth-card {
            width: 100%;
            max-width: 440px;
        }
        .auth-brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 22px;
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
            font-size: 25px;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: -0.03em;
            margin-bottom: 5px;
        }
        .auth-sub {
            font-size: 13.5px;
            color: #64748b;
            margin-bottom: 22px;
        }
        .auth-sub a {
            color: #2563eb;
            font-weight: 600;
            text-decoration: none;
        }
        .auth-sub a:hover { text-decoration: underline; }
        .auth-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 5px;
        }
        .auth-input-wrap {
            position: relative;
            margin-bottom: 14px;
        }
        .auth-input-icon {
            position: absolute;
            left: 13px;
            top: 21px;
            transform: translateY(-50%);
            color: #94a3b8;
            pointer-events: none;
            display: flex;
        }
        .auth-input {
            width: 100%;
            height: 42px;
            padding: 9px 40px 9px 40px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            font-size: 13.5px;
            color: #0f172a;
            background: #ffffff;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }
        .auth-select {
            width: 100%;
            height: 42px;
            padding: 9px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            font-size: 13.5px;
            color: #0f172a;
            background: #ffffff;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }
        .auth-input:focus, .auth-select:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }
        .auth-eye-btn {
            position: absolute;
            right: 10px;
            top: 21px;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: #64748b;
            padding: 4px 6px;
            cursor: pointer;
            border-radius: 6px;
        }
        .auth-eye-btn:hover { color: #0f172a; background: #f1f5f9; }
        .auth-radio-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-bottom: 14px;
        }
        .auth-radio-opt {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 9px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            cursor: pointer;
            font-size: 13.5px;
            font-weight: 500;
            color: #334155;
            margin: 0;
            transition: all 0.15s ease;
        }
        .auth-radio-opt:hover { border-color: #94a3b8; background: #f8fafc; }
        .auth-radio-opt input { accent-color: #2563eb; }
        .auth-check-box {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 11px 14px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            background: #f8fafc;
            margin-bottom: 14px;
            cursor: pointer;
            font-size: 13.5px;
            font-weight: 600;
            color: #1e293b;
        }
        .auth-check-box input {
            width: 16px;
            height: 16px;
            accent-color: #2563eb;
            cursor: pointer;
        }
        .siswa-field {
            padding: 14px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            background: #f8fafc;
            margin-bottom: 14px;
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
            margin-top: 4px;
        }
        .auth-btn:hover {
            background: #1d4ed8;
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(37, 99, 235, 0.25);
        }
        .auth-err {
            font-size: 12px;
            color: #dc2626;
            margin-top: 4px;
        }
        .auth-footer {
            margin-top: 24px;
            font-size: 12px;
            color: #94a3b8;
        }
        /* Right Showcase Panel */
        .auth-right {
            flex: 1 1 48%;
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
        .auth-step {
            display: flex;
            align-items: center;
            gap: 12px;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.11);
            border-radius: 12px;
            padding: 12px 15px;
            margin-bottom: 10px;
            font-size: 13px;
            color: #e2e8f0;
        }
        .auth-step-num {
            width: 26px;
            height: 26px;
            border-radius: 8px;
            background: rgba(37, 99, 235, 0.35);
            color: #93c5fd;
            font-weight: 700;
            font-size: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        @media (max-width: 991px) {
            .auth-right { display: none; }
            .auth-left { background: #f8fafc; }
            .auth-card {
                background: #ffffff;
                border: 1px solid #e2e8f0;
                border-radius: 16px;
                padding: 28px 22px;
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

                <h1 class="auth-title">Daftar Akun Baru</h1>
                <p class="auth-sub">Sudah punya akun? <a href="<?= e(url('/')) ?>">Masuk di sini</a></p>

                <form action="<?= e(url('/register')) ?>" method="POST" id="myform">
                    <?= csrf_field() ?>

                    <label class="auth-label" for="username">Nama Lengkap</label>
                    <div class="auth-input-wrap">
                        <span class="auth-input-icon">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                        </span>
                        <input type="text" id="username" name="nama" class="auth-input" value="<?= e(old('nama')) ?>" placeholder="Masukkan nama lengkap" required>
                        <?php if (has_error('nama')): ?>
                            <div class="auth-err"><?= e(validation_error('nama')) ?></div>
                        <?php endif; ?>
                    </div>

                    <label class="auth-label" for="email">Email</label>
                    <div class="auth-input-wrap">
                        <span class="auth-input-icon">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                                <polyline points="22,6 12,13 2,6"></polyline>
                            </svg>
                        </span>
                        <input type="email" id="email" name="email" class="auth-input" value="<?= e(old('email')) ?>" placeholder="nama@sekolah.sch.id" required>
                        <?php if (has_error('email')): ?>
                            <div class="auth-err"><?= e(validation_error('email')) ?></div>
                        <?php endif; ?>
                    </div>

                    <label class="auth-label" for="password">Kata Sandi</label>
                    <div class="auth-input-wrap">
                        <span class="auth-input-icon">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                            </svg>
                        </span>
                        <input type="password" id="password" name="password" class="auth-input" placeholder="Buat kata sandi" required>
                        <button type="button" id="toggle-pass-btn" class="auth-eye-btn" title="Tampilkan / Sembunyikan Password">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                        <?php if (has_error('password')): ?>
                            <div class="auth-err"><?= e(validation_error('password')) ?></div>
                        <?php endif; ?>
                    </div>

                    <label class="auth-label">Jenis Kelamin</label>
                    <div class="auth-radio-grid">
                        <label class="auth-radio-opt" for="laki-laki">
                            <input type="radio" id="laki-laki" name="gender" value="Laki - Laki" <?= (old('gender') == 'Laki - Laki' || old('gender') == null) ? 'checked' : '' ?>>
                            <span>Laki - Laki</span>
                        </label>
                        <label class="auth-radio-opt" for="Perempuan">
                            <input type="radio" id="Perempuan" name="gender" value="Perempuan" <?= (old('gender') == 'Perempuan') ? 'checked' : '' ?>>
                            <span>Perempuan</span>
                        </label>
                    </div>

                    <label class="auth-check-box" for="saya_siswa">
                        <input type="checkbox" id="saya_siswa" name="saya_siswa" value="1" <?= old('saya_siswa') != null ? 'checked' : '' ?>>
                        <span>Saya mendaftar sebagai Siswa</span>
                    </label>

                    <div class="siswa-field">
                        <label class="auth-label" for="no_induk">Nomor Induk Siswa (NIS)</label>
                        <div class="auth-input-wrap">
                            <span class="auth-input-icon">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="4" y1="9" x2="20" y2="9"></line>
                                    <line x1="4" y1="15" x2="20" y2="15"></line>
                                    <line x1="10" y1="3" x2="8" y2="21"></line>
                                    <line x1="16" y1="3" x2="14" y2="21"></line>
                                </svg>
                            </span>
                            <input type="text" id="no_induk" name="nis" class="auth-input no-induk" value="<?= e(old('nis')) ?>" placeholder="Masukkan NIS" autocomplete="off">
                            <?php if (has_error('nis')): ?>
                                <div class="auth-err"><?= e(validation_error('nis')) ?></div>
                            <?php endif; ?>
                        </div>

                        <label class="auth-label" for="kelas_id">Kelas</label>
                        <select name="kelas_id" id="kelas_id" class="auth-select">
                            <?php foreach ($kelas as $k): ?>
                                <option value="<?= e($k->id) ?>" <?= old('kelas_id') == $k->id ? 'selected' : '' ?>><?= e($k->nama_kelas) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <button type="submit" class="auth-btn">Daftar Sekarang</button>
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
                    Pendaftaran Akun
                </div>
                <h2>Mulai Belajar &amp; Ujian Online dalam Hitungan Menit</h2>
                <p>Lengkapi data diri Anda dengan benar agar akun Guru atau Siswa langsung terhubung ke kelas dan jadwal ujian.</p>
                <div class="auth-step">
                    <div class="auth-step-num">1</div>
                    <span>Isi nama lengkap, email aktif, dan kata sandi akun Anda.</span>
                </div>
                <div class="auth-step">
                    <div class="auth-step-num">2</div>
                    <span>Centang <strong>"Saya mendaftar sebagai Siswa"</strong> lalu pilih NIS &amp; Kelas Anda.</span>
                </div>
                <div class="auth-step">
                    <div class="auth-step-num">3</div>
                    <span>Aktivasi akun dan masuk ke dashboard ujian digital.</span>
                </div>
            </div>
        </div>
    </div>

    <script src="<?= e(url('/assets/cbt')) ?>/bootstrap/js/popper.min.js"></script>
    <script src="<?= e(url('/assets/cbt')) ?>/bootstrap/js/bootstrap.min.js"></script>
    <?= session('pesan') ?>

    <script>
        $(document).ready(function () {
            $('#toggle-pass-btn').on('click', function () {
                var $p = $('#password');
                $p.attr('type', $p.attr('type') === 'password' ? 'text' : 'password');
            });

            var $chk = $('#saya_siswa');
            var $box = $('.siswa-field');

            function syncSiswaField() {
                if ($chk.is(':checked')) {
                    $box.slideDown(150);
                    $box.find('input, select').attr('required', true);
                } else {
                    $box.hide();
                    $box.find('input, select').attr('required', false);
                }
            }

            syncSiswaField();
            $chk.on('change', syncSiswaField);
        });
    </script>
</body>

</html>
