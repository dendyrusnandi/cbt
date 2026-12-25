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
                        <form id="examwizard-question" action="<?= e(url("/siswa/ujian_mencocokan_pernyataan")) ?>" method="POST">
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
                                        <?php
                                            $pg_1_arr = explode("", $soal->detailujian->pg_1); $pg_1_val = substr($pg_1_arr[0], 0, 1); $pg_1_text = substr($pg_1_arr[0], 3, strlen($pg_1_arr[0])); $pg_1_answer_val = substr($pg_1_arr[1], 0, 1); $pg_1_answer_text = substr($pg_1_arr[1], 3, strlen($pg_1_arr[1]));
                                            $pg_2_arr = explode("", $soal->detailujian->pg_2); $pg_2_val = substr($pg_2_arr[0], 0, 1); $pg_2_text = substr($pg_2_arr[0], 3, strlen($pg_2_arr[0])); $pg_2_answer_val = substr($pg_2_arr[1], 0, 1); $pg_2_answer_text = substr($pg_2_arr[1], 3, strlen($pg_2_arr[1]));
                                            $pg_3_arr = explode("", $soal->detailujian->pg_3); $pg_3_val = substr($pg_3_arr[0], 0, 1); $pg_3_text = substr($pg_3_arr[0], 3, strlen($pg_3_arr[0])); $pg_3_answer_val = substr($pg_3_arr[1], 0, 1); $pg_3_answer_text = substr($pg_3_arr[1], 3, strlen($pg_3_arr[1]));
                                            $pg_4_arr = explode("", $soal->detailujian->pg_4); $pg_4_val = substr($pg_4_arr[0], 0, 1); $pg_4_text = substr($pg_4_arr[0], 3, strlen($pg_4_arr[0])); $pg_4_answer_val = substr($pg_4_arr[1], 0, 1); $pg_4_answer_text = substr($pg_4_arr[1], 3, strlen($pg_4_arr[1]));
                                            $pg_5_arr = explode("", $soal->detailujian->pg_5); $pg_5_val = substr($pg_5_arr[0], 0, 1); $pg_5_text = substr($pg_5_arr[0], 3, strlen($pg_5_arr[0])); $pg_5_answer_val = substr($pg_5_arr[1], 0, 1); $pg_5_answer_text = substr($pg_5_arr[1], 3, strlen($pg_5_arr[1]));
                                            $random_arr = [1,2,3,4,5]; shuffle($random_arr);

                                            $index_color = [];
                                            $index_color['A'] = '1';
                                            $index_color['B'] = '2';
                                            $index_color['C'] = '3';
                                            $index_color['D'] = '4';
                                            $index_color['E'] = '5';
                                            
                                            $jawaban_siswa = [];
                                            if(!empty($soal->jawaban)){
                                                $jawaban_siswa[substr($soal->jawaban,1,1)] = $index_color[substr($soal->jawaban,0,1)];
                                                $jawaban_siswa[substr($soal->jawaban,3,1)] = $index_color[substr($soal->jawaban,2,1)];
                                                $jawaban_siswa[substr($soal->jawaban,5,1)] = $index_color[substr($soal->jawaban,4,1)];
                                                $jawaban_siswa[substr($soal->jawaban,7,1)] = $index_color[substr($soal->jawaban,6,1)];
                                                $jawaban_siswa[substr($soal->jawaban,9,1)] = $index_color[substr($soal->jawaban,8,1)];
                                            }
                                        ?>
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
                                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                                        <div class="row">
                                                            <div class="col-lg-6 mb-1">
                                                                <div class="form-control soal-pernyataan <?= e(!empty($soal->jawaban) ? "pernyataan$i" : "") ?>" style="cursor: pointer;" data-id="<?= e($soal->detailujian->id) ?>" data-pg_siswa="<?= e($soal->id) ?>">
                                                                    <input type="radio" class="soal-kiri" name="kiri<?= e($soal->detailujian->id) ?>" required value="<?= e(Str::random(5, 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789') . ${'pg_'.$i.'_val'} . Str::random(4, 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789')) ?>" id="kiri<?= e($soal->detailujian->id) ?><?= e(${'pg_'.$i.'_val'}) ?>">
                                                                    <label class="text-black" style="cursor: pointer;"><?= e(${'pg_'.$i.'_text'}) ?></label>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-6">
                                                                <div class="form-control soal-pernyataan <?= e(!empty($soal->jawaban) ? "pernyataan".$jawaban_siswa[ ${'pg_'.$random_arr[$i-1].'_val'} ] : "") ?>" style="cursor: pointer;" data-id="<?= e($soal->detailujian->id) ?>" data-pg_siswa="<?= e($soal->id) ?>">
                                                                    <input type="radio" class="soal-kanan" name="kanan<?= e($soal->detailujian->id) ?>" required value="<?= e(Str::random(5, 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789') . ${'pg_'.$random_arr[$i-1].'_val'} . Str::random(4, 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789')) ?>" id="kanan<?= e($soal->detailujian->id) ?><?= e(${'pg_'.$random_arr[$i-1].'_val'}) ?>">
                                                                    <label class="text-black" style="cursor: pointer;"><?= e(${'pg_'.$random_arr[$i-1].'_answer_text'}) ?></label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    <?php endfor; ?>
                                                    <div class="row">
                                                        <div class="col-lg-12 d-flex justify-content-center mt-2">
                                                            <button type="button" class="btn btn-warning reset-soal" data-id="<?= e($soal->detailujian->id) ?>" data-pg_siswa="<?= e($soal->id) ?>">Reset</button>
                                                        </div>
                                                    </div>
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
                                        <?php
                                            $pg_1_arr = explode("", $soal->detailujian->pg_1); $pg_1_val = substr($pg_1_arr[0], 0, 1); $pg_1_text = substr($pg_1_arr[0], 3, strlen($pg_1_arr[0])); $pg_1_answer_val = substr($pg_1_arr[1], 0, 1); $pg_1_answer_text = substr($pg_1_arr[1], 3, strlen($pg_1_arr[1]));
                                            $pg_2_arr = explode("", $soal->detailujian->pg_2); $pg_2_val = substr($pg_2_arr[0], 0, 1); $pg_2_text = substr($pg_2_arr[0], 3, strlen($pg_2_arr[0])); $pg_2_answer_val = substr($pg_2_arr[1], 0, 1); $pg_2_answer_text = substr($pg_2_arr[1], 3, strlen($pg_2_arr[1]));
                                            $pg_3_arr = explode("", $soal->detailujian->pg_3); $pg_3_val = substr($pg_3_arr[0], 0, 1); $pg_3_text = substr($pg_3_arr[0], 3, strlen($pg_3_arr[0])); $pg_3_answer_val = substr($pg_3_arr[1], 0, 1); $pg_3_answer_text = substr($pg_3_arr[1], 3, strlen($pg_3_arr[1]));
                                            $pg_4_arr = explode("", $soal->detailujian->pg_4); $pg_4_val = substr($pg_4_arr[0], 0, 1); $pg_4_text = substr($pg_4_arr[0], 3, strlen($pg_4_arr[0])); $pg_4_answer_val = substr($pg_4_arr[1], 0, 1); $pg_4_answer_text = substr($pg_4_arr[1], 3, strlen($pg_4_arr[1]));
                                            $pg_5_arr = explode("", $soal->detailujian->pg_5); $pg_5_val = substr($pg_5_arr[0], 0, 1); $pg_5_text = substr($pg_5_arr[0], 3, strlen($pg_5_arr[0])); $pg_5_answer_val = substr($pg_5_arr[1], 0, 1); $pg_5_answer_text = substr($pg_5_arr[1], 3, strlen($pg_5_arr[1]));
                                            $random_arr = [1,2,3,4,5]; shuffle($random_arr);
                                        ?>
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
                                                        <?php
                                                            $index_color = [];
                                                            $index_color['A'] = '1';
                                                            $index_color['B'] = '2';
                                                            $index_color['C'] = '3';
                                                            $index_color['D'] = '4';
                                                            $index_color['E'] = '5';
                                                            
                                                            $jawaban_siswa = [];
                                                            if (!empty($soal->jawaban) && strlen((string)$soal->jawaban) >= 10) {
                                                                $jawaban_siswa[substr($soal->jawaban,1,1)] = $index_color[substr($soal->jawaban,0,1)] ?? '';
                                                                $jawaban_siswa[substr($soal->jawaban,3,1)] = $index_color[substr($soal->jawaban,2,1)] ?? '';
                                                                $jawaban_siswa[substr($soal->jawaban,5,1)] = $index_color[substr($soal->jawaban,4,1)] ?? '';
                                                                $jawaban_siswa[substr($soal->jawaban,7,1)] = $index_color[substr($soal->jawaban,6,1)] ?? '';
                                                                $jawaban_siswa[substr($soal->jawaban,9,1)] = $index_color[substr($soal->jawaban,8,1)] ?? '';
                                                            }
                                                        ?>

                                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                                        <div class="row">
                                                            <div class="col-lg-6 mb-1">
                                                                <div class="form-control soal-pernyataan pernyataan<?= e($i) ?>" style="cursor: pointer;" data-id="<?= e($soal->detailujian->id) ?>" data-pg_siswa="<?= e($soal->id) ?>">
                                                                    <input type="radio" class="soal-kiri" name="kiri<?= e($soal->detailujian->id) ?>" required value="<?= e(Str::random(5, 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789') . ${'pg_'.$i.'_val'} . Str::random(4, 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789')) ?>" id="kiri<?= e($soal->detailujian->id) ?><?= e(${'pg_'.$i.'_val'}) ?>" disabled>
                                                                    <label class="text-black" style="cursor: pointer;"><?= e(${'pg_'.$i.'_text'}) ?></label>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-6">
                                                                <div class="form-control soal-pernyataan pernyataan<?= e($jawaban_siswa[${'pg_'.$random_arr[$i-1].'_val'}] ?? '') ?>" style="cursor: pointer;" data-id="<?= e($soal->detailujian->id) ?>" data-pg_siswa="<?= e($soal->id) ?>">
                                                                    <input type="radio" class="soal-kanan" name="kanan<?= e($soal->detailujian->id) ?>" required value="<?= e(Str::random(5, 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789') . ${'pg_'.$random_arr[$i-1].'_val'} . Str::random(4, 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789')) ?>" id="kanan<?= e($soal->detailujian->id) ?><?= e(${'pg_'.$random_arr[$i-1].'_val'}) ?>" disabled>
                                                                    <label class="text-black" style="cursor: pointer;"><?= e(${'pg_'.$random_arr[$i-1].'_answer_text'}) ?></label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <?php endfor; ?>
                                                    </div>
                                                    <div class="mt-2" style="font-weight: bold;">
                                                        Jawaban Kamu : 
                                                        <?php if ($soal->jawaban === null): ?> tidak dijawab <?php endif; ?> 
                                                        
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
    <?php $this->includeView('error.ew-s-p-mp'); ?>
    
    
<?php $this->endSection(); ?>
