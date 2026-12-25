<?php $this->extend('template.main'); ?>
<?php $this->section('content'); ?>
    <?php $this->includeView($is_admin ? 'template.navbar.admin' : 'template.navbar.guru'); ?>

    <style>
        .pm-card {
            background: #fff;
            border: 1px solid #e0e6ed;
            border-radius: 8px;
            padding: 16px 18px;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
            height: 100%;
        }
        .pm-label {
            font-size: 11.5px;
            font-weight: 600;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: .4px;
        }
        .pm-val {
            font-size: 24px;
            font-weight: 700;
            color: #1e293b;
            line-height: 1.2;
        }
        .pm-sub {
            font-size: 12px;
            color: #64748b;
            margin-top: 6px;
        }
        .pm-panel {
            background: #fff;
            border: 1px solid #e0e6ed;
            border-radius: 8px;
            padding: 18px 20px;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
        }
        .pm-panel-head {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 12px;
            margin-bottom: 14px;
            border-bottom: 1px solid #e0e6ed;
        }
        .pm-pill {
            display: inline-block;
            padding: 2px 8px;
            font-size: 11.5px;
            font-weight: 600;
            border-radius: 4px;
            background: #f1f5f9;
            color: #334155;
        }
        .pm-pill-primary { background: #eef2ff; color: #1b55e2; }
        .pm-pill-danger { background: #fef2f2; color: #dc2626; }
        .pm-dot {
            display: inline-block;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            margin-right: 5px;
            vertical-align: middle;
        }
        .pm-dot-on { background: #16a34a; }
        .pm-dot-off { background: #cbd5e1; }
        .pm-btn-ghost {
            border: 1px solid #d1d5db;
            background: #fff;
            color: #334155;
            font-size: 12px;
            font-weight: 600;
            padding: 3px 9px;
        }
        .pm-btn-ghost:hover {
            background: #f8fafc;
            border-color: #1b55e2;
            color: #1b55e2;
        }
        .pm-log-feed {
            max-height: 440px;
            overflow-y: auto;
        }
        .pm-log-item {
            padding: 9px 10px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 12.5px;
        }
        .pm-log-item:last-child { border-bottom: 0; }
    </style>

    <?php
        $mulaiVal = !empty($ujian->waktu_mulai) ? date('Y-m-d\TH:i', strtotime((string) $ujian->waktu_mulai)) : '';
        $selesaiVal = !empty($ujian->waktu_selesai) ? date('Y-m-d\TH:i', strtotime((string) $ujian->waktu_selesai)) : '';
    ?>

    <div id="content" class="main-content">
        <div class="layout-px-spacing">

            <!-- Header -->
            <div class="row layout-top-spacing">
                <div class="col-lg-12 mb-3">
                    <div class="pm-panel">
                        <div class="d-flex flex-wrap justify-content-between align-items-center">
                            <div>
                                <h5 class="mb-1" style="font-weight:700; color:#1e293b;">
                                    Live Monitoring Proktor &mdash; <?= e($ujian->nama) ?>
                                </h5>
                                <div class="text-muted" style="font-size:13px;">
                                    Kelas: <strong><?= e($ujian->kelas ? $ujian->kelas->nama_kelas : '-') ?></strong>
                                    &middot; Mapel: <strong><?= e($ujian->mapel ? $ujian->mapel->nama_mapel : '-') ?></strong>
                                    &middot; Durasi: <strong><?= e($ujian->jam) ?>j <?= e($ujian->menit) ?>m</strong>
                                    &middot; Update terakhir: <strong id="pm-last-update">-</strong>
                                </div>
                            </div>
                            <div class="mt-2 mt-md-0 d-flex align-items-center" style="gap:6px;">
                                <span id="pm-refresh-badge" class="pm-pill pm-pill-primary">Auto-refresh: 15d</span>
                                <button type="button" id="pm-toggle-auto" class="btn btn-sm pm-btn-ghost">Jeda</button>
                                <button type="button" id="pm-refresh-now" class="btn btn-sm pm-btn-ghost">Refresh</button>
                                <a href="<?= e($back_url) ?>" class="btn btn-sm pm-btn-ghost">Detail Ujian</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 4 KPI Cards -->
            <div class="row">
                <div class="col-xl-3 col-md-6 mb-3">
                    <div class="pm-card">
                        <div class="pm-label">Online / Sedang Ujian</div>
                        <div class="pm-val mt-1"><span id="sum-online">0</span> <small style="font-size:13px; color:#64748b;">online</small></div>
                        <div class="pm-sub"><strong id="sum-berjalan">0</strong> siswa sedang mengerjakan</div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 mb-3">
                    <div class="pm-card">
                        <div class="pm-label">Sudah Selesai</div>
                        <div class="pm-val mt-1"><span id="sum-selesai">0</span> <small style="font-size:13px; color:#64748b;">/ <span id="sum-total">0</span></small></div>
                        <div class="pm-sub">Peserta yang sudah mengirim jawaban</div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 mb-3">
                    <div class="pm-card">
                        <div class="pm-label">Belum Mulai / Habis</div>
                        <div class="pm-val mt-1"><span id="sum-belum">0</span> <small style="font-size:13px; color:#64748b;">belum</small></div>
                        <div class="pm-sub"><strong id="sum-expired" class="text-danger">0</strong> waktu habis belum dikirim</div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 mb-3">
                    <div class="pm-card">
                        <div class="pm-label">Total Pelanggaran</div>
                        <div class="pm-val mt-1" id="sum-pelanggaran">0</div>
                        <div class="pm-sub">Pindah tab, keluar fullscreen, copy-paste, dll.</div>
                    </div>
                </div>
            </div>

            <!-- Panel Pengaturan Jadwal, Nilai & Keamanan -->
            <div class="row">
                <div class="col-lg-12 mb-3">
                    <div class="pm-panel">
                        <div class="pm-panel-head" style="margin-bottom:12px;">
                            <h6 class="mb-0" style="font-weight:700; color:#1e293b;">Pengaturan Jadwal, Nilai &amp; Keamanan Ujian</h6>
                            <small class="text-muted">Perubahan berlaku langsung untuk seluruh siswa pada ujian ini</small>
                        </div>
                        <form id="pm-settings-form" action="<?= e(url($prefix . '/ujian_pengaturan/' . $ujian->kode)) ?>" method="POST">
                            <?= csrf_field() ?>
                            <div class="row">
                                <div class="col-lg-3 col-md-6 mb-2">
                                    <label class="mb-1" style="font-size:12px; font-weight:600;">Jadwal Buka Ujian (Opsional)</label>
                                    <input type="datetime-local" name="waktu_mulai" class="form-control form-control-sm" value="<?= e($mulaiVal) ?>">
                                </div>
                                <div class="col-lg-3 col-md-6 mb-2">
                                    <label class="mb-1" style="font-size:12px; font-weight:600;">Jadwal Tutup Ujian (Opsional)</label>
                                    <input type="datetime-local" name="waktu_selesai" class="form-control form-control-sm" value="<?= e($selesaiVal) ?>">
                                </div>
                                <div class="col-lg-2 col-md-4 mb-2">
                                    <label class="mb-1" style="font-size:12px; font-weight:600;">Nilai &amp; Pembahasan</label>
                                    <select name="tampil_nilai" class="form-control form-control-sm">
                                        <option value="1" <?= ((int)($ujian->tampil_nilai ?? 1) === 1) ? 'selected' : '' ?>>Tampilkan ke Siswa</option>
                                        <option value="0" <?= ((int)($ujian->tampil_nilai ?? 1) === 0) ? 'selected' : '' ?>>Sembunyikan</option>
                                    </select>
                                </div>
                                <div class="col-lg-2 col-md-4 mb-2">
                                    <label class="mb-1" style="font-size:12px; font-weight:600;">Mode Layar Penuh</label>
                                    <select name="fullscreen_mode" class="form-control form-control-sm">
                                        <option value="1" <?= ((int)($ujian->fullscreen_mode ?? 1) === 1) ? 'selected' : '' ?>>Wajib Fullscreen</option>
                                        <option value="0" <?= ((int)($ujian->fullscreen_mode ?? 1) === 0) ? 'selected' : '' ?>>Nonaktif</option>
                                    </select>
                                </div>
                                <div class="col-lg-2 col-md-4 mb-2">
                                    <label class="mb-1" style="font-size:12px; font-weight:600;">Maks. Pelanggaran</label>
                                    <div class="input-group input-group-sm">
                                        <input type="number" name="max_pelanggaran" min="0" max="50" class="form-control" value="<?= (int)($ujian->max_pelanggaran ?? 3) ?>" title="0 = catat saja tanpa auto-stop">
                                        <div class="input-group-append">
                                            <button type="submit" class="btn btn-primary">Simpan</button>
                                        </div>
                                    </div>
                                    <small class="text-muted" style="font-size:11px;">0 = catat saja (tanpa auto-stop)</small>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Live Table + Proctor Log Feed -->
            <div class="row">
                <div class="col-lg-8 mb-4">
                    <div class="pm-panel h-100">
                        <div class="pm-panel-head">
                            <h6 class="mb-0" style="font-weight:700; color:#1e293b;">Status Peserta Real-Time</h6>
                            <a href="<?= e(url($prefix . '/ujian_reset/' . $ujian->kode)) ?>" class="btn btn-sm pm-btn-ghost reset-ujian-siswa">Reset Semua Siswa</a>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered table-hover text-nowrap mb-0">
                                <thead style="background:#f8fafc;">
                                    <tr class="text-center" style="color:#475569;">
                                        <th class="text-left">Siswa</th>
                                        <th>Koneksi</th>
                                        <th>Status</th>
                                        <th>Terjawab</th>
                                        <th>Sisa Waktu</th>
                                        <th>Pelanggaran</th>
                                        <th>Aksi Proktor</th>
                                    </tr>
                                </thead>
                                <tbody id="pm-students-body">
                                    <tr><td colspan="7" class="text-center text-muted py-4">Memuat data monitoring...</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 mb-4">
                    <div class="pm-panel h-100">
                        <div class="pm-panel-head">
                            <h6 class="mb-0" style="font-weight:700; color:#1e293b;">Log Aktivitas &amp; Pelanggaran</h6>
                            <small class="text-muted">30 terbaru</small>
                        </div>
                        <div id="pm-log-feed" class="pm-log-feed">
                            <div class="text-center text-muted py-4" style="font-size:13px;">Memuat log...</div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <?php $this->includeView('template.footer'); ?>
    </div>

    <!-- Modal Detail Log Siswa -->
    <div class="modal fade" id="modalStudentLogs" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalStudentLogsTitle">Log Aktivitas Siswa</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body" id="modalStudentLogsBody" style="max-height:420px; overflow-y:auto;">
                    Memuat...
                </div>
            </div>
        </div>
    </div>

    <?= session('pesan') ?>

    <script>
        (function () {
            var prefix = "<?= e($prefix) ?>";
            var kode = "<?= e($ujian->kode) ?>";
            var baseUrl = "<?= e(rtrim(url('/'), '/')) ?>";
            var csrf = "<?= e(csrf_token()) ?>";
            var autoOn = true;
            var countdown = 15;

            var eventLabels = {
                tab_switch: 'Pindah Tab',
                window_blur: 'Keluar Fokus Jendela',
                exit_fullscreen: 'Keluar Layar Penuh',
                multi_tab: 'Multi-Tab Terdeteksi',
                copy_attempt: 'Percobaan Copy/Cut',
                paste_attempt: 'Percobaan Paste',
                context_menu: 'Klik Kanan Diblokir',
                devtools_shortcut: 'Shortcut Terlarang',
                auto_finish_violation: 'Auto-Stop (Batas Pelanggaran)',
                auto_submit: 'Auto-Submit Waktu Habis',
                exam_open: 'Membuka Ujian',
                reconnect: 'Koneksi Pulih',
                proctor_add_time: 'Proktor +Waktu',
                proctor_force_finish: 'Proktor Paksa Selesai'
            };

            var violationSet = {
                tab_switch: 1, window_blur: 1, exit_fullscreen: 1, multi_tab: 1,
                copy_attempt: 1, paste_attempt: 1, context_menu: 1, devtools_shortcut: 1,
                auto_finish_violation: 1
            };

            function esc(str) {
                return $('<div>').text(str == null ? '' : String(str)).html();
            }

            function fmtDuration(sec) {
                sec = parseInt(sec, 10) || 0;
                if (sec <= 0) return '00:00:00';
                var h = Math.floor(sec / 3600);
                var m = Math.floor((sec % 3600) / 60);
                var s = sec % 60;
                return (h < 10 ? '0' : '') + h + ':' + (m < 10 ? '0' : '') + m + ':' + (s < 10 ? '0' : '') + s;
            }

            function renderStatus(st) {
                if (st === 'selesai') return '<span class="pm-pill pm-pill-primary">Selesai</span>';
                if (st === 'berjalan') return '<span class="pm-pill">Sedang Ujian</span>';
                if (st === 'expired') return '<span class="pm-pill pm-pill-danger">Waktu Habis</span>';
                return '<span class="pm-pill">Belum Mulai</span>';
            }

            function loadMonitorData() {
                $.getJSON(baseUrl + prefix + '/ujian_monitor_data/' + kode, function (res) {
                    if (!res || res.status !== 'ok') return;

                    $('#pm-last-update').text(res.server_time);
                    $('#sum-online').text(res.summary.online);
                    $('#sum-berjalan').text(res.summary.berjalan);
                    $('#sum-selesai').text(res.summary.selesai);
                    $('#sum-total').text(res.summary.total_siswa);
                    $('#sum-belum').text(res.summary.belum);
                    $('#sum-expired').text(res.summary.expired);
                    $('#sum-pelanggaran').text(res.summary.total_pelanggaran);

                    var tbody = '';
                    if (!res.students || res.students.length === 0) {
                        tbody = '<tr><td colspan="7" class="text-center text-muted py-4">Belum ada peserta pada ujian ini.</td></tr>';
                    } else {
                        res.students.forEach(function (s) {
                            var pct = s.total_soal > 0 ? Math.round((s.terjawab / s.total_soal) * 100) : 0;
                            var connHtml = s.online
                                ? '<span class="pm-dot pm-dot-on"></span><strong>Online</strong><br><small class="text-muted">' + esc(s.last_activity) + '</small>'
                                : '<span class="pm-dot pm-dot-off"></span><span class="text-muted">Offline</span><br><small class="text-muted">' + esc(s.last_activity) + '</small>';
                            var violClass = s.pelanggaran > 0 ? 'pm-pill-danger' : '';
                            var resetHref = baseUrl + prefix + '/ujian_reset/' + kode + '/' + s.siswa_id;

                            var actions = '<button type="button" class="btn btn-sm pm-btn-ghost btn-view-logs mr-1" data-id="' + s.siswa_id + '" data-nama="' + esc(s.nama_siswa) + '">Log</button>';
                            if (s.status === 'berjalan' || s.status === 'expired') {
                                actions += '<button type="button" class="btn btn-sm pm-btn-ghost btn-add-time mr-1" data-id="' + s.siswa_id + '" data-nama="' + esc(s.nama_siswa) + '">+10m</button>';
                                actions += '<button type="button" class="btn btn-sm pm-btn-ghost btn-force-stop mr-1" data-id="' + s.siswa_id + '" data-nama="' + esc(s.nama_siswa) + '">Stop</button>';
                            }
                            if (s.status !== 'belum') {
                                actions += '<a href="' + resetHref + '" class="btn btn-sm pm-btn-ghost btn-reset-one">Reset</a>';
                            }

                            tbody += '<tr class="text-center">'
                                + '<td class="text-left"><strong>' + esc(s.nama_siswa) + '</strong><br><small class="text-muted">NIS: ' + esc(s.nis) + '</small></td>'
                                + '<td>' + connHtml + '</td>'
                                + '<td>' + renderStatus(s.status) + '</td>'
                                + '<td>' + s.terjawab + ' / ' + s.total_soal + '<div class="progress mt-1" style="height:5px;"><div class="progress-bar bg-primary" style="width:' + pct + '%"></div></div></td>'
                                + '<td>' + (s.status === 'berjalan' ? '<strong>' + fmtDuration(s.remaining_seconds) + '</strong>' : '<span class="text-muted">-</span>') + '</td>'
                                + '<td><span class="pm-pill ' + violClass + '" style="cursor:pointer;" onclick="$(\'.btn-view-logs[data-id=' + s.siswa_id + ']\').click()">' + s.pelanggaran + 'x</span></td>'
                                + '<td>' + actions + '</td>'
                                + '</tr>';
                        });
                    }
                    $('#pm-students-body').html(tbody);

                    var feed = '';
                    if (!res.recent_logs || res.recent_logs.length === 0) {
                        feed = '<div class="text-center text-muted py-4" style="font-size:13px;">Belum ada aktivitas atau pelanggaran tercatat.</div>';
                    } else {
                        res.recent_logs.forEach(function (l) {
                            var isViol = !!violationSet[l.event_type];
                            var lbl = eventLabels[l.event_type] || l.event_type;
                            feed += '<div class="pm-log-item">'
                                + '<div class="d-flex justify-content-between align-items-center mb-1">'
                                + '<strong style="color:#1e293b;">' + esc(l.nama_siswa || ('Siswa #' + l.siswa_id)) + '</strong>'
                                + '<small class="text-muted">' + esc(l.created_at || '') + '</small>'
                                + '</div>'
                                + '<span class="pm-pill ' + (isViol ? 'pm-pill-danger' : '') + ' mr-1">' + esc(lbl) + '</span> '
                                + '<span class="text-muted">' + esc(l.detail || '') + '</span>'
                                + '</div>';
                        });
                    }
                    $('#pm-log-feed').html(feed);
                });
            }

            // Event delegates
            $(document).on('click', '.btn-view-logs', function () {
                var sid = $(this).data('id');
                var nama = $(this).data('nama');
                $('#modalStudentLogsTitle').text('Log Aktivitas: ' + nama);
                $('#modalStudentLogsBody').html('<div class="text-center text-muted py-3">Memuat log...</div>');
                $('#modalStudentLogs').modal('show');
                $.getJSON(baseUrl + prefix + '/proctor_logs/' + kode + '/' + sid, function (res) {
                    if (!res || !res.logs || res.logs.length === 0) {
                        $('#modalStudentLogsBody').html('<div class="text-center text-muted py-3">Belum ada log aktivitas untuk siswa ini.</div>');
                        return;
                    }
                    var html = '<table class="table table-sm table-bordered"><thead><tr><th>Waktu</th><th>Event</th><th>Detail</th><th>IP</th></tr></thead><tbody>';
                    res.logs.forEach(function (l) {
                        var isViol = !!violationSet[l.event_type];
                        html += '<tr>'
                            + '<td>' + esc(l.created_at) + '</td>'
                            + '<td><span class="pm-pill ' + (isViol ? 'pm-pill-danger' : '') + '">' + esc(eventLabels[l.event_type] || l.event_type) + '</span></td>'
                            + '<td>' + esc(l.detail || '-') + '</td>'
                            + '<td><small class="text-muted">' + esc(l.ip_address || '-') + '</small></td>'
                            + '</tr>';
                    });
                    html += '</tbody></table>';
                    $('#modalStudentLogsBody').html(html);
                });
            });

            $(document).on('click', '.btn-add-time', function () {
                var sid = $(this).data('id');
                var nama = $(this).data('nama');
                swal({
                    title: 'Tambah Waktu +10 Menit?',
                    text: 'Waktu ujian untuk ' + nama + ' akan ditambah 10 menit.',
                    type: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, +10 Menit',
                    cancelButtonText: 'Batal',
                    padding: '2em'
                }).then(function (r) {
                    if (r.value) {
                        $.post(baseUrl + prefix + '/ujian_tambah_waktu/' + kode + '/' + sid, { menit: 10, _token: csrf }, function () {
                            loadMonitorData();
                            swal({ title: 'Berhasil!', text: 'Waktu siswa ditambah 10 menit.', type: 'success', padding: '2em' });
                        });
                    }
                });
            });

            $(document).on('click', '.btn-force-stop', function () {
                var sid = $(this).data('id');
                var nama = $(this).data('nama');
                swal({
                    title: 'Paksa Selesai Ujian?',
                    text: 'Ujian ' + nama + ' akan segera diakhiri dan jawaban terakhir disimpan.',
                    type: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Paksa Selesai',
                    cancelButtonText: 'Batal',
                    padding: '2em'
                }).then(function (r) {
                    if (r.value) {
                        $.post(baseUrl + prefix + '/ujian_paksa_selesai/' + kode + '/' + sid, { _token: csrf }, function () {
                            loadMonitorData();
                            swal({ title: 'Selesai!', text: 'Ujian siswa telah dihentikan.', type: 'success', padding: '2em' });
                        });
                    }
                });
            });

            $(document).on('click', '.btn-reset-one, .reset-ujian-siswa', function (e) {
                e.preventDefault();
                var href = $(this).attr('href');
                swal({
                    title: 'Reset Ujian?',
                    text: 'Waktu, jawaban, dan log pelanggaran akan di-reset agar bisa dikerjakan ulang.',
                    type: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Reset',
                    cancelButtonText: 'Batal',
                    padding: '2em'
                }).then(function (r) {
                    if (r.value) document.location.href = href;
                });
            });

            $('#pm-refresh-now').on('click', function () {
                countdown = 15;
                loadMonitorData();
            });

            $('#pm-toggle-auto').on('click', function () {
                autoOn = !autoOn;
                $(this).text(autoOn ? 'Jeda' : 'Lanjutkan');
                $('#pm-refresh-badge').text(autoOn ? ('Auto-refresh: ' + countdown + 'd') : 'Auto-refresh: Dijeda');
            });

            loadMonitorData();
            setInterval(function () {
                if (!autoOn) return;
                countdown--;
                if (countdown <= 0) {
                    countdown = 15;
                    loadMonitorData();
                }
                $('#pm-refresh-badge').text('Auto-refresh: ' + countdown + 'd');
            }, 1000);
        })();
    </script>
<?php $this->endSection(); ?>
