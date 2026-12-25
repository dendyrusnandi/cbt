<?php $this->extend('template.main'); ?>
<?php $this->section('content'); ?>
    <?php $this->includeView('template.navbar.guru'); ?>

    <style>
        .pernyataan1 { background-color: #ffe0b2 !important; }
        .pernyataan2 { background-color: #ffb347 !important; }
        .pernyataan3 { background-color: #ffd700 !important; }
        .pernyataan4 { background-color: #ccff00 !important; }
        .pernyataan5 { background-color: #00ffff !important; }
    </style>

    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
    <!--  BEGIN CONTENT AREA  -->
    <div id="content" class="main-content">
        <a href="javascript:void(0);" class="btn btn-primary tambah-pg" style="position: fixed; right: -10px; top: 50%; z-index: 9999;">Tambah Soal</a>
        <div class="layout-px-spacing">
            <form action="<?= e(url('/guru/bank_soal_mencocokan_pernyataan')) ?>/<?= e($bank_soal->kode) ?>" method="POST" enctype="multipart/form-data">
                <?= method_field('PUT') ?>
                <?= csrf_field() ?>
                <div class="row layout-top-spacing">
                    <div class="col-lg-12 layout-spacing">
                        <div class="widget shadow p-3">
                            <div class="widget-heading">
                                <h5 class="">Edit Bank Soal Ujian Mencocokan Pernyataan</h5>
                                <div class="row mt-2">
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="">Nama Ujian / Quiz</label>
                                            <input type="text" name="nama" class="form-control" value="<?= e($bank_soal->nama) ?>" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row layout-top-spacing">
                    <div class="col-lg-12 layout-spacing">
                        <div class="widget shadow p-3">
                            <div class="widget-heading">
                                <h5 class="">Soal Ujian</h5>
                            </div>
                            <div id="soal_pg">
                                <?php
                                    $index_soal = 1;
                                ?>
                                <?php $__loopStack = $__loopStack ?? []; $__loopStack[] = (object)['iteration' => 0, 'index' => -1]; foreach ($detail_bank_soal as $soal): $loop = $__loopStack[count($__loopStack) - 1]; $loop->iteration++; $loop->index++; ?>
                                    <?php
                                        $pg_1_arr = explode("", $soal->pg_1); $pg_1_val = substr($pg_1_arr[0], 0, 1); $pg_1_text = substr($pg_1_arr[0], 3, strlen($pg_1_arr[0])); $pg_1_answer_val = substr($pg_1_arr[1], 0, 1); $pg_1_answer_text = substr($pg_1_arr[1], 3, strlen($pg_1_arr[1]));
                                        $pg_2_arr = explode("", $soal->pg_2); $pg_2_val = substr($pg_2_arr[0], 0, 1); $pg_2_text = substr($pg_2_arr[0], 3, strlen($pg_2_arr[0])); $pg_2_answer_val = substr($pg_2_arr[1], 0, 1); $pg_2_answer_text = substr($pg_2_arr[1], 3, strlen($pg_2_arr[1]));
                                        $pg_3_arr = explode("", $soal->pg_3); $pg_3_val = substr($pg_3_arr[0], 0, 1); $pg_3_text = substr($pg_3_arr[0], 3, strlen($pg_3_arr[0])); $pg_3_answer_val = substr($pg_3_arr[1], 0, 1); $pg_3_answer_text = substr($pg_3_arr[1], 3, strlen($pg_3_arr[1]));
                                        $pg_4_arr = explode("", $soal->pg_4); $pg_4_val = substr($pg_4_arr[0], 0, 1); $pg_4_text = substr($pg_4_arr[0], 3, strlen($pg_4_arr[0])); $pg_4_answer_val = substr($pg_4_arr[1], 0, 1); $pg_4_answer_text = substr($pg_4_arr[1], 3, strlen($pg_4_arr[1]));
                                        $pg_5_arr = explode("", $soal->pg_5); $pg_5_val = substr($pg_5_arr[0], 0, 1); $pg_5_text = substr($pg_5_arr[0], 3, strlen($pg_5_arr[0])); $pg_5_answer_val = substr($pg_5_arr[1], 0, 1); $pg_5_answer_text = substr($pg_5_arr[1], 3, strlen($pg_5_arr[1]));
                                    ?>

                                    <div class="isi_soal">
                                        <?php if ($index_soal != 1): ?>
                                            <hr>
                                        <?php endif; ?>
                                        <div class="form-group">
                                            <label for="">Soal No. <?= e($index_soal) ?></label>
                                            <div class="row">
                                                <div class="col-lg-12">
                                                    <div class="form-group">
                                                        <div id="dynamic_field">
                                                            <div class="row mt-2" style="">
                                                                <div class="col-lg-6">
                                                                    <div class="form-group">
                                                                        <label for="">Pernyataan Kiri</label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-lg-6">
                                                                    <div class="form-group">
                                                                        <label for="">Pernyataan Kanan</label>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-lg-6">
                                                                    <div class="form-group">
                                                                        <div class="input-group">
                                                                            <div class="input-group-prepend"><span class="input-group-text pernyataan1"></span></div>
                                                                            <input type="text" name="pg_1[]" class="form-control" required value="<?= e($pg_1_text) ?>">
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-lg-6">
                                                                    <div class="form-group">
                                                                        <div class="input-group">
                                                                            <div class="input-group-prepend">
                                                                                <span class="input-group-text pernyataan1"></span>
                                                                            </div>
                                                                            <input type="text" name="pg_1_answer[]" class="form-control" required value="<?= e($pg_1_answer_text) ?>">
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-lg-6">
                                                                    <div class="form-group">
                                                                        <div class="input-group">
                                                                            <div class="input-group-prepend"><span class="input-group-text pernyataan2"></span></div>
                                                                            <input type="text" name="pg_2[]" class="form-control" required value="<?= e($pg_2_text) ?>">
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-lg-6">
                                                                    <div class="form-group">
                                                                        <div class="input-group">
                                                                            <div class="input-group-prepend">
                                                                                <span class="input-group-text pernyataan2"></span>
                                                                            </div>
                                                                            <input type="text" name="pg_2_answer[]" class="form-control" required value="<?= e($pg_2_answer_text) ?>">
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-lg-6">
                                                                    <div class="form-group">
                                                                        <div class="input-group">
                                                                            <div class="input-group-prepend"><span class="input-group-text pernyataan3"></span></div>
                                                                            <input type="text" name="pg_3[]" class="form-control" required value="<?= e($pg_3_text) ?>">
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-lg-6">
                                                                    <div class="form-group">
                                                                        <div class="input-group">
                                                                            <div class="input-group-prepend">
                                                                                <span class="input-group-text pernyataan3"></span>
                                                                            </div>
                                                                            <input type="text" name="pg_3_answer[]" class="form-control" required value="<?= e($pg_3_answer_text) ?>">
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-lg-6">
                                                                    <div class="form-group">
                                                                        <div class="input-group">
                                                                            <div class="input-group-prepend"><span class="input-group-text pernyataan4"></span></div>
                                                                            <input type="text" name="pg_4[]" class="form-control" required value="<?= e($pg_4_text) ?>">
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-lg-6">
                                                                    <div class="form-group">
                                                                        <div class="input-group">
                                                                            <div class="input-group-prepend">
                                                                                <span class="input-group-text pernyataan4"></span>
                                                                            </div>
                                                                            <input type="text" name="pg_4_answer[]" class="form-control" required value="<?= e($pg_4_answer_text) ?>">
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-lg-6">
                                                                    <div class="form-group">
                                                                        <div class="input-group">
                                                                            <div class="input-group-prepend"><span class="input-group-text pernyataan5"></span></div>
                                                                            <input type="text" name="pg_5[]" class="form-control" required value="<?= e($pg_5_text) ?>">
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-lg-6">
                                                                    <div class="form-group">
                                                                        <div class="input-group">
                                                                            <div class="input-group-prepend">
                                                                                <span class="input-group-text pernyataan5"></span>
                                                                            </div>
                                                                            <input type="text" name="pg_5_answer[]" class="form-control" required value="<?= e($pg_5_answer_text) ?>">
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <?php if ($index_soal != 1): ?>
                                            <a href="javascript:void(0);" class="btn btn-danger hapus-pg">Hapus</a>
                                        <?php endif; ?>
                                    </div>
                                    <?php
                                        $index_soal++;
                                        $no_soal = $index_soal;
                                    ?>
                                <?php endforeach; array_pop($__loopStack); $loop = !empty($__loopStack) ? $__loopStack[count($__loopStack) - 1] : null; ?>
                            </div>
                            <div class="mt-4">
                                <button class="btn btn-primary">Submit</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
            <a href="<?= e(url('/guru/bank_soal')) ?>" class="btn btn-danger btn-sm"><span data-feather="arrow-left-circle"></span> kembali</a>
        </div>
        <?php $this->includeView('template.footer'); ?>
    </div>
    <!--  END CONTENT AREA  -->
    <script>
        $(document).ready(function() {
            function uploadImage(e,o){var a=new FormData;a.append("image",e),$.ajax({headers:{"X-CSRF-TOKEN":"<?= e(csrf_token()) ?>"},url:"<?= e(route('summernote_upload')) ?>",cache:!1,contentType:!1,processData:!1,data:a,type:"post",success:function(e){$(o).summernote("insertImage",e)},error:function(e){console.log(e)}})}function deleteImage(e){$.ajax({headers:{"X-CSRF-TOKEN":"<?= e(csrf_token()) ?>"},data:{src:e},type:"post",url:"<?= e(route('summernote_delete')) ?>",cache:!1,success:function(e){console.log(e)}})}setInterval(()=>{$(".summernote").summernote({placeholder:"Hello stand alone ui",tabsize:2,height:120,toolbar:[["style",["style"]],["font",["bold","underline","clear"]],["color",["color"]],["para",["ul","ol","paragraph"]],["table",["table"]],["insert",["link","picture","video"]],["view",["fullscreen","help"]]],callbacks:{onImageUpload:function(e,o=this){uploadImage(e[0],o)},onMediaDelete:function(e){deleteImage(e[0].src)}}})},1e3);
            var no_soal = "<?= e($no_soal) ?>";
            $('.tambah-pg').click(function() {
                const pg = `
                    <div class="isi_soal">
                    <hr>
                        <div class="form-group">
                            <label for="">Soal No . ` + no_soal + `</label>
                        </div>
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text pernyataan1"></span></div>
                                        <input type="text" name="pg_1[]" class="form-control" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text pernyataan1"></span>
                                        </div>
                                        <input type="text" name="pg_1_answer[]" class="form-control" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text pernyataan2"></span></div>
                                        <input type="text" name="pg_2[]" class="form-control" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text pernyataan2"></span>
                                        </div>
                                        <input type="text" name="pg_2_answer[]" class="form-control" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text pernyataan3"></span></div>
                                        <input type="text" name="pg_3[]" class="form-control" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text pernyataan3"></span>
                                        </div>
                                        <input type="text" name="pg_3_answer[]" class="form-control" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text pernyataan4"></span></div>
                                        <input type="text" name="pg_4[]" class="form-control" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text pernyataan4"></span>
                                        </div>
                                        <input type="text" name="pg_4_answer[]" class="form-control" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text pernyataan5"></span></div>
                                        <input type="text" name="pg_5[]" class="form-control" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text pernyataan5"></span>
                                        </div>
                                        <input type="text" name="pg_5_answer[]" class="form-control" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <a href="javascript:void(0);" class="btn btn-danger hapus-pg">Hapus</a>
                    </div>
                `;

                $('#soal_pg').append(pg);
                no_soal++;
            });
            $("#soal_pg").on("click",".isi_soal a",function(){$(this).parents(".isi_soal").remove(),--no_soal});
        })
    </script>

    <?= session('pesan') ?>
<?php $this->endSection(); ?>
