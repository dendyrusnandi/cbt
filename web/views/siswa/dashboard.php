<?php $this->extend('template.main'); ?>
<?php $this->section('content'); ?>
    <?php $this->includeView('template.navbar.siswa'); ?>

    <?php
        $tugas_telat = 0;
        $tugas_tidak_telat = 0;
        foreach ($tugas as $t) {
            if ($t->is_telat === 1) $tugas_telat++;
            if ($t->is_telat === 0) $tugas_tidak_telat++;
        }
    ?>

    <style>
        .sd-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
            height: 100%;
        }
        .sd-kpi-label {
            font-size: 12px;
            font-weight: 600;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }
        .sd-kpi-val {
            font-size: 28px;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.2;
            font-variant-numeric: tabular-nums;
            margin: 4px 0;
        }
        .sd-kpi-sub {
            font-size: 12.5px;
            color: #64748b;
        }
        .sd-icon-box {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: #f1f5f9;
            color: #334155;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .sd-icon-box.primary {
            background: #eff6ff;
            color: #2563eb;
        }
        .sd-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            margin-bottom: 10px;
            background: #ffffff;
            transition: border-color 0.15s ease, background-color 0.15s ease;
        }
        .sd-item:last-child { margin-bottom: 0; }
        .sd-item:hover {
            border-color: #cbd5e1;
            background: #f8fafc;
        }
        .sd-empty {
            text-align: center;
            padding: 28px 16px;
            background: #f8fafc;
            border: 1px dashed #cbd5e1;
            border-radius: 10px;
            color: #64748b;
            font-size: 13.5px;
        }
    </style>

    <!--  BEGIN CONTENT AREA  -->
    <div id="content" class="main-content">
        <div class="layout-px-spacing">

            <!-- Welcome Banner -->
            <div class="row layout-top-spacing">
                <div class="col-12 mb-3">
                    <div class="sd-card d-flex flex-wrap justify-content-between align-items-center" style="gap: 14px;">
                        <div>
                            <h5 class="mb-1" style="font-size: 19px; font-weight: 800;">Halo, <?= e($siswa->nama_siswa) ?></h5>
                            <div class="text-muted" style="font-size: 13.5px;">
                                Kelas: <strong><?= e($siswa->kelas ? $siswa->kelas->nama_kelas : '-') ?></strong>
                                &middot; NIS: <strong><?= e($siswa->nis) ?></strong>
                            </div>
                        </div>
                        <div class="d-flex align-items-center" style="gap: 8px;">
                            <a href="<?= e(url('/siswa/ujian')) ?>" class="btn btn-primary">
                                <span data-feather="edit-3"></span> Buka Daftar Ujian
                            </a>
                            <a href="<?= e(url('/siswa/tugas')) ?>" class="btn btn-secondary">
                                <span data-feather="file-text"></span> Tugas
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- KPI Cards -->
            <div class="row">
                <div class="col-md-4 mb-3">
                    <div class="sd-card d-flex justify-content-between align-items-start">
                        <div>
                            <div class="sd-kpi-label">Ujian Belum Selesai</div>
                            <div class="sd-kpi-val"><?= e($notif_ujian->count()) ?></div>
                            <div class="sd-kpi-sub">Tersedia di menu Ujian</div>
                        </div>
                        <div class="sd-icon-box primary">
                            <span data-feather="cast"></span>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="sd-card d-flex justify-content-between align-items-start">
                        <div>
                            <div class="sd-kpi-label">Total Tugas</div>
                            <div class="sd-kpi-val"><?= e($tugas->count()) ?></div>
                            <div class="sd-kpi-sub"><?= e($tugas_tidak_telat) ?> tepat waktu &middot; <?= e($tugas_telat) ?> terlambat</div>
                        </div>
                        <div class="sd-icon-box">
                            <span data-feather="file-text"></span>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="sd-card d-flex justify-content-between align-items-start">
                        <div>
                            <div class="sd-kpi-label">Materi Kelas</div>
                            <div class="sd-kpi-val"><?= e($materi->count()) ?></div>
                            <div class="sd-kpi-sub"><?= e($notif_materi->count()) ?> materi belum dibaca</div>
                        </div>
                        <div class="sd-icon-box">
                            <span data-feather="book-open"></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Activity Panels -->
            <div class="row">
                <div class="col-lg-6 mb-3">
                    <div class="sd-card">
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-2" style="border-bottom:1px solid #e2e8f0;">
                            <h6 class="mb-0" style="font-size:15px;">Ujian Aktif &amp; Menunggu</h6>
                            <a href="<?= e(url('/siswa/ujian')) ?>" style="font-size:12.5px; font-weight:600;">Lihat Semua &rarr;</a>
                        </div>

                        <?php if ($notif_ujian->count() > 0): ?>
                            <?php foreach ($notif_ujian as $nu): ?>
                                <?php
                                    $exam = $nu->ujian;
                                    if (!$exam) continue;
                                    $uPath = match ((int) $exam->jenis) {
                                        0 => '/siswa/ujian/' . $nu->kode,
                                        1 => '/siswa/ujian_essay/' . $nu->kode,
                                        11 => '/siswa/ujian_pg_multiple_choice/' . $nu->kode,
                                        12 => '/siswa/ujian_benar_salah/' . $nu->kode,
                                        13 => '/siswa/ujian_mencocokan_pernyataan/' . $nu->kode,
                                        14 => '/siswa/ujian_campuran/' . $nu->kode,
                                        default => '/siswa/ujian/' . $nu->kode,
                                    };
                                    $sched = ProctorController::checkSchedule($exam, $nu);
                                    $jdw = format_jadwal_ujian($exam->waktu_mulai ?? null, $exam->waktu_selesai ?? null, $exam->created_at ?? null);
                                ?>
                                <div class="sd-item">
                                    <div>
                                        <div style="font-weight:700; color:#0f172a; font-size:14px;"><?= e($exam->nama) ?></div>
                                        <div style="font-size:12.5px; color:#64748b;">
                                            <?= e($exam->mapel ? $exam->mapel->nama_mapel : '-') ?>
                                            &middot; Durasi <?= e($exam->jam) ?>j <?= e($exam->menit) ?>m
                                        </div>
                                        <div style="font-size:12px; color:#334155; margin-top:4px; display:flex; flex-wrap:wrap; align-items:center; gap:6px;">
                                            <span style="display:inline-flex; align-items:center; gap:4px; background:#f1f5f9; padding:2px 8px; border-radius:5px; font-weight:600;">
                                                <span data-feather="calendar" style="width:12px;height:12px;"></span>
                                                <?= e($jdw['tanggal']) ?>
                                            </span>
                                            <span style="display:inline-flex; align-items:center; gap:4px; background:#eff6ff; color:#1d4ed8; padding:2px 8px; border-radius:5px; font-weight:600; font-variant-numeric:tabular-nums;">
                                                <span data-feather="clock" style="width:12px;height:12px;"></span>
                                                <?= e($jdw['jam']) ?>
                                            </span>
                                        </div>
                                    </div>
                                    <div>
                                        <?php if (!$sched['allowed']): ?>
                                            <span class="badge badge-secondary"><?= $sched['status'] === 'not_started' ? 'Belum Dibuka' : 'Ditutup' ?></span>
                                        <?php else: ?>
                                            <a href="<?= e(url($uPath)) ?>" class="btn btn-primary btn-sm <?= ($nu->waktu_berakhir === null) ? 'btn-kerjakan' : '' ?>">
                                                <?= ($nu->waktu_berakhir === null) ? 'Kerjakan' : 'Lanjutkan' ?>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="sd-empty">
                                Tidak ada ujian yang perlu dikerjakan saat ini.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="col-lg-6 mb-3">
                    <div class="sd-card">
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-2" style="border-bottom:1px solid #e2e8f0;">
                            <h6 class="mb-0" style="font-size:15px;">Tugas &amp; Materi Terbaru</h6>
                            <a href="<?= e(url('/siswa/tugas')) ?>" style="font-size:12.5px; font-weight:600;">Semua Tugas &rarr;</a>
                        </div>

                        <?php if ($notif_tugas->count() > 0 || $notif_materi->count() > 0): ?>
                            <?php foreach ($notif_tugas as $ts): ?>
                                <?php if (!$ts->tugas) continue; ?>
                                <a href="<?= e(url('/siswa/tugas/' . $ts->kode)) ?>" class="sd-item" style="text-decoration:none;">
                                    <div>
                                        <div style="font-weight:700; color:#0f172a; font-size:13.5px;"><?= e($ts->tugas->nama_tugas) ?></div>
                                        <div style="font-size:12px; color:#64748b;">
                                            Tugas &middot; <?= e($ts->tugas->mapel ? $ts->tugas->mapel->nama_mapel : '-') ?>
                                        </div>
                                    </div>
                                    <span class="badge badge-warning">Due: <?= e($ts->tugas->due_date) ?></span>
                                </a>
                            <?php endforeach; ?>

                            <?php foreach ($notif_materi as $nm): ?>
                                <?php if (!$nm->materi) continue; ?>
                                <a href="<?= e(url('/siswa/materi/' . $nm->kode)) ?>" class="sd-item" style="text-decoration:none;">
                                    <div>
                                        <div style="font-weight:700; color:#0f172a; font-size:13.5px;"><?= e($nm->materi->nama_materi) ?></div>
                                        <div style="font-size:12px; color:#64748b;">
                                            Materi &middot; <?= e($nm->materi->mapel ? $nm->materi->mapel->nama_mapel : '-') ?>
                                        </div>
                                    </div>
                                    <span class="badge badge-primary">Baru</span>
                                </a>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="sd-empty">
                                Semua tugas dan materi sudah diselesaikan.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

        </div>
        <?php $this->includeView('template.footer'); ?>
    </div>
    <!--  END CONTENT AREA  -->

    <?= session('pesan') ?>
    <script>
        $(".btn-kerjakan").click(function (e) {
            e.preventDefault();
            var href = $(this).attr("href");
            swal({
                title: "Yakin mulai ujian?",
                text: "Waktu ujian akan dimulai & tidak bisa berhenti!",
                type: "warning",
                showCancelButton: true,
                cancelButtonText: "Tidak",
                confirmButtonText: "Ya, Mulai",
                padding: "2em"
            }).then(function (r) {
                if (r.value) document.location.href = href;
            });
        });
    </script>
<?php $this->endSection(); ?>
