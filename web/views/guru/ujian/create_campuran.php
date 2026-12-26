<?php $this->extend('template.main'); ?>
<?php $this->section('content'); ?>
    <?php $this->includeView('template.navbar.guru'); ?>

    <style>
        .pernyataan1 { background-color: #ffe0b2 !important; }
        .pernyataan2 { background-color: #ffb347 !important; }
        .pernyataan3 { background-color: #ffd700 !important; }
        .pernyataan4 { background-color: #ccff00 !important; }
        .pernyataan5 { background-color: #00ffff !important; }
        .pernyataan6 { background-color: #ffffcc !important; }
        .pernyataan7 { background-color: #90ee90 !important; }
        .pernyataan8 { background-color: #add8e6 !important; }
        .pernyataan9 { background-color: #ffc0cb !important; }
        .pernyataan10 { background-color: #e6e6fa !important; }
        .pernyataan11 { background-color: #ffb347 !important; }
        .pernyataan12 { background-color: #ff69b4 !important; }
        .pernyataan13 { background-color: #00ced1 !important; }
        .pernyataan14 { background-color: #d3d3d3 !important; }
        .pernyataan15 { background-color: #f5f5dc !important; }
        .pernyataan16 { background-color: #e6e6fa !important; }
        .pernyataan17 { background-color: #98ff98 !important; }
        .pernyataan18 { background-color: #ffdab9 !important; }
        .pernyataan19 { background-color: #fff8dc !important; }
        .pernyataan20 { background-color: #ffe4e1 !important; }
    </style>

    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
    <!--  BEGIN CONTENT AREA  -->
    <div id="content" class="main-content">
        <a href="javascript:void(0);" class="btn btn-primary tambah-soal" style="position: fixed; right: -10px; top: 50%; z-index: 9999;">Tambah Soal</a>
        <div class="dropdown-menu tambah-soal-menu" style="position: fixed; right: 10px; left: auto; top: calc(50% + 30px); z-index: 9999;">
            <a href="#" class="dropdown-item tambah-pg">Pilihan Ganda</a>
            <a href="#" class="dropdown-item tambah-pg_multiple_choice">Pilihan Ganda Multiple Choice</a>
            <a href="#" class="dropdown-item tambah-benar_salah">Benar Salah</a>
            <a href="#" class="dropdown-item tambah-mencocokan_pernyataan">Mencocokan Pernyataan</a>
            <a href="#" class="dropdown-item tambah-essay">Essai (Subjektif)</a>
        </div>
        <div class="layout-px-spacing">
            <form action="<?= e(url('/guru/ujian_campuran')) ?>" method="POST" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <div class="row layout-top-spacing">
                    <div class="col-lg-12 layout-spacing">
                        <div class="widget shadow p-3">
                            <div class="widget-heading">
                                <h5 class="">Ujian Soal Objektif</h5>
                                <a href="javascript:void(0);" class="btn btn-primary my-2" data-toggle="modal" data-target="#excel_ujian">Import Excel</a>
                                <a href="javascript:void(0);" class="btn btn-success my-2" data-toggle="modal" data-target="#bank_soal">Bank Soal</a>
                                <div class="row mt-2">
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="">Nama Ujian / Quiz</label>
                                            <input type="text" name="nama" class="form-control" required>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="">Mapel</label>
                                            <select class="form-control" name="mapel" id="mapel" required>
                                                <option value="">Pilih</option>
                                                <?php $__loopStack = $__loopStack ?? []; $__loopStack[] = (object)['iteration' => 0, 'index' => -1]; foreach ($guru_mapel as $gm): $loop = $__loopStack[count($__loopStack) - 1]; $loop->iteration++; $loop->index++; ?>
                                                    <option value="<?= e($gm->mapel->id) ?>"><?= e($gm->mapel->nama_mapel) ?>
                                                    </option>
                                                <?php endforeach; array_pop($__loopStack); $loop = !empty($__loopStack) ? $__loopStack[count($__loopStack) - 1] : null; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="">Kelas</label>
                                            <select class="form-control" name="kelas" id="kelas" required>
                                                <option value="">Pilih</option>
                                                <?php $__loopStack = $__loopStack ?? []; $__loopStack[] = (object)['iteration' => 0, 'index' => -1]; foreach ($guru_kelas as $gk): $loop = $__loopStack[count($__loopStack) - 1]; $loop->iteration++; $loop->index++; ?>
                                                    <option value="<?= e($gk->kelas->id) ?>"><?= e($gk->kelas->nama_kelas) ?>
                                                    </option>
                                                <?php endforeach; array_pop($__loopStack); $loop = !empty($__loopStack) ? $__loopStack[count($__loopStack) - 1] : null; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label for="">Waktu Jam</label>
                                            <input type="number" name="jam" class="form-control" value="0"
                                                required>
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label for="">Waktu Menit</label>
                                            <input type="number" name="menit" class="form-control" value="0"
                                                required>
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label for="">Tanggal &amp; Jam Mulai <small class="text-muted">(opsional)</small></label>
                                            <input type="datetime-local" name="waktu_mulai" class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label for="">Tanggal &amp; Jam Selesai <small class="text-muted">(opsional)</small></label>
                                            <input type="datetime-local" name="waktu_selesai" class="form-control">
                                        </div>
                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-lg-12">
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input" id="customCheck1" name="acak" value="1">
                                            <label class="custom-control-label" for="customCheck1">Acak Soal Siswa</label>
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
                                <div class="isi_soal">
                                </div>
                            </div>
                            <div class="mt-4">
                                <button class="btn btn-primary">Submit</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <?php $this->includeView('template.footer'); ?>
    </div>
    <!--  END CONTENT AREA  -->

    <!-- MODAL -->
    <!-- Modal Tambah -->
    <div class="modal fade" id="excel_ujian" tabindex="-1" role="dialog" aria-labelledby="excel_ujianLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <form action="<?= e(url('/guru/campuran_excel')) ?>" method="POST" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="excel_ujianLabel">Import Soal via Excel</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            x
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row mt-2">
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="">Nama Ujian / Quiz</label>
                                    <input type="text" name="e_nama_ujian" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="">Mapel</label>
                                    <select class="form-control" name="e_mapel" id="e_mapel" required>
                                        <option value="">Pilih</option>
                                        <?php $__loopStack = $__loopStack ?? []; $__loopStack[] = (object)['iteration' => 0, 'index' => -1]; foreach ($guru_mapel as $gm): $loop = $__loopStack[count($__loopStack) - 1]; $loop->iteration++; $loop->index++; ?>
                                            <option value="<?= e($gm->mapel->id) ?>"><?= e($gm->mapel->nama_mapel) ?></option>
                                        <?php endforeach; array_pop($__loopStack); $loop = !empty($__loopStack) ? $__loopStack[count($__loopStack) - 1] : null; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="">Kelas</label>
                                    <select class="form-control" name="e_kelas" id="e_kelas" required>
                                        <option value="">Pilih</option>
                                        <?php $__loopStack = $__loopStack ?? []; $__loopStack[] = (object)['iteration' => 0, 'index' => -1]; foreach ($guru_kelas as $gk): $loop = $__loopStack[count($__loopStack) - 1]; $loop->iteration++; $loop->index++; ?>
                                            <option value="<?= e($gk->kelas->id) ?>"><?= e($gk->kelas->nama_kelas) ?></option>
                                        <?php endforeach; array_pop($__loopStack); $loop = !empty($__loopStack) ? $__loopStack[count($__loopStack) - 1] : null; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="">Waktu Jam</label>
                                    <input type="number" name="e_jam" class="form-control" value="0" required>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="">Waktu Menit</label>
                                    <input type="number" name="e_menit" class="form-control" value="0" required>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-lg-12">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="acak" name="e_acak" value="1">
                                    <label class="custom-control-label" for="acak">Acak Soal Siswa</label>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="">File Excel</label><br>
                                    <input type="file" name="excel" accept=".xls, .xlsx" required>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <label for="">Template</label><br>
                                <a href="<?= e(url('/summernote/unduh')) ?>/template-soal-objektif-excel.xlsx" class="btn btn-success"
                                    target="_blank">Download Template</a>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="reset" value="reset" class="btn" data-dismiss="modal"><i
                                class="flaticon-cancel-12"></i> Cancel</button>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="bank_soal" tabindex="-1" role="dialog" aria-labelledby="bank_soalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <form action="<?= e(url('/guru/campuran_bank_soal')) ?>" method="POST" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="bank_soalLabel">Import Bank Soal</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            x
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row mt-2">
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="">Nama Ujian / Quiz</label>
                                    <input type="text" name="b_nama_ujian" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="">Mapel</label>
                                    <select class="form-control" name="b_mapel" id="b_mapel" required>
                                        <option value="">Pilih</option>
                                        <?php $__loopStack = $__loopStack ?? []; $__loopStack[] = (object)['iteration' => 0, 'index' => -1]; foreach ($guru_mapel as $gm): $loop = $__loopStack[count($__loopStack) - 1]; $loop->iteration++; $loop->index++; ?>
                                            <option value="<?= e($gm->mapel->id) ?>"><?= e($gm->mapel->nama_mapel) ?></option>
                                        <?php endforeach; array_pop($__loopStack); $loop = !empty($__loopStack) ? $__loopStack[count($__loopStack) - 1] : null; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="">Kelas</label>
                                    <select class="form-control" name="b_kelas" id="b_kelas" required>
                                        <option value="">Pilih</option>
                                        <?php $__loopStack = $__loopStack ?? []; $__loopStack[] = (object)['iteration' => 0, 'index' => -1]; foreach ($guru_kelas as $gk): $loop = $__loopStack[count($__loopStack) - 1]; $loop->iteration++; $loop->index++; ?>
                                            <option value="<?= e($gk->kelas->id) ?>"><?= e($gk->kelas->nama_kelas) ?></option>
                                        <?php endforeach; array_pop($__loopStack); $loop = !empty($__loopStack) ? $__loopStack[count($__loopStack) - 1] : null; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="">Waktu Jam</label>
                                    <input type="number" name="b_jam" class="form-control" value="0" required>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="">Waktu Menit</label>
                                    <input type="number" name="b_menit" class="form-control" value="0" required>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-lg-12">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="b_acak" name="b_acak" value="1">
                                    <label class="custom-control-label" for="b_acak">Acak Soal Siswa</label>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-2" style="max-height: 300px;">
                            <div class="col-lg-12">
                                <div class="table-responsive mt-3" style="overflow-x: scroll;">
                                    <table id="datatable-table" class="table text-center text-nowrap">
                                        <thead>
                                            <tr>
                                                <th>Nama</th>
                                                <th>Total Soal</th>
                                                <th>Opsi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $__loopStack = $__loopStack ?? []; $__loopStack[] = (object)['iteration' => 0, 'index' => -1]; foreach ($bank_soal as $bs): $loop = $__loopStack[count($__loopStack) - 1]; $loop->iteration++; $loop->index++; ?>
                                                <?php if ($bs->jenis == 14): ?>
                                                    <tr>
                                                        <td><?= e($bs->nama) ?></td>
                                                        <td><?= e($bs->total_soal) ?></td>
                                                        <td>
                                                            <div class="n-chk">
                                                                <label class="new-control new-radio radio-classic-primary">
                                                                <input type="radio" class="new-control-input" name="kode_bank" value="<?= e($bs->kode) ?>" required>
                                                                <span class="new-control-indicator"></span>Pilih
                                                                </label>
                                                            </div>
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
                    <div class="modal-footer">
                        <button type="reset" value="reset" class="btn" data-dismiss="modal"><i class="flaticon-cancel-12"></i> Cancel</button>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            function uploadImage(e,o){var a=new FormData;a.append("image",e),$.ajax({headers:{"X-CSRF-TOKEN":"<?= e(csrf_token()) ?>"},url:"<?= e(route('summernote_upload')) ?>",cache:!1,contentType:!1,processData:!1,data:a,type:"post",success:function(e){$(o).summernote("insertImage",e)},error:function(e){console.log(e)}})}
            function deleteImage(e){$.ajax({headers:{"X-CSRF-TOKEN":"<?= e(csrf_token()) ?>"},data:{src:e},type:"post",url:"<?= e(route('summernote_delete')) ?>",cache:!1,success:function(e){console.log(e)}})}
            //setInterval(()=>{$(".summernote").summernote({placeholder:"Hello stand alone ui",tabsize:2,height:120,toolbar:[["style",["style"]],["font",["bold","underline","clear"]],["color",["color"]],["para",["ul","ol","paragraph"]],["table",["table"]],["insert",["link","picture","video"]],["view",["fullscreen","help"]]],callbacks:{onImageUpload:function(e,o=this){uploadImage(e[0],o)},onMediaDelete:function(e){deleteImage(e[0].src)}}})},1e3);
            setInterval(() => {
    $(".summernote").summernote({
    placeholder: "Hello stand alone ui",
    tabsize: 2,
    height: 120,
    toolbar: [
        ["style", ["style"]],
        ["font", ["bold", "underline", "clear"]],
        ["color", ["color"]],
        ["para", ["ul", "ol", "paragraph"]],
        ["table", ["table"]],
        ["insert", ["link", "picture", "video", "mathjax", "insertlatex", "uploadAudio", "insertAudio","imageForChoiceAnswer"]],
        ["view", ["codeview", "fullscreen", "help"]]
    ],
    buttons: {
        mathjax: function(context) {
            var ui = $.summernote.ui;
            return ui.button({
                contents: '<i class="fa fa-external-link-alt"/> Math Editor',
                tooltip: 'Open LaGrida LaTeX Editor',
                click: function () {
                    alert("Copy the LaTeX code (e.g. \\frac{a}{b}) and paste it in your note using \\( ... \\)");
                    window.open("https://latexeditor.lagrida.com/", "_blank", "width=1000,height=700");
                }
            }).render();
        },
        insertlatex: function(context) {
            var ui = $.summernote.ui;
            return ui.button({
                contents: '<i class="fa fa-superscript"/> Insert Math',
                tooltip: 'Insert LaTeX Formula',
                click: function () {
                    var latex = prompt("Enter LaTeX code (e.g. \\frac{a}{b}):", "\\frac{a}{b}");
                    if (latex) {
                        const formula = `\\(${latex}\\)`;
                        context.invoke('editor.pasteHTML', formula);
                        if (window.MathJax) {
                            MathJax.typesetPromise();
                        }
                    }
                }
            }).render();
        },
        uploadAudio: function(context) {
            var ui = $.summernote.ui;
            return ui.button({
                contents: '<i class="fa fa-external-link-alt"/> Upload Audio',
                tooltip: 'Open Upload Audio',
                click: function () {
                    alert("Upload audio and paste link to insert audio menu");
                    window.open("https://ujian.smpitinsansejahtera.sch.id/uploads/audio.php", "_blank", "width=1000,height=700");
                }
            }).render();
        },

        imageForChoiceAnswer: function(context) {
            var ui = $.summernote.ui;
            return ui.button({
                contents: '<i class="fa fa-external-link-alt"/>Gambar Untuk Pilihan Jawaban',
                tooltip: 'Open Upload Image link',
                click: function () {
                    alert("Upload Image and paste link to Choice Answer A,B,C,D or E");
                    window.open("https://ujian.smpitinsansejahtera.sch.id/uploads/image.php", "_blank", "width=1000,height=700");
                }
            }).render();
        },

        insertAudio: function(context) {
            var ui = $.summernote.ui;
            return ui.button({
                contents: '<i class="fa fa-music"/> Insert Audio',
                tooltip: 'Insert Audio File or URL',
                click: function () {
                    var url = prompt("Enter audio URL (MP3):");
                    if (url) {
                        const audioTag = `<audio controls style="margin-top:10px;"><source src="${url}" type="audio/mpeg">Your browser does not support the audio element.</audio><br/>`;
                        context.invoke('editor.pasteHTML', audioTag);
                    }
                }
            }).render();
        }
    },
    callbacks: {
        onImageUpload: function(files, editor) {
            uploadImage(files[0], this);
        },
        onMediaDelete: function(target) {
            deleteImage(target[0].src);
        },
        onChange: function(contents, $editable) {
            if (window.MathJax) {
                MathJax.typesetPromise();
            }
        }
    }
});

}, 1000);

            var no_soal = 1;

            $(document).ready(function() {
                $('.tambah-soal').click(function() {
                    $('.tambah-soal-menu').toggle();
                });
            });

            $('.tambah-pg').click(function(e) {
                e.preventDefault(); $('.tambah-soal-menu').toggle(); $('html, body').animate({ scrollTop: $('.isi_soal:last').offset().top }, 1000);
                const pg = `
                    <div class="isi_soal">
                    <input type="hidden" name="tipe_soal[]" value="1" hidden>
                    <input type="hidden" name="pg_1_answer[]" value="" hidden>
                    <input type="hidden" name="pg_2_answer[]" value="" hidden>
                    <input type="hidden" name="pg_3_answer[]" value="" hidden>
                    <input type="hidden" name="pg_4_answer[]" value="" hidden>
                    <input type="hidden" name="pg_5_answer[]" value="" hidden>
                    <hr>
                        <div class="form-group">
                            <label for="">Soal No . ` + no_soal + `</label>
                            <textarea name="soal[]" cols="30" rows="2" class="summernote" wrap="hard"></textarea>
                        </div>
                        <div class="row mt-2">
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="">Pilihan A</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon5">A</span>
                                        </div>
                                        <input type="text" name="pg_1[]" class="form-control" placeholder="Opsi A" autocomplete="off" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="">Pilihan B</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon5">B</span>
                                        </div>
                                        <input type="text" name="pg_2[]" class="form-control" placeholder="Opsi B" autocomplete="off" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="">Pilihan C</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon5">C</span>
                                        </div>
                                        <input type="text" name="pg_3[]" class="form-control" placeholder="Opsi C" autocomplete="off" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="">Pilihan D</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon5">D</span>
                                        </div>
                                        <input type="text" name="pg_4[]" class="form-control" placeholder="Opsi D" autocomplete="off" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 d-none">
                                <div class="form-group">
                                    <label for="">Pilihan E</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon5">E</span>
                                        </div>
                                        <input value="null" type="text" name="pg_5[]" class="form-control" placeholder="Opsi E" autocomplete="off" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="">Jawaban</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon5">
                                                <svg viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1">
                                                    <polyline points="20 6 9 17 4 12"></polyline>
                                                </svg>
                                            </span>
                                        </div>
                                        <input type="text" name="jawaban[]" class="form-control" placeholder="Contoh : A" autocomplete="off" required pattern="^([A-Ea-e])+$" maxlength="1">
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

            $('.tambah-pg_multiple_choice').click(function(e) {
                e.preventDefault(); $('.tambah-soal-menu').toggle(); $('html, body').animate({ scrollTop: $('.isi_soal:last').offset().top }, 1000);
                const pg = `
                    <div class="isi_soal">
                    <input type="hidden" name="tipe_soal[]" value="11" hidden>
                    <input type="hidden" name="pg_1_answer[]" value="" hidden>
                    <input type="hidden" name="pg_2_answer[]" value="" hidden>
                    <input type="hidden" name="pg_3_answer[]" value="" hidden>
                    <input type="hidden" name="pg_4_answer[]" value="" hidden>
                    <input type="hidden" name="pg_5_answer[]" value="" hidden>
                    <hr>
                        <div class="form-group">
                            <label for="">Soal No . ` + no_soal + `</label>
                            <textarea name="soal[]" cols="30" rows="2" class="summernote" wrap="hard"></textarea>
                        </div>
                        <div class="row mt-2">
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="">Pilihan A</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon5">A</span>
                                        </div>
                                        <input type="text" name="pg_1[]" class="form-control" placeholder="Opsi A" autocomplete="off" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="">Pilihan B</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon5">B</span>
                                        </div>
                                        <input type="text" name="pg_2[]" class="form-control" placeholder="Opsi B" autocomplete="off" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="">Pilihan C</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon5">C</span>
                                        </div>
                                        <input type="text" name="pg_3[]" class="form-control" placeholder="Opsi C" autocomplete="off" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="">Pilihan D</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon5">D</span>
                                        </div>
                                        <input type="text" name="pg_4[]" class="form-control" placeholder="Opsi D" autocomplete="off" required>
                                    </div>
                                </div>
                            </div>
                             <div class="col-lg-4 d-none">
                                <div class="form-group">
                                    <label for="">Pilihan E</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon5">E</span>
                                        </div>
                                        <input value="null" type="text" name="pg_5[]" class="form-control" placeholder="Opsi E" autocomplete="off" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="">Jawaban</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon5">
                                                <svg viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1">
                                                    <polyline points="20 6 9 17 4 12"></polyline>
                                                </svg>
                                            </span>
                                        </div>
                                        <input type="text" name="jawaban[]" class="form-control" placeholder="Contoh : ABC" autocomplete="off" required pattern="^[A-Ea-e]+$" maxlength="5">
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

            $('.tambah-benar_salah').click(function(e) {
                e.preventDefault(); $('.tambah-soal-menu').toggle(); $('html, body').animate({ scrollTop: $('.isi_soal:last').offset().top }, 1000);
                const pg = `
                    <div class="isi_soal">
                    <input type="hidden" name="tipe_soal[]" value="12" hidden>
                    <input type="hidden" name="pg_1_answer[]" value="" hidden>
                    <input type="hidden" name="pg_2_answer[]" value="" hidden>
                    <input type="hidden" name="pg_3_answer[]" value="" hidden>
                    <input type="hidden" name="pg_4_answer[]" value="" hidden>
                    <input type="hidden" name="pg_5_answer[]" value="" hidden>
                    <hr>
                        <div class="form-group">
                            <label for="">Soal No . ` + no_soal + `</label>
                            <textarea name="soal[]" cols="30" rows="2" class="summernote" wrap="hard"></textarea>
                        </div>
                        <div class="row mt-2">
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="">Jawaban</label>
                                    <div class="custom-control custom-radio d-inline-block mr-3 ml-3">
                                        <input type="radio" id="jawaban_benar${no_soal}" name="soal${no_soal}" class="custom-control-input" value="B" required onchange="document.getElementById('jawaban${no_soal}').value = this.value;">
                                        <label class="custom-control-label text-black" for="jawaban_benar${no_soal}">Benar</label>
                                    </div>
                                    <div class="custom-control custom-radio d-inline-block">
                                        <input type="radio" id="jawaban_salah${no_soal}" name="soal${no_soal}" class="custom-control-input" value="S" required onchange="document.getElementById('jawaban${no_soal}').value = this.value;">
                                        <label class="custom-control-label text-black" for="jawaban_salah${no_soal}">Salah</label>
                                    </div>
                                    <input type="hidden" name="pg_1[]" value="" hidden autocomplete="off">
                                    <input type="hidden" name="pg_2[]" value="" hidden autocomplete="off">
                                    <input type="hidden" name="pg_3[]" value="" hidden autocomplete="off">
                                    <input type="hidden" name="pg_4[]" value="" hidden autocomplete="off">
                                    <input type="hidden" name="pg_5[]" value="" hidden autocomplete="off">
                                    <input type="hidden" id="jawaban${no_soal}" name="jawaban[]" value="" hidden>
                                </div>
                            </div>
                        </div>
                        <a href="javascript:void(0);" class="btn btn-danger hapus-pg">Hapus</a>
                    </div>
                `;

                $('#soal_pg').append(pg);
                no_soal++;
            });

            $('.tambah-mencocokan_pernyataan').click(function(e) {
                e.preventDefault(); $('.tambah-soal-menu').toggle(); $('html, body').animate({ scrollTop: $('.isi_soal:last').offset().top }, 1000);
                const pg = `
                    <div class="isi_soal">
                        <input type="hidden" name="tipe_soal[]" value="13" hidden>
                        <input type="hidden" name="no_soal_13[]" value="${no_soal}" hidden>
                        <input type="hidden" name="pg_1[]" value="" hidden>
                        <input type="hidden" name="pg_2[]" value="" hidden>
                        <input type="hidden" name="pg_3[]" value="" hidden>
                        <input type="hidden" name="pg_4[]" value="" hidden>
                        <input type="hidden" name="pg_5[]" value="" hidden>
                        <hr>
                        <div class="form-group">
                            <label for="">Soal No . ${no_soal}</label>
                            <textarea name="soal[]" cols="30" rows="2" class="summernote" wrap="hard"></textarea>
                        </div>
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    Pernyataan Kiri
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    Pernyataan Kanan
                                </div>
                            </div>
                        </div>
                        <div class="isi_jawaban">
                            <div class="row row-pernyataan">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text pernyataan1"></span></div>
                                            <input type="text" name="pg_1_${no_soal}[]" class="form-control" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text pernyataan2"></span>
                                            </div>
                                            <input type="text" name="pg_1_${no_soal}_answer[]" class="form-control" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row row-pernyataan">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text pernyataan2"></span></div>
                                            <input type="text" name="pg_1_${no_soal}[]" class="form-control" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text pernyataan1"></span>
                                            </div>
                                            <input type="text" name="pg_1_${no_soal}_answer[]" class="form-control" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <a href="javascript:void(0);" class="btn btn-secondary tambah-choice" data-index_warna=2 onclick="addChoice(this, 'pg_1_${no_soal}[]', 'pg_1_${no_soal}_answer[]')">Tambah Pilihan</a>

                        <hr>
                        <div class="isi_pengecoh">
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label for="">Pertanyaan Jebakan</label>
                                        <textarea name="pg_1_${no_soal}_pengecoh" class="form-control" placeholder="Jebakan1&#10;Jebakan2&#10;Dst... (gunakan enter untuk membuat pilihan jebakan)" rows="3"></textarea>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <input type="hidden" name="jawaban[]" value="" hidden autocomplete="off">

                        <a href="javascript:void(0);" class="btn btn-danger hapus-pg">Hapus</a>
                    </div>
                `;



                $('#soal_pg').append(pg);
                no_soal++;
            });

            $('.tambah-essay').click(function(e) {
                e.preventDefault(); $('.tambah-soal-menu').toggle(); $('html, body').animate({ scrollTop: $('.isi_soal:last').offset().top }, 1000);
                const essayHtml = `
                    <div class="isi_soal">
                        <input type="hidden" name="tipe_soal[]" value="15" hidden>
                        <input type="hidden" name="pg_1[]" value="" hidden>
                        <input type="hidden" name="pg_2[]" value="" hidden>
                        <input type="hidden" name="pg_3[]" value="" hidden>
                        <input type="hidden" name="pg_4[]" value="" hidden>
                        <input type="hidden" name="pg_5[]" value="" hidden>
                        <hr>
                        <div class="form-group">
                            <label for="">Soal No . ` + no_soal + ` <span class="badge badge-info ml-1">Essai</span></label>
                            <textarea name="soal[]" cols="30" rows="2" class="summernote" wrap="hard"></textarea>
                        </div>
                        <div class="row mt-2">
                            <div class="col-lg-10">
                                <div class="form-group">
                                    <label for="">Kunci Jawaban <small class="text-muted">(opsional — untuk penilaian otomatis AI / lokal)</small></label>
                                    <textarea name="jawaban[]" cols="30" rows="2" class="form-control" placeholder="Tulis kunci jawaban essai..."></textarea>
                                </div>
                            </div>
                            <div class="col-lg-2">
                                <div class="form-group">
                                    <label for="">Bobot Nilai</label>
                                    <input type="number" name="bobot_essay[]" class="form-control" value="10" min="1" max="100" required>
                                </div>
                            </div>
                        </div>
                        <a href="javascript:void(0);" class="btn btn-danger hapus-pg">Hapus</a>
                    </div>
                `;
                $('#soal_pg').append(essayHtml);
                no_soal++;
            });

            $("#soal_pg").on("click",".isi_soal .hapus-pg",function(){$(this).parents(".isi_soal").remove(),--no_soal});
        });

        function addChoice(element, leftName, rightName) {
            const parent = $(element).closest('.isi_soal');
            const rowCount = parent.find('.row-pernyataan').length;
            $(element).data('index_warna', $(element).data('index_warna') + 1);
            if (rowCount < 10) {
                const rowHtml = `
                    <div class="row row-pernyataan">
                        <div class="col-lg-6">
                            <div class="form-group">
                                <div class="input-group">
                                    <div class="input-group-prepend"><span class="input-group-text pernyataan${$(element).data('index_warna')}" onclick="hapusPilihan(this)" style="border-radius: 0px 5px 5px 0px; padding: 0px 8px;"><span style="font-size: 14px; font-weight: bold; cursor: pointer">X</span></span></div>
                                    <input type="text" name="${leftName}" class="form-control" required>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group">
                                <div class="input-group">
                                    <div class="input-group-prepend"><span class="input-group-text pernyataan${$(element).data('index_warna')}"></span></div>
                                    <input type="text" name="${rightName}" class="form-control" required>
                                </div>
                            </div>
                        </div>
                    </div>`;
                parent.find('.isi_jawaban').append(rowHtml);
            } else {
                Swal.fire({
                    title: 'Maksimal 10 pilihan',
                    text: "Anda sudah mencapai batas maksimal pilihan",
                    icon: 'warning',
                    confirmButtonText: 'Ok'
                });
            }
        }

        function hapusPilihan(element) {
            $(element).closest('.row').remove();
        }

        // $(document).ready(function(){$(".data-tabel-bank-soal").on("click",function(e){var t=$(this);e.preventDefault(),swal({title:"yakin di hapus?",text:"data yang berkaitan akan dihapus dan tidak bisa di kembalikan!",type:"warning",showCancelButton:!0,cancelButtonText:"tidak",confirmButtonText:"ya, hapus",padding:"2em"}).then(function(e){e.value&&t.parent("form").submit()})}),$("#datatable-table").DataTable({scrollY:"300px",scrollX:!0,scrollCollapse:!0,paging:!0,oLanguage:{oPaginate:{sPrevious:'<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-left"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>',sNext:'<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-right"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>'},sInfo:"tampilkan halaman _PAGE_ dari _PAGES_",sSearch:'<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>',sSearchPlaceholder:"Cari Data...",sLengthMenu:"Hasil :  _MENU_"},stripeClasses:[],lengthMenu:[[-1,5,10,25,50],["All",5,10,25,50]]})});
    </script>

    <?= session('pesan') ?>
<?php $this->endSection(); ?>
