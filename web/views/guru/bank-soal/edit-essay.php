<?php $this->extend('template.main'); ?>
<?php $this->section('content'); ?>
    <?php $this->includeView('template.navbar.guru'); ?>

    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
    <!--  BEGIN CONTENT AREA  -->
    <div id="content" class="main-content">
        <a href="javascript:void(0);" class="btn btn-primary tambah-essay" style="position: fixed; right: -10px; top: 50%; z-index: 9999;">Tambah Soal</a>
        <div class="layout-px-spacing">
            <form action="<?= e(url('/guru/bank_soal_essay')) ?>/<?= e($bank_soal->kode) ?>" method="POST" enctype="multipart/form-data">
                <?= method_field('PUT') ?>
                <?= csrf_field() ?>
                <div class="row layout-top-spacing">
                    <div class="col-lg-12 layout-spacing">
                        <div class="widget shadow p-3">
                            <div class="widget-heading">
                                <h5 class="">Edit Bank Soal Ujian Subjektif</h5>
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
                            <div id="soal_essay">
                                <?php
                                    $index_soal = 1;
                                ?>
                                <?php $__loopStack = $__loopStack ?? []; $__loopStack[] = (object)['iteration' => 0, 'index' => -1]; foreach ($detail_bank_soal as $soal): $loop = $__loopStack[count($__loopStack) - 1]; $loop->iteration++; $loop->index++; ?>
                                    <div class="isi_soal">
                                        <?php if ($index_soal != 1): ?>
                                            <hr>
                                        <?php endif; ?>
                                        <div class="form-group">
                                            <label for="">Soal No. <?= e($index_soal) ?></label>
                                            <textarea name="soal[]" cols="30" rows="2" class="summernote" wrap="hard" required><?= e($soal->soal) ?></textarea>
                                        </div>
                                        <?php if ($index_soal != 1): ?>
                                            <a href="javascript:void(0);" class="btn btn-danger hapus-essay">Hapus</a>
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
            function uploadImage(e,o){var a=new FormData;a.append("image",e),$.ajax({headers:{"X-CSRF-TOKEN":"<?= e(csrf_token()) ?>"},url:"<?= e(route('summernote_upload')) ?>",cache:!1,contentType:!1,processData:!1,data:a,type:"post",success:function(e){$(o).summernote("insertImage",e)},error:function(e){console.log(e)}})}function deleteImage(e){$.ajax({headers:{"X-CSRF-TOKEN":"<?= e(csrf_token()) ?>"},data:{src:e},type:"post",url:"<?= e(route('summernote_delete')) ?>",cache:!1,success:function(e){console.log(e)}})}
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
            var no_soal = "<?= e($no_soal) ?>";
            $('.tambah-essay').click(function() {
                const essay = `
                    <div class="isi_soal mt-2">
                        <div class="form-group">
                            <label for="">Soal No. ` + no_soal + `</label><br>
                            <textarea class="summernote" name="soal[]" cols="30" rows="5" wrap="hard"></textarea>
                        </div>
                        <a href="javascript:void(0);" class="btn btn-danger hapus-essay">Hapus</a>
                    </div>
                `;

                $('#soal_essay').append(essay);
                no_soal++;
            });
            $("#soal_essay").on("click",".isi_soal a",function(){$(this).parents(".isi_soal").remove(),--no_soal});
        });
    </script>

    <?= session('pesan') ?>
<?php $this->endSection(); ?>
