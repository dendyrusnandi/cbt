<?php $this->extend('template.main'); ?>
<?php $this->section('content'); ?>
    <?php $this->includeView('template.navbar.admin'); ?>
    <?= session('pesan') ?>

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
        $guruAktif = 0; $guruNonaktif = 0;
        foreach ($guru as $g) {
            if ((int) $g->is_active === 1) $guruAktif++; else $guruNonaktif++;
        }
        $siswaAktif = 0; $siswaNonaktif = 0;
        foreach ($siswa as $s) {
            if ((int) $s->is_active === 1) $siswaAktif++; else $siswaNonaktif++;
        }
        $jenisMap = [
            0  => 'Pilihan Ganda',
            1  => 'Essai',
            11 => 'Multi PG',
            12 => 'Benar / Salah',
            13 => 'Mencocokan',
            14 => 'Campuran',
        ];
        $persenSelesai = $stats['peserta_total'] > 0
            ? round(($stats['peserta_selesai'] / $stats['peserta_total']) * 100)
            : 0;
    ?>

    <div id="content" class="main-content">
        <div class="layout-px-spacing">

            <!-- Header -->
            <div class="row layout-top-spacing">
                <div class="col-lg-12 mb-3">
                    <div class="cbt-panel">
                        <div class="d-flex flex-wrap justify-content-between align-items-center">
                            <div>
                                <h5 class="mb-1" style="font-weight:700; color:#1e293b;">
                                    Dashboard Administrator &mdash; <?= e($admin->nama_admin) ?>
                                </h5>
                                <p class="mb-0 text-muted" style="font-size:13px;">
                                    Monitoring master data, ujian CBT, bank soal, dan status pelaksanaan seluruh siswa
                                </p>
                            </div>
                            <div class="mt-2 mt-md-0">
                                <a href="<?= e(url('/admin/ujian/create')) ?>" class="btn btn-primary btn-sm mr-1">
                                    <span data-feather="plus" style="width:14px;height:14px;"></span> Buat Ujian PG
                                </a>
                                <a href="<?= e(url('/admin/ujian/create_essay')) ?>" class="btn btn-sm cbt-quick-btn">
                                    <span data-feather="edit-3" style="width:14px;height:14px;"></span> Buat Ujian Essai
                                </a>
                                <a href="<?= e(url('/admin/relasi')) ?>" class="btn btn-sm cbt-quick-btn">
                                    <span data-feather="git-branch" style="width:14px;height:14px;"></span> Atur Relasi
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Row 1: Master Data Cards -->
            <div class="row">
                <div class="col-xl-3 col-md-6 mb-4">
                    <a href="<?= e(url('/admin/guru')) ?>" class="cbt-card-link" style="text-decoration:none;">
                        <div class="cbt-card">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <div class="stat-label">Data Guru</div>
                                    <div class="stat-value mt-1"><?= e($guru->count()) ?></div>
                                </div>
                                <div class="stat-icon">
                                    <span data-feather="user"></span>
                                </div>
                            </div>
                            <div class="stat-sub">
                                <?= $guruAktif ?> Aktif<?php if ($guruNonaktif > 0): ?> &middot; <span class="text-danger"><?= $guruNonaktif ?> Nonaktif</span><?php endif; ?>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <a href="<?= e(url('/admin/siswa')) ?>" class="cbt-card-link" style="text-decoration:none;">
                        <div class="cbt-card">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <div class="stat-label">Data Siswa</div>
                                    <div class="stat-value mt-1"><?= e($siswa->count()) ?></div>
                                </div>
                                <div class="stat-icon">
                                    <span data-feather="users"></span>
                                </div>
                            </div>
                            <div class="stat-sub">
                                <?= $siswaAktif ?> Aktif<?php if ($siswaNonaktif > 0): ?> &middot; <span class="text-danger"><?= $siswaNonaktif ?> Nonaktif</span><?php endif; ?>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <a href="<?= e(url('/admin/kelas')) ?>" class="cbt-card-link" style="text-decoration:none;">
                        <div class="cbt-card">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <div class="stat-label">Data Kelas</div>
                                    <div class="stat-value mt-1"><?= e($kelas->count()) ?></div>
                                </div>
                                <div class="stat-icon">
                                    <span data-feather="home"></span>
                                </div>
                            </div>
                            <div class="stat-sub">
                                <?= e($kelas->count()) ?> rombel / kelas terdaftar
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <a href="<?= e(url('/admin/mapel')) ?>" class="cbt-card-link" style="text-decoration:none;">
                        <div class="cbt-card">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <div class="stat-label">Data Mapel</div>
                                    <div class="stat-value mt-1"><?= e($mapel->count()) ?></div>
                                </div>
                                <div class="stat-icon">
                                    <span data-feather="book"></span>
                                </div>
                            </div>
                            <div class="stat-sub">
                                <strong><?= e($stats['total_relasi']) ?></strong> relasi guru aktif
                            </div>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Row 2: CBT & Content Cards -->
            <div class="row">
                <div class="col-xl-3 col-md-6 mb-4">
                    <a href="<?= e(url('/admin/ujian')) ?>" class="cbt-card-link" style="text-decoration:none;">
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
                    <a href="<?= e(url('/admin/ujian')) ?>" class="cbt-card-link" style="text-decoration:none;">
                        <div class="cbt-card">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <div class="stat-label">Total Soal Ujian</div>
                                    <div class="stat-value mt-1"><?= e($stats['total_soal_ujian']) ?></div>
                                </div>
                                <div class="stat-icon">
                                    <span data-feather="file-text"></span>
                                </div>
                            </div>
                            <div class="stat-sub">
                                <?= e($stats['soal_objektif']) ?> Objektif &middot; <?= e($stats['soal_essay']) ?> Essai
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <a href="<?= e(url('/admin/bank_soal')) ?>" class="cbt-card-link" style="text-decoration:none;">
                        <div class="cbt-card">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <div class="stat-label">Bank Soal</div>
                                    <div class="stat-value mt-1"><?= e($stats['total_bank_soal']) ?></div>
                                </div>
                                <div class="stat-icon">
                                    <span data-feather="database"></span>
                                </div>
                            </div>
                            <div class="stat-sub">
                                <strong><?= e($stats['total_butir_bank']) ?></strong> butir soal tersimpan
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <a href="<?= e(url('/admin/materi')) ?>" class="cbt-card-link" style="text-decoration:none;">
                        <div class="cbt-card">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <div class="stat-label">Materi &amp; Tugas</div>
                                    <div class="stat-value mt-1"><?= e($stats['total_materi'] + $stats['total_tugas']) ?></div>
                                </div>
                                <div class="stat-icon">
                                    <span data-feather="layers"></span>
                                </div>
                            </div>
                            <div class="stat-sub">
                                <?= e($stats['total_materi']) ?> Materi &middot; <?= e($stats['total_tugas']) ?> Tugas
                            </div>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Row 3: Monitoring Status Ujian Siswa -->
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="cbt-card">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="stat-label">Total Ujian Diselesaikan</div>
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
                            <div class="progress-bar bg-primary" style="width:<?= e($persenSelesai) ?>%"></div>
                        </div>
                        <div class="stat-sub" style="border-top:0; padding-top:4px; margin-top:4px;">
                            Progres global: <strong><?= e($persenSelesai) ?>%</strong> selesai
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="cbt-card">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="stat-label">Siswa Sedang Ujian</div>
                                <div class="stat-value mt-1"><?= e($stats['peserta_berjalan']) ?></div>
                            </div>
                            <div class="stat-icon">
                                <span data-feather="clock"></span>
                            </div>
                        </div>
                        <div class="stat-sub">
                            Dari <strong><?= e($stats['ujian_berjalan']) ?></strong> ujian aktif berjalan saat ini
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-12 mb-4">
                    <div class="cbt-card">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="stat-label">Belum Mulai &amp; Waktu Habis</div>
                                <div class="stat-value mt-1"><?= e($stats['peserta_belum'] + $stats['peserta_expired']) ?></div>
                            </div>
                            <div class="stat-icon">
                                <span data-feather="alert-circle"></span>
                            </div>
                        </div>
                        <div class="stat-sub">
                            <?= e($stats['peserta_belum']) ?> Belum Mulai &middot;
                            <span class="<?= $stats['peserta_expired'] > 0 ? 'text-danger font-weight-bold' : '' ?>"><?= e($stats['peserta_expired']) ?> Waktu Habis</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Row 4: Monitoring Semua Ujian (Full Width + DataTables + Filter) -->
            <?php
                $optKelasAdmin = [];
                $optGuruAdmin = [];
                foreach ($ujian_list as $ux) {
                    if (!empty($ux['nama_kelas'])) $optKelasAdmin[$ux['nama_kelas']] = $ux['nama_kelas'];
                    if (!empty($ux['nama_guru'])) $optGuruAdmin[$ux['nama_guru']] = $ux['nama_guru'];
                }
                ksort($optKelasAdmin);
                ksort($optGuruAdmin);
            ?>
            <div class="row">
                <div class="col-12 mb-4">
                    <div class="cbt-panel">
                        <div class="cbt-panel-header">
                            <h6 class="cbt-panel-title">Monitoring Semua Ujian</h6>
                            <a href="<?= e(url('/admin/ujian')) ?>" class="btn btn-sm cbt-quick-btn">Kelola Ujian</a>
                        </div>
                        <?php if (!empty($ujian_list)): ?>
                            <div class="d-flex flex-wrap align-items-center mb-3" style="gap:8px;">
                                <select id="flt-admin-jenis" class="form-control form-control-sm" style="width:auto; min-width:140px;">
                                    <option value="">Semua Jenis</option>
                                    <?php foreach ($jenisMap as $jmLbl): ?>
                                        <option value="<?= e($jmLbl) ?>"><?= e($jmLbl) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <select id="flt-admin-kelas" class="form-control form-control-sm" style="width:auto; min-width:145px;">
                                    <option value="">Semua Kelas</option>
                                    <?php foreach ($optKelasAdmin as $kName): ?>
                                        <option value="<?= e($kName) ?>"><?= e($kName) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <select id="flt-admin-guru" class="form-control form-control-sm" style="width:auto; min-width:155px;">
                                    <option value="">Semua Guru</option>
                                    <?php foreach ($optGuruAdmin as $gName): ?>
                                        <option value="<?= e($gName) ?>"><?= e($gName) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <select id="flt-admin-status" class="form-control form-control-sm" style="width:auto; min-width:155px;">
                                    <option value="">Semua Status</option>
                                    <option value="berjalan">Ada Sedang Berjalan</option>
                                    <option value="expired">Ada Waktu Habis</option>
                                    <option value="selesai">Ada Sudah Selesai</option>
                                    <option value="belum">Belum Ada yg Selesai</option>
                                </select>
                                <button type="button" id="btn-admin-reset-flt" class="btn btn-sm cbt-quick-btn">Reset Filter</button>
                            </div>
                        <?php endif; ?>
                        <div class="table-responsive" style="overflow-x:auto; -webkit-overflow-scrolling:touch;">
                            <table id="tbl-admin-monitoring-ujian" class="table table-sm table-bordered table-hover text-nowrap mb-0" style="width:100%;">
                                <thead style="background:#f8fafc;">
                                    <tr class="text-center" style="color:#475569;">
                                        <th class="text-left">Nama Ujian</th>
                                        <th>Jenis</th>
                                        <th>Guru / Kelas</th>
                                        <th>Tanggal &amp; Jam</th>
                                        <th>Soal</th>
                                        <th>Selesai</th>
                                        <th>Berjalan</th>
                                        <th>Habis</th>
                                        <th>Belum</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($ujian_list)): ?>
                                        <tr><td colspan="10" class="text-center text-muted py-4">Belum ada ujian.</td></tr>
                                    <?php else: ?>
                                        <?php foreach ($ujian_list as $u): ?>
                                            <?php
                                                $j = (int) $u['jenis'];
                                                $jLabel = $jenisMap[$j] ?? 'Ujian';
                                                $detailUrl = $j === 1 ? url('/admin/ujian_essay/' . $u['kode']) : url('/admin/ujian/' . $u['kode']);
                                            ?>
                                            <tr class="text-center"
                                                data-jenis="<?= e($jLabel) ?>"
                                                data-kelas="<?= e($u['nama_kelas'] ?? '') ?>"
                                                data-guru="<?= e($u['nama_guru'] ?? '') ?>"
                                                data-berjalan="<?= (int) $u['total_berjalan'] ?>"
                                                data-expired="<?= (int) $u['total_expired'] ?>"
                                                data-selesai="<?= (int) $u['total_selesai'] ?>">
                                                <td class="text-left" style="font-weight:600; color:#1e293b;"><?= e($u['nama']) ?></td>
                                                <td><span class="cbt-pill"><?= e($jLabel) ?></span></td>
                                                <td>
                                                    <?= e($u['nama_guru'] ?? '-') ?><br>
                                                    <small class="text-muted"><?= e($u['nama_kelas'] ?? '-') ?> &middot; <?= e($u['nama_mapel'] ?? '-') ?></small>
                                                </td>
                                                <td>
                                                    <?php $jdw = format_jadwal_ujian($u['waktu_mulai'] ?? null, $u['waktu_selesai'] ?? null, $u['created_at'] ?? null); ?>
                                                    <div style="font-weight:600; color:#0f172a; font-size:12.5px;"><?= e($jdw['tanggal']) ?></div>
                                                    <small class="text-muted" style="font-variant-numeric:tabular-nums;"><?= e($jdw['jam']) ?></small>
                                                </td>
                                                <td><strong><?= e($u['jumlah_soal']) ?></strong></td>
                                                <td><span class="cbt-pill cbt-pill-primary"><?= (int) $u['total_selesai'] ?></span></td>
                                                <td><span class="cbt-pill"><?= (int) $u['total_berjalan'] ?></span></td>
                                                <td><span class="cbt-pill <?= (int) $u['total_expired'] > 0 ? 'cbt-pill-danger' : '' ?>"><?= (int) $u['total_expired'] ?></span></td>
                                                <td><span class="cbt-pill"><?= (int) $u['total_belum'] ?></span></td>
                                                <td>
                                                    <a href="<?= e(url('/admin/ujian_monitor/' . $u['kode'])) ?>" class="btn btn-sm cbt-quick-btn">
                                                        Monitor
                                                    </a>
                                                    <a href="<?= e($detailUrl) ?>" class="btn btn-primary btn-sm">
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

            <!-- Row 5: Ringkasan Per Kelas (Row Terpisah) -->
            <div class="row">
                <div class="col-12 mb-4">
                    <div class="cbt-panel">
                        <div class="cbt-panel-header">
                            <h6 class="cbt-panel-title">Ringkasan Per Kelas</h6>
                            <a href="<?= e(url('/admin/kelas')) ?>" class="btn btn-sm cbt-quick-btn">Kelola Kelas</a>
                        </div>
                        <div class="table-responsive" style="overflow-x:auto; -webkit-overflow-scrolling:touch;">
                            <table class="table table-sm table-bordered table-hover text-nowrap mb-0">
                                <thead style="background:#f8fafc;">
                                    <tr class="text-center" style="color:#475569;">
                                        <th class="text-left">Kelas</th>
                                        <th>Jumlah Siswa</th>
                                        <th>Jumlah Ujian</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($kelas_summary)): ?>
                                        <tr><td colspan="3" class="text-center text-muted">Belum ada data kelas.</td></tr>
                                    <?php else: ?>
                                        <?php foreach ($kelas_summary as $ks): ?>
                                            <tr class="text-center">
                                                <td class="text-left" style="font-weight:600; color:#1e293b;"><?= e($ks['nama_kelas']) ?></td>
                                                <td><span class="cbt-pill"><?= (int) $ks['jumlah_siswa'] ?></span></td>
                                                <td><span class="cbt-pill"><?= (int) $ks['jumlah_ujian'] ?></span></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="pt-3 mt-3" style="border-top:1px solid #f1f5f9;">
                            <small class="text-muted d-block mb-2" style="font-weight:600;">AKSES CEPAT MASTER DATA</small>
                            <a href="<?= e(url('/admin/siswa')) ?>" class="btn btn-sm cbt-quick-btn">Siswa</a>
                            <a href="<?= e(url('/admin/guru')) ?>" class="btn btn-sm cbt-quick-btn">Guru</a>
                            <a href="<?= e(url('/admin/mapel')) ?>" class="btn btn-sm cbt-quick-btn">Mapel</a>
                            <a href="<?= e(url('/admin/bank_soal')) ?>" class="btn btn-sm cbt-quick-btn">Bank Soal</a>
                            <a href="<?= e(url('/admin/materi')) ?>" class="btn btn-sm cbt-quick-btn">Materi</a>
                            <a href="<?= e(url('/admin/tugas')) ?>" class="btn btn-sm cbt-quick-btn">Tugas</a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <?php $this->includeView('template.footer'); ?>
    </div>

    <?php if (!empty($ujian_list)): ?>
    <script>
        $(document).ready(function () {
            if (!$.fn.DataTable) return;

            $.fn.dataTable.ext.search.push(function (settings, data, dataIndex) {
                if (settings.nTable.id !== 'tbl-admin-monitoring-ujian') return true;
                var tr = settings.aoData[dataIndex].nTr;
                if (!tr) return true;

                var fJenis = $('#flt-admin-jenis').val();
                var fKelas = $('#flt-admin-kelas').val();
                var fGuru = $('#flt-admin-guru').val();
                var fStatus = $('#flt-admin-status').val();

                if (fJenis && tr.getAttribute('data-jenis') !== fJenis) return false;
                if (fKelas && tr.getAttribute('data-kelas') !== fKelas) return false;
                if (fGuru && tr.getAttribute('data-guru') !== fGuru) return false;
                if (fStatus === 'berjalan' && parseInt(tr.getAttribute('data-berjalan'), 10) <= 0) return false;
                if (fStatus === 'expired' && parseInt(tr.getAttribute('data-expired'), 10) <= 0) return false;
                if (fStatus === 'selesai' && parseInt(tr.getAttribute('data-selesai'), 10) <= 0) return false;
                if (fStatus === 'belum' && parseInt(tr.getAttribute('data-selesai'), 10) > 0) return false;
                return true;
            });

            var dtAdmin = $('#tbl-admin-monitoring-ujian').DataTable({
                scrollX: true,
                autoWidth: false,
                pageLength: 10,
                lengthMenu: [[10, 25, 50, -1], [10, 25, 50, 'Semua']],
                ordering: true,
                order: [],
                columnDefs: [{ orderable: false, targets: [9] }],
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
                    sSearchPlaceholder: 'Cari nama ujian, guru, kelas...',
                    sLengthMenu: 'Tampilkan _MENU_'
                },
                stripeClasses: []
            });

            $('#flt-admin-jenis, #flt-admin-kelas, #flt-admin-guru, #flt-admin-status').on('change', function () {
                dtAdmin.draw();
            });
            $('#btn-admin-reset-flt').on('click', function () {
                $('#flt-admin-jenis, #flt-admin-kelas, #flt-admin-guru, #flt-admin-status').val('');
                dtAdmin.search('').draw();
            });
        });
    </script>
    <?php endif; ?>
<?php $this->endSection(); ?>
