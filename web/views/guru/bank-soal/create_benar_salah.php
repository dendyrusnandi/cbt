<?php $this->extend('template.main'); ?>
<?php $this->section('content'); ?>
    <?php $this->includeView('template.navbar.guru'); ?>

    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
    <!--  BEGIN CONTENT AREA  -->
    <div id="content" class="main-content">
        <a href="javascript:void(0);" class="btn btn-primary tambah-pg"
            style="position: fixed; right: -10px; top: 50%; z-index: 9999;">Tambah Soal</a>
        <div class="layout-px-spacing">
            <form action="<?= e(url('/guru/bank_soal_benar_salah')) ?>" method="POST" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <div class="row layout-top-spacing">
                    <div class="col-lg-12 layout-spacing">
                        <div class="widget shadow p-3">
                            <div class="widget-heading">
                                <h5 class="">Bank Soal Ujian Benar Salah</h5>
                                <a href="javascript:void(0);" class="btn btn-primary my-2" data-toggle="modal"
                                    data-target="#excel_ujian">Import Excel</a>
                                <div class="row mt-2">
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="">Nama Ujian / Quiz</label>
                                            <input type="text" name="nama" class="form-control" required>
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
                                    <div class="form-group">
                                        <label for="">Soal No. 1</label>
                                        <textarea name="soal[]" cols="30" rows="2" class="summernote" wrap="hard" required></textarea>
                                    </div>
                                    <div class="row mt-2">
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label for="">Jawaban</label>
                                                <div class="custom-control custom-radio d-inline-block mr-3 ml-3">
                                                    <input type="radio" id="jawaban_benar1" name="soal1" class="custom-control-input" value="B" required onchange="document.getElementById('jawaban1').value = this.value;">
                                                    <label class="custom-control-label text-black" for="jawaban_benar1">Benar</label>
                                                </div>
                                                <div class="custom-control custom-radio d-inline-block">
                                                    <input type="radio" id="jawaban_salah1" name="soal1" class="custom-control-input" value="S" required onchange="document.getElementById('jawaban1').value = this.value;">
                                                    <label class="custom-control-label text-black" for="jawaban_salah1">Salah</label>
                                                </div>
                                                <input type="hidden" id="jawaban1" name="jawaban[]" value="" hidden>
                                            </div>
                                        </div>
                                    </div>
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
            <form action="<?= e(url('/guru/bank_benar_salah_excel')) ?>" method="POST" enctype="multipart/form-data">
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
                                    <input type="text" name="e_nama" class="form-control" required>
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
                                <a href="<?= e(url('/summernote/unduh')) ?>/template-bank_soal-benar-salah-excel.xlsx" class="btn btn-success"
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
    <script>
        $(document).ready(function() {
            function uploadImage(e,o){var a=new FormData;a.append("image",e),$.ajax({headers:{"X-CSRF-TOKEN":"<?= e(csrf_token()) ?>"},url:"<?= e(route('summernote_upload')) ?>",cache:!1,contentType:!1,processData:!1,data:a,type:"post",success:function(e){$(o).summernote("insertImage",e)},error:function(e){console.log(e)}})}function deleteImage(e){$.ajax({headers:{"X-CSRF-TOKEN":"<?= e(csrf_token()) ?>"},data:{src:e},type:"post",url:"<?= e(route('summernote_delete')) ?>",cache:!1,success:function(e){console.log(e)}})}setInterval(()=>{$(".summernote").summernote({placeholder:"Hello stand alone ui",tabsize:2,height:120,toolbar:[["style",["style"]],["font",["bold","underline","clear"]],["color",["color"]],["para",["ul","ol","paragraph"]],["table",["table"]],["insert",["link","picture","video"]],["view",["fullscreen","help"]]],callbacks:{onImageUpload:function(e,o=this){uploadImage(e[0],o)},onMediaDelete:function(e){deleteImage(e[0].src)}}})},1e3);
            var no_soal = 2;
            $('.tambah-pg').click(function() {
                const pg = `
                    <div class="isi_soal">
                    <hr>
                        <div class="form-group">
                            <label for="">Soal No . ` + no_soal + `</label>
                            <textarea name="soal[]" cols="30" rows="2" class="summernote" wrap="hard" required></textarea>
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
            $("#soal_pg").on("click",".isi_soal a",function(){$(this).parents(".isi_soal").remove(),--no_soal});
        })
    </script>

    <?= session('pesan') ?>
<?php $this->endSection(); ?>
