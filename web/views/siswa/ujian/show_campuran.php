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
                        <form id="examwizard-question" action="<?= e(url("/siswa/ujian_campuran")) ?>" method="POST">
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

                                        <?php if ($soal->detailujian->tipe_soal == '1'): ?>
                                            <div class="question <?= e($soal_hidden) ?> question-<?= e($no) ?>" data-question="<?= e($no) ?>">
                                                <div class="widget-heading pl-2 pt-2" style="border-bottom: 1px solid #e0e6ed;">
                                                    <div class="">
                                                        <h6 class="" style="font-weight: bold">Soal No. <span
                                                                class="badge badge-primary no-soal" style="font-size: 1rem"><?= e($no) ?></span>
                                                            <span class="badge badge-primary ml-2">Soal Pilihan Ganda</span>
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
                                                            <!-- <li class="answer-number">
                                                                    <input type="radio" class="soal-pg" data-alternatetype="radio" name="<?= e($soal->detailujian->id) ?>" value="<?= e(substr($soal->detailujian->pg_1, 0, 1)) ?>" id="soal<?= e($no) ?>-<?= e(substr($soal->detailujian->pg_1, 0 ,1)) ?>" data-pg_siswa="<?= e($soal->id) ?>" data-noSoal="<?= e($no) ?>" <?php if ($soal->jawaban == substr($soal->detailujian->pg_1, 0 ,1)): ?> checked <?php endif; ?>/>
                                                                    <label for="soal<?= e($no) ?>-<?= e(substr($soal->detailujian->pg_1, 0, 1)) ?>" class="answer-text" style="color: #000;">
                                                                        <span><?= e(substr($soal->detailujian->pg_1, 3, strlen($soal->detailujian->pg_1))) ?></span>
                                                                    </label>
                                                                </li>
                                                                <li class="answer-number">
                                                                    <input type="radio" class="soal-pg" data-alternatetype="radio" name="<?= e($soal->detailujian->id) ?>" value="<?= e(substr($soal->detailujian->pg_2, 0, 1)) ?>" id="soal<?= e($no) ?>-<?= e(substr($soal->detailujian->pg_2, 0 ,1)) ?>" data-pg_siswa="<?= e($soal->id) ?>" data-noSoal="<?= e($no) ?>" <?php if ($soal->jawaban == substr($soal->detailujian->pg_2, 0 ,1)): ?> checked <?php endif; ?>/>
                                                                    <label for="soal<?= e($no) ?>-<?= e(substr($soal->detailujian->pg_2, 0, 1)) ?>" class="answer-text" style="color: #000;">
                                                                        <span><?= e(substr($soal->detailujian->pg_2, 3, strlen($soal->detailujian->pg_2))) ?></span>
                                                                    </label>
                                                                </li>
                                                                <li class="answer-number">
                                                                    <input type="radio" class="soal-pg" data-alternatetype="radio" name="<?= e($soal->detailujian->id) ?>" value="<?= e(substr($soal->detailujian->pg_3, 0, 1)) ?>" id="soal<?= e($no) ?>-<?= e(substr($soal->detailujian->pg_3, 0 ,1)) ?>" data-pg_siswa="<?= e($soal->id) ?>" data-noSoal="<?= e($no) ?>" <?php if ($soal->jawaban == substr($soal->detailujian->pg_3, 0 ,1)): ?> checked <?php endif; ?>/>
                                                                    <label for="soal<?= e($no) ?>-<?= e(substr($soal->detailujian->pg_3, 0, 1)) ?>" class="answer-text" style="color: #000;">
                                                                        <span><?= e(substr($soal->detailujian->pg_3, 3, strlen($soal->detailujian->pg_3))) ?></span>
                                                                    </label>
                                                                </li>
                                                                <li class="answer-number">
                                                                    <input type="radio" class="soal-pg" data-alternatetype="radio" name="<?= e($soal->detailujian->id) ?>" value="<?= e(substr($soal->detailujian->pg_4, 0, 1)) ?>" id="soal<?= e($no) ?>-<?= e(substr($soal->detailujian->pg_4, 0 ,1)) ?>" data-pg_siswa="<?= e($soal->id) ?>" data-noSoal="<?= e($no) ?>" <?php if ($soal->jawaban == substr($soal->detailujian->pg_4, 0 ,1)): ?> checked <?php endif; ?>/>
                                                                    <label for="soal<?= e($no) ?>-<?= e(substr($soal->detailujian->pg_4, 0, 1)) ?>" class="answer-text" style="color: #000;">
                                                                        <span><?= e(substr($soal->detailujian->pg_4, 3, strlen($soal->detailujian->pg_4))) ?></span>
                                                                    </label>
                                                                </li>
                                                                <li class="answer-number">
                                                                    <input type="radio" class="soal-pg" data-alternatetype="radio" name="<?= e($soal->detailujian->id) ?>" value="<?= e(substr($soal->detailujian->pg_5, 0, 1)) ?>" id="soal<?= e($no) ?>-<?= e(substr($soal->detailujian->pg_5, 0 ,1)) ?>" data-pg_siswa="<?= e($soal->id) ?>" data-noSoal="<?= e($no) ?>" <?php if ($soal->jawaban == substr($soal->detailujian->pg_5, 0 ,1)): ?> checked <?php endif; ?>/>
                                                                    <label for="soal<?= e($no) ?>-<?= e(substr($soal->detailujian->pg_5, 0, 1)) ?>" class="answer-text" style="color: #000;">
                                                                        <span><?= e(substr($soal->detailujian->pg_5, 3, strlen($soal->detailujian->pg_5))) ?></span>
                                                                    </label>
                                                                </li>
                                                                 -->
                                                                <?php $__loopStack = $__loopStack ?? []; $__loopStack[] = (object)['iteration' => 0, 'index' => -1]; foreach (range(1, 4) as $i): $loop = $__loopStack[count($__loopStack) - 1]; $loop->iteration++; $loop->index++; ?>
                                                                    <?php
                                                                        $pg_value = "pg_{$i}";
                                                                        $pg_substr = substr($soal->detailujian->$pg_value, 3);
                                                                    ?>
                                                                    <li class="answer-number">
                                                                        <input type="radio" class="soal-pg" data-alternatetype="radio" name="<?= e($soal->detailujian->id) ?>" value="<?= e(substr($soal->detailujian->$pg_value, 0, 1)) ?>" id="soal<?= e($no) ?>-<?= e(substr($soal->detailujian->$pg_value, 0 ,1)) ?>" data-pg_siswa="<?= e($soal->id) ?>" data-noSoal="<?= e($no) ?>" <?php if ($soal->jawaban == substr($soal->detailujian->$pg_value, 0 ,1)): ?> checked <?php endif; ?>/>
                                                                        <label for="soal<?= e($no) ?>-<?= e(substr($soal->detailujian->$pg_value, 0, 1)) ?>" class="answer-text" style="color: #000;">
                                                                            <?= $pg_substr ?>
                                                                        </label>
                                                                    </li>
                                                                <?php endforeach; array_pop($__loopStack); $loop = !empty($__loopStack) ? $__loopStack[count($__loopStack) - 1] : null; ?>
                                                            </ol>
                                                        </div>

                                                    </div>
                                                </div>
    
                                            </div>


                                        <?php elseif ($soal->detailujian->tipe_soal == '11'): ?>
                                            <div class="question <?= e($soal_hidden) ?> question-<?= e($no) ?>" data-question="<?= e($no) ?>">
                                                <div class="widget-heading pl-2 pt-2" style="border-bottom: 1px solid #e0e6ed;">
                                                    <div class="">
                                                        <h6 class="" style="font-weight: bold">Soal No. <span
                                                                class="badge badge-primary no-soal" style="font-size: 1rem"><?= e($no) ?></span>
                                                            <span class="badge badge-primary ml-2">Soal Pilihan Ganda Multiple Choice</span>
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

                                                            <!-- <li class="answer-number">
                                                                    <input class="soal-checkbox soal-checkbox<?= e($soal->detailujian->id) ?>" type="checkbox" data-alternatetype="checkbox" name="<?= e($soal->detailujian->id) ?>" value="<?= e(substr($soal->detailujian->pg_1, 0, 1)) ?>" id="soal<?= e($no) ?>-<?= e(substr($soal->detailujian->pg_1, 0 ,1)) ?>" data-pg_siswa="<?= e($soal->id) ?>" data-noSoal="<?= e($no) ?>" <?php if (str_contains((string)($soal->jawaban ?? ''), substr($soal->detailujian->pg_1, 0 ,1))): ?> checked <?php endif; ?>/>
                                                                    <label for="soal<?= e($no) ?>-<?= e(substr($soal->detailujian->pg_1, 0, 1)) ?>" class="answer-text" style="color: #000;">
                                                                        <span><?= e(substr($soal->detailujian->pg_1, 3, strlen($soal->detailujian->pg_1))) ?></span>
                                                                    </label>
                                                                </li>
                                                                <li class="answer-number">
                                                                    <input class="soal-checkbox soal-checkbox<?= e($soal->detailujian->id) ?>" type="checkbox" data-alternatetype="checkbox" name="<?= e($soal->detailujian->id) ?>" value="<?= e(substr($soal->detailujian->pg_2, 0, 1)) ?>" id="soal<?= e($no) ?>-<?= e(substr($soal->detailujian->pg_2, 0 ,1)) ?>" data-pg_siswa="<?= e($soal->id) ?>" data-noSoal="<?= e($no) ?>" <?php if (str_contains((string)($soal->jawaban ?? ''), substr($soal->detailujian->pg_2, 0 ,1))): ?> checked <?php endif; ?>/>
                                                                    <label for="soal<?= e($no) ?>-<?= e(substr($soal->detailujian->pg_2, 0, 1)) ?>" class="answer-text" style="color: #000;">
                                                                        <span><?= e(substr($soal->detailujian->pg_2, 3, strlen($soal->detailujian->pg_2))) ?></span>
                                                                    </label>
                                                                </li>
                                                                <li class="answer-number">
                                                                    <input class="soal-checkbox soal-checkbox<?= e($soal->detailujian->id) ?>" type="checkbox" data-alternatetype="checkbox" name="<?= e($soal->detailujian->id) ?>" value="<?= e(substr($soal->detailujian->pg_3, 0, 1)) ?>" id="soal<?= e($no) ?>-<?= e(substr($soal->detailujian->pg_3, 0 ,1)) ?>" data-pg_siswa="<?= e($soal->id) ?>" data-noSoal="<?= e($no) ?>" <?php if (str_contains((string)($soal->jawaban ?? ''), substr($soal->detailujian->pg_3, 0 ,1))): ?> checked <?php endif; ?>/>
                                                                    <label for="soal<?= e($no) ?>-<?= e(substr($soal->detailujian->pg_3, 0, 1)) ?>" class="answer-text" style="color: #000;">
                                                                        <span><?= e(substr($soal->detailujian->pg_3, 3, strlen($soal->detailujian->pg_3))) ?></span>
                                                                    </label>
                                                                </li>
                                                                <li class="answer-number">
                                                                    <input class="soal-checkbox soal-checkbox<?= e($soal->detailujian->id) ?>" type="checkbox" data-alternatetype="checkbox" name="<?= e($soal->detailujian->id) ?>" value="<?= e(substr($soal->detailujian->pg_4, 0, 1)) ?>" id="soal<?= e($no) ?>-<?= e(substr($soal->detailujian->pg_4, 0 ,1)) ?>" data-pg_siswa="<?= e($soal->id) ?>" data-noSoal="<?= e($no) ?>" <?php if (str_contains((string)($soal->jawaban ?? ''), substr($soal->detailujian->pg_4, 0 ,1))): ?> checked <?php endif; ?>/>
                                                                    <label for="soal<?= e($no) ?>-<?= e(substr($soal->detailujian->pg_4, 0, 1)) ?>" class="answer-text" style="color: #000;">
                                                                        <span><?= e(substr($soal->detailujian->pg_4, 3, strlen($soal->detailujian->pg_4))) ?></span>
                                                                    </label>
                                                                </li>
                                                                <li class="answer-number">
                                                                    <input class="soal-checkbox soal-checkbox<?= e($soal->detailujian->id) ?>" type="checkbox" data-alternatetype="checkbox" name="<?= e($soal->detailujian->id) ?>" value="<?= e(substr($soal->detailujian->pg_5, 0, 1)) ?>" id="soal<?= e($no) ?>-<?= e(substr($soal->detailujian->pg_5, 0 ,1)) ?>" data-pg_siswa="<?= e($soal->id) ?>" data-noSoal="<?= e($no) ?>" <?php if (str_contains((string)($soal->jawaban ?? ''), substr($soal->detailujian->pg_5, 0 ,1))): ?> checked <?php endif; ?>/>
                                                                    <label for="soal<?= e($no) ?>-<?= e(substr($soal->detailujian->pg_5, 0, 1)) ?>" class="answer-text" style="color: #000;">
                                                                        <span><?= e(substr($soal->detailujian->pg_5, 3, strlen($soal->detailujian->pg_5))) ?></span>
                                                                    </label>
                                                                </li>
                                                                 -->
                                                                <?php $__loopStack = $__loopStack ?? []; $__loopStack[] = (object)['iteration' => 0, 'index' => -1]; foreach (range(1,4) as $i): $loop = $__loopStack[count($__loopStack) - 1]; $loop->iteration++; $loop->index++; ?>
                                                                    <?php
                                                                        $pg_value = "pg_{$i}";
                                                                        $pg_substr = substr($soal->detailujian->$pg_value, 3);
                                                                    ?>
                                                                    <li class="answer-number">
                                                                        <input class="soal-checkbox soal-checkbox<?= e($soal->detailujian->id) ?>" type="checkbox" data-alternatetype="checkbox" name="<?= e($soal->detailujian->id) ?>" value="<?= e(substr($soal->detailujian->$pg_value, 0, 1)) ?>" id="soal<?= e($no) ?>-<?= e(substr($soal->detailujian->$pg_value, 0 ,1)) ?>" data-pg_siswa="<?= e($soal->id) ?>" data-noSoal="<?= e($no) ?>" <?php if (str_contains((string)($soal->jawaban ?? ''), substr($soal->detailujian->$pg_value, 0 ,1))): ?> checked <?php endif; ?>/>
                                                                        <label for="soal<?= e($no) ?>-<?= e(substr($soal->detailujian->$pg_value, 0, 1)) ?>" class="answer-text" style="color: #000;">
                                                                            <?= $pg_substr ?>
                                                                        </label>
                                                                    </li>
                                                                <?php endforeach; array_pop($__loopStack); $loop = !empty($__loopStack) ? $__loopStack[count($__loopStack) - 1] : null; ?>
                                                            </ol>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        <?php elseif ($soal->detailujian->tipe_soal == '12'): ?>
                                            <div class="question <?= e($soal_hidden) ?> question-<?= e($no) ?>" data-question="<?= e($no) ?>">
                                                <div class="widget-heading pl-2 pt-2" style="border-bottom: 1px solid #e0e6ed;">
                                                    <div class="">
                                                        <h6 class="" style="font-weight: bold">Soal No. <span
                                                                class="badge badge-primary no-soal" style="font-size: 1rem"><?= e($no) ?></span>
                                                            <span class="badge badge-primary ml-2">Soal Pilihan Benar Salah</span>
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
                                                                <li class="answer-number" style="list-style-type: none;">
                                                                    <input type="radio" class='soal-benar_salah' data-alternatetype="radio" name="<?= e($soal->detailujian->id) ?>" value="<?= e(substr($soal->detailujian->pg_1, 0, 1)) ?>" id="soal<?= e($no) ?>-<?= e(substr($soal->detailujian->pg_1, 0 ,1)) ?>" data-pg_siswa="<?= e($soal->id) ?>" data-noSoal="<?= e($no) ?>" <?php if ($soal->jawaban == substr($soal->detailujian->pg_1, 0 ,1)): ?> checked <?php endif; ?>/>
                                                                    <label for="soal<?= e($no) ?>-<?= e(substr($soal->detailujian->pg_1, 0, 1)) ?>" class="answer-text" style="color: #000;">
                                                                        <span><?= e(substr($soal->detailujian->pg_1, 3, strlen($soal->detailujian->pg_1))) ?></span>
                                                                    </label>
                                                                </li>
                                                                <li class="answer-number" style="list-style-type: none;">
                                                                    <input type="radio" class='soal-benar_salah' data-alternatetype="radio" name="<?= e($soal->detailujian->id) ?>" value="<?= e(substr($soal->detailujian->pg_2, 0, 1)) ?>" id="soal<?= e($no) ?>-<?= e(substr($soal->detailujian->pg_2, 0 ,1)) ?>" data-pg_siswa="<?= e($soal->id) ?>" data-noSoal="<?= e($no) ?>" <?php if ($soal->jawaban == substr($soal->detailujian->pg_2, 0 ,1)): ?> checked <?php endif; ?>/>
                                                                    <label for="soal<?= e($no) ?>-<?= e(substr($soal->detailujian->pg_2, 0, 1)) ?>" class="answer-text" style="color: #000;">
                                                                        <span><?= e(substr($soal->detailujian->pg_2, 3, strlen($soal->detailujian->pg_2))) ?></span>
                                                                    </label>
                                                                </li>
                                                            </ol>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                        <?php elseif ($soal->detailujian->tipe_soal == '13'): ?>
                                            <?php
                                                $pg_1_soal = [];
                                                $pg_1_answer = [];
                                                $pg_1_random = [];
                                                $jawaban_siswa = [];
                                                $jawaban_siswa2 = [];
                                                $pg_1_lines = explode("\n", trim($soal->detailujian->pg_1));

                                                foreach ($pg_1_lines as $line) {
                                                    if(trim($line) == '') continue;

                                                    $parts = explode("", $line);
                                                    $pg_1_soal[substr($parts[0], 0, 1)] = substr($parts[0], 3);
                                                    $pg_1_answer[substr($parts[1], 0, 1)] = substr($parts[1], 3);
                                                    $pg_1_random[] = substr($parts[1], 0, 1);
                                                }

                                                $pg_2_lines = explode("\n", trim($soal->detailujian->pg_2));
                                                $pg_pengecoh = [];

                                                foreach ($pg_2_lines as $line) {
                                                    if(trim($line) == '') continue;

                                                    $pg_1_answer[substr($line, 0, 1)] = substr($line, 3);
                                                    $pg_1_random[] = substr($line[0], 0, 1);
                                                }

                                                shuffle($pg_1_random);
                                                // print_r($pg_1_random);

                                                $jawabanInit = "";
                                                if(!empty($soal->jawaban)){
                                                    $j = 1;
                                                    for ($i = 0; $i < strlen((string)($soal->jawaban ?? ''))-1; $i+=2){
                                                        $jawaban_siswa[substr($soal->jawaban,$i,1)] = $j;
                                                        $jawaban_siswa2[substr($soal->jawaban,$i+1,1)] = $j;
                                                        $jawabanInit .= Str::random(5, 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789') . substr($soal->jawaban,$i,1) . Str::random(4, 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789');
                                                        $jawabanInit .= '|'.Str::random(5, 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789') . substr($soal->jawaban,$i+1,1) . Str::random(4, 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789').';';
                                                        $j++;
                                                    }
                                                }
                                            ?>
                                            <input type="hidden" id="jawaban_<?= e($soal->detailujian->id) ?>" value="<?= e($jawabanInit) ?>" hidden>
                                            <div class="question <?= e($soal_hidden) ?> question-<?= e($no) ?>" data-question="<?= e($no) ?>">
                                                <div class="widget-heading pl-2 pt-2" style="border-bottom: 1px solid #e0e6ed;">
                                                    <div class="">
                                                        <h6 class="" style="font-weight: bold">Soal No. <span
                                                                class="badge badge-primary no-soal" style="font-size: 1rem"><?= e($no) ?></span>
                                                            <span class="badge badge-primary ml-2">Soal Mencocokan Pernyataan</span>
                                                            <span class="badge badge-primary ml-2"><?= e($soal->detailujian->bobot) ?> soal</span>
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

                                                            <div class="row">
                                                                <div class="col-lg-6 mb-1" style="align-content: center">
                                                                    <?php $i = 1; ?>
                                                                    <?php $__loopStack = $__loopStack ?? []; $__loopStack[] = (object)['iteration' => 0, 'index' => -1]; foreach ($pg_1_soal as $key => $pg_1): $loop = $__loopStack[count($__loopStack) - 1]; $loop->iteration++; $loop->index++; ?>
                                                                        <div class="row">
                                                                            <div class="col-lg-12 mb-1">
                                                                                <div class="form-control soal-pernyataan <?= e(!empty($soal->jawaban) && isset($jawaban_siswa[$key]) ? "pernyataan".$jawaban_siswa[$key] . " pernyataan-dijawab" : "") ?>" style="cursor: pointer; text-align: right" data-id="<?= e($soal->detailujian->id) ?>" data-pg_siswa="<?= e($soal->id) ?>">
                                                                                    <label class="text-black" style="cursor: pointer;"><?= e($pg_1_soal[$key]) ?></label>
                                                                                    <input type="radio" class="soal-kiri soal-kiri-<?= e($soal->detailujian->id) ?>" name="kiri<?= e($soal->detailujian->id) ?>" required value="<?= e(Str::random(5, 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789') . $key . Str::random(4, 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789')) ?>" id="kiri<?= e($soal->detailujian->id) ?><?= e($key) ?>" <?= e(!empty($soal->jawaban) && isset($jawaban_siswa[$key]) ? "disabled" : "") ?>>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    <?php $i ++; ?>
                                                                    <?php endforeach; array_pop($__loopStack); $loop = !empty($__loopStack) ? $__loopStack[count($__loopStack) - 1] : null; ?>
                                                                </div>
                                                                <div class="col-lg-6 mb-1">
                                                                    <?php $i = 1; ?>
                                                                    <?php $__loopStack = $__loopStack ?? []; $__loopStack[] = (object)['iteration' => 0, 'index' => -1]; foreach ($pg_1_random as $key => $pg_1): $loop = $__loopStack[count($__loopStack) - 1]; $loop->iteration++; $loop->index++; ?>
                                                                        <div class="row">
                                                                            <div class="col-lg-12 mb-1">
                                                                                <div class="form-control soal-pernyataan <?= e(!empty($soal->jawaban) && isset($jawaban_siswa2[$pg_1]) ? "pernyataan".$jawaban_siswa2[$pg_1] . " pernyataan-dijawab" : "") ?>" style="cursor: pointer;" data-id="<?= e($soal->detailujian->id) ?>" data-pg_siswa="<?= e($soal->id) ?>">
                                                                                    <input type="radio" class="soal-kanan soal-kanan-<?= e($soal->detailujian->id) ?>" name="kanan<?= e($soal->detailujian->id) ?>" required value="<?= e(Str::random(5, 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789') . $pg_1 . Str::random(4, 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789')) ?>" id="kanan<?= e($soal->detailujian->id) ?><?= e($pg_1) ?>" <?= e(!empty($soal->jawaban) && isset($jawaban_siswa2[$pg_1]) ? "disabled" : "") ?>>
                                                                                    <label class="text-black" style="cursor: pointer;"><?= e($pg_1_answer[$pg_1]) ?></label>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    <?php $i ++; ?>
                                                                    <?php endforeach; array_pop($__loopStack); $loop = !empty($__loopStack) ? $__loopStack[count($__loopStack) - 1] : null; ?>
                                                                </div>
                                                            </div>

                                                            <div class="row">
                                                                <div class="col-lg-12 d-flex justify-content-center mt-2">
                                                                    <button type="button" class="btn btn-warning reset-soal" data-id="<?= e($soal->detailujian->id) ?>" data-pg_siswa="<?= e($soal->id) ?>">Reset</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>

                                        <?php elseif ($soal->detailujian->tipe_soal == '15'): ?>
                                            <div class="question <?= $soal_hidden ?> question-<?= e($no) ?>"
                                                data-question="<?= e($no) ?>">
                                                <div class="widget-heading pl-2 pt-2" style="border-bottom: 1px solid #e0e6ed;">
                                                    <div class="">
                                                        <h6 class="" style="font-weight: bold">Soal No. <span
                                                                class="badge badge-primary no-soal"><?= e($no) ?></span>
                                                            <span class="badge badge-primary ml-2">Soal Essai</span>
                                                            <span class="badge badge-secondary ml-2">Bobot: <?= e($soal->detailujian->bobot ?: 10) ?></span>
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
                                                        <div class="form-group mb-1">
                                                            <label style="font-weight:600; color:#334155;">Jawaban Essai Kamu:</label>
                                                            <textarea class="form-control soal-campuran-essay" name="<?= e($soal->detailujian->id) ?>" data-pg_siswa="<?= e($soal->id) ?>" rows="6" placeholder="Tulis jawaban essai kamu di sini..."><?= e($soal->jawaban ?? '') ?></textarea>
                                                            <small class="text-muted d-block mt-1">Jawaban tersimpan otomatis saat selesai mengetik atau berpindah soal.</small>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        <?php endif; ?>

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
                                    
                                        <?php if ($soal->detailujian->tipe_soal == '1'): ?>
                                            <div class="question <?= $soal_hidden ?> question-<?= e($no) ?>"
                                                data-question="<?= e($no) ?>">
                                                <div class="widget-heading pl-2 pt-2" style="border-bottom: 1px solid #e0e6ed;">
                                                    <div class="">
                                                        <h6 class="" style="font-weight: bold">Soal No. <span
                                                                class="badge badge-primary no-soal"><?= e($no) ?></span>
                                                            <span class="badge badge-primary ml-2">Soal Pilihan Ganda</span>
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
                                                            <!-- <li class="answer-number">
                                                                    <label
                                                                        for="answer-<?= e($soal->detailujian->id) ?>-<?= e(substr($soal->detailujian->pg_1, 0, 1)) ?>"
                                                                        class="answer-text" style="color: #000;">
                                                                        <span></span><?= e(substr($soal->detailujian->pg_1, 3, strlen($soal->detailujian->pg_1))) ?>
                                                                    </label>
                                                                </li>
                                                                <li class="answer-number">
                                                                    <label
                                                                        for="answer-<?= e($soal->detailujian->id) ?>-<?= e(substr($soal->detailujian->pg_2, 0, 1)) ?>"
                                                                        class="answer-text" style="color: #000;">
                                                                        <span></span><?= e(substr($soal->detailujian->pg_2, 3, strlen($soal->detailujian->pg_2))) ?>
                                                                    </label>
                                                                </li>
                                                                <li class="answer-number">
                                                                    <label
                                                                        for="answer-<?= e($soal->detailujian->id) ?>-<?= e(substr($soal->detailujian->pg_3, 0, 1)) ?>"
                                                                        class="answer-text" style="color: #000;">
                                                                        <span></span><?= e(substr($soal->detailujian->pg_3, 3, strlen($soal->detailujian->pg_3))) ?>
                                                                    </label>
                                                                </li>
                                                                <li class="answer-number">
                                                                    <label
                                                                        for="answer-<?= e($soal->detailujian->id) ?>-<?= e(substr($soal->detailujian->pg_4, 0, 1)) ?>"
                                                                        class="answer-text" style="color: #000;">
                                                                        <span></span><?= e(substr($soal->detailujian->pg_4, 3, strlen($soal->detailujian->pg_4))) ?>
                                                                    </label>
                                                                </li>
                                                                <li class="answer-number">
                                                                    <label
                                                                        for="answer-<?= e($soal->detailujian->id) ?>-<?= e(substr($soal->detailujian->pg_5, 0, 1)) ?>"
                                                                        class="answer-text" style="color: #000;">
                                                                        <span></span><?= e(substr($soal->detailujian->pg_5, 3, strlen($soal->detailujian->pg_5))) ?>
                                                                    </label>
                                                                </li> -->
                                                                <?php $__loopStack = $__loopStack ?? []; $__loopStack[] = (object)['iteration' => 0, 'index' => -1]; foreach (range(1, 4) as $i): $loop = $__loopStack[count($__loopStack) - 1]; $loop->iteration++; $loop->index++; ?>
                                                                    <?php
                                                                        $pg = 'pg_' . $i;
                                                                        $text = substr($soal->detailujian->$pg, 3, strlen($soal->detailujian->$pg));
                                                                    ?>
                                                                    <li class="answer-number">
                                                                        <label
                                                                            for="answer-<?= e($soal->detailujian->id) ?>-<?= e(substr($soal->detailujian->$pg, 0, 1)) ?>"
                                                                            class="answer-text" style="color: #000;">
                                                                            <?php if (str_contains($text, 'https') || str_contains($text, '.jpg') || str_contains($text, '.png')): ?>
                                                                                <img src="<?= e($text) ?>" height="200px" alt="Image">
                                                                            <?php else: ?>
                                                                                <span></span><?= e($text) ?>
                                                                            <?php endif; ?>
                                                                        </label>
                                                                    </li>
                                                                <?php endforeach; array_pop($__loopStack); $loop = !empty($__loopStack) ? $__loopStack[count($__loopStack) - 1] : null; ?>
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

                                        <?php elseif ($soal->detailujian->tipe_soal == '11'): ?>
                                            <div class="question <?= $soal_hidden ?> question-<?= e($no) ?>"
                                                data-question="<?= e($no) ?>">
                                                <div class="widget-heading pl-2 pt-2" style="border-bottom: 1px solid #e0e6ed;">
                                                    <div class="">
                                                        <h6 class="" style="font-weight: bold">Soal No. <span
                                                                class="badge badge-primary no-soal"><?= e($no) ?></span>
                                                            <span class="badge badge-primary ml-2">Soal Pilihan Ganda Multiple Choice</span>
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
                                                            <!-- <li class="answer-number">
                                                                    <label
                                                                        for="answer-<?= e($soal->detailujian->id) ?>-<?= e(substr($soal->detailujian->pg_1, 0, 1)) ?>"
                                                                        class="answer-text" style="color: #000;">
                                                                        <span></span><?= e(substr($soal->detailujian->pg_1, 3, strlen($soal->detailujian->pg_1))) ?>
                                                                    </label>
                                                                </li>
                                                                <li class="answer-number">
                                                                    <label
                                                                        for="answer-<?= e($soal->detailujian->id) ?>-<?= e(substr($soal->detailujian->pg_2, 0, 1)) ?>"
                                                                        class="answer-text" style="color: #000;">
                                                                        <span></span><?= e(substr($soal->detailujian->pg_2, 3, strlen($soal->detailujian->pg_2))) ?>
                                                                    </label>
                                                                </li>
                                                                <li class="answer-number">
                                                                    <label
                                                                        for="answer-<?= e($soal->detailujian->id) ?>-<?= e(substr($soal->detailujian->pg_3, 0, 1)) ?>"
                                                                        class="answer-text" style="color: #000;">
                                                                        <span></span><?= e(substr($soal->detailujian->pg_3, 3, strlen($soal->detailujian->pg_3))) ?>
                                                                    </label>
                                                                </li>
                                                                <li class="answer-number">
                                                                    <label
                                                                        for="answer-<?= e($soal->detailujian->id) ?>-<?= e(substr($soal->detailujian->pg_4, 0, 1)) ?>"
                                                                        class="answer-text" style="color: #000;">
                                                                        <span></span><?= e(substr($soal->detailujian->pg_4, 3, strlen($soal->detailujian->pg_4))) ?>
                                                                    </label>
                                                                </li>
                                                                <li class="answer-number">
                                                                    <label
                                                                        for="answer-<?= e($soal->detailujian->id) ?>-<?= e(substr($soal->detailujian->pg_5, 0, 1)) ?>"
                                                                        class="answer-text" style="color: #000;">
                                                                        <span></span><?= e(substr($soal->detailujian->pg_5, 3, strlen($soal->detailujian->pg_5))) ?>
                                                                    </label>
                                                                </li> -->
                                                                <?php $__loopStack = $__loopStack ?? []; $__loopStack[] = (object)['iteration' => 0, 'index' => -1]; foreach (range(1, 4) as $i): $loop = $__loopStack[count($__loopStack) - 1]; $loop->iteration++; $loop->index++; ?>
                                                                    <?php
                                                                        $pg = 'pg_' . $i;
                                                                        $text = substr($soal->detailujian->$pg, 3, strlen($soal->detailujian->$pg));
                                                                    ?>
                                                                    <li class="answer-number">
                                                                        <label
                                                                            for="answer-<?= e($soal->detailujian->id) ?>-<?= e(substr($soal->detailujian->$pg, 0, 1)) ?>"
                                                                            class="answer-text" style="color: #000;">
                                                                            <?php if (str_contains($text, 'https') || str_contains($text, '.jpg') || str_contains($text, '.png')): ?>
                                                                                <img src="<?= e($text) ?>" height="200px" alt="Image">
                                                                            <?php else: ?>
                                                                                <span></span><?= e($text) ?>
                                                                            <?php endif; ?>
                                                                        </label>
                                                                    </li>
                                                                <?php endforeach; array_pop($__loopStack); $loop = !empty($__loopStack) ? $__loopStack[count($__loopStack) - 1] : null; ?>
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

                                        <?php elseif ($soal->detailujian->tipe_soal == '12'): ?>
                                            <div class="question <?= $soal_hidden ?> question-<?= e($no) ?>"
                                                data-question="<?= e($no) ?>">
                                                <div class="widget-heading pl-2 pt-2" style="border-bottom: 1px solid #e0e6ed;">
                                                    <div class="">
                                                        <h6 class="" style="font-weight: bold">Soal No. <span
                                                                class="badge badge-primary no-soal"><?= e($no) ?></span>
                                                            <span class="badge badge-primary ml-2">Soal Benar Salah</span>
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
                                                                <li class="answer-number" style="list-style-type: none;">
                                                                    <input type="radio" id="answer-<?= e($soal->detailujian->id) ?>-<?= e(substr($soal->detailujian->pg_1, 0, 1)) ?>" name="answer[<?= e($soal->detailujian->id) ?>]" value="<?= e(substr($soal->detailujian->pg_1, 0, 1)) ?>" <?= e($soal->detailujian->jawaban == substr($soal->detailujian->pg_1, 0, 1) ? 'checked' : '') ?> disabled>
                                                                    <label
                                                                        for="answer-<?= e($soal->detailujian->id) ?>-<?= e(substr($soal->detailujian->pg_1, 0, 1)) ?>"
                                                                        class="answer-text" style="color: #000;">
                                                                        <span></span><?= e(substr($soal->detailujian->pg_1, 3, strlen($soal->detailujian->pg_1))) ?>
                                                                    </label>
                                                                </li>
                                                                <li class="answer-number" style="list-style-type: none;">
                                                                    <input type="radio" id="answer-<?= e($soal->detailujian->id) ?>-<?= e(substr($soal->detailujian->pg_1, 0, 1)) ?>" name="answer[<?= e($soal->detailujian->id) ?>]" value="<?= e(substr($soal->detailujian->pg_1, 0, 1)) ?>" <?= e($soal->detailujian->jawaban == substr($soal->detailujian->pg_2, 0, 1) ? 'checked' : '') ?> disabled>
                                                                    <label
                                                                        for="answer-<?= e($soal->detailujian->id) ?>-<?= e(substr($soal->detailujian->pg_2, 0, 1)) ?>"
                                                                        class="answer-text" style="color: #000;">
                                                                        <span></span><?= e(substr($soal->detailujian->pg_2, 3, strlen($soal->detailujian->pg_2))) ?>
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

                                        <?php elseif ($soal->detailujian->tipe_soal == '13'): ?>
                                            <?php
                                                $pg_1_soal = [];
                                                $pg_1_answer = [];
                                                $pg_1_random = [];
                                                $jawaban_siswa = [];
                                                $jawaban_siswa2 = [];
                                                $jawaban_siswa3 = [];
                                                $pg_1_lines = explode("\n", trim($soal->detailujian->pg_1));

                                                foreach ($pg_1_lines as $line) {
                                                    if(trim($line) == '') continue;

                                                    $parts = explode("", $line);
                                                    $pg_1_soal[substr($parts[0], 0, 1)] = substr($parts[0], 3);
                                                    $pg_1_answer[substr($parts[1], 0, 1)] = substr($parts[1], 3);
                                                    $pg_1_random[] = substr($parts[1], 0, 1);
                                                }

                                                $pg_2_lines = explode("\n", trim($soal->detailujian->pg_2));
                                                $pg_pengecoh = [];

                                                foreach ($pg_2_lines as $line) {
                                                    if(trim($line) == '') continue;

                                                    $pg_1_answer[substr($line, 0, 1)] = substr($line, 3);
                                                    $pg_1_random[] = substr($line[0], 0, 1);
                                                }

                                                shuffle($pg_1_random);
                                                // print_r($pg_1_random);

                                                $jawabanInit = "";
                                                if(!empty($soal->jawaban)){
                                                    $j = 1;
                                                    for ($i = 0; $i < strlen((string)($soal->jawaban ?? ''))-1; $i+=2){
                                                        $jawaban_siswa[substr($soal->jawaban,$i,1)] = $j;
                                                        $jawaban_siswa2[substr($soal->jawaban,$i+1,1)] = $j;
                                                        $jawaban_siswa3[substr($soal->jawaban,$i,1)] = substr($soal->jawaban,$i+1,1);
                                                        $jawabanInit .= Str::random(5, 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789') . substr($soal->jawaban,$i,1) . Str::random(4, 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789');
                                                        $jawabanInit .= '|'.Str::random(5, 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789') . substr($soal->jawaban,$i+1,1) . Str::random(4, 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789').';';
                                                        $j++;
                                                    }
                                                }
                                            ?>
                                            <input type="hidden" id="jawaban_<?= e($soal->detailujian->id) ?>" value="<?= e($jawabanInit) ?>" hidden>
                                            <div class="question <?= e($soal_hidden) ?> question-<?= e($no) ?>" data-question="<?= e($no) ?>">
                                                <div class="widget-heading pl-2 pt-2" style="border-bottom: 1px solid #e0e6ed;">
                                                    <div class="">
                                                        <h6 class="" style="font-weight: bold">Soal No. <span
                                                                class="badge badge-primary no-soal" style="font-size: 1rem"><?= e($no) ?></span>
                                                            <span class="badge badge-primary ml-2">Soal Mencocokan Pernyataan</span>
                                                            <span class="badge badge-primary ml-2"><?= e($soal->detailujian->bobot) ?> soal</span>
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

                                                            <div class="row">
                                                                <div class="col-lg-6 mb-1" style="align-content: center">
                                                                    <?php $i = 1; ?>
                                                                    <?php $__loopStack = $__loopStack ?? []; $__loopStack[] = (object)['iteration' => 0, 'index' => -1]; foreach ($pg_1_soal as $key => $pg_1): $loop = $__loopStack[count($__loopStack) - 1]; $loop->iteration++; $loop->index++; ?>
                                                                        <div class="row">
                                                                            <div class="col-lg-12 mb-1">
                                                                                <div class="form-control soal-pernyataan <?= e(!empty($soal->jawaban) && isset($jawaban_siswa[$key]) ? "pernyataan".$jawaban_siswa[$key] . " pernyataan-dijawab" : "") ?>" style="cursor: pointer; text-align: right" data-id="<?= e($soal->detailujian->id) ?>" data-pg_siswa="<?= e($soal->id) ?>">
                                                                                    <label class="text-black" style="cursor: pointer;"><?= e($pg_1_soal[$key]) ?></label>
                                                                                    <input type="radio" class="soal-kiri soal-kiri-<?= e($soal->detailujian->id) ?>" name="kiri<?= e($soal->detailujian->id) ?>" required value="<?= e(Str::random(5, 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789') . $key . Str::random(4, 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789')) ?>" id="kiri<?= e($soal->detailujian->id) ?><?= e($key) ?>" disabled>
                                                                                    <i class="fa fa-check-circle text-success <?= e(!empty($soal->jawaban) && $key == ($jawaban_siswa3[$key] ?? '') ? '' : 'd-none') ?>"></i>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    <?php $i ++; ?>
                                                                    <?php endforeach; array_pop($__loopStack); $loop = !empty($__loopStack) ? $__loopStack[count($__loopStack) - 1] : null; ?>
                                                                </div>
                                                                <div class="col-lg-6 mb-1">
                                                                    <?php $i = 1; ?>
                                                                    <?php $__loopStack = $__loopStack ?? []; $__loopStack[] = (object)['iteration' => 0, 'index' => -1]; foreach ($pg_1_random as $key => $pg_1): $loop = $__loopStack[count($__loopStack) - 1]; $loop->iteration++; $loop->index++; ?>
                                                                        <div class="row">
                                                                            <div class="col-lg-12 mb-1">
                                                                                <div class="form-control soal-pernyataan <?= e(!empty($soal->jawaban) && isset($jawaban_siswa2[$pg_1]) ? "pernyataan".$jawaban_siswa2[$pg_1] . " pernyataan-dijawab" : "") ?>" style="cursor: pointer;" data-id="<?= e($soal->detailujian->id) ?>" data-pg_siswa="<?= e($soal->id) ?>">
                                                                                    <input type="radio" class="soal-kanan soal-kanan-<?= e($soal->detailujian->id) ?>" name="kanan<?= e($soal->detailujian->id) ?>" required value="<?= e(Str::random(5, 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789') . $pg_1 . Str::random(4, 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789')) ?>" id="kanan<?= e($soal->detailujian->id) ?><?= e($pg_1) ?>" disabled>
                                                                                    <label class="text-black" style="cursor: pointer;"><?= e($pg_1_answer[$pg_1]) ?></label>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    <?php $i ++; ?>
                                                                    <?php endforeach; array_pop($__loopStack); $loop = !empty($__loopStack) ? $__loopStack[count($__loopStack) - 1] : null; ?>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="mt-2" style="font-weight: bold;">
                                                            Jawaban Kamu : 
                                                            <?php 
                                                                $_cekDijawab = strlen((string)($soal->jawaban ?? '')) / 2; 
                                                                $_tidakDijawab =  $soal->detailujian->bobot - $_cekDijawab;
                                                                $_salah = $_cekDijawab - $soal->benar;
                                                            ?>
                                                            <?php if ($soal->jawaban === null): ?> tidak dijawab <?php endif; ?> 
                                                            <?php if ($soal->benar >= 1): ?> <span class="badge badge-success ml-1"><?= e($soal->benar) ?> benar</span> <?php endif; ?> 
                                                            <?php if ($_salah >= 1): ?> <span class="badge badge-danger ml-1"><?= e($_salah) ?> salah</span> <?php endif; ?>
                                                            <?php if ($_tidakDijawab >= 1): ?> <span class="badge btn-white ml-1"><?= e($_tidakDijawab) ?> tidak dijawab</span> <?php endif; ?>
                                                            <?php if ($soal->ragu == '1'): ?> <span class="badge badge-warning">Ragu - Ragu</span> <?php endif; ?>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>

                                        <?php elseif ($soal->detailujian->tipe_soal == '15'): ?>
                                            <div class="question <?= $soal_hidden ?> question-<?= e($no) ?>"
                                                data-question="<?= e($no) ?>">
                                                <div class="widget-heading pl-2 pt-2" style="border-bottom: 1px solid #e0e6ed;">
                                                    <div class="">
                                                        <h6 class="" style="font-weight: bold">Soal No. <span
                                                                class="badge badge-primary no-soal"><?= e($no) ?></span>
                                                            <span class="badge badge-primary ml-2">Soal Essai</span>
                                                            <span class="badge badge-secondary ml-2">Bobot: <?= e($soal->detailujian->bobot ?: 10) ?></span>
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
                                                        <div class="p-3 rounded mb-2" style="background:#f8fafc; border:1px solid #e2e8f0;">
                                                            <small class="text-muted d-block mb-1" style="font-weight:600;">Jawaban Kamu:</small>
                                                            <?php if (trim((string) ($soal->jawaban ?? '')) !== ''): ?>
                                                                <div style="white-space: pre-wrap; color:#1e293b;"><?= e($soal->jawaban) ?></div>
                                                            <?php else: ?>
                                                                <span class="text-muted font-italic">Tidak dijawab</span>
                                                            <?php endif; ?>
                                                        </div>
                                                        <div class="mt-2" style="font-weight: bold;">
                                                            Nilai Essai :
                                                            <?php if ($soal->nilai_essay !== null): ?>
                                                                <span class="badge badge-primary ml-1"><?= e($soal->nilai_essay) ?> / <?= e($soal->detailujian->bobot ?: 10) ?></span>
                                                            <?php else: ?>
                                                                <span class="badge badge-secondary ml-1">Belum dinilai</span>
                                                            <?php endif; ?>
                                                            <?php if ($soal->ragu == '1'): ?> <span class="badge badge-warning ml-1">Ragu - Ragu</span> <?php endif; ?>
                                                        </div>
                                                        <?php if (!empty($soal->catatan_ai)): ?>
                                                            <div class="mt-2 p-2 rounded" style="background:#f1f5f9; border:1px solid #cbd5e1; font-size:13px; color:#334155;">
                                                                <strong>Catatan Penilaian:</strong> <?= e($soal->catatan_ai) ?>
                                                            </div>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </div>

                                        <?php endif; ?>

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
                                    $skor = hitung_skor_campuran($ujian, $pg_siswa);
                                ?>
                                <div class="widget-footer pl-2 py-2 mt-3" style="border-top: 1px solid #e0e6ed; font-weight: bold;">
                                    Hasil Ujian
                                    <div class="table-responsive" style="overflow-x: scroll;">
                                        <table class="text-nowrap">
                                            <tr>
                                                <th>
                                                    Benar : <span class="badge badge-success mr-1 mt-1"><?= e($skor['benar']) ?></span>
                                                    | Salah : <span class="badge badge-danger mr-1 mt-1"><?= e($skor['salah']) ?></span>
                                                    | Tidak Dijawab : <span class="badge btn-white mt-1"><?= e($skor['tidak_dijawab']) ?></span>
                                                    <?php if ($skor['has_essay']): ?>
                                                        | Skor Essai : <span class="badge badge-secondary mr-1 mt-1"><?= e($skor['skor_essay']) ?> / <?= e($skor['bobot_essay']) ?></span>
                                                        <?php if ($skor['essay_belum_dinilai'] > 0): ?>
                                                            <small class="text-muted font-weight-normal">(<?= e($skor['essay_belum_dinilai']) ?> essai menunggu penilaian)</small>
                                                        <?php endif; ?>
                                                    <?php endif; ?>
                                                    | Nilai : <span class="badge badge-primary"><?= e($skor['nilai']) ?> / 100</span>
                                                </th>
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
    <?php $this->includeView('error.ew-s-p-c'); ?>

    

<script>

   // var kode = document.getElementById("kode").value;

    function detectViewport() {
        const width = window.innerWidth;
        const height = window.innerHeight;

        console.log("Lebar layar: " + width + "px");
        console.log("Tinggi layar: " + height + "px");

        // Deteksi kemungkinan split screen (layar dibelah)
        if (width < 300 || height < 400) {
            console.log("⚠️ Kemungkinan mode split screen aktif.");
            alert("⚠️ Kemungkinan mode split screen aktif.Terindikasi kecurangan");
            document.body.classList.add('split-screen');
           // sendDeactivationRequest(kode);
        } else {
            document.body.classList.remove('split-screen');
        }
    }

    // Deteksi saat pertama dimuat
    document.addEventListener('DOMContentLoaded', detectViewport);

    // Deteksi saat layar diubah
    window.addEventListener('resize', detectViewport);
</script>

<?php $this->endSection(); ?>
