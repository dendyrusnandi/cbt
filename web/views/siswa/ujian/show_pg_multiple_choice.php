<?php $this->extend('template.main'); ?>
<?php $this->section('content'); ?>
    <?php $this->includeView('template.navbar.siswa'); ?>
    <style>
        .btn-white{
            background: #cacaca;
            color: #fff;
        }
        
        .hidden{
            display: none;
        }
    </style>
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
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
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <?php if ($waktu_ujian->selesai === null): ?>
            <?php $this->includeView('siswa.ujian._exam_guard'); ?>    
                <div class="row">
                    <div class="col-lg-9">
                        <form id="examwizard-question" action="<?= e(url("/siswa/ujian_pg_multiple_choice")) ?>" method="POST">
                            <?= csrf_field() ?>
                            <input type="hidden" name="kode" id="kode" value="<?= e($ujian->kode) ?>">
                            <div class="widget shadow p-2">
                                <div class="d-flex float-right">
                                    <div class="badge badge-primary" style="font-size: 18px; font-weight: bold;"><span data-feather="clock"></span> | <span class="jam_skrng">00 : 00 : 00</span></div>
                                </div>
                                <div>
                                    <?php
                                        $no = 1;
                                        $soal_hidden = '';
                                    ?>
                                    <?php $__loopStack = $__loopStack ?? []; $__loopStack[] = (object)['iteration' => 0, 'index' => -1]; foreach ($pg_siswa as $soal): $loop = $__loopStack[count($__loopStack) - 1]; $loop->iteration++; $loop->index++; ?>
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
                                                        <?= $soal->detailujian->soal ?>
                                                    </h6>
                                                </div>
                                                <div class="widget-content mt-3" style="position: relative;">
                                                    <div class="alert alert-danger hidden"></div>
                                                    <div class="timer-check hidden" style="position: absolute; width: 100%; height: 100%; background-color: rgba(255, 255, 255, 0.5);">
                                                        <h5 style="display: flex; justify-content: center; align-items: center; margin-top: 60px;">
                                                            <span class="badge badge-danger">Waktu Habis!</span>
                                                        </h5>
                                                    </div>
                                                    <div class="green-radio color-green">
                                                        <ol type="A" style="color: #000; margin-left: -20px;">
                                                            <li class="answer-number">
                                                                <input class="soal-checkbox soal-checkbox<?= e($soal->detailujian->id) ?>" type="checkbox" data-alternatetype="checkbox" name="<?= e($soal->detailujian->id) ?>" value="<?= e(substr($soal->detailujian->pg_1, 0, 1)) ?>" id="soal<?= e($no) ?>-<?= e(substr($soal->detailujian->pg_1, 0 ,1)) ?>" data-pg_siswa="<?= e($soal->id) ?>" data-noSoal="<?= e($no) ?>" <?php if (str_contains((string)($soal->jawaban ?? ''), substr($soal->detailujian->pg_1, 0 ,1))): ?> checked <?php endif; ?>/>
                                                                <label for="soal<?= e($no) ?>-<?= e(substr($soal->detailujian->pg_1, 0, 1)) ?>" class="answer-text" style="color: #000;">
                                                                    <?= substr($soal->detailujian->pg_1, 3) ?>
                                                                </label>
                                                            </li>
                                                            <li class="answer-number">
                                                                <input class="soal-checkbox soal-checkbox<?= e($soal->detailujian->id) ?>" type="checkbox" data-alternatetype="checkbox" name="<?= e($soal->detailujian->id) ?>" value="<?= e(substr($soal->detailujian->pg_2, 0, 1)) ?>" id="soal<?= e($no) ?>-<?= e(substr($soal->detailujian->pg_2, 0 ,1)) ?>" data-pg_siswa="<?= e($soal->id) ?>" data-noSoal="<?= e($no) ?>" <?php if (str_contains((string)($soal->jawaban ?? ''), substr($soal->detailujian->pg_2, 0 ,1))): ?> checked <?php endif; ?>/>
                                                                <label for="soal<?= e($no) ?>-<?= e(substr($soal->detailujian->pg_2, 0, 1)) ?>" class="answer-text" style="color: #000;">
                                                                    <?= substr($soal->detailujian->pg_2, 3) ?>
                                                                </label>
                                                            </li>
                                                            <li class="answer-number">
                                                                <input class="soal-checkbox soal-checkbox<?= e($soal->detailujian->id) ?>" type="checkbox" data-alternatetype="checkbox" name="<?= e($soal->detailujian->id) ?>" value="<?= e(substr($soal->detailujian->pg_3, 0, 1)) ?>" id="soal<?= e($no) ?>-<?= e(substr($soal->detailujian->pg_3, 0 ,1)) ?>" data-pg_siswa="<?= e($soal->id) ?>" data-noSoal="<?= e($no) ?>" <?php if (str_contains((string)($soal->jawaban ?? ''), substr($soal->detailujian->pg_3, 0 ,1))): ?> checked <?php endif; ?>/>
                                                                <label for="soal<?= e($no) ?>-<?= e(substr($soal->detailujian->pg_3, 0, 1)) ?>" class="answer-text" style="color: #000;">
                                                                    <?= substr($soal->detailujian->pg_3, 3) ?>
                                                                </label>
                                                            </li>
                                                            <li class="answer-number">
                                                                <input class="soal-checkbox soal-checkbox<?= e($soal->detailujian->id) ?>" type="checkbox" data-alternatetype="checkbox" name="<?= e($soal->detailujian->id) ?>" value="<?= e(substr($soal->detailujian->pg_4, 0, 1)) ?>" id="soal<?= e($no) ?>-<?= e(substr($soal->detailujian->pg_4, 0 ,1)) ?>" data-pg_siswa="<?= e($soal->id) ?>" data-noSoal="<?= e($no) ?>" <?php if (str_contains((string)($soal->jawaban ?? ''), substr($soal->detailujian->pg_4, 0 ,1))): ?> checked <?php endif; ?>/>
                                                                <label for="soal<?= e($no) ?>-<?= e(substr($soal->detailujian->pg_4, 0, 1)) ?>" class="answer-text" style="color: #000;">
                                                                    <?= substr($soal->detailujian->pg_4, 3) ?>
                                                                </label>
                                                            </li>
                                                            <li class="answer-number">
                                                                <input class="soal-checkbox soal-checkbox<?= e($soal->detailujian->id) ?>" type="checkbox" data-alternatetype="checkbox" name="<?= e($soal->detailujian->id) ?>" value="<?= e(substr($soal->detailujian->pg_5, 0, 1)) ?>" id="soal<?= e($no) ?>-<?= e(substr($soal->detailujian->pg_5, 0 ,1)) ?>" data-pg_siswa="<?= e($soal->id) ?>" data-noSoal="<?= e($no) ?>" <?php if (str_contains((string)($soal->jawaban ?? ''), substr($soal->detailujian->pg_5, 0 ,1))): ?> checked <?php endif; ?>/>
                                                                <label for="soal<?= e($no) ?>-<?= e(substr($soal->detailujian->pg_5, 0, 1)) ?>" class="answer-text" style="color: #000;">
                                                                    <?= substr($soal->detailujian->pg_5, 3) ?>
                                                                </label>
                                                            </li>
                                                        </ol>
                                                    </div>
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
                                <input type="hidden" value="<?= e($ujian->detailujian->count()) ?>" id="totalOfQuestion"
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
                                            <span>Dari <b><?= e($ujian->detailujian->count()) ?></b></span>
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

                                    <div class="col-sm-3 text-center mt-3 ragu-container">
                                        <?php
                                            $no = 1;
                                            $hidden = '';
                                        ?>
                                        <?php $__loopStack = $__loopStack ?? []; $__loopStack[] = (object)['iteration' => 0, 'index' => -1]; foreach ($pg_siswa as $soal): $loop = $__loopStack[count($__loopStack) - 1]; $loop->iteration++; $loop->index++; ?>
                                            <div class="question <?= e($hidden) ?> question-<?= e($no) ?> ragus ragus-<?= e($no) ?>" data-question="<?= e($no) ?>">
                                                <a href="javascript:void(0);" class="btn btn-warning">
                                                    <input type="checkbox" class="ragu" id="ragu<?= e($soal->detailujian->id) ?>" data-id_pg="<?= e($soal->id) ?>" data-mark_name="<?= e($soal->detailujian->id) ?>" data-question="<?= e($no) ?>" <?php if ($soal->ragu !== null ): ?> checked <?php endif; ?>>
                                                    <label for="ragu<?= e($soal->detailujian->id) ?>" class="mb-0 text-white">Ragu - Ragu</label>
                                                </a>
                                            </div>
                                            <?php
                                                $no++;
                                                $hidden = 'hidden';
                                            ?>
                                        <?php endforeach; array_pop($__loopStack); $loop = !empty($__loopStack) ? $__loopStack[count($__loopStack) - 1] : null; ?>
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
                                <?php $__loopStack = $__loopStack ?? []; $__loopStack[] = (object)['iteration' => 0, 'index' => -1]; foreach ($pg_siswa as $soal): $loop = $__loopStack[count($__loopStack) - 1]; $loop->iteration++; $loop->index++; ?>
                                <div class="question-response-rows d-inline" data-question="<?= e($no) ?>">
                                    <button class="btn <?php if ($soal->ragu == null && $soal->jawaban == null): ?> btn-white <?php endif; ?> shadow mt-2 question-response-rows-value <?php if ($soal->jawaban !== null ): ?> btn-info <?php endif; ?> <?php if ($soal->ragu !== null ): ?> btn-warning <?php endif; ?>" id="soalId<?= e($soal->detailujian->id) ?>" style="width: 40px; height: 40px; font-weight: bold;">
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
                        <div class="widget shadow p-3 mt-3">
                            <button class="btn btn-primary btn-block kirim-jawaban">Kirim Jawaban</button>
                        </div>
                    </div>

                </div>
            <?php elseif ((int) ($ujian->tampil_nilai ?? 1) === 0): ?>
                <?php $this->includeView('siswa.ujian._hidden_result'); ?>
            <?php else: ?>
                <div class="row">
                    <div class="col-lg-9">
                        <form id="examwizard-question" action="#" method="POST">
                            <div class="widget shadow p-2">
                                <div class="d-flex float-right">
                                    <div class="badge badge-success" style="font-size: 14px; font-weight: bold;">ujian selesai</div>
                                </div>
                                <div>
                                    <?php
                                        $no = 1;
                                        $soal_hidden = '';
                                    ?>
                                    <?php $__loopStack = $__loopStack ?? []; $__loopStack[] = (object)['iteration' => 0, 'index' => -1]; foreach ($pg_siswa as $soal): $loop = $__loopStack[count($__loopStack) - 1]; $loop->iteration++; $loop->index++; ?>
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
                                                        <?= $soal->detailujian->soal ?>
                                                    </h6>
                                                </div>
                                                <div class="widget-content mt-3">
                                                    <div class="alert alert-danger hidden"></div>
                                                    <div class="green-radio color-green">
                                                        <ol type="A" style="color: #000; margin-left: -20px;">
                                                            <li class="answer-number">
                                                                <label for="soal<?= e($no) ?>-<?= e(substr($soal->detailujian->pg_1, 0, 1)) ?>" class="answer-text" style="color: #000;">
                                                                    <span><?= e(substr($soal->detailujian->pg_1, 3, strlen($soal->detailujian->pg_1))) ?></span>
                                                                </label>
                                                            </li>
                                                            <li class="answer-number">
                                                                <label for="soal<?= e($no) ?>-<?= e(substr($soal->detailujian->pg_2, 0, 1)) ?>" class="answer-text" style="color: #000;">
                                                                    <span><?= e(substr($soal->detailujian->pg_2, 3, strlen($soal->detailujian->pg_2))) ?></span>
                                                                </label>
                                                            </li>
                                                            <li class="answer-number">
                                                                <label for="soal<?= e($no) ?>-<?= e(substr($soal->detailujian->pg_3, 0, 1)) ?>" class="answer-text" style="color: #000;">
                                                                    <span><?= e(substr($soal->detailujian->pg_3, 3, strlen($soal->detailujian->pg_3))) ?></span>
                                                                </label>
                                                            </li>
                                                            <li class="answer-number">
                                                                <label for="soal<?= e($no) ?>-<?= e(substr($soal->detailujian->pg_4, 0, 1)) ?>" class="answer-text" style="color: #000;">
                                                                    <span><?= e(substr($soal->detailujian->pg_4, 3, strlen($soal->detailujian->pg_4))) ?></span>
                                                                </label>
                                                            </li>
                                                            <li class="answer-number">
                                                                <label for="soal<?= e($no) ?>-<?= e(substr($soal->detailujian->pg_5, 0, 1)) ?>" class="answer-text" style="color: #000;">
                                                                    <span><?= e(substr($soal->detailujian->pg_5, 3, strlen($soal->detailujian->pg_5))) ?></span>
                                                                </label>
                                                            </li>
                                                        </ol>
                                                    </div>

                                                    <div class="mt-2" style="font-weight: bold;">
                                                        Jawaban Kamu : 
                                                        <?php if ($soal->jawaban === null): ?> tidak dijawab <?php endif; ?> 
                                                        <?php if ($soal->jawaban !== null): ?> <?= e($soal->jawaban) ?> <?php endif; ?> 
                                                        <?php if ($soal->benar == '1'): ?> <span class="badge badge-success ml-1">benar</span> <?php endif; ?> 
                                                        <?php if ($soal->benar == '0'): ?> <span class="badge badge-danger ml-1">salah</span> <?php endif; ?>
                                                        <?php if ($soal->ragu == '1'): ?> <span class="badge badge-warning">Ragu - Ragu</span> <?php endif; ?>
                                                    </div>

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
                                <input type="hidden" value="<?= e($ujian->detailujian->count()) ?>" id="totalOfQuestion"
                                    name="totalOfQuestion" />
                                <input type="hidden" value="[]" id="markedQuestion" name="markedQuestions" />
                                <!-- END SOAL -->
                                <?php
                                    $salah = 0;
                                    $benar = 0;
                                    $tidakDijawab = 0;
                                ?>
                                <?php $__loopStack = $__loopStack ?? []; $__loopStack[] = (object)['iteration' => 0, 'index' => -1]; foreach ($pg_siswa as $soal): $loop = $__loopStack[count($__loopStack) - 1]; $loop->iteration++; $loop->index++; ?>
                                    <?php if ($soal->benar == '0'): ?>
                                        <?php $salah++ ?>
                                    <?php endif; ?>
                                    <?php if ($soal->benar == '1'): ?>
                                        <?php $benar++ ?>
                                    <?php endif; ?>
                                    <?php if ($soal->benar === null): ?>
                                        <?php $tidakDijawab++ ?>
                                    <?php endif; ?>
                                <?php endforeach; array_pop($__loopStack); $loop = !empty($__loopStack) ? $__loopStack[count($__loopStack) - 1] : null; ?>
                                <div class="widget-footer pl-2 py-2 mt-3" style="border-top: 1px solid #e0e6ed; font-weight: bold;">
                                    Hasil Ujian
                                    <div class="table-responsive" style="overflow-x: scroll;">
                                        <table class="text-nowrap">
                                            <?php
                                                $total_soal_pg = $ujian->detailujian->count();
                                                $nilai = ($benar / $total_soal_pg) * 100;
                                            ?>
                                            <tr>
                                                <th>Benar : <span class="badge badge-success mr-1 mt-1"><?= e($benar) ?></span> | Salah : <span class="badge badge-danger mr-1 mt-1"><?= e($salah) ?></span> | Tidak Dijawab : <span class="badge btn-white mt-1"><?= e($tidakDijawab) ?></span> | Nilai : <span class="badge badge-primary"><?= e(round($nilai)) ?> / 100</span></th>
                                            </tr>
                                        </table>
                                    </div>
                                    
                                    
                                </div>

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
                                            <span>Dari <b><?= e($ujian->detailujian->count()) ?></b></span>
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
                                <?php $__loopStack = $__loopStack ?? []; $__loopStack[] = (object)['iteration' => 0, 'index' => -1]; foreach ($pg_siswa as $soal): $loop = $__loopStack[count($__loopStack) - 1]; $loop->iteration++; $loop->index++; ?>
                                <div class="question-response-rows d-inline" data-question="<?= e($no) ?>">
                                    <button class="btn <?php if ($soal->ragu == null && $soal->jawaban == null): ?> btn-white <?php endif; ?> shadow mt-2 question-response-rows-value <?php if ($soal->jawaban !== null ): ?> btn-info <?php endif; ?> <?php if ($soal->ragu !== null ): ?> btn-warning <?php endif; ?>" id="soalId<?= e($soal->detailujian->id) ?>" style="width: 40px; height: 40px; font-weight: bold;">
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
            <?php endif; ?>

        </div>
        <?php $this->includeView('template.footer'); ?>
    </div>
    <!--  END CONTENT AREA  -->
    <?= session('pesan') ?>
    <?php $this->includeView('error.ew-s-p-mc'); ?>
    
    
<?php $this->endSection(); ?>
