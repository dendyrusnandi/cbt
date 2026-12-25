<?php $this->extend('template.main'); ?>
<?php $this->section('content'); ?>
    <?php $this->includeView('template.navbar.admin'); ?>

    <!--  BEGIN CONTENT AREA  -->
    <div id="content" class="main-content">
        <div class="layout-px-spacing">
            <div class="row layout-top-spacing">
                <div class="col-lg-12 layout-spacing">
                    <div class="widget shadow p-3">
                        <div class="widget-heading">
                            <h5 class=""><?= e($ujian->nama) ?></h5>
                            <table class="mt-2">
                                <tr>
                                    <th>Guru</th>
                                    <th>: <?= e($ujian->guru->nama_guru) ?></th>
                                </tr>
                                <tr>
                                    <th>Kelas</th>
                                    <th>: <?= e($ujian->kelas->nama_kelas) ?></th>
                                </tr>
                                <tr>
                                    <th>Mapel</th>
                                    <th>: <?= e($ujian->mapel->nama_mapel) ?></th>
                                </tr>
                                <tr>
                                    <th>Jumlah Soal</th>
                                    <th>: <?= e($ujian->detailujian->count()) ?> Soal</th>
                                </tr>
                                <tr>
                                    <th>Waktu Ujian</th>
                                    <th>: <?= e($ujian->jam) ?> Jam <?= e($ujian->menit) ?> Menit</th>
                                </tr>
                                <tr>
                                    <th>Jenis</th>
                                    <th>:
                                        <?php if ($ujian->jenis == 0): ?> Pilihan Ganda
                                        <?php elseif ($ujian->jenis == 11): ?> PG Multiple Choice
                                        <?php elseif ($ujian->jenis == 12): ?> Benar Salah
                                        <?php elseif ($ujian->jenis == 13): ?> Mencocokan Pernyataan
                                        <?php elseif ($ujian->jenis == 14): ?> Soal Objektif (Campuran)
                                        <?php endif; ?>
                                    </th>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            
            <div id="toggleAccordion" class="shadow">
                <div class="card">
                    <div class="card-header bg-white" id="...">
                        <section class="mb-0 mt-0">
                            <div role="menu" class="" data-toggle="collapse" data-target="#defaultAccordionOne" aria-expanded="true" aria-controls="defaultAccordionOne" style="cursor: pointer;">
                                Soal Ujian & Jawaban (Klik untuk lihat & tutup)
                            </div>
                        </section>
                    </div>

                    <div id="defaultAccordionOne" class="collapse show" aria-labelledby="..." data-parent="#toggleAccordion">
                        <div class="card-body">

                            <div class="row">
                                <div class="col-lg-9">
                                    <form id="examwizard-question" action="#" method="POST">
                                        <div class="widget shadow p-2">
                                            <div>
                                                <?php
                                                    $no = 1;
                                                    $soal_hidden = '';
                                                ?>
                                                <?php $__loopStack = $__loopStack ?? []; $__loopStack[] = (object)['iteration' => 0, 'index' => -1]; foreach ($ujian->detailujian as $soal): $loop = $__loopStack[count($__loopStack) - 1]; $loop->iteration++; $loop->index++; ?>
                                                    <div class="question <?= $soal_hidden ?> question-<?= e($no) ?>"
                                                        data-question="<?= e($no) ?>">
                                                        <div class="widget-heading pl-2 pt-2" style="border-bottom: 1px solid #e0e6ed; display:flex; justify-content:space-between; align-items:center;">
                                                            <h6 style="font-weight:bold; margin:0;">
                                                                Soal No. <span class="badge badge-primary no-soal"><?= e($no) ?></span>
                                                                <?php if ((int) ($soal->tipe_soal ?? 0) === 15): ?>
                                                                    <span class="badge badge-primary ml-1">Soal Essai</span>
                                                                    <span class="badge badge-secondary ml-1">Bobot: <?= e($soal->bobot ?: 10) ?></span>
                                                                <?php endif; ?>
                                                            </h6>
                                                            <?php if ((int) ($soal->tipe_soal ?? 0) !== 15 && (int) ($soal->tipe_soal ?? 0) !== 13): ?>
                                                                <button type="button" class="btn btn-warning btn-sm btn-edit-pg"
                                                                    data-id="<?= e($soal->id) ?>"
                                                                    data-soal="<?= e(htmlspecialchars(strip_tags($soal->soal))) ?>"
                                                                    data-pg1="<?= e(substr((string) $soal->pg_1, 3)) ?>"
                                                                    data-pg2="<?= e(substr((string) $soal->pg_2, 3)) ?>"
                                                                    data-pg3="<?= e(substr((string) $soal->pg_3, 3)) ?>"
                                                                    data-pg4="<?= e(substr((string) $soal->pg_4, 3)) ?>"
                                                                    data-pg5="<?= e(substr((string) $soal->pg_5, 3)) ?>"
                                                                    data-jawaban="<?= e($soal->jawaban) ?>">
                                                                    ✏️ Edit
                                                                </button>
                                                            <?php endif; ?>
                                                        </div>

                                                        <div class="widget p-3 mt-3">
                                                            <div class="widget-heading" style="border-bottom: 1px solid #e0e6ed;">
                                                                <h6 class="question-title color-green" style="word-wrap: break-word">
                                                                    <?= $soal->soal ?>
                                                                </h6>
                                                            </div>
                                                            <div class="widget-content mt-3">
                                                                <?php if ((int) ($soal->tipe_soal ?? 0) === 15): ?>
                                                                    <div class="p-3 rounded" style="background:#f8fafc; border:1px solid #e2e8f0;">
                                                                        <small class="text-muted d-block mb-1" style="font-weight:600;">Kunci Jawaban / Referensi Penilaian AI:</small>
                                                                        <?php if (trim((string) ($soal->jawaban ?? '')) !== ''): ?>
                                                                            <div style="white-space: pre-wrap; color:#1e293b;"><?= e($soal->jawaban) ?></div>
                                                                        <?php else: ?>
                                                                            <span class="text-muted font-italic">Belum ada kunci jawaban</span>
                                                                        <?php endif; ?>
                                                                    </div>
                                                                <?php else: ?>
                                                                    <div class="alert alert-danger hidden"></div>
                                                                    <div class="green-radio color-green">
                                                                        <ol type="A" style="color: #000; margin-left: -20px;">
                                                                            <li class="answer-number">
                                                                                <label class="answer-text" style="color: #000;">
                                                                                    <span></span><?= e(substr((string) $soal->pg_1, 3)) ?>
                                                                                </label>
                                                                            </li>
                                                                            <li class="answer-number">
                                                                                <label class="answer-text" style="color: #000;">
                                                                                    <span></span><?= e(substr((string) $soal->pg_2, 3)) ?>
                                                                                </label>
                                                                            </li>
                                                                            <li class="answer-number">
                                                                                <label class="answer-text" style="color: #000;">
                                                                                    <span></span><?= e(substr((string) $soal->pg_3, 3)) ?>
                                                                                </label>
                                                                            </li>
                                                                            <li class="answer-number">
                                                                                <label class="answer-text" style="color: #000;">
                                                                                    <span></span><?= e(substr((string) $soal->pg_4, 3)) ?>
                                                                                </label>
                                                                            </li>
                                                                            <li class="answer-number">
                                                                                <label class="answer-text" style="color: #000;">
                                                                                    <span></span><?= e(substr((string) $soal->pg_5, 3)) ?>
                                                                                </label>
                                                                            </li>
                                                                        </ol>
                                                                    </div>
                                                                    <div class="mt-2"><small class="text-muted">Kunci Jawaban: <strong class="text-success"><?= e($soal->jawaban) ?></strong></small></div>
                                                                <?php endif; ?>
                                                            </div>
                                                        </div>

                                                    </div>

                                                    <?php
                                                        $soal_hidden = 'hidden';
                                                        $no++;
                                                    ?>
                                                <?php endforeach; array_pop($__loopStack); $loop = !empty($__loopStack) ? $__loopStack[count($__loopStack) - 1] : null; ?>
                                            </div>

                                            <input type="hidden" value="1" id="currentQuestionNumber" name="currentQuestionNumber" />
                                            <input type="hidden" value="<?= e($ujian->detailujian->count()) ?>" id="totalOfQuestion" name="totalOfQuestion" />
                                            <input type="hidden" value="[]" id="markedQuestion" name="markedQuestions" />
                                        </div>
                                    </form>
                                </div>

                                <div class="col-lg-3" id="quick-access-section" class="table-responsive">
                                    <div class="widget shadow p-3">
                                        <div class="widget-content">
                                            <table class="table text-center table-hover">
                                                <thead class="question-response-header">
                                                    <tr>
                                                        <th class="text-center">No. Soal</th>
                                                        <th class="text-center">Jawaban</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php $no = 1; ?>
                                                    <?php $__loopStack = $__loopStack ?? []; $__loopStack[] = (object)['iteration' => 0, 'index' => -1]; foreach ($ujian->detailujian as $soal): $loop = $__loopStack[count($__loopStack) - 1]; $loop->iteration++; $loop->index++; ?>
                                                        <tr class="question-response-rows" data-question="<?= e($no) ?>" style="cursor: pointer;">
                                                            <td style="font-weight: bold;"><?= e($no) ?></td>
                                                            <td class="question-response-rows-value">
                                                                <?php if ((int) ($soal->tipe_soal ?? 0) === 15): ?>
                                                                    <span class="badge badge-secondary">Essai (<?= e($soal->bobot ?: 10) ?>)</span>
                                                                <?php else: ?>
                                                                    <?= e($soal->jawaban) ?>
                                                                <?php endif; ?>
                                                            </td>
                                                        </tr>
                                                        <?php $no++; ?>
                                                    <?php endforeach; array_pop($__loopStack); $loop = !empty($__loopStack) ? $__loopStack[count($__loopStack) - 1] : null; ?>
                                                </tbody>
                                            </table>
                                            <div class="text-nowrap text-center">
                                                <a href="javascript:void(0)" class="btn btn-success" id="quick-access-prev">&laquo;</a>
                                                <span class="alert alert-info" id="quick-access-info"></span>
                                                <a href="javascript:void(0)" class="btn btn-success" id="quick-access-next">&raquo;</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Exmas Footer -->
                            <div class="row mt-3">
                                <div class="col-lg-12 exams-footer p-3">
                                    <div class="row">
                                        <div class="col-sm-1 back-to-prev-question-wrapper text-center">
                                            <a href="javascript:void(0);" id="back-to-prev-question" class="btn btn-success disabled">Back</a>
                                        </div>
                                        <div class="col-sm-2 footer-question-number-wrapper text-center">
                                            <div>
                                                <span id="current-question-number-label">1</span>
                                                <span>Dari <b><?= e($ujian->detailujian->count()) ?></b></span>
                                            </div>
                                            <div>Nomor Soal</div>
                                        </div>
                                        <div class="col-sm-1 go-to-next-question-wrapper text-center">
                                            <a href="javascript:void(0);" id="go-to-next-question" class="btn btn-success">Next</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

            
            <div id="iconsAccordion" class="accordion-icons shadow mt-3">
                <div class="card">
                    <div class="card-header bg-white" id="...">
                        <section class="mb-0 mt-0">
                            <div role="menu" class="" data-toggle="collapse" data-target="#iconAccordionOne" aria-expanded="true" aria-controls="iconAccordionOne" style="cursor: pointer;">
                                Nilai Siswa (Klik untuk lihat & tutup)
                            </div>
                        </section>
                    </div>

                    <div id="iconAccordionOne" class="collapse show" aria-labelledby="..." data-parent="#iconsAccordion">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="widget p-3 shadow">
                                        <div class="widget-heading pl-2 pb-2" style="border-bottom: 1px solid #e0e6ed;">
                                            Nilai Siswa
                                        </div>
                                        <?php
                                            $isCampuran = ((int) $ujian->jenis === 14);
                                            $hasCampuranEssay = $isCampuran && ujian_has_campuran_essay($ujian);
                                        ?>
                                        <div class="widget-content pt-3">
                                            <?php if ($hasCampuranEssay): ?>
                                                <button type="button" class="btn btn-dark btn-sm btn-ai-grade-all"><span data-feather="cpu"></span> Nilai Semua Essai (AI)</button>
                                            <?php endif; ?>
                                            <a href="<?= e(url('/admin/ujian_monitor/' . $ujian->kode)) ?>" class="btn btn-primary btn-sm"><span data-feather="activity"></span> Live Monitor &amp; Pengaturan</a>
                                            <a href="<?= e(url('/admin/ujian_reset/' . $ujian->kode)) ?>" class="btn btn-danger btn-sm reset-ujian-siswa"><span data-feather="refresh-ccw"></span> Reset Ujian Semua Siswa</a>
                                            <div class="table-responsive mt-3">
                                                <table class="table table-bordered text-nowrap">
                                                    <thead>
                                                        <tr class="text-center">
                                                            <th>Nama Siswa</th>
                                                            <th>Benar</th>
                                                            <th>Salah</th>
                                                            <th>Tidak Dijawab</th>
                                                            <?php if ($hasCampuranEssay): ?>
                                                                <th>Skor Essai</th>
                                                            <?php endif; ?>
                                                            <th>Nilai</th>
                                                            <th>Status</th>
                                                            <th>Opsi</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php $__loopStack = $__loopStack ?? []; $__loopStack[] = (object)['iteration' => 0, 'index' => -1]; foreach ($ujian->waktuujian as $s): $loop = $__loopStack[count($__loopStack) - 1]; $loop->iteration++; $loop->index++; ?>
                                                            <?php if ($s->selesai == null): ?>
                                                                <tr class="text-center">
                                                                    <td><?= e($s->siswa->nama_siswa) ?></td>
                                                                    <?php if ($s->waktu_berakhir != null): ?>
                                                                        <?php $expired = strtotime($s->waktu_berakhir) < time(); ?>
                                                                        <td colspan="<?= $hasCampuranEssay ? 5 : 4 ?>"><?= $expired ? 'Waktu Habis (Belum Dikirim)' : 'Sedang Mengerjakan Ujian' ?></td>
                                                                        <td><span class="badge badge-<?= $expired ? 'danger' : 'warning' ?>"><?= $expired ? 'Waktu Habis' : 'Berlangsung' ?></span></td>
                                                                        <td>
                                                                            <a href="<?= e(url('/admin/ujian_reset/' . $ujian->kode . '/' . $s->siswa->id)) ?>" class="btn btn-danger btn-sm reset-ujian" title="Reset Ujian Siswa"><span data-feather="refresh-ccw"></span> Reset</a>
                                                                        </td>
                                                                    <?php else: ?>
                                                                        <td colspan="<?= $hasCampuranEssay ? 6 : 5 ?>">Belum Mengerjakan Ujian</td>
                                                                        <td>-</td>
                                                                    <?php endif; ?>
                                                                </tr>
                                                            <?php else: ?>
                                                                <?php
                                                                    if ($isCampuran) {
                                                                        $skor = hitung_skor_campuran($ujian, $s->pgsiswa);
                                                                        $benar = $skor['benar'];
                                                                        $salah = $skor['salah'];
                                                                        $tidakDijawab = $skor['tidak_dijawab'];
                                                                        $nilai = $skor['nilai'];
                                                                    } else {
                                                                        $total_soal_pg = $ujian->detailujian->count();
                                                                        $salah = 0;
                                                                        $benar = 0;
                                                                        $tidakDijawab = 0;
                                                                        foreach ($s->pgsiswa as $jawaban) {
                                                                            if ($jawaban->kode == $ujian->kode) {
                                                                                if ($jawaban->benar == '0') $salah++;
                                                                                if ($jawaban->benar == '1') $benar++;
                                                                                if ($jawaban->benar === null) $tidakDijawab++;
                                                                            }
                                                                        }
                                                                        $nilai = $total_soal_pg > 0 ? round(($benar / $total_soal_pg) * 100) : 0;
                                                                    }
                                                                ?>
                                                                <tr class="text-center">
                                                                    <td><?= e($s->siswa->nama_siswa) ?></td>
                                                                    <td><?= e($benar) ?></td>
                                                                    <td><?= e($salah) ?></td>
                                                                    <td><?= e($tidakDijawab) ?></td>
                                                                    <?php if ($hasCampuranEssay): ?>
                                                                        <td><?= e($skor['skor_essay']) ?> / <?= e($skor['bobot_essay']) ?></td>
                                                                    <?php endif; ?>
                                                                    <td><?= e($nilai) ?> / 100</td>
                                                                    <td><span class="badge badge-success">Selesai</span></td>
                                                                    <td>
                                                                        <?php if ($hasCampuranEssay): ?>
                                                                            <button type="button" class="btn btn-dark btn-sm btn-ai-grade-one" data-siswa-id="<?= e($s->siswa->id) ?>" data-nama="<?= e($s->siswa->nama_siswa) ?>" title="Nilai Essai Otomatis (AI)">Nilai AI</button>
                                                                        <?php endif; ?>
                                                                        <a href="<?= e(url('/admin/ujian_reset/' . $ujian->kode . '/' . $s->siswa->id)) ?>" class="btn btn-danger btn-sm reset-ujian" title="Reset Ujian Siswa"><span data-feather="refresh-ccw"></span> Reset</a>
                                                                    </td>
                                                                </tr>
                                                            <?php endif; ?>
                                                        <?php endforeach; array_pop($__loopStack); $loop = !empty($__loopStack) ? $__loopStack[count($__loopStack) - 1] : null; ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <a href="<?= e(url('/admin/ujian')) ?>" class="btn btn-danger btn-sm mt-3"><span data-feather="arrow-left-circle"></span> kembali</a>
        </div>
        <?php $this->includeView('template.footer'); ?>
    </div>
    <!--  END CONTENT AREA  -->

    <?= session('pesan') ?>
    <?php $this->includeView('error.ew-t-p'); ?>
    <script>
        $('.reset-ujian').on('click', function(e) {
            var href = $(this).attr('href');
            e.preventDefault();
            swal({
                title: 'Reset Ujian Siswa?',
                text: "Ujian siswa berikut akan di Reset. Pastikan siswa tidak sedang berada di dalam menu ujian!",
                type: 'warning',
                showCancelButton: true,
                cancelButtonText: 'tidak',
                confirmButtonText: 'ya, reset',
                padding: '2em'
            }).then(function(result) {
                if (result.value) {
                    document.location.href = href;
                }
            });
        });
        $('.reset-ujian-siswa').on('click', function(e) {
            var href = $(this).attr('href');
            e.preventDefault();
            swal({
                title: 'Reset Ujian Semua Siswa?',
                text: "Ujian semua siswa akan di Reset. Pastikan siswa tidak sedang berada di dalam menu ujian!",
                type: 'warning',
                showCancelButton: true,
                cancelButtonText: 'tidak',
                confirmButtonText: 'ya, reset',
                padding: '2em'
            }).then(function(result) {
                if (result.value) {
                    document.location.href = href;
                }
            });
        });
    </script>

    
    <div class="modal fade" id="modalEditPg" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Soal PG</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="edit-pg-id">
                    <div class="form-group">
                        <label>Soal</label>
                        <textarea id="edit-pg-soal" class="form-control" rows="3"></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Pilihan A</label>
                                <input type="text" id="edit-pg-1" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Pilihan B</label>
                                <input type="text" id="edit-pg-2" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Pilihan C</label>
                                <input type="text" id="edit-pg-3" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Pilihan D</label>
                                <input type="text" id="edit-pg-4" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Pilihan E</label>
                                <input type="text" id="edit-pg-5" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Kunci Jawaban <small class="text-muted">(A/B/C/D/E)</small></label>
                                <input type="text" id="edit-pg-jawaban" class="form-control" maxlength="1" style="text-transform:uppercase;">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary" id="btn-simpan-pg">Simpan</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).on('click', '.btn-edit-pg', function () {
            var btn = $(this);
            $('#edit-pg-id').val(btn.data('id'));
            $('#edit-pg-soal').val(btn.data('soal'));
            $('#edit-pg-1').val(btn.data('pg1'));
            $('#edit-pg-2').val(btn.data('pg2'));
            $('#edit-pg-3').val(btn.data('pg3'));
            $('#edit-pg-4').val(btn.data('pg4'));
            $('#edit-pg-5').val(btn.data('pg5'));
            $('#edit-pg-jawaban').val(btn.data('jawaban'));
            $('#modalEditPg').modal('show');
        });

        $('#btn-simpan-pg').on('click', function () {
            var id = $('#edit-pg-id').val();
            $.ajax({
                url: '<?= e(url("/admin/edit_soal_pg")) ?>/' + id,
                method: 'POST',
                data: {
                    _token: '<?= e(csrf_token()) ?>',
                    soal: $('#edit-pg-soal').val(),
                    pg_1: $('#edit-pg-1').val(),
                    pg_2: $('#edit-pg-2').val(),
                    pg_3: $('#edit-pg-3').val(),
                    pg_4: $('#edit-pg-4').val(),
                    pg_5: $('#edit-pg-5').val(),
                    jawaban: $('#edit-pg-jawaban').val().toUpperCase(),
                },
                success: function () {
                    $('#modalEditPg').modal('hide');
                    swal({ title: 'Berhasil!', text: 'Soal berhasil diperbarui.', type: 'success', padding: '2em' })
                        .then(function () { location.reload(); });
                },
                error: function () {
                    swal({ title: 'Gagal!', text: 'Terjadi kesalahan.', type: 'error', padding: '2em' });
                }
            });
        });
    </script>
    <?php if ((int) $ujian->jenis === 14 && ujian_has_campuran_essay($ujian)): ?>
        <?php $this->includeView('proctor._ai_grade_modal'); ?>
    <?php endif; ?>
<?php $this->endSection(); ?>
