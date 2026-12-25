<?php $this->extend('template.main'); ?>
<?php $this->section('content'); ?>
    <?php $this->includeView('template.navbar.admin'); ?>
    <div id="content" class="main-content">
        <div class="layout-px-spacing">
            <div class="row layout-top-spacing">
                <div class="col-lg-12 layout-spacing">
                    <div class="widget shadow p-3">
                        <div class="widget-heading">
                            <h5>Bank Soal: <?= e($bank_soal->nama) ?></h5>
                            <table class="mt-2">
                                <tr><th>Guru</th><th>: <?= e($bank_soal->guru->nama_guru) ?></th></tr>
                                <tr><th>Total Soal</th><th>: <?= e(count($detail_bank_soal)) ?> Soal</th></tr>
                                <tr><th>Dibuat</th><th>: <?= e($bank_soal->created_at) ?></th></tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div id="toggleAccordion" class="shadow">
                <div class="card">
                    <div class="card-header bg-white">
                        <section class="mb-0 mt-0">
                            <div role="menu" data-toggle="collapse" data-target="#defaultAccordionOne" aria-expanded="true" style="cursor:pointer;">
                                Soal & Jawaban (Klik untuk lihat & tutup)
                            </div>
                        </section>
                    </div>
                    <div id="defaultAccordionOne" class="collapse show" data-parent="#toggleAccordion">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-9">
                                    <form id="examwizard-question" action="#" method="POST">
                                        <div class="widget shadow p-2">
                                            <div>
                                                <?php $no = 1; $soal_hidden = ''; ?>
                                                <?php $__loopStack = $__loopStack ?? []; $__loopStack[] = (object)['iteration' => 0, 'index' => -1]; foreach ($detail_bank_soal as $soal): $loop = $__loopStack[count($__loopStack) - 1]; $loop->iteration++; $loop->index++; ?>
                                                    <div class="question <?= e($soal_hidden) ?> question-<?= e($no) ?>" data-question="<?= e($no) ?>">
                                                        <div class="widget-heading pl-2 pt-2" style="border-bottom:1px solid #e0e6ed;">
                                                            <h6 style="font-weight:bold;">Soal No. <span class="badge badge-primary"><?= e($no) ?></span></h6>
                                                        </div>
                                                        <div class="widget p-3 mt-3">
                                                            <div class="widget-heading" style="border-bottom:1px solid #e0e6ed;">
                                                                <h6 class="question-title color-green"><?= $soal->soal ?></h6>
                                                            </div>
                                                            <div class="widget-content mt-3">
                                                                <ol type="A" style="color:#000; margin-left:-20px;">
                                                                    <li class="answer-number"><label class="answer-text" style="color:#000;"><?= substr($soal->pg_1, 3) ?></label></li>
                                                                    <li class="answer-number"><label class="answer-text" style="color:#000;"><?= substr($soal->pg_2, 3) ?></label></li>
                                                                    <li class="answer-number"><label class="answer-text" style="color:#000;"><?= substr($soal->pg_3, 3) ?></label></li>
                                                                    <li class="answer-number"><label class="answer-text" style="color:#000;"><?= substr($soal->pg_4, 3) ?></label></li>
                                                                    <li class="answer-number"><label class="answer-text" style="color:#000;"><?= substr($soal->pg_5, 3) ?></label></li>
                                                                </ol>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <?php $soal_hidden = 'hidden'; $no++; ?>
                                                <?php endforeach; array_pop($__loopStack); $loop = !empty($__loopStack) ? $__loopStack[count($__loopStack) - 1] : null; ?>
                                            </div>
                                            <input type="hidden" value="1" id="currentQuestionNumber" name="currentQuestionNumber" />
                                            <input type="hidden" value="<?= e($detail_bank_soal->count()) ?>" id="totalOfQuestion" name="totalOfQuestion" />
                                            <input type="hidden" value="[]" id="markedQuestion" name="markedQuestions" />
                                        </div>
                                    </form>
                                </div>
                                <div class="col-lg-3">
                                    <div class="widget shadow p-3">
                                        <table class="table text-center table-hover">
                                            <thead><tr><th>No. Soal</th><th>Jawaban</th></tr></thead>
                                            <tbody>
                                                <?php $no = 1; ?>
                                                <?php $__loopStack = $__loopStack ?? []; $__loopStack[] = (object)['iteration' => 0, 'index' => -1]; foreach ($detail_bank_soal as $soal): $loop = $__loopStack[count($__loopStack) - 1]; $loop->iteration++; $loop->index++; ?>
                                                    <tr class="question-response-rows" data-question="<?= e($no) ?>" style="cursor:pointer;">
                                                        <td><?= e($no) ?></td>
                                                        <td class="question-response-rows-value"><?= e($soal->jawaban) ?></td>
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
                            <div class="row mt-3">
                                <div class="col-lg-12 exams-footer p-3">
                                    <div class="row">
                                        <div class="col-sm-1 back-to-prev-question-wrapper text-center">
                                            <a href="javascript:void(0);" id="back-to-prev-question" class="btn btn-success disabled">Back</a>
                                        </div>
                                        <div class="col-sm-2 footer-question-number-wrapper text-center">
                                            <div><span id="current-question-number-label">1</span> Dari <b><?= e($detail_bank_soal->count()) ?></b></div>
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
            <a href="<?= e(url('/admin/bank_soal')) ?>" class="btn btn-danger btn-sm mt-3"><span data-feather="arrow-left-circle"></span> Kembali</a>
        </div>
        <?php $this->includeView('template.footer'); ?>
    </div>
    <?= session('pesan') ?>
    <?php $this->includeView('error.ew-t-p'); ?>
<?php $this->endSection(); ?>
