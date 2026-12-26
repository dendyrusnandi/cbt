<?php $this->extend('template.main'); ?>
<?php $this->section('content'); ?>
    <?php $this->includeView('template.navbar.guru'); ?>

    <style>
        .cbt-card {
            background: #fff;
            border: 1px solid #e0e6ed;
            border-radius: 8px;
            padding: 18px 20px;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
            transition: border-color .15s ease, box-shadow .15s ease;
            height: 100%;
        }
        .cbt-card-link:hover .cbt-card {
            border-color: #cbd5e1;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.08);
        }
        .cbt-card .stat-icon {
            width: 42px;
            height: 42px;
            border-radius: 8px;
            background: #f1f5f9;
            color: #1b55e2;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .cbt-card .stat-label {
            font-size: 12px;
            font-weight: 600;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: .4px;
        }
        .cbt-card .stat-value {
            font-size: 26px;
            font-weight: 700;
            line-height: 1.2;
            color: #1e293b;
        }
        .cbt-card .stat-sub {
            font-size: 12.5px;
            color: #64748b;
            margin-top: 10px;
            padding-top: 10px;
            border-top: 1px solid #f1f5f9;
        }
        .cbt-pill {
            display: inline-block;
            padding: 2px 8px;
            font-size: 11.5px;
            font-weight: 600;
            border-radius: 4px;
            background: #f1f5f9;
            color: #334155;
        }
        .cbt-pill-primary {
            background: #eef2ff;
            color: #1b55e2;
        }
        .cbt-pill-danger {
            background: #fef2f2;
            color: #dc2626;
        }
        .cbt-progress {
            height: 6px;
            border-radius: 4px;
            background: #e2e8f0;
        }
        .cbt-panel {
            background: #fff;
            border: 1px solid #e0e6ed;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
        }
        .cbt-panel-header {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 12px;
            margin-bottom: 16px;
            border-bottom: 1px solid #e0e6ed;
        }
        .cbt-panel-title {
            font-size: 15px;
            font-weight: 700;
            color: #1e293b;
            margin: 0;
        }
        .cbt-quick-btn {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            margin: 2px;
            border: 1px solid #d1d5db;
            background: #fff;
            color: #334155;
            font-size: 12.5px;
            font-weight: 600;
        }
        .cbt-quick-btn:hover {
            background: #f8fafc;
            border-color: #1b55e2;
            color: #1b55e2;
        }
    </style>

    <?php
        $jenisMap = [
            0  => ['label' => 'Pilihan Ganda', 'path' => '/guru/ujian/'],
            1  => ['label' => 'Essai', 'path' => '/guru/ujian_essay/'],
            11 => ['label' => 'Multi PG', 'path' => '/guru/ujian_pg_multiple_choice/'],
            12 => ['label' => 'Benar / Salah', 'path' => '/guru/ujian_benar_salah/'],
            13 => ['label' => 'Mencocokan', 'path' => '/guru/ujian_mencocokan_pernyataan/'],
            14 => ['label' => 'Campuran', 'path' => '/guru/ujian_campuran/'],
        ];
        $persenSelesai = $stats['peserta_total'] > 0
            ? round(($stats['peserta_selesai'] / $stats['peserta_total']) * 100)
            : 0;
    ?>

    <!--  BEGIN CONTENT AREA  -->
    <div id="content" class="main-content">
        <div class="layout-px-spacing">

            <!-- Header -->
            <div class="row layout-top-spacing">
                <div class="col-lg-12 mb-3">
                    <div class="cbt-panel">
                        <div class="d-flex flex-wrap justify-content-between align-items-center">
                            <div>
                                <h5 class="mb-1" style="font-weight:700; color:#1e293b;">
                                    Selamat Datang, <?= e($guru->nama_guru) ?>
                                </h5>
                                <p class="mb-0 text-muted" style="font-size:13px;">
                                    Ringkasan ujian, soal, bank soal, dan progres pelaksanaan siswa
                                </p>
                            </div>
                            <div class="mt-2 mt-md-0">
                                <a href="<?= e(url('/guru/ujian_campuran')) ?>" class="btn btn-primary btn-sm mr-1">
                                    <span data-feather="plus" style="width:14px;height:14px;"></span> Buat Ujian Objektif
                                </a>
                                <a href="<?= e(url('/guru/ujian_essay')) ?>" class="btn btn-sm cbt-quick-btn">
                                    <span data-feather="edit-3" style="width:14px;height:14px;"></span> Buat Ujian Essai
                                </a>
                                <a href="<?= e(url('/guru/bank_soal')) ?>" class="btn btn-sm cbt-quick-btn">
                                    <span data-feather="hard-drive" style="width:14px;height:14px;"></span> Bank Soal
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Row 1: 4 Ringkasan Utama -->
            <div class="row">
                <div class="col-xl-3 col-md-6 mb-4">
                    <a href="<?= e(url('/guru/ujian')) ?>" class="cbt-card-link" style="text-decoration:none;">
                        <div class="cbt-card">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <div class="stat-label">Total Ujian</div>
                                    <div class="stat-value mt-1"><?= e($stats['total_ujian']) ?></div>
                                </div>
                                <div class="stat-icon">
                                    <span data-feather="cast"></span>
                                </div>
                            </div>
                            <div class="stat-sub">
                                <?= e($stats['ujian_objektif']) ?> Objektif &middot; <?= e($stats['ujian_essay']) ?> Essai
                                <?php if ($stats['ujian_berjalan'] > 0): ?>
                                    &middot; <strong class="text-primary"><?= e($stats['ujian_berjalan']) ?> Berjalan</strong>
                                <?php endif; ?>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <a href="<?= e(url('/guru/ujian')) ?>" class="cbt-card-link" style="text-decoration:none;">
                        <div class="cbt-card">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <div class="stat-label">Total Butir Soal</div>
                                    <div class="stat-value mt-1"><?= e($stats['total_soal_ujian']) ?></div>
                                </div>
                                <div class="stat-icon">
                                    <span data-feather="file-text"></span>
                                </div>
                            </div>
                            <div class="stat-sub">
                                <?= e($stats['soal_objektif']) ?> Soal Objektif &middot; <?= e($stats['soal_essay']) ?> Soal Essai
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <a href="<?= e(url('/guru/bank_soal')) ?>" class="cbt-card-link" style="text-decoration:none;">
                        <div class="cbt-card">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <div class="stat-label">Bank Soal</div>
                                    <div class="stat-value mt-1"><?= e($stats['total_bank_soal']) ?></div>
                                </div>
                                <div class="stat-icon">
                                    <span data-feather="hard-drive"></span>
                                </div>
                            </div>
                            <div class="stat-sub">
                                <strong><?= e($stats['total_butir_bank']) ?></strong> butir soal tersimpan
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <a href="<?= e(url('/guru/materi')) ?>" class="cbt-card-link" style="text-decoration:none;">
                        <div class="cbt-card">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <div class="stat-label">Materi &amp; Tugas</div>
                                    <div class="stat-value mt-1"><?= e($stats['total_materi'] + $stats['total_tugas']) ?></div>
                                </div>
                                <div class="stat-icon">
                                    <span data-feather="book-open"></span>
                                </div>
                            </div>
                            <div class="stat-sub">
                                <?= e($stats['total_materi']) ?> Materi &middot; <?= e($stats['total_tugas']) ?> Tugas
                                <?php if ($stats['tugas_belum_dinilai'] > 0): ?>
                                    &middot; <strong class="text-danger"><?= e($stats['tugas_belum_dinilai']) ?> belum dinilai</strong>
                                <?php endif; ?>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Row 2: 3 Card Progres Pelaksanaan Ujian -->
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="cbt-card">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="stat-label">Siswa Sudah Melaksanakan</div>
                                <div class="stat-value mt-1">
                                    <?= e($stats['peserta_selesai']) ?>
                                    <small style="font-size:14px; color:#94a3b8; font-weight:600;">/ <?= e($stats['peserta_total']) ?></small>
                                </div>
                            </div>
                            <div class="stat-icon">
                                <span data-feather="check-circle"></span>
                            </div>
                        </div>
                        <div class="progress cbt-progress mt-3">
                            <div class="progress-bar bg-primary" role="progressbar" style="width: <?= e($persenSelesai) ?>%"></div>
                        </div>
                        <div class="stat-sub" style="border-top:0; padding-top:4px; margin-top:4px;">
                            Progres penyelesaian: <strong><?= e($persenSelesai) ?>%</strong>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="cbt-card">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="stat-label">Sedang Mengerjakan</div>
                                <div class="stat-value mt-1"><?= e($stats['peserta_berjalan']) ?></div>
                            </div>
                            <div class="stat-icon">
                                <span data-feather="clock"></span>
                            </div>
                        </div>
                        <div class="stat-sub">
                            Pada <strong><?= e($stats['ujian_berjalan']) ?></strong> ujian aktif berjalan saat ini
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-12 mb-4">
                    <div class="cbt-card">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="stat-label">Belum Selesai / Waktu Habis</div>
                                <div class="stat-value mt-1"><?= e($stats['peserta_belum'] + $stats['peserta_expired']) ?></div>
                            </div>
                            <div class="stat-icon">
                                <span data-feather="alert-circle"></span>
                            </div>
                        </div>
                        <div class="stat-sub">
                            <?= e($stats['peserta_belum']) ?> Belum Mulai &middot;
                            <span class="<?= $stats['peserta_expired'] > 0 ? 'text-danger font-weight-bold' : '' ?>"><?= e($stats['peserta_expired']) ?> Waktu Habis</span>
                            <?php if ($stats['essay_belum_dinilai'] > 0): ?>
                                &middot; <strong><?= e($stats['essay_belum_dinilai']) ?> Essai belum dinilai</strong>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Row 3: Monitoring Pelaksanaan Ujian (DataTables + Filter) -->
            <?php
                $optKelasGuru = [];
                foreach ($ujian_list as $ux) {
                    if (!empty($ux['nama_kelas'])) $optKelasGuru[$ux['nama_kelas']] = $ux['nama_kelas'];
                }
                ksort($optKelasGuru);
            ?>
            <div class="row">
                <div class="col-lg-12 mb-4">
                    <div class="cbt-panel">
                        <div class="cbt-panel-header">
                            <h5 class="cbt-panel-title">Monitoring Pelaksanaan Ujian</h5>
                            <a href="<?= e(url('/guru/ujian')) ?>" class="btn btn-sm cbt-quick-btn">Lihat Semua Ujian</a>
                        </div>
                        <?php if (!empty($ujian_list)): ?>
                            <div class="d-flex flex-wrap align-items-center mb-3" style="gap:8px;">
                                <select id="flt-guru-jenis" class="form-control form-control-sm" style="width:auto; min-width:140px;">
                                    <option value="">Semua Jenis</option>
                                    <?php foreach ($jenisMap as $jmObj): ?>
                                        <option value="<?= e($jmObj['label']) ?>"><?= e($jmObj['label']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <select id="flt-guru-kelas" class="form-control form-control-sm" style="width:auto; min-width:145px;">
                                    <option value="">Semua Kelas</option>
                                    <?php foreach ($optKelasGuru as $kName): ?>
                                        <option value="<?= e($kName) ?>"><?= e($kName) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <select id="flt-guru-status" class="form-control form-control-sm" style="width:auto; min-width:155px;">
                                    <option value="">Semua Status</option>
                                    <option value="berjalan">Ada Sedang Berjalan</option>
                                    <option value="expired">Ada Waktu Habis</option>
                                    <option value="selesai">Ada Sudah Selesai</option>
                                    <option value="belum">Belum Ada yg Selesai</option>
                                </select>
                                <button type="button" id="btn-guru-reset-flt" class="btn btn-sm cbt-quick-btn">Reset Filter</button>
                            </div>
                        <?php endif; ?>
                        <div class="table-responsive" style="overflow-x:auto; -webkit-overflow-scrolling:touch;">
                            <table id="tbl-guru-monitoring-ujian" class="table table-bordered table-hover text-nowrap mb-0" style="width:100%;">
                                <thead style="background:#f8fafc;">
                                    <tr class="text-center" style="color:#475569;">
                                        <th>No</th>
                                        <th class="text-left">Nama Ujian</th>
                                        <th>Jenis</th>
                                        <th>Kelas / Mapel</th>
                                        <th>Tanggal &amp; Jam</th>
                                        <th>Soal</th>
                                        <th>Durasi</th>
                                        <th>Selesai</th>
                                        <th>Berjalan</th>
                                        <th>Waktu Habis</th>
                                        <th>Belum Mulai</th>
                                        <th style="min-width:130px;">Progres</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($ujian_list)): ?>
                                        <tr>
                                            <td colspan="13" class="text-center text-muted py-4">Belum ada ujian yang dibuat.</td>
                                        </tr>
                                    <?php else: ?>
                                        <?php $no = 1; foreach ($ujian_list as $u): ?>
                                            <?php
                                                $jInfo = $jenisMap[(int) $u['jenis']] ?? ['label' => 'Ujian', 'path' => '/guru/ujian/'];
                                                $totP = (int) $u['total_peserta'];
                                                $selP = (int) $u['total_selesai'];
                                                $berP = (int) $u['total_berjalan'];
                                                $expP = (int) $u['total_expired'];
                                                $blmP = (int) $u['total_belum'];
                                                $pct = $totP > 0 ? round(($selP / $totP) * 100) : 0;
                                            ?>
                                            <tr class="text-center"
                                                data-jenis="<?= e($jInfo['label']) ?>"
                                                data-kelas="<?= e($u['nama_kelas'] ?? '') ?>"
                                                data-berjalan="<?= $berP ?>"
                                                data-expired="<?= $expP ?>"
                                                data-selesai="<?= $selP ?>">
                                                <td><?= $no++ ?></td>
                                                <td class="text-left" style="font-weight:600; color:#1e293b;"><?= e($u['nama']) ?></td>
                                                <td><span class="cbt-pill"><?= e($jInfo['label']) ?></span></td>
                                                <td><?= e($u['nama_kelas'] ?? '-') ?><br><small class="text-muted"><?= e($u['nama_mapel'] ?? '-') ?></small></td>
                                                <td>
                                                    <?php $jdw = format_jadwal_ujian($u['waktu_mulai'] ?? null, $u['waktu_selesai'] ?? null, $u['created_at'] ?? null); ?>
                                                    <div style="font-weight:600; color:#0f172a; font-size:12.5px;"><?= e($jdw['tanggal']) ?></div>
                                                    <small class="text-muted" style="font-variant-numeric:tabular-nums;"><?= e($jdw['jam']) ?></small>
                                                </td>
                                                <td><strong><?= e($u['jumlah_soal']) ?></strong></td>
                                                <td><?= e($u['jam']) ?>j <?= e($u['menit']) ?>m</td>
                                                <td><span class="cbt-pill cbt-pill-primary"><?= $selP ?></span></td>
                                                <td><span class="cbt-pill"><?= $berP ?></span></td>
                                                <td><span class="cbt-pill <?= $expP > 0 ? 'cbt-pill-danger' : '' ?>"><?= $expP ?></span></td>
                                                <td><span class="cbt-pill"><?= $blmP ?></span></td>
                                                <td>
                                                    <div class="progress cbt-progress mb-1">
                                                        <div class="progress-bar bg-primary" style="width:<?= $pct ?>%"></div>
                                                    </div>
                                                    <small class="text-muted"><?= $selP ?>/<?= $totP ?> (<?= $pct ?>%)</small>
                                                </td>
                                                <td>
                                                    <a href="<?= e(url('/guru/ujian_monitor/' . $u['kode'])) ?>" class="btn btn-sm cbt-quick-btn">
                                                        Monitor
                                                    </a>
                                                    <a href="<?= e(url($jInfo['path'] . $u['kode'])) ?>" class="btn btn-primary btn-sm">
                                                        Detail
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Row 4: Relasi Mengajar & Bank Soal Terbaru -->
            <div class="row">
                <div class="col-lg-6 mb-4">
                    <div class="cbt-panel h-100">
                        <div class="cbt-panel-header">
                            <h6 class="cbt-panel-title">Relasi Mengajar Saya</h6>
                            <small class="text-muted">Diatur oleh Administrator</small>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-2">
                                <ul class="list-group">
                                    <li class="list-group-item py-2" style="background:#f8fafc; font-weight:700; color:#334155;">
                                        Kelas Saya (<?= e($guru_kelas->count()) ?>)
                                    </li>
                                    <?php if ($guru_kelas->count() > 0): ?>
                                        <?php foreach ($guru_kelas as $gk): ?>
                                            <li class="list-group-item py-2"><?= e($gk->kelas ? $gk->kelas->nama_kelas : '-') ?></li>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <li class="list-group-item py-2 text-muted">Tidak Ada</li>
                                    <?php endif; ?>
                                </ul>
                            </div>
                            <div class="col-md-6 mb-2">
                                <ul class="list-group">
                                    <li class="list-group-item py-2" style="background:#f8fafc; font-weight:700; color:#334155;">
                                        Mapel Saya (<?= e($guru_mapel->count()) ?>)
                                    </li>
                                    <?php if ($guru_mapel->count() > 0): ?>
                                        <?php foreach ($guru_mapel as $gm): ?>
                                            <li class="list-group-item py-2"><?= e($gm->mapel ? $gm->mapel->nama_mapel : '-') ?></li>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <li class="list-group-item py-2 text-muted">Tidak Ada</li>
                                    <?php endif; ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 mb-4">
                    <div class="cbt-panel h-100">
                        <div class="cbt-panel-header">
                            <h6 class="cbt-panel-title">Bank Soal Terbaru</h6>
                            <a href="<?= e(url('/guru/bank_soal')) ?>" class="btn btn-sm cbt-quick-btn">Kelola</a>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered mb-3">
                                <thead style="background:#f8fafc;">
                                    <tr>
                                        <th>Nama Bank Soal</th>
                                        <th class="text-center">Tipe</th>
                                        <th class="text-center">Soal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if ($bank_soal_list->count() === 0): ?>
                                        <tr><td colspan="3" class="text-center text-muted py-3">Belum ada bank soal.</td></tr>
                                    <?php else: ?>
                                        <?php foreach ($bank_soal_list as $bs): ?>
                                            <?php $bInfo = $jenisMap[(int) $bs->jenis] ?? ['label' => 'Soal']; ?>
                                            <tr>
                                                <td><?= e($bs->nama) ?></td>
                                                <td class="text-center"><span class="cbt-pill"><?= e($bInfo['label']) ?></span></td>
                                                <td class="text-center"><strong><?= e($bs->total_soal) ?></strong></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="pt-2" style="border-top:1px solid #f1f5f9;">
                            <small class="text-muted d-block mb-2" style="font-weight:600;">BUAT UJIAN CEPAT</small>
                            <a href="<?= e(url('/guru/ujian/create')) ?>" class="btn btn-sm cbt-quick-btn">PG</a>
                            <a href="<?= e(url('/guru/ujian_pg_multiple_choice')) ?>" class="btn btn-sm cbt-quick-btn">Multi PG</a>
                            <a href="<?= e(url('/guru/ujian_benar_salah')) ?>" class="btn btn-sm cbt-quick-btn">Benar / Salah</a>
                            <a href="<?= e(url('/guru/ujian_mencocokan_pernyataan')) ?>" class="btn btn-sm cbt-quick-btn">Mencocokan</a>
                            <a href="<?= e(url('/guru/ujian_campuran')) ?>" class="btn btn-sm cbt-quick-btn">Campuran</a>
                            <a href="<?= e(url('/guru/ujian_essay')) ?>" class="btn btn-sm cbt-quick-btn">Essai</a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <?php $this->includeView('template.footer'); ?>
    </div>
    <!--  END CONTENT AREA  -->

    <?= session('pesan') ?>

    <?php if (!empty($ujian_list)): ?>
    <script>
        $(document).ready(function () {
            if (!$.fn.DataTable) return;

            $.fn.dataTable.ext.search.push(function (settings, data, dataIndex) {
                if (settings.nTable.id !== 'tbl-guru-monitoring-ujian') return true;
                var tr = settings.aoData[dataIndex].nTr;
                if (!tr) return true;

                var fJenis = $('#flt-guru-jenis').val();
                var fKelas = $('#flt-guru-kelas').val();
                var fStatus = $('#flt-guru-status').val();

                if (fJenis && tr.getAttribute('data-jenis') !== fJenis) return false;
                if (fKelas && tr.getAttribute('data-kelas') !== fKelas) return false;
                if (fStatus === 'berjalan' && parseInt(tr.getAttribute('data-berjalan'), 10) <= 0) return false;
                if (fStatus === 'expired' && parseInt(tr.getAttribute('data-expired'), 10) <= 0) return false;
                if (fStatus === 'selesai' && parseInt(tr.getAttribute('data-selesai'), 10) <= 0) return false;
                if (fStatus === 'belum' && parseInt(tr.getAttribute('data-selesai'), 10) > 0) return false;
                return true;
            });

            var dtGuru = $('#tbl-guru-monitoring-ujian').DataTable({
                scrollX: true,
                autoWidth: false,
                pageLength: 10,
                lengthMenu: [[10, 25, 50, -1], [10, 25, 50, 'Semua']],
                ordering: true,
                order: [],
                columnDefs: [{ orderable: false, targets: [12] }],
                oLanguage: {
                    oPaginate: {
                        sPrevious: '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-left"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>',
                        sNext: '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-right"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>'
                    },
                    sInfo: 'Menampilkan _START_–_END_ dari _TOTAL_ ujian',
                    sInfoEmpty: 'Tidak ada data ujian',
                    sInfoFiltered: '(difilter dari _MAX_ total ujian)',
                    sZeroRecords: 'Tidak ada ujian yang cocok dengan filter/pencarian',
                    sSearch: '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>',
                    sSearchPlaceholder: 'Cari nama ujian, kelas, mapel...',
                    sLengthMenu: 'Tampilkan _MENU_'
                },
                stripeClasses: []
            });

            $('#flt-guru-jenis, #flt-guru-kelas, #flt-guru-status').on('change', function () {
                dtGuru.draw();
            });
            $('#btn-guru-reset-flt').on('click', function () {
                $('#flt-guru-jenis, #flt-guru-kelas, #flt-guru-status').val('');
                dtGuru.search('').draw();
            });
        });
    </script>
    <?php endif; ?>

<?php $this->endSection(); ?>
