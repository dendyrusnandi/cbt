<?php $this->extend('template.main'); ?>
<?php $this->section('content'); ?>
    <?php $this->includeView('template.navbar.admin'); ?>
    <div id="content" class="main-content">
        <div class="layout-px-spacing">
            <div class="row layout-spacing">
                <!-- Content -->
                <div class="col-xl-4 col-lg-6 col-md-5 col-sm-12 layout-top-spacing">
                    <div class="user-profile layout-spacing">
                        <div class="widget-content widget-content-area">
                            <div class="d-flex justify-content-between">
                                <h3 class="">My Profile</h3>
                                <a href="javascript:void(0);" class="mt-2 edit-profile">
                                    <span data-feather="edit-3"></span>
                                </a>
                            </div>
                            <div class="text-center user-info">
                                <img src="<?= e(asset('assets/user-profile/' . $admin->avatar)) ?>" class="img-user" alt="avatar"style="width: 125px; height: 125px;">
                                <p class=""><?= e($admin->nama_admin) ?></p>
                                <p style="margin-top: -15px;">Admin</p>
                            </div>
                            <div class="user-info-list" style="margin-top: -20px;">
                                <div class="text-center">
                                    <ul class="contacts-block list-unstyled">
                                        <li class="contacts-block__item">
                                            <span
                                                data-feather="calendar"></span><br><?= e($admin->created_at->diffForHumans()) ?>
                                        </li>
                                        <li class="contacts-block__item">
                                            <span data-feather="mail"></span><br><?= e($admin->email) ?>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="education layout-spacing ">
                        <div class="widget-content widget-content-area">
                            <h3 class="">Notif Email Settings</h3>
                            <form action="<?= e(url('/admin/smtp_email/' . $email_settings->id)) ?>" method="post">
                                <?= csrf_field() ?>
                                <div class="form-group">
                                    <label >Tambah Akun Oleh Admin</label>
                                    <div class="n-chk">
                                        <label class="new-control new-radio radio-classic-primary">
                                        <input type="radio" class="new-control-input" name="notif_akun" value="1" <?= e(($email_settings->notif_akun == '1') ? 'checked' : '') ?>>
                                        <span class="new-control-indicator"></span>On
                                        </label>
                                    </div>
                                    <div class="n-chk">
                                        <label class="new-control new-radio radio-classic-danger">
                                        <input type="radio" class="new-control-input" name="notif_akun" value="0" <?= e(($email_settings->notif_akun == '0') ? 'checked' : '') ?>>
                                        <span class="new-control-indicator"></span>OF
                                        </label>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label >Notif Materi</label>
                                    <div class="n-chk">
                                        <label class="new-control new-radio radio-classic-primary">
                                        <input type="radio" class="new-control-input" name="notif_materi" value="1" <?= e(($email_settings->notif_materi == '1') ? 'checked' : '') ?>>
                                        <span class="new-control-indicator"></span>On
                                        </label>
                                    </div>
                                    <div class="n-chk">
                                        <label class="new-control new-radio radio-classic-danger">
                                        <input type="radio" class="new-control-input" name="notif_materi" value="0" <?= e(($email_settings->notif_materi == '0') ? 'checked' : '') ?>>
                                        <span class="new-control-indicator"></span>OF
                                        </label>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label >Notif Tugas</label>
                                    <div class="n-chk">
                                        <label class="new-control new-radio radio-classic-primary">
                                        <input type="radio" class="new-control-input" name="notif_tugas" value="1" <?= e(($email_settings->notif_tugas == '1') ? 'checked' : '') ?>>
                                        <span class="new-control-indicator"></span>On
                                        </label>
                                    </div>
                                    <div class="n-chk">
                                        <label class="new-control new-radio radio-classic-danger">
                                        <input type="radio" class="new-control-input" name="notif_tugas" value="0" <?= e(($email_settings->notif_tugas == '0') ? 'checked' : '') ?>>
                                        <span class="new-control-indicator"></span>OF
                                        </label>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label >Notif Ujian</label>
                                    <div class="n-chk">
                                        <label class="new-control new-radio radio-classic-primary">
                                        <input type="radio" class="new-control-input" name="notif_ujian" value="1" <?= e(($email_settings->notif_ujian == '1') ? 'checked' : '') ?>>
                                        <span class="new-control-indicator"></span>On
                                        </label>
                                    </div>
                                    <div class="n-chk">
                                        <label class="new-control new-radio radio-classic-danger">
                                        <input type="radio" class="new-control-input" name="notif_ujian" value="0" <?= e(($email_settings->notif_ujian == '0') ? 'checked' : '') ?>>
                                        <span class="new-control-indicator"></span>OF
                                        </label>
                                    </div>
                                </div>
                                <hr style="margin-top: -13px;">
                                <button type="submit" class="btn btn-primary">Save</button>
                            </form>
                        </div>
                    </div>

                </div>

                <div class="col-xl-8 col-lg-6 col-md-7 col-sm-12 layout-top-spacing">

                    <div class="skills layout-spacing ">
                        <div class="widget-content widget-content-area">
                            <h3 class="">Update Profile</h3>
                            <form action="<?= e(url('/admin/edit_profile/' . $admin->id)) ?>" method="post" enctype="multipart/form-data">
                                <?= csrf_field() ?>
                                <div class="form-group">
                                    <label for="">Nama</label>
                                    <input type="text" name="nama_admin" id="nama_admin" value="<?= e($admin->nama_admin) ?>"
                                        class="form-control" required>
                                        <?php if (has_error('nama_admin')): $message = validation_error('nama_admin'); ?>
                                            <div class="text-danger">
                                                <?= e($message) ?>
                                            </div>
                                        <?php endif; ?>
                                </div>
                                <div class="form-group">
                                    <label for="">Email</label>
                                    <input type="email" name="email" id="email" value="<?= e($admin->email) ?>"
                                        class="form-control" required readonly>
                                </div>
                                <div class="form-group">
                                    <label for="">Foto</label>
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input" name="avatar" id="customFile"
                                            accept=".jpg, .png, .jpeg" onchange="previewImg()">
                                        <input type="hidden" name="gambar_lama" value="<?= e($admin->avatar) ?>">
                                        <label class="custom-file-label" for="customFile">Choose file</label>
                                    </div>
                                    <?php if (has_error('avatar')): $message = validation_error('avatar'); ?>
                                        <div class="text-danger">
                                            <?= e($message) ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <button type="submit" class="btn btn-primary mt-3">Save</button>
                            </form>
                        </div>
                    </div>

                    <div class="skills layout-spacing">
                        <div class="widget-content widget-content-area">
                            <h3 class="">Pengaturan Gemini AI (Nilai Otomatis Essai)</h3>
                            <p class="text-muted" style="font-size:13px;">
                                Isi 2 API Key Gemini agar otomatis berpindah ke <strong>API Key 2 (Failover)</strong> jika API Key 1 gagal / terkena limit.
                                Koreksi berjalan <strong>1 siswa = 1 request</strong>.
                            </p>
                            <?php
                                $curModel = $ai_settings['gemini_model'] ?? 'gemini-2.5-flash-lite';
                                $presetModels = ['gemini-2.5-flash-lite', 'gemini-2.5-flash', 'gemini-2.0-flash', 'gemini-1.5-flash'];
                                $isCustomModel = !in_array($curModel, $presetModels, true);
                            ?>
                            <form action="<?= e(url('/admin/ai_settings')) ?>" method="post">
                                <?= csrf_field() ?>
                                <div class="form-group">
                                    <label for="gemini_api_key_1">Gemini API Key 1 (Utama)</label>
                                    <div class="input-group">
                                        <input type="password" name="gemini_api_key_1" id="gemini_api_key_1" value="<?= e($ai_settings['gemini_api_key_1'] ?? '') ?>" class="form-control" placeholder="AIzaSy...">
                                        <div class="input-group-append">
                                            <button type="button" class="btn btn-outline-secondary btn-toggle-key" data-target="#gemini_api_key_1">Lihat</button>
                                            <button type="button" class="btn btn-outline-primary btn-test-ai" data-which="1" data-input="#gemini_api_key_1">Tes API 1</button>
                                        </div>
                                    </div>
                                    <small id="test-result-1" class="form-text text-muted"></small>
                                </div>
                                <div class="form-group">
                                    <label for="gemini_api_key_2">Gemini API Key 2 (Cadangan / Failover)</label>
                                    <div class="input-group">
                                        <input type="password" name="gemini_api_key_2" id="gemini_api_key_2" value="<?= e($ai_settings['gemini_api_key_2'] ?? '') ?>" class="form-control" placeholder="AIzaSy... (opsional, dari project berbeda)">
                                        <div class="input-group-append">
                                            <button type="button" class="btn btn-outline-secondary btn-toggle-key" data-target="#gemini_api_key_2">Lihat</button>
                                            <button type="button" class="btn btn-outline-primary btn-test-ai" data-which="2" data-input="#gemini_api_key_2">Tes API 2</button>
                                        </div>
                                    </div>
                                    <small id="test-result-2" class="form-text text-muted"></small>
                                </div>
                                <div class="row">
                                    <div class="col-md-7">
                                        <div class="form-group">
                                            <label for="gemini_model">Model Gemini</label>
                                            <select name="gemini_model" id="gemini_model" class="form-control">
                                                <option value="gemini-2.5-flash-lite" <?= $curModel === 'gemini-2.5-flash-lite' ? 'selected' : '' ?>>gemini-2.5-flash-lite (Hemat &amp; Cepat - Rekomendasi)</option>
                                                <option value="gemini-2.5-flash" <?= $curModel === 'gemini-2.5-flash' ? 'selected' : '' ?>>gemini-2.5-flash (Lebih Akurat)</option>
                                                <option value="gemini-2.0-flash" <?= $curModel === 'gemini-2.0-flash' ? 'selected' : '' ?>>gemini-2.0-flash</option>
                                                <option value="gemini-1.5-flash" <?= $curModel === 'gemini-1.5-flash' ? 'selected' : '' ?>>gemini-1.5-flash</option>
                                                <option value="__custom__" <?= $isCustomModel ? 'selected' : '' ?>>Custom Model...</option>
                                            </select>
                                            <input type="text" name="gemini_model_custom" id="gemini_model_custom" value="<?= e($isCustomModel ? $curModel : '') ?>" class="form-control mt-2" placeholder="Masukkan nama model Gemini" style="<?= $isCustomModel ? '' : 'display:none;' ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-5">
                                        <div class="form-group">
                                            <label for="fallback_local">Jika Kedua API Gagal</label>
                                            <select name="fallback_local" id="fallback_local" class="form-control">
                                                <option value="1" <?= ((int)($ai_settings['fallback_local'] ?? 1) === 1) ? 'selected' : '' ?>>Fallback ke Kata Kunci Lokal</option>
                                                <option value="0" <?= ((int)($ai_settings['fallback_local'] ?? 1) === 0) ? 'selected' : '' ?>>Tampilkan Error Saja</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-primary">Simpan Pengaturan AI</button>
                            </form>
                        </div>
                    </div>

                    <div class="skills layout-spacing">
                        <div class="widget-content widget-content-area">
                            <h3 class="">Password</h3>
                            <form action="<?= e(url('/admin/edit_password/' . $admin->id)) ?>" method="post">
                                <?= csrf_field() ?>
                                <div class="form-group">
                                    <label for="">Current Password</label>
                                    <input type="password" name="current_password" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label for="">New Password</label>
                                    <input type="password" name="password" class="form-control" required>
                                </div>
                                <button type="submit" class="btn btn-primary">Save</button>
                            </form>
                        </div>
                    </div>

                </div>

            </div>
        </div>
        <?php $this->includeView('template.footer'); ?>
    </div>
    <!--  END CONTENT AREA  -->
    <script>
        function previewImg(){var e=document.querySelector("#customFile");const t=document.querySelector(".custom-file-label"),o=document.querySelector(".img-user");t.textContent=e.files[0].name;const n=new FileReader;n.readAsDataURL(e.files[0]),n.onload=function(e){o.src=e.target.result}}
        $(document).ready(function () {
            $('#gemini_model').on('change', function () {
                if ($(this).val() === '__custom__') {
                    $('#gemini_model_custom').show().focus();
                } else {
                    $('#gemini_model_custom').hide();
                }
            });
            $('.btn-toggle-key').on('click', function () {
                var $inp = $($(this).data('target'));
                var isPw = $inp.attr('type') === 'password';
                $inp.attr('type', isPw ? 'text' : 'password');
                $(this).text(isPw ? 'Sembunyikan' : 'Lihat');
            });
            $('.btn-test-ai').on('click', function () {
                var $btn = $(this);
                var which = $btn.data('which');
                var apiKey = $($btn.data('input')).val();
                var $out = $('#test-result-' + which);
                $btn.prop('disabled', true).text('Menguji...');
                $out.removeClass('text-success text-danger').addClass('text-muted').text('Menghubungi Gemini API...');
                $.post("<?= e(url('/admin/ai_test')) ?>", {
                    which: which,
                    api_key: apiKey,
                    model: $('#gemini_model').val(),
                    custom_model: $('#gemini_model_custom').val(),
                    _token: "<?= e(csrf_token()) ?>"
                }, function (res) {
                    $btn.prop('disabled', false).text('Tes API ' + which);
                    if (res && res.ok) {
                        $out.removeClass('text-muted text-danger').addClass('text-success').text(res.message);
                    } else {
                        $out.removeClass('text-muted text-success').addClass('text-danger').text((res && res.message) ? res.message : 'Gagal terhubung');
                    }
                }, 'json').fail(function () {
                    $btn.prop('disabled', false).text('Tes API ' + which);
                    $out.removeClass('text-muted text-success').addClass('text-danger').text('Gagal menghubungi server');
                });
            });
        });
    </script>
    <?= session('pesan') ?>
<?php $this->endSection(); ?>
