<?php $this->extend('template.main'); ?>
<?php $this->section('content'); ?>
    <?php $this->includeView('template.navbar.guru'); ?>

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
                                                    <?php if ($soal->tipe_soal == '1'): ?>
                                                        <div class="question <?= $soal_hidden ?> question-<?= e($no) ?>"
                                                            data-question="<?= e($no) ?>">
                                                            <div class="widget-heading pl-2 pt-2" style="border-bottom:1px solid #e0e6ed; display:flex; justify-content:space-between; align-items:center;">
                                                                <h6 style="font-weight:bold; margin:0;">Soal No. <span class="badge badge-primary no-soal"><?= e($no) ?></span> <span class="badge badge-primary ml-2">Pilihan Ganda</span></h6>
                                                                <button type="button" class="btn btn-warning btn-sm btn-edit-pg"
                                                                    data-id="<?= e($soal->id) ?>"
                                                                    data-soal="<?= e(htmlspecialchars(strip_tags($soal->soal))) ?>"
                                                                    data-pg1="<?= e(substr($soal->pg_1, 3)) ?>"
                                                                    data-pg2="<?= e(substr($soal->pg_2, 3)) ?>"
                                                                    data-pg3="<?= e(substr($soal->pg_3, 3)) ?>"
                                                                    data-pg4="<?= e(substr($soal->pg_4, 3)) ?>"
                                                                    data-pg5="<?= e(substr($soal->pg_5, 3)) ?>"
                                                                    data-jawaban="<?= e($soal->jawaban) ?>">✏️ Edit</button>
                                                            </div>

                                                            <div class="widget p-3 mt-3">
                                                                <div class="widget-heading" style="border-bottom: 1px solid #e0e6ed;">
                                                                    <h6 class="question-title color-green" style="word-wrap: break-word">
                                                                        <?= $soal->soal ?>
                                                                    </h6>
                                                                </div>
                                                                <div class="widget-content mt-3">
                                                                    <div class="alert alert-danger hidden"></div>
                                                                    <div class="green-radio color-green">
                                                                        <ol type="A" style="color: #000; margin-left: -20px;">
                                                                            <!-- <li class="answer-number">
                                                                                <label
                                                                                    for="answer-<?= e($soal->id) ?>-<?= e(substr($soal->pg_1, 0, 1)) ?>"
                                                                                    class="answer-text" style="color: #000;">
                                                                                    <span></span><?= e(substr($soal->pg_1, 3, strlen($soal->pg_1))) ?>
                                                                                </label>
                                                                            </li>
                                                                            <li class="answer-number">
                                                                                <label
                                                                                    for="answer-<?= e($soal->id) ?>-<?= e(substr($soal->pg_2, 0, 1)) ?>"
                                                                                    class="answer-text" style="color: #000;">
                                                                                    <span></span><?= e(substr($soal->pg_2, 3, strlen($soal->pg_2))) ?>
                                                                                </label>
                                                                            </li>
                                                                            <li class="answer-number">
                                                                                <label
                                                                                    for="answer-<?= e($soal->id) ?>-<?= e(substr($soal->pg_3, 0, 1)) ?>"
                                                                                    class="answer-text" style="color: #000;">
                                                                                    <span></span><?= e(substr($soal->pg_3, 3, strlen($soal->pg_3))) ?>
                                                                                </label>
                                                                            </li>
                                                                            <li class="answer-number">
                                                                                <label
                                                                                    for="answer-<?= e($soal->id) ?>-<?= e(substr($soal->pg_4, 0, 1)) ?>"
                                                                                    class="answer-text" style="color: #000;">
                                                                                    <span></span><?= e(substr($soal->pg_4, 3, strlen($soal->pg_4))) ?>
                                                                                </label>
                                                                            </li>
                                                                            <li class="answer-number">
                                                                                <label
                                                                                    for="answer-<?= e($soal->id) ?>-<?= e(substr($soal->pg_5, 0, 1)) ?>"
                                                                                    class="answer-text" style="color: #000;">
                                                                                    <span></span><?= e(substr($soal->pg_5, 3, strlen($soal->pg_5))) ?>
                                                                                </label>
                                                                            </li> -->
                                                                            <?php $__loopStack = $__loopStack ?? []; $__loopStack[] = (object)['iteration' => 0, 'index' => -1]; foreach (range(1, 4) as $i): $loop = $__loopStack[count($__loopStack) - 1]; $loop->iteration++; $loop->index++; ?>
                                                                                <?php
                                                                                    $pg_var = 'pg_' . $i;
                                                                                    $pg_val = $soal->$pg_var;
                                                                                ?>
                                                                                <li class="answer-number">
                                                                                    <label
                                                                                        for="answer-<?= e($soal->id) ?>-<?= e(substr($pg_val, 0, 1)) ?>"
                                                                                        class="answer-text" style="color: #000;">
                                                                                        <?php if (str_contains($pg_val, '.jpg') || str_contains($pg_val, '.png') || str_contains($pg_val, 'https')): ?>
                                                                                            <img src="<?= e(substr($pg_val, 3)) ?>" alt="Image Option" style="height: 200px" />
                                                                                        <?php else: ?>
                                                                                            <span></span><?= e(substr($pg_val, 3, strlen($pg_val))) ?>
                                                                                        <?php endif; ?>
                                                                                    </label>
                                                                                </li>
                                                                            <?php endforeach; array_pop($__loopStack); $loop = !empty($__loopStack) ? $__loopStack[count($__loopStack) - 1] : null; ?>
                                                                        </ol>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                        </div>

                                                    <?php elseif ($soal->tipe_soal == '11'): ?>
                                                        <div class="question <?= $soal_hidden ?> question-<?= e($no) ?>"
                                                            data-question="<?= e($no) ?>">
                                                            <div class="widget-heading pl-2 pt-2" style="border-bottom:1px solid #e0e6ed; display:flex; justify-content:space-between; align-items:center;">
                                                                <h6 style="font-weight:bold; margin:0;">Soal No. <span class="badge badge-primary no-soal"><?= e($no) ?></span> <span class="badge badge-primary ml-2">Multiple Choice</span></h6>
                                                                <button type="button" class="btn btn-warning btn-sm btn-edit-pg"
                                                                    data-id="<?= e($soal->id) ?>"
                                                                    data-soal="<?= e(htmlspecialchars(strip_tags($soal->soal))) ?>"
                                                                    data-pg1="<?= e(substr($soal->pg_1, 3)) ?>"
                                                                    data-pg2="<?= e(substr($soal->pg_2, 3)) ?>"
                                                                    data-pg3="<?= e(substr($soal->pg_3, 3)) ?>"
                                                                    data-pg4="<?= e(substr($soal->pg_4, 3)) ?>"
                                                                    data-pg5="<?= e(substr($soal->pg_5, 3)) ?>"
                                                                    data-jawaban="<?= e($soal->jawaban) ?>">✏️ Edit</button>
                                                            </div>

                                                            <div class="widget p-3 mt-3">
                                                                <div class="widget-heading" style="border-bottom: 1px solid #e0e6ed;">
                                                                    <h6 class="question-title color-green" style="word-wrap: break-word">
                                                                        <?= $soal->soal ?>
                                                                    </h6>
                                                                </div>
                                                                <div class="widget-content mt-3">
                                                                    <div class="alert alert-danger hidden"></div>
                                                                    <div class="green-radio color-green">
                                                                        <ol type="A" style="color: #000; margin-left: -20px;">
                                                                            <!-- <li class="answer-number">
                                                                                <label
                                                                                    for="answer-<?= e($soal->id) ?>-<?= e(substr($soal->pg_1, 0, 1)) ?>"
                                                                                    class="answer-text" style="color: #000;">
                                                                                    <span></span><?= e(substr($soal->pg_1, 3, strlen($soal->pg_1))) ?>
                                                                                </label>
                                                                            </li>
                                                                            <li class="answer-number">
                                                                                <label
                                                                                    for="answer-<?= e($soal->id) ?>-<?= e(substr($soal->pg_2, 0, 1)) ?>"
                                                                                    class="answer-text" style="color: #000;">
                                                                                    <span></span><?= e(substr($soal->pg_2, 3, strlen($soal->pg_2))) ?>
                                                                                </label>
                                                                            </li>
                                                                            <li class="answer-number">
                                                                                <label
                                                                                    for="answer-<?= e($soal->id) ?>-<?= e(substr($soal->pg_3, 0, 1)) ?>"
                                                                                    class="answer-text" style="color: #000;">
                                                                                    <span></span><?= e(substr($soal->pg_3, 3, strlen($soal->pg_3))) ?>
                                                                                </label>
                                                                            </li>
                                                                            <li class="answer-number">
                                                                                <label
                                                                                    for="answer-<?= e($soal->id) ?>-<?= e(substr($soal->pg_4, 0, 1)) ?>"
                                                                                    class="answer-text" style="color: #000;">
                                                                                    <span></span><?= e(substr($soal->pg_4, 3, strlen($soal->pg_4))) ?>
                                                                                </label>
                                                                            </li>
                                                                            <li class="answer-number">
                                                                                <label
                                                                                    for="answer-<?= e($soal->id) ?>-<?= e(substr($soal->pg_5, 0, 1)) ?>"
                                                                                    class="answer-text" style="color: #000;">
                                                                                    <span></span><?= e(substr($soal->pg_5, 3, strlen($soal->pg_5))) ?>
                                                                                </label>
                                                                            </li> -->

                                                                            <?php $__loopStack = $__loopStack ?? []; $__loopStack[] = (object)['iteration' => 0, 'index' => -1]; foreach (range(1, 4) as $i): $loop = $__loopStack[count($__loopStack) - 1]; $loop->iteration++; $loop->index++; ?>
                                                                                <?php
                                                                                    $pg_var = 'pg_' . $i;
                                                                                    $pg_val = $soal->$pg_var;
                                                                                ?>
                                                                                <li class="answer-number">
                                                                                    <label
                                                                                        for="answer-<?= e($soal->id) ?>-<?= e(substr($pg_val, 0, 1)) ?>"
                                                                                        class="answer-text" style="color: #000;">
                                                                                        <?php if (str_contains($pg_val, '.jpg') || str_contains($pg_val, '.png') || str_contains($pg_val, 'https')): ?>
                                                                                            <img src="<?= e(substr($pg_val, 3)) ?>" alt="Image Option" style="height: 200px" />
                                                                                        <?php else: ?>
                                                                                            <span></span><?= e(substr($pg_val, 3, strlen($pg_val))) ?>
                                                                                        <?php endif; ?>
                                                                                    </label>
                                                                                </li>
                                                                            <?php endforeach; array_pop($__loopStack); $loop = !empty($__loopStack) ? $__loopStack[count($__loopStack) - 1] : null; ?>

                                                                        </ol>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                        </div>

                                                    <?php elseif ($soal->tipe_soal == '12'): ?>
                                                        <div class="question <?= $soal_hidden ?> question-<?= e($no) ?>"
                                                            data-question="<?= e($no) ?>">
                                                            <div class="widget-heading pl-2 pt-2" style="border-bottom:1px solid #e0e6ed; display:flex; justify-content:space-between; align-items:center;">
                                                                <h6 style="font-weight:bold; margin:0;">Soal No. <span class="badge badge-primary no-soal"><?= e($no) ?></span> <span class="badge badge-primary ml-2">Benar/Salah</span></h6>
                                                                <button type="button" class="btn btn-warning btn-sm btn-edit-pg"
                                                                    data-id="<?= e($soal->id) ?>"
                                                                    data-soal="<?= e(htmlspecialchars(strip_tags($soal->soal))) ?>"
                                                                    data-pg1="<?= e(substr($soal->pg_1, 3)) ?>"
                                                                    data-pg2="<?= e(substr($soal->pg_2, 3)) ?>"
                                                                    data-pg3="<?= e(substr($soal->pg_3, 3)) ?>"
                                                                    data-pg4="<?= e(substr($soal->pg_4, 3)) ?>"
                                                                    data-pg5="<?= e(substr($soal->pg_5, 3)) ?>"
                                                                    data-jawaban="<?= e($soal->jawaban) ?>">✏️ Edit</button>
                                                            </div>

                                                            <div class="widget p-3 mt-3">
                                                                <div class="widget-heading" style="border-bottom: 1px solid #e0e6ed;">
                                                                    <h6 class="question-title color-green" style="word-wrap: break-word">
                                                                        <?= $soal->soal ?>
                                                                    </h6>
                                                                </div>
                                                                <div class="widget-content mt-3">
                                                                    <div class="alert alert-danger hidden"></div>
                                                                    <div class="green-radio color-green">
                                                                        <ol type="A" style="color: #000; margin-left: -20px;">
                                                                            <li class="answer-number" style="list-style-type: none;">
                                                                                <input type="radio" id="answer-<?= e($soal->id) ?>-<?= e(substr($soal->pg_1, 0, 1)) ?>" name="answer[<?= e($soal->id) ?>]" value="<?= e(substr($soal->pg_1, 0, 1)) ?>" <?= e($soal->jawaban == substr($soal->pg_1, 0, 1) ? 'checked' : '') ?> disabled>
                                                                                <label
                                                                                    for="answer-<?= e($soal->id) ?>-<?= e(substr($soal->pg_1, 0, 1)) ?>"
                                                                                    class="answer-text" style="color: #000;">
                                                                                    <span></span><?= e(substr($soal->pg_1, 3, strlen($soal->pg_1))) ?>
                                                                                </label>
                                                                            </li>
                                                                            <li class="answer-number" style="list-style-type: none;">
                                                                                <input type="radio" id="answer-<?= e($soal->id) ?>-<?= e(substr($soal->pg_1, 0, 1)) ?>" name="answer[<?= e($soal->id) ?>]" value="<?= e(substr($soal->pg_1, 0, 1)) ?>" <?= e($soal->jawaban == substr($soal->pg_2, 0, 1) ? 'checked' : '') ?> disabled>
                                                                                <label
                                                                                    for="answer-<?= e($soal->id) ?>-<?= e(substr($soal->pg_2, 0, 1)) ?>"
                                                                                    class="answer-text" style="color: #000;">
                                                                                    <span></span><?= e(substr($soal->pg_2, 3, strlen($soal->pg_2))) ?>
                                                                                </label>
                                                                            </li>
                                                                        </ol>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                        </div>

                                                    <?php elseif ($soal->tipe_soal == '13'): ?>
                                                        <?php
                                                            $pg_1_soal = [];
                                                            $pg_1_answer = [];
                                                            $pg_1_lines = explode("\n", trim($soal->pg_1));

                                                            foreach ($pg_1_lines as $line) {
                                                                if(trim($line) == '') continue;

                                                                $parts = explode("", $line);
                                                                $pg_1_soal[substr($parts[0], 0, 1)] = substr($parts[0], 3);
                                                                $pg_1_answer[substr($parts[1], 0, 1)] = substr($parts[1], 3);
                                                            }

                                                            $pg_2_lines =null;
                                                            $pg_2_lines = explode("\n", trim($soal->pg_2));
                                                            $pg_pengecoh = [];

                                                            foreach ($pg_2_lines as $line) {
                                                                if(trim($line) == '') continue;

                                                                $pg_pengecoh[substr($line, 0, 1)] = substr($line, 3);
                                                            }
                                                        ?>
                                                        <div class="question <?= $soal_hidden ?> question-<?= e($no) ?>"
                                                            data-question="<?= e($no) ?>">
                                                            <div class="widget-heading pl-2 pt-2" style="border-bottom:1px solid #e0e6ed; display:flex; justify-content:space-between; align-items:center;">
                                                                <h6 style="font-weight:bold; margin:0;">Soal No. <span class="badge badge-primary no-soal"><?= e($no) ?></span> <span class="badge badge-primary ml-2">Mencocokan</span> <span class="badge badge-secondary ml-1"><?= e($soal->bobot) ?> soal</span></h6>
                                                                <button type="button" class="btn btn-warning btn-sm btn-edit-pg"
                                                                    data-id="<?= e($soal->id) ?>"
                                                                    data-soal="<?= e(htmlspecialchars(strip_tags($soal->soal))) ?>"
                                                                    data-pg1="<?= e(substr($soal->pg_1, 3)) ?>"
                                                                    data-pg2="<?= e(substr($soal->pg_2, 3)) ?>"
                                                                    data-pg3="<?= e(substr($soal->pg_3, 3)) ?>"
                                                                    data-pg4="<?= e(substr($soal->pg_4, 3)) ?>"
                                                                    data-pg5="<?= e(substr($soal->pg_5, 3)) ?>"
                                                                    data-jawaban="<?= e($soal->jawaban) ?>">✏️ Edit</button>
                                                            </div>

                                                            <div class="widget p-3 mt-3">
                                                                <div class="widget-heading" style="border-bottom: 1px solid #e0e6ed;">
                                                                    <h6 class="question-title color-green" style="word-wrap: break-word">
                                                                        <?= $soal->soal ?>
                                                                    </h6>
                                                                </div>
                                                                <div class="widget-content mt-3">
                                                                    <div class="alert alert-danger hidden"></div>
                                                                    <div class="green-radio color-green">
                                                                        <?php
                                                                            $index = 1;
                                                                        ?>
                                                                        <?php $__loopStack = $__loopStack ?? []; $__loopStack[] = (object)['iteration' => 0, 'index' => -1]; foreach ($pg_1_soal as $key => $pg_1): $loop = $__loopStack[count($__loopStack) - 1]; $loop->iteration++; $loop->index++; ?>
                                                                            <div class="row">
                                                                                <div class="col-lg-6 mb-1">
                                                                                    <div class="form-control pernyataan<?= e($index) ?>" style="cursor: pointer;">
                                                                                        <input type="radio" name="pg_<?= e($index) ?>[]" required data-id="<?= e($key) ?>" value="<?= e($key) ?>" disabled>
                                                                                        <label class="text-black" style="cursor: pointer;"><?= e($pg_1) ?></label>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-lg-6 mb-1">
                                                                                    <div class="form-control pernyataan<?= e($index) ?>" style="cursor: pointer;">
                                                                                        <input type="radio" name="pg_<?= e($index) ?>_answer[]" required data-id="<?= e($key) ?>" value="<?= e($key) ?>" disabled>
                                                                                        <label class="text-black" style="cursor: pointer;"><?= e($pg_1_answer[$key]) ?></label>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <?php
                                                                                $index++;
                                                                            ?>
                                                                        <?php endforeach; array_pop($__loopStack); $loop = !empty($__loopStack) ? $__loopStack[count($__loopStack) - 1] : null; ?>

                                                                        <?php $__loopStack = $__loopStack ?? []; $__loopStack[] = (object)['iteration' => 0, 'index' => -1]; foreach ($pg_pengecoh as $key => $pg_pengecoh): $loop = $__loopStack[count($__loopStack) - 1]; $loop->iteration++; $loop->index++; ?>
                                                                            <div class="row">
                                                                                <div class="col-lg-6 mb-1">
                                                                                </div>
                                                                                <div class="col-lg-6 mb-1">
                                                                                    <div class="form-control" style="cursor: pointer;">
                                                                                        <input type="radio" name="pg_<?= e($index) ?>_answer[]" required data-id="<?= e($key) ?>" value="<?= e($key) ?>" disabled>
                                                                                        <label class="text-black" style="cursor: pointer;"><?= e($pg_pengecoh) ?></label>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <?php
                                                                                $index++;
                                                                            ?>
                                                                        <?php endforeach; array_pop($__loopStack); $loop = !empty($__loopStack) ? $__loopStack[count($__loopStack) - 1] : null; ?>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                        </div>


                                                    <?php elseif ($soal->tipe_soal == '15'): ?>
                                                        <div class="question <?= $soal_hidden ?> question-<?= e($no) ?>"
                                                            data-question="<?= e($no) ?>">
                                                            <div class="widget-heading pl-2 pt-2" style="border-bottom: 1px solid #e0e6ed;">
                                                                <div class="">
                                                                    <h6 class="" style="font-weight: bold">Soal No. <span
                                                                            class="badge badge-primary no-soal"><?= e($no) ?></span>
                                                                        <span class="badge badge-primary ml-2">Soal Essai</span>
                                                                        <span class="badge badge-secondary ml-2">Bobot: <?= e($soal->bobot ?: 10) ?></span>
                                                                    </h6>
                                                                </div>
                                                            </div>

                                                            <div class="widget p-3 mt-3">
                                                                <div class="widget-heading" style="border-bottom: 1px solid #e0e6ed;">
                                                                    <h6 class="question-title color-green" style="word-wrap: break-word">
                                                                        <?= $soal->soal ?>
                                                                    </h6>
                                                                </div>
                                                                <div class="widget-content mt-3">
                                                                    <div class="p-3 rounded" style="background:#f8fafc; border:1px solid #e2e8f0;">
                                                                        <small class="text-muted d-block mb-1" style="font-weight:600;">Kunci Jawaban / Referensi Penilaian AI:</small>
                                                                        <?php if (trim((string) ($soal->jawaban ?? '')) !== ''): ?>
                                                                            <div style="white-space: pre-wrap; color:#1e293b;"><?= e($soal->jawaban) ?></div>
                                                                        <?php else: ?>
                                                                            <span class="text-muted font-italic">Belum ada kunci jawaban (AI akan menilai berdasarkan soal)</span>
                                                                        <?php endif; ?>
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
                                                    <?php
                                                        $no = 1;
                                                    ?>
                                                    <?php $__loopStack = $__loopStack ?? []; $__loopStack[] = (object)['iteration' => 0, 'index' => -1]; foreach ($ujian->detailujian as $soal): $loop = $__loopStack[count($__loopStack) - 1]; $loop->iteration++; $loop->index++; ?>
                                                        <tr class="question-response-rows" data-question="<?= e($no) ?>"
                                                            style="cursor: pointer;">
                                                            <td style="font-weight: bold;"><?= e($no) ?></td>
                                                            <td class="question-response-rows-value" <?php if ($soal->tipe_soal == 13): ?> title="Klik untuk melihat jawaban Mencocokan Pernyataan" data-toggle="tooltip" <?php endif; ?>>
                                                                <?php if ($soal->tipe_soal == 15): ?>
                                                                    <span class="badge badge-secondary">Essai (<?= e($soal->bobot ?: 10) ?>)</span>
                                                                <?php else: ?>
                                                                    <?= e($soal->jawaban) ?><?= e($soal->bobot != null ? $soal->bobot . ' soal' : '') ?>
                                                                <?php endif; ?>
                                                            </td>
                                                        </tr>
                                                        <?php
                                                            $no++;
                                                        ?>
                                                    <?php endforeach; array_pop($__loopStack); $loop = !empty($__loopStack) ? $__loopStack[count($__loopStack) - 1] : null; ?>

                                                </tbody>
                                            </table>
                                            <div class="text-nowrap text-center">
                                                <a href="javascript:void(0)" class="btn btn-success" id="quick-access-prev">
                                                    &laquo;
                                                </a>
                                                <span class="alert alert-info" id="quick-access-info"></span>
                                                <a href="javascript:void(0)" class="btn btn-success" id="quick-access-next">&raquo;</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>

                            <!-- Exmas Footer - Multi Step Pages Footer -->
                            <div class="row mt-3">
                                <div class="col-lg-12 exams-footer p-3">
                                    <div class="row">
                                        <div class="col-sm-1 back-to-prev-question-wrapper text-center">
                                            <a href="javascript:void(0);" id="back-to-prev-question" class="btn btn-success disabled">
                                                Back
                                            </a>
                                        </div>
                                        <div class="col-sm-2 footer-question-number-wrapper text-center">
                                            <div>
                                                <span id="current-question-number-label">1</span>
                                                <span>Dari <b><?= e($ujian->detailujian->count()) ?></b></span>
                                            </div>
                                            <div>
                                                Nomor Soal
                                            </div>
                                        </div>
                                        <div class="col-sm-1 go-to-next-question-wrapper text-center">
                                            <a href="javascript:void(0);" id="go-to-next-question" class="btn btn-success">
                                                Next
                                            </a>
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

                                        <?php $hasCampuranEssay = ujian_has_campuran_essay($ujian); ?>
                                        <div class="widget-content pt-3">
                                            <a href="<?= e(url('/guru/campuran_cetak/' . $ujian->kode)) ?>" class="btn btn-info btn-sm" target="_blank"><span data-feather="printer"></span> Cetak</a>
                                            <a href="<?= e(url('/guru/campuran_ekspor/' . $ujian->kode)) ?>" class="btn btn-success btn-sm" target="_blank"><span data-feather="file-text"></span> Ekspor Excel</a>
                                            <?php if ($hasCampuranEssay): ?>
                                                <button type="button" class="btn btn-dark btn-sm btn-ai-grade-all"><span data-feather="cpu"></span> Nilai Semua Essai (AI)</button>
                                            <?php endif; ?>
                                            <a href="<?= e(url('/guru/ujian_monitor/' . $ujian->kode)) ?>" class="btn btn-primary btn-sm"><span data-feather="activity"></span> Live Monitor &amp; Pengaturan</a>
                                            <a href="<?= e(url('/guru/ujian_reset/' . $ujian->kode)) ?>" class="btn btn-danger btn-sm reset-ujian-siswa"><span data-feather="refresh-ccw"></span> Reset Ujian Siswa</a>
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
                                                            <th>opsi</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php $__loopStack = $__loopStack ?? []; $__loopStack[] = (object)['iteration' => 0, 'index' => -1]; foreach ($ujian->waktuujian as $s): $loop = $__loopStack[count($__loopStack) - 1]; $loop->iteration++; $loop->index++; ?>
                                                            <?php if ($s->selesai == null): ?>
                                                                <tr class="text-center">
                                                                    <td><?= e($s->siswa->nama_siswa) ?></td>
                                                                    <?php if ($s->waktu_berakhir != null): ?>
                                                                        <?php $expired = strtotime($s->waktu_berakhir) < time(); ?>
                                                                        <td colspan="<?= $hasCampuranEssay ? 5 : 4 ?>"><span class="badge badge-<?= $expired ? 'danger' : 'warning' ?>"><?= $expired ? 'Waktu Habis (Belum Dikirim)' : 'Sedang Mengerjakan Ujian' ?></span></td>
                                                                        <td>
                                                                            <a href="<?= e(url("/guru/ujian_reset/" . $ujian->kode . "/" . $s->siswa->id)) ?>" class="btn btn-danger btn-sm reset-ujian" title="Reset Ujian Siswa"><span data-feather="refresh-ccw"></span></a>
                                                                        </td>
                                                                    <?php else: ?>
                                                                        <td colspan="<?= $hasCampuranEssay ? 6 : 5 ?>">Belum Mengerjakan Ujian</td>
                                                                    <?php endif; ?>
                                                                </tr>
                                                            <?php else: ?>
                                                                <?php
                                                                    $skor = hitung_skor_campuran($ujian, $s->pgsiswa);
                                                                ?>
                                                                <tr class="text-center">
                                                                    <td><?= e($s->siswa->nama_siswa) ?></td>
                                                                    <td><?= e($skor['benar']) ?></td>
                                                                    <td><?= e($skor['salah']) ?></td>
                                                                    <td><?= e($skor['tidak_dijawab']) ?></td>
                                                                    <?php if ($hasCampuranEssay): ?>
                                                                        <td>
                                                                            <?= e($skor['skor_essay']) ?> / <?= e($skor['bobot_essay']) ?>
                                                                            <?php if ($skor['essay_belum_dinilai'] > 0): ?>
                                                                                <br><small class="text-muted">(<?= e($skor['essay_belum_dinilai']) ?> belum dinilai)</small>
                                                                            <?php endif; ?>
                                                                        </td>
                                                                    <?php endif; ?>
                                                                    <td>
                                                                        <strong><?= e($skor['nilai']) ?> / 100</strong>
                                                                    </td>
                                                                    <td>
                                                                        <?php if ($hasCampuranEssay): ?>
                                                                            <button type="button" class="btn btn-dark btn-sm btn-ai-grade-one" data-siswa-id="<?= e($s->siswa->id) ?>" data-nama="<?= e($s->siswa->nama_siswa) ?>" title="Nilai Essai Otomatis (AI)">Nilai AI</button>
                                                                        <?php endif; ?>
                                                                        <a href="<?= e(url("/guru/ujian_campuran/" . $ujian->kode . "/" . $s->siswa->id)) ?>" class="btn btn-info btn-sm"><span data-feather="eye"></span></a>
                                                                        <a href="<?= e(url("/guru/ujian_reset/" . $ujian->kode . "/" . $s->siswa->id)) ?>" class="btn btn-danger btn-sm reset-ujian"><span data-feather="refresh-ccw"></span></a>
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


            <a href="<?= e(url('/guru/ujian')) ?>" class="btn btn-danger btn-sm mt-3"><span data-feather="arrow-left-circle"></span> kembali</a>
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
                    <h5 class="modal-title">Edit Soal</h5>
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
                            <div class="form-group"><label>Pilihan A</label><input type="text" id="edit-pg-1" class="form-control"></div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group"><label>Pilihan B</label><input type="text" id="edit-pg-2" class="form-control"></div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group"><label>Pilihan C</label><input type="text" id="edit-pg-3" class="form-control"></div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group"><label>Pilihan D</label><input type="text" id="edit-pg-4" class="form-control"></div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group"><label>Pilihan E</label><input type="text" id="edit-pg-5" class="form-control"></div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Kunci Jawaban <small class="text-muted">(A/B/C/D/E)</small></label>
                                <input type="text" id="edit-pg-jawaban" class="form-control" maxlength="5" style="text-transform:uppercase;">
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
                url: '<?= e(url("/guru/edit_soal_pg")) ?>/' + id,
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
    <?php if (ujian_has_campuran_essay($ujian)): ?>
        <?php $this->includeView('proctor._ai_grade_modal'); ?>
    <?php endif; ?>
<?php $this->endSection(); ?>
