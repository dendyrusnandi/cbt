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
                                    <th>: <?= e($ujian->detailessay->count()) ?> Soal</th>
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

            <?php if ($waktu_ujian->selesai == null): ?>
            <?php $this->includeView('siswa.ujian._exam_guard'); ?>    
                <div class="row">
                    <div class="col-lg-9">
                        <form id="examwizard-question" action="<?= e(url("/siswa/ujian_essay")) ?>" method="POST">
                            <?= csrf_field() ?>
                            <input type="hidden" name="kode" value="<?= e($ujian->kode) ?>">
                            <div class="widget shadow p-2">
                                <div class="d-flex float-right">
                                    <div class="badge badge-primary" style="font-size: 18px; font-weight: bold;"><span data-feather="clock"></span> | <span class="jam_skrng">00 : 00 : 00</span></div>
                                </div>
                                <div>
                                    <?php
                                        $no = 1;
                                        $soal_hidden = '';
                                    ?>
                                    <?php $__loopStack = $__loopStack ?? []; $__loopStack[] = (object)['iteration' => 0, 'index' => -1]; foreach ($essay_siswa as $soal): $loop = $__loopStack[count($__loopStack) - 1]; $loop->iteration++; $loop->index++; ?>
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
                                                    <div class="timer-check hidden" style="position: absolute; width: 100%; height: 100%; background-color: rgba(255, 255, 255, 0.5);">
                                                        <h5 style="display: flex; justify-content: center; align-items: center; margin-top: 30px;">
                                                            <span class="badge badge-danger">Waktu Habis!</span>
                                                        </h5>
                                                    </div>
                                                    <div class="green-radio color-green">
                                                        <textarea name="<?= e($soal->detailessay->id) ?>" data-alternateName="<?= e($soal->detailessay->id) ?>" data-alternateValue="<?= e($no) ?>" id="soal<?= e($no) ?>-<?= e($soal->detailessay->id) ?>" data-essay_siswa="<?= e($soal->id) ?>" data-noSoal="<?= e($no) ?>" class="form-control" placeholder="tuliskan jawaban..."><?php if ($soal->jawaban !== null): ?> <?= e($soal->jawaban) ?> <?php endif; ?></textarea>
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
                                <input type="hidden" value="<?= e($ujian->detailessay->count()) ?>" id="totalOfQuestion"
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
                                            <span>Dari <b><?= e($ujian->detailessay->count()) ?></b></span>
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
                                        <?php $__loopStack = $__loopStack ?? []; $__loopStack[] = (object)['iteration' => 0, 'index' => -1]; foreach ($essay_siswa as $soal): $loop = $__loopStack[count($__loopStack) - 1]; $loop->iteration++; $loop->index++; ?>
                                            <div class="question <?= e($hidden) ?> question-<?= e($no) ?> ragus ragus-<?= e($no) ?>" data-question="<?= e($no) ?>">
                                                <a href="javascript:void(0);" class="btn btn-warning">
                                                    <input type="checkbox" class="ragu" id="ragu<?= e($soal->detailessay->id) ?>" data-id_essay="<?= e($soal->id) ?>" data-mark_name="<?= e($soal->detailessay->id) ?>" data-question="<?= e($no) ?>" <?php if ($soal->ragu !== null ): ?> checked <?php endif; ?>>
                                                    <label for="ragu<?= e($soal->detailessay->id) ?>" class="mb-0 text-white">Ragu - Ragu</label>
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
                                <?php $__loopStack = $__loopStack ?? []; $__loopStack[] = (object)['iteration' => 0, 'index' => -1]; foreach ($essay_siswa as $soal): $loop = $__loopStack[count($__loopStack) - 1]; $loop->iteration++; $loop->index++; ?>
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
                        <form id="examwizard-question" action="javascript:void(0);" method="POST">
                            <?= csrf_field() ?>
                            <input type="hidden" name="kode" id="kode" value="<?= e($ujian->kode) ?>">
                            <div class="widget shadow p-2">
                                <div class="d-flex float-right">
                                    <div class="badge badge-success" style="font-size: 14px; font-weight: bold;">ujian selesai</div>
                                </div>
                                <div>
                                    <?php
                                        $no = 1;
                                        $soal_hidden = '';
                                    ?>
                                    <?php $__loopStack = $__loopStack ?? []; $__loopStack[] = (object)['iteration' => 0, 'index' => -1]; foreach ($essay_siswa as $soal): $loop = $__loopStack[count($__loopStack) - 1]; $loop->iteration++; $loop->index++; ?>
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
                                                    <p class="mt-2" style="font-weight: bold">Nilai : <?= e(($soal->nilai == null) ? 'belum dinilai' : $soal->nilai) ?></p>
                                                </div>
                                                <div class="widget-footer pt-2" style="border-top: 1px solid #e0e6ed; font-weight: bold;">
                                                    Total Nilai : <?= e($essay_siswa->sum('nilai')) ?>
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
                                <input type="hidden" value="<?= e($ujian->detailessay->count()) ?>" id="totalOfQuestion"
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
                                            <span>Dari <b><?= e($ujian->detailessay->count()) ?></b></span>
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
                                <?php $__loopStack = $__loopStack ?? []; $__loopStack[] = (object)['iteration' => 0, 'index' => -1]; foreach ($essay_siswa as $soal): $loop = $__loopStack[count($__loopStack) - 1]; $loop->iteration++; $loop->index++; ?>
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
            <?php endif; ?>

        </div>
        <?php $this->includeView('template.footer'); ?>
    </div>
    <!--  END CONTENT AREA  -->
    <?= session('pesan') ?>
    <?php $this->includeView('error.ew-s-e'); ?>

    
    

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
