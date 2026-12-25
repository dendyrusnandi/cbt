<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no">
    <title>Ubah Kata Sandi</title>
    <link rel="icon" type="image/x-icon" href="<?= e(url('/assets/img')) ?>/cbt.png" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="<?= e(url('/assets/cbt')) ?>/bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <link href="<?= e(url('/assets/cbt')) ?>/plugins/sweetalerts/sweetalert2.min.css" rel="stylesheet" type="text/css" />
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
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }
        .auth-box {
            width: 100%;
            max-width: 420px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 36px 32px;
            box-shadow: 0 8px 28px rgba(15, 23, 42, 0.06);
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
            font-size: 15px;
            font-weight: 800;
            color: #0f172a;
        }
        .auth-title {
            font-size: 24px;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: -0.03em;
            margin-bottom: 6px;
        }
        .auth-sub {
            font-size: 13.5px;
            color: #64748b;
            margin-bottom: 24px;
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
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            display: flex;
            pointer-events: none;
        }
        .auth-input {
            width: 100%;
            height: 44px;
            padding: 10px 42px 10px 40px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            font-size: 14px;
            color: #0f172a;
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
        }
        .auth-btn:hover {
            background: #1d4ed8;
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(37, 99, 235, 0.25);
        }
    </style>
</head>

<body>
    <div class="auth-box">
        <div class="auth-brand">
            <div class="auth-brand-icon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                    <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                </svg>
            </div>
            <span class="auth-brand-name">Computer Based Test</span>
        </div>

        <h1 class="auth-title">Buat Kata Sandi Baru</h1>
        <p class="auth-sub">Silakan masukkan kata sandi baru yang kuat untuk akun Anda.</p>

        <form action="<?= e(url('/change_password/' . $token->token)) ?>" method="POST">
            <?= csrf_field() ?>

            <label class="auth-label" for="password">Kata Sandi Baru</label>
            <div class="auth-input-wrap">
                <span class="auth-input-icon">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                    </svg>
                </span>
                <input id="password" name="password" type="password" class="auth-input" placeholder="Masukkan kata sandi baru" required autofocus>
                <button type="button" id="toggle-pass-btn" class="auth-eye-btn" title="Tampilkan / Sembunyikan Password">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                        <circle cx="12" cy="12" r="3"></circle>
                    </svg>
                </button>
            </div>

            <button type="submit" class="auth-btn">Simpan Kata Sandi Baru</button>
        </form>
    </div>

    <script>
        $('#toggle-pass-btn').on('click', function () {
            var $p = $('#password');
            $p.attr('type', $p.attr('type') === 'password' ? 'text' : 'password');
        });
    </script>
    <?= session('pesan') ?>
</body>

</html>
