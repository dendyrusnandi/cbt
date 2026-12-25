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
                                    <th>: <?= e($ujian->detailessay->count()) ?> Soal</th>
                                </tr>
                                <tr>
                                    <th>Waktu Ujian</th>
                                    <th>: <?= e($ujian->jam) ?> Jam <?= e($ujian->menit) ?> Menit</th>
                                </tr>
                                <tr>
                                    <th>Jenis</th>
                                    <th>: Essay / Subjektif</th>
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
                                Soal Ujian & Kunci Jawaban (Klik untuk lihat & tutup)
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
                                                <?php $__loopStack = $__loopStack ?? []; $__loopStack[] = (object)['iteration' => 0, 'index' => -1]; foreach ($ujian->detailessay as $soal): $loop = $__loopStack[count($__loopStack) - 1]; $loop->iteration++; $loop->index++; ?>
                                                    <div class="question <?= e($soal_hidden) ?> question-<?= e($no) ?>"
                                                        data-question="<?= e($no) ?>">
                                                        <div class="widget-heading pl-2 pt-2" style="border-bottom: 1px solid #e0e6ed; display:flex; justify-content:space-between; align-items:center;">
                                                            <h6 style="font-weight:bold; margin:0;">Soal No. <span class="badge badge-primary no-soal"><?= e($no) ?></span></h6>
                                                            <button type="button" class="btn btn-warning btn-sm btn-edit-essay"
                                                                data-id="<?= e($soal->id) ?>"
                                                                data-soal="<?= e(htmlspecialchars(strip_tags($soal->soal))) ?>"
                                                                data-kunci="<?= e(htmlspecialchars($soal->kunci_jawaban ?? '')) ?>"
                                                                data-bobot="<?= e($soal->bobot ?? 10) ?>">
                                                                ✏️ Edit
                                                            </button>
                                                        </div>

                                                        <div class="widget p-3 mt-3">
                                                            <div class="widget-heading" style="min-height: 100px;">
                                                                <h6 class="question-title color-green" style="word-wrap: break-word">
                                                                    <?= $soal->soal ?>
                                                                </h6>
                                                            </div>
                                                            <?php if ($soal->kunci_jawaban): ?>
                                                            <div class="mt-2 p-2" style="background:#f8f9fa; border-radius:4px;">
                                                                <small class="text-muted">Kunci Jawaban:</small>
                                                                <p class="mb-0 text-success" style="font-size:13px;"><?= e($soal->kunci_jawaban) ?></p>
                                                                <small class="text-muted">Bobot: <strong><?= e($soal->bobot) ?></strong></small>
                                                            </div>
                                                            <?php endif; ?>
                                                        </div>

                                                    </div>

                                                    <?php
                                                        $soal_hidden = 'hidden';
                                                        $no++;
                                                    ?>
                                                <?php endforeach; array_pop($__loopStack); $loop = !empty($__loopStack) ? $__loopStack[count($__loopStack) - 1] : null; ?>
                                            </div>

                                            <input type="hidden" value="1" id="currentQuestionNumber" name="currentQuestionNumber" />
                                            <input type="hidden" value="<?= e($ujian->detailessay->count()) ?>" id="totalOfQuestion" name="totalOfQuestion" />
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
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php $no = 1; ?>
                                                    <?php $__loopStack = $__loopStack ?? []; $__loopStack[] = (object)['iteration' => 0, 'index' => -1]; foreach ($ujian->detailessay as $soal): $loop = $__loopStack[count($__loopStack) - 1]; $loop->iteration++; $loop->index++; ?>
                                                        <tr class="question-response-rows" data-question="<?= e($no) ?>" style="cursor: pointer;">
                                                            <td style="font-weight: bold;"><?= e($no) ?></td>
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
                                                <span>Dari <b><?= e($ujian->detailessay->count()) ?></b></span>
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
                                        <div class="widget-content pt-3">
                                            <a href="<?= e(url('/admin/ujian_monitor/' . $ujian->kode)) ?>" class="btn btn-primary btn-sm"><span data-feather="activity"></span> Live Monitor &amp; Pengaturan</a>
                                            <button type="button" class="btn btn-dark btn-sm btn-ai-grade-all"><span data-feather="cpu"></span> Nilai Semua dengan AI</button>
                                            <a href="<?= e(url('/admin/ujian_reset/' . $ujian->kode)) ?>" class="btn btn-danger btn-sm reset-ujian-siswa"><span data-feather="refresh-ccw"></span> Reset Ujian Semua Siswa</a>
                                            <div class="table-responsive mt-3">
                                                <table class="table table-bordered text-nowrap">
                                                    <thead>
                                                        <tr class="text-center">
                                                            <th>Nama Siswa</th>
                                                            <th>Soal Dijawab</th>
                                                            <th>Tidak Dijawab</th>
                                                            <th>Total Nilai</th>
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
                                                                        <td colspan="3"><?= $expired ? 'Waktu Habis (Belum Dikirim)' : 'Sedang Mengerjakan Ujian' ?></td>
                                                                        <td><span class="badge badge-<?= $expired ? 'danger' : 'warning' ?>"><?= $expired ? 'Waktu Habis' : 'Berlangsung' ?></span></td>
                                                                        <td>
                                                                            <a href="<?= e(url('/admin/ujian_reset/' . $ujian->kode . '/' . $s->siswa->id)) ?>" class="btn btn-danger btn-sm reset-ujian" title="Reset Ujian Siswa"><span data-feather="refresh-ccw"></span> Reset</a>
                                                                        </td>
                                                                    <?php else: ?>
                                                                        <td colspan="4">Belum Mengerjakan Ujian</td>
                                                                        <td>-</td>
                                                                    <?php endif; ?>
                                                                </tr>
                                                            <?php else: ?>
                                                                <tr class="text-center">
                                                                    <?php
                                                                        $soalDijawab = 0;
                                                                        $tidakDijawab = 0;
                                                                    ?>
                                                                    <?php $__loopStack = $__loopStack ?? []; $__loopStack[] = (object)['iteration' => 0, 'index' => -1]; foreach ($s->essaysiswa as $soal): $loop = $__loopStack[count($__loopStack) - 1]; $loop->iteration++; $loop->index++; ?>
                                                                        <?php if ($soal->kode == $ujian->kode): ?>
                                                                            <?php if ($soal->jawaban === null): ?> <?php $tidakDijawab++ ?> <?php endif; ?>
                                                                            <?php if ($soal->jawaban !== null): ?> <?php $soalDijawab++ ?> <?php endif; ?>
                                                                        <?php endif; ?>
                                                                    <?php endforeach; array_pop($__loopStack); $loop = !empty($__loopStack) ? $__loopStack[count($__loopStack) - 1] : null; ?>
                                                                    <td><?= e($s->siswa->nama_siswa) ?></td>
                                                                    <td><?= e($soalDijawab) ?></td>
                                                                    <td><?= e($tidakDijawab) ?></td>
                                                                    <td><?= e($s->essaysiswa->sum('nilai')) ?></td>
                                                                    <td><span class="badge badge-success">Selesai</span></td>
                                                                    <td>
                                                                        <button type="button" class="btn btn-dark btn-sm btn-ai-grade-one" data-siswa-id="<?= e($s->siswa->id) ?>" data-nama="<?= e($s->siswa->nama_siswa) ?>" title="Nilai Otomatis AI (1 Request)">Nilai AI</button>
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
    <?php $this->includeView('error.ew-t-e'); ?>
    <?php $this->includeView('proctor._ai_grade_modal'); ?>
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

    
    <div class="modal fade" id="modalEditEssay" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Soal Essay</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="edit-essay-id">
                    <div class="form-group">
                        <label>Soal</label>
                        <textarea id="edit-essay-soal" class="form-control" rows="4"></textarea>
                    </div>
                    <div class="form-group">
                        <label>Kunci Jawaban <small class="text-muted">(untuk penilaian otomatis)</small></label>
                        <textarea id="edit-essay-kunci" class="form-control" rows="3" placeholder="Tulis kunci jawaban..."></textarea>
                    </div>
                    <div class="form-group">
                        <label>Bobot Nilai</label>
                        <input type="number" id="edit-essay-bobot" class="form-control" min="1" max="100">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary" id="btn-simpan-essay">Simpan</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).on('click', '.btn-edit-essay', function () {
            var btn = $(this);
            $('#edit-essay-id').val(btn.data('id'));
            $('#edit-essay-soal').val(btn.data('soal'));
            $('#edit-essay-kunci').val(btn.data('kunci'));
            $('#edit-essay-bobot').val(btn.data('bobot'));
            $('#modalEditEssay').modal('show');
        });

        $('#btn-simpan-essay').on('click', function () {
            var id = $('#edit-essay-id').val();
            $.ajax({
                url: '<?= e(url("/admin/edit_soal_essay")) ?>/' + id,
                method: 'POST',
                data: {
                    _token: '<?= e(csrf_token()) ?>',
                    soal: $('#edit-essay-soal').val(),
                    kunci_jawaban: $('#edit-essay-kunci').val(),
                    bobot: $('#edit-essay-bobot').val(),
                },
                success: function () {
                    $('#modalEditEssay').modal('hide');
                    swal({ title: 'Berhasil!', text: 'Soal berhasil diperbarui.', type: 'success', padding: '2em' })
                        .then(function () { location.reload(); });
                },
                error: function () {
                    swal({ title: 'Gagal!', text: 'Terjadi kesalahan.', type: 'error', padding: '2em' });
                }
            });
        });
    </script>
<?php $this->endSection(); ?>
