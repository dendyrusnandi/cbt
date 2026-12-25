<?php $this->extend('template.main'); ?>
<?php $this->section('content'); ?>
    <?php $this->includeView('template.navbar.siswa'); ?>

    <!--  BEGIN CONTENT AREA  -->
    <div id="content" class="main-content">
        <div class="layout-px-spacing">
            <div class="row layout-top-spacing">
                <div class="col-lg-12 layout-spacing">
                    <div class="widget shadow p-3" style="min-height: 450px;">
                        <div class="row">
                            <div class="col-lg-8">
                                <div class="widget-heading">
                                    <h5 class="">Ujian</h5>
                                </div>
                                <div class="table-responsive" style="overflow-x: scroll;">
                                    <table id="datatable-table" class="table text-center text-nowrap">
                                        <thead>
                                            <tr>
                                                <th>Nama</th>
                                                <th>Mapel / Kelas</th>
                                                <th>Jadwal</th>
                                                <th>Opsi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($ujian->sortBy('id') as $u): ?>
                                                <?php
                                                    $exam = $u->ujian;
                                                    if (!$exam) continue;
                                                    $sched = ProctorController::checkSchedule($exam, $u);
                                                    $targetPath = match ((int) $exam->jenis) {
                                                        0 => 'siswa/ujian/' . $u->kode,
                                                        11 => 'siswa/ujian_pg_multiple_choice/' . $u->kode,
                                                        12 => 'siswa/ujian_benar_salah/' . $u->kode,
                                                        13 => 'siswa/ujian_mencocokan_pernyataan/' . $u->kode,
                                                        14 => 'siswa/ujian_campuran/' . $u->kode,
                                                        default => 'siswa/ujian_essay/' . $u->kode,
                                                    };
                                                ?>
                                                <tr style="text-align: left;">
                                                    <td style="font-weight:600;"><?= e($exam->nama) ?></td>
                                                    <td>
                                                        <?= e($exam->mapel ? $exam->mapel->nama_mapel : '-') ?><br>
                                                        <small class="text-muted"><?= e($exam->kelas ? $exam->kelas->nama_kelas : '-') ?></small>
                                                    </td>
                                                    <td>
                                                        <?php if (!empty($exam->waktu_mulai) || !empty($exam->waktu_selesai)): ?>
                                                            <small>
                                                                <?php if (!empty($exam->waktu_mulai)): ?>
                                                                    Buka: <?= e(date('d/m/Y H:i', strtotime((string) $exam->waktu_mulai))) ?><br>
                                                                <?php endif; ?>
                                                                <?php if (!empty($exam->waktu_selesai)): ?>
                                                                    Tutup: <?= e(date('d/m/Y H:i', strtotime((string) $exam->waktu_selesai))) ?>
                                                                <?php endif; ?>
                                                            </small>
                                                        <?php else: ?>
                                                            <small class="text-muted">Bebas / Aktif</small>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <?php if (!$sched['allowed']): ?>
                                                            <span class="badge badge-secondary">
                                                                <?= $sched['status'] === 'not_started' ? 'Belum Dibuka' : 'Sudah Ditutup' ?>
                                                            </span>
                                                        <?php else: ?>
                                                            <a href="<?= e(url($targetPath)) ?>" class="btn btn-primary btn-sm <?= ($u->waktu_berakhir === null) ? 'btn-kerjakan' : (($u->selesai === null) ? 'btn-lanjut-ujian' : '') ?>">
                                                                <?php if ($u->waktu_berakhir == null): ?>
                                                                    <span data-feather="edit-3"></span> kerjakan
                                                                <?php elseif ($u->selesai == null): ?>
                                                                    <span data-feather="edit-3"></span> lanjut kerjakan
                                                                <?php else: ?>
                                                                    <span data-feather="eye"></span> lihat
                                                                <?php endif; ?>
                                                            </a>
                                                        <?php endif; ?>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="col-lg-4 d-flex">
                                <img src="<?= e(url('assets/img')) ?>/ujian.svg" class="align-middle" alt="" style="width: 100%;">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php $this->includeView('template.footer'); ?>
    </div>
    <!--  END CONTENT AREA  -->
    <?= session('pesan') ?>

    <!-- Modal Antrean Masuk Ujian (Staggered Start Queue untuk 300+ siswa serentak) -->
    <div class="modal fade" id="modalStartQueue" tabindex="-1" role="dialog" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content" style="border-radius:10px; border:1px solid #e2e8f0;">
                <div class="modal-body text-center p-4">
                    <h5 style="font-weight:700; color:#1e293b; margin-bottom:8px;">Menyiapkan Lembar Soal...</h5>
                    <p style="font-size:13.5px; color:#475569; margin-bottom:16px;">
                        Antrean masuk otomatis aktif agar server tetap stabil saat diakses banyak siswa bersamaan.
                        <strong>Waktu ujian Anda belum berkurang</strong> sampai soal terbuka.
                    </p>
                    <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px; padding:14px; margin-bottom:14px;">
                        <div style="font-size:12px; color:#64748b; text-transform:uppercase; letter-spacing:.4px; font-weight:600;">Estimasi Masuk</div>
                        <div id="queue-countdown-text" style="font-size:28px; font-weight:700; color:#1b55e2; line-height:1.3;">-</div>
                        <div class="progress mt-2" style="height:6px; background:#e2e8f0;">
                            <div id="queue-progress-bar" class="progress-bar bg-primary" style="width:0%; transition:width 0.9s linear;"></div>
                        </div>
                    </div>
                    <small class="text-muted">Mohon tunggu, halaman ujian akan terbuka otomatis...</small>
                </div>
            </div>
        </div>
    </div>

    <script>
        $("#datatable-table").DataTable({scrollY:"300px",scrollX:!0,scrollCollapse:!0,paging:!0,oLanguage:{oPaginate:{sPrevious:'<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-left"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>',sNext:'<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-right"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>'},sInfo:"tampilkan halaman _PAGE_ dari _PAGES_",sSearch:'<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>',sSearchPlaceholder:"Cari Data...",sLengthMenu:"Hasil :  _MENU_"},stripeClasses:[],lengthMenu:[[-1,5,10,25,50],["All",5,10,25,50]]});

        (function () {
            var siswaId = <?= (int) session()->get('id') ?>;
            var queueActive = false;

            function startWaitingQueue(targetHref, maxSpread) {
                if (queueActive) return;
                queueActive = true;
                // Deterministic slot by siswaId + small random jitter (1..19s for start, 1..8s for resume)
                var totalSec = (siswaId % maxSpread) + 1 + Math.floor(Math.random() * 4);
                var left = totalSec;

                $('#queue-countdown-text').text(left + ' detik');
                $('#queue-progress-bar').css('width', '0%');
                $('#modalStartQueue').modal('show');

                var iv = setInterval(function () {
                    left--;
                    var pct = Math.min(100, Math.round(((totalSec - left) / totalSec) * 100));
                    $('#queue-progress-bar').css('width', pct + '%');
                    if (left <= 0) {
                        clearInterval(iv);
                        $('#queue-countdown-text').text('Membuka soal...');
                        document.location.href = targetHref;
                    } else {
                        $('#queue-countdown-text').text(left + ' detik');
                    }
                }, 1000);
            }

            $(".btn-kerjakan").click(function (e) {
                e.preventDefault();
                var href = $(this).attr("href");
                swal({
                    title: "Yakin mulai ujian?",
                    text: "Waktu ujian akan dimulai saat lembar soal terbuka & tidak bisa dihentikan!",
                    type: "warning",
                    showCancelButton: true,
                    cancelButtonText: "Tidak",
                    confirmButtonText: "Ya, Mulai",
                    padding: "2em"
                }).then(function (res) {
                    if (res.value) {
                        startWaitingQueue(href, 15);
                    }
                });
            });

            $(".btn-lanjut-ujian").click(function (e) {
                e.preventDefault();
                startWaitingQueue($(this).attr("href"), 6);
            });
        })();
    </script>
<?php $this->endSection(); ?>
