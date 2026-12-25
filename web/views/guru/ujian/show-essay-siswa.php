<?php $this->extend('template.main'); ?>
<?php $this->section('content'); ?>
    <?php $this->includeView('template.navbar.guru'); ?>


    <style>
        .btn-white{
            background: #cacaca;
            color: #fff;
        }
    </style>

    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
    <!--  BEGIN CONTENT AREA  -->
    <div id="content" class="main-content">
        <div class="layout-px-spacing">
            <div class="row layout-top-spacing">
                <div class="col-lg-12">
                    <div class="widget shadow p-3">
                        <div class="widget-heading d-flex flex-wrap justify-content-between align-items-center mb-2">
                            <div>
                                <h6 class="mb-0"><?= e($ujian->nama) ?></h6>
                                <small class="text-muted">Nama Siswa: <strong><?= e($siswa->nama_siswa) ?></strong></small>
                            </div>
                            <button type="button" class="btn btn-dark btn-sm btn-ai-grade-one" data-siswa-id="<?= e($siswa->id) ?>" data-nama="<?= e($siswa->nama_siswa) ?>">
                                <span data-feather="cpu"></span> Nilai Otomatis AI (1 Request)
                            </button>
                        </div>

                        <div class="widget-content">
                            <div class="row">
                                <div class="col-lg-9">
                                    <form id="examwizard-question" action="javascript:void(0);" method="POST">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="kode" value="<?= e($ujian->kode) ?>">
                                        <div class="widget shadow p-2">
                                            <div>
                                                <?php
                                                    $no = 1;
                                                    $soal_hidden = '';
                                                ?>
                                                <?php $__loopStack = $__loopStack ?? []; $__loopStack[] = (object)['iteration' => 0, 'index' => -1]; foreach ($ujian_siswa as $soal): $loop = $__loopStack[count($__loopStack) - 1]; $loop->iteration++; $loop->index++; ?>
                                                    <div class="question <?= e($soal_hidden) ?> question-<?= e($no) ?>" data-question="<?= e($no) ?>">
                                                        <div class="widget-heading pl-2 pt-2" style="border-bottom: 1px solid #e0e6ed;">
                                                            <div class="">
                                                                <h6 class="" style="font-weight: bold">Soal No. <span
                                                                        class="badge badge-primary no-soal" style="font-size: 1rem"><?= e($no) ?></span>
                                                                </h6>
                                                            </div>
                                                        </div>

                                                        <div class="widget p-3 mt-3">
                                                            <div class="widget-heading" style="border-bottom: 1px solid #e0e6ed;">
                                                                <h6 class="question-title color-green" style="word-wrap: break-word">
                                                                    <?= $soal->detailessay->soal ?>
                                                                </h6>
                                                            </div>
                                                            <div class="widget-content mt-3" style="position: relative;">
                                                                <div class="alert alert-danger hidden"></div>
                                                                <div class="green-radio color-green">
                                                                    <textarea name="<?= e($soal->detailessay->id) ?>" data-alternateName="<?= e($soal->detailessay->id) ?>" data-alternateValue="<?= e($no) ?>" id="soal<?= e($no) ?>-<?= e($soal->detailessay->id) ?>" data-essay_siswa="<?= e($soal->id) ?>" data-noSoal="<?= e($no) ?>" class="form-control" placeholder="Tidak Dijawab..." contenteditable readonly style="background-color: #fff !important"><?php if ($soal->jawaban !== null): ?><?= e($soal->jawaban) ?><?php endif; ?></textarea>
                                                                </div>
                                                                <p class="mt-2 mb-1" style="font-weight: bold">
                                                                    Nilai : <?= e(($soal->nilai === null) ? 'belum dinilai' : $soal->nilai) ?> / <?= e($soal->detailessay->bobot ?? 10) ?>
                                                                </p>
                                                                <?php if (!empty($soal->detailessay->kunci_jawaban)): ?>
                                                                    <div class="p-2 mb-2" style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:6px; font-size:12.5px;">
                                                                        <strong>Kunci Jawaban:</strong> <?= e($soal->detailessay->kunci_jawaban) ?>
                                                                    </div>
                                                                <?php endif; ?>
                                                                <?php if (!empty($soal->catatan_ai)): ?>
                                                                    <div class="p-2 mb-2" style="background:#f1f5f9; border:1px solid #cbd5e1; border-radius:6px; font-size:12.5px;">
                                                                        <strong>Catatan AI:</strong> <?= e($soal->catatan_ai) ?>
                                                                    </div>
                                                                <?php endif; ?>
                                                            </div>
                                                            <div class="widget-footer pt-2" style="border-top: 1px solid #e0e6ed; font-weight: bold;">
                                                                <input type="number" name="nilai" class="form-control" value="<?= e($soal->nilai ?? '') ?>" placeholder="input nilai manual disini (max <?= e($soal->detailessay->bobot ?? 10) ?>)" data-id="<?= e($soal->id) ?>">
                                                            </div>
                                                        </div>

                                                    </div>

                                                    <?php
                                                        $soal_hidden = 'hidden';
                                                        $no++;
                                                    ?>
                                                <?php endforeach; array_pop($__loopStack); $loop = !empty($__loopStack) ? $__loopStack[count($__loopStack) - 1] : null; ?>
                                            </div>
                                            <!-- SOAL -->

                                            <input type="hidden" value="1" id="currentQuestionNumber" name="currentQuestionNumber" />
                                            <input type="hidden" value="<?= e($ujian_siswa->count()) ?>" id="totalOfQuestion"
                                                name="totalOfQuestion" />
                                            <input type="hidden" value="[]" id="markedQuestion" name="markedQuestions" />
                                            <!-- END SOAL -->
                                        </div>
                                    </form>

                                    <!-- Exmas Footer - Multi Step Pages Footer -->
                                    <div class="row">
                                        <div class="col-lg-12 exams-footer">
                                            <div class="row pb-3">
                                                <div class="col-sm-1 back-to-prev-question-wrapper text-center mt-3">
                                                    <a href="javascript:void(0);" id="back-to-prev-question" class="btn btn-primary disabled">
                                                        Back
                                                    </a>
                                                </div>

                                                <div class="col-sm-2 footer-question-number-wrapper text-center mt-3">
                                                    <div>
                                                        <span id="current-question-number-label">1</span>
                                                        <span>Dari <b><?= e($ujian_siswa->count()) ?></b></span>
                                                    </div>
                                                    <div>
                                                        Nomor Soal
                                                    </div>
                                                </div>
                                                <div class="col-sm-1 go-to-next-question-wrapper text-center mt-3">
                                                    <a href="javascript:void(0);" id="go-to-next-question" class="btn btn-primary">
                                                        Next
                                                    </a>
                                                </div>

                                            </div>
                                        </div>

                                    </div>

                                </div>

                                <div class="col-lg-3" id="quick-access-section" class="table-responsive">
                                    <div class="widget shadow p-3">
                                        <div class="widget-heading pl-2 pt-2" style="border-bottom: 1px solid #e0e6ed;">
                                            <h6 style="font-weight: bold;">Nomor Soal</h6>
                                        </div>
                                        <div class="widget-content">
                                            <?php
                                                $no = 1;
                                            ?>
                                            <?php $__loopStack = $__loopStack ?? []; $__loopStack[] = (object)['iteration' => 0, 'index' => -1]; foreach ($ujian_siswa as $soal): $loop = $__loopStack[count($__loopStack) - 1]; $loop->iteration++; $loop->index++; ?>
                                            <div class="question-response-rows d-inline" data-question="<?= e($no) ?>">
                                                <button class="btn <?php if ($soal->ragu == null && $soal->jawaban == null): ?> btn-white <?php endif; ?> shadow mt-2 question-response-rows-value <?php if ($soal->jawaban !== null ): ?> btn-info <?php endif; ?> <?php if ($soal->ragu !== null ): ?> btn-warning <?php endif; ?>" id="soalId<?= e($soal->detailessay->id) ?>" style="width: 40px; height: 40px; font-weight: bold;">
                                                    <?= e($no) ?>
                                                </button>
                                            </div>
                                            <?php
                                                $no++;
                                            ?>
                                            <?php endforeach; array_pop($__loopStack); $loop = !empty($__loopStack) ? $__loopStack[count($__loopStack) - 1] : null; ?>
                                            <div class="mt-3">
                                                <span class="badge badge-info text-info" style="padding: 0px 6px;">-</span> = Sudah dikerjakan
                                                <br>
                                                <span class="badge badge-warning text-warning" style="padding: 0px 6px;">-</span> = Ragu - Ragu
                                                <br>
                                                <span class="badge btn-white" style="color: #cacaca; padding: 0px 6px;">-</span> = Belum dikerjakan
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <a href="<?= e(url('/guru/ujian_essay/' . $ujian->kode)) ?>" class="btn btn-danger btn-sm mt-3"><span data-feather="arrow-left-circle"></span> kembali</a>
        </div>
        <?php $this->includeView('template.footer'); ?>
    </div>
    <!--  END CONTENT AREA  -->
    <?= session('pesan') ?>
    <?php $this->includeView('error.ew-t-e-s'); ?>
    <?php $this->includeView('proctor._ai_grade_modal'); ?>
<?php $this->endSection(); ?>
