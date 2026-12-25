<?php $this->extend('template.main'); ?>
<?php $this->section('content'); ?>
    <?php $this->includeView('template.navbar.admin'); ?>
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
    <div id="content" class="main-content">
        <a href="javascript:void(0);" class="btn btn-primary tambah-pg" style="position: fixed; right: -10px; top: 50%; z-index: 9999;">Tambah Soal</a>
        <div class="layout-px-spacing">
            <form action="<?= e(url('/admin/bank_soal')) ?>/<?= e($bank_soal->kode) ?>" method="POST" enctype="multipart/form-data">
                <?= method_field('PUT') ?> <?= csrf_field() ?>
                <div class="row layout-top-spacing">
                    <div class="col-lg-12 layout-spacing">
                        <div class="widget shadow p-3">
                            <div class="widget-heading">
                                <h5>Edit Bank Soal</h5>
                                <div class="row mt-2">
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label>Nama Bank Soal</label>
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
                            <div class="widget-heading"><h5>Soal</h5></div>
                            <div id="soal_pg">
                                <?php $index_soal = 1; ?>
                                <?php $__loopStack = $__loopStack ?? []; $__loopStack[] = (object)['iteration' => 0, 'index' => -1]; foreach ($detail_bank_soal as $soal): $loop = $__loopStack[count($__loopStack) - 1]; $loop->iteration++; $loop->index++; ?>
                                    <div class="isi_soal">
                                        <?php if ($index_soal != 1): ?><hr><?php endif; ?>
                                        <div class="form-group">
                                            <label>Soal No. <?= e($index_soal) ?></label>
                                            <textarea name="soal[]" class="summernote" rows="2" required><?= e($soal->soal) ?></textarea>
                                        </div>
                                        <div class="row mt-2">
                                            <div class="col-lg-6"><div class="form-group"><label>Pilihan A</label><textarea name="pg_1[]" class="summernote-pilihan"><?= str_replace('A. ', '', $soal->pg_1) ?></textarea></div></div>
                                            <div class="col-lg-6"><div class="form-group"><label>Pilihan B</label><textarea name="pg_2[]" class="summernote-pilihan"><?= str_replace('B. ', '', $soal->pg_2) ?></textarea></div></div>
                                            <div class="col-lg-6"><div class="form-group"><label>Pilihan C</label><textarea name="pg_3[]" class="summernote-pilihan"><?= str_replace('C. ', '', $soal->pg_3) ?></textarea></div></div>
                                            <div class="col-lg-6"><div class="form-group"><label>Pilihan D</label><textarea name="pg_4[]" class="summernote-pilihan"><?= str_replace('D. ', '', $soal->pg_4) ?></textarea></div></div>
                                            <div class="col-lg-6"><div class="form-group"><label>Pilihan E</label><textarea name="pg_5[]" class="summernote-pilihan"><?= str_replace('E. ', '', $soal->pg_5) ?></textarea></div></div>
                                            <div class="col-lg-6"><div class="form-group"><label>Jawaban</label><input type="text" name="jawaban[]" class="form-control" value="<?= e($soal->jawaban) ?>" required></div></div>
                                        </div>
                                        <?php if ($index_soal != 1): ?><a href="javascript:void(0);" class="btn btn-danger hapus-pg">Hapus</a><?php endif; ?>
                                    </div>
                                    <?php $index_soal++; $no_soal = $index_soal; ?>
                                <?php endforeach; array_pop($__loopStack); $loop = !empty($__loopStack) ? $__loopStack[count($__loopStack) - 1] : null; ?>
                            </div>
                            <div class="mt-4">
                                <button class="btn btn-primary">Simpan</button>
                                <a href="<?= e(url('/admin/bank_soal')) ?>" class="btn btn-danger ml-2">Kembali</a>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <?php $this->includeView('template.footer'); ?>
    </div>
    <script>
        $(document).ready(function() {
            function uploadImage(e,o){var a=new FormData;a.append("image",e),$.ajax({headers:{"X-CSRF-TOKEN":"<?= e(csrf_token()) ?>"},url:"<?= e(route('summernote_upload')) ?>",cache:!1,contentType:!1,processData:!1,data:a,type:"post",success:function(e){$(o).summernote("insertImage",e)},error:function(e){console.log(e)}})}
            function deleteImage(e){$.ajax({headers:{"X-CSRF-TOKEN":"<?= e(csrf_token()) ?>"},data:{src:e},type:"post",url:"<?= e(route('summernote_delete')) ?>",cache:!1,success:function(e){console.log(e)}})}
            setInterval(()=>{$(".summernote").summernote({tabsize:2,height:120,toolbar:[["style",["style"]],["font",["bold","underline","clear"]],["color",["color"]],["para",["ul","ol","paragraph"]],["table",["table"]],["insert",["link","picture","video"]],["view",["fullscreen","help"]]],callbacks:{onImageUpload:function(e,o=this){uploadImage(e[0],o)},onMediaDelete:function(e){deleteImage(e[0].src)}}})},1e3);
            setInterval(()=>{$(".summernote-pilihan").summernote({tabsize:2,height:80,toolbar:[["font",["bold","underline","clear"]],["color",["color"]],["insert",["link","picture"]]],callbacks:{onImageUpload:function(e,o=this){uploadImage(e[0],o)},onMediaDelete:function(e){deleteImage(e[0].src)}}})},1e3);
            var no_soal = "<?= e($no_soal ?? $detail_bank_soal->count() + 1) ?>";
            $('.tambah-pg').click(function() {
                const pg = `<div class="isi_soal"><hr>
                    <div class="form-group"><label>Soal No. ${no_soal}</label><textarea name="soal[]" class="summernote" rows="2" required></textarea></div>
                    <div class="row mt-2">
                        <div class="col-lg-6"><div class="form-group"><label>Pilihan A</label><textarea name="pg_1[]" class="summernote-pilihan"></textarea></div></div>
                        <div class="col-lg-6"><div class="form-group"><label>Pilihan B</label><textarea name="pg_2[]" class="summernote-pilihan"></textarea></div></div>
                        <div class="col-lg-6"><div class="form-group"><label>Pilihan C</label><textarea name="pg_3[]" class="summernote-pilihan"></textarea></div></div>
                        <div class="col-lg-6"><div class="form-group"><label>Pilihan D</label><textarea name="pg_4[]" class="summernote-pilihan"></textarea></div></div>
                        <div class="col-lg-6"><div class="form-group"><label>Pilihan E</label><textarea name="pg_5[]" class="summernote-pilihan"></textarea></div></div>
                        <div class="col-lg-6"><div class="form-group"><label>Jawaban</label><input type="text" name="jawaban[]" class="form-control" required></div></div>
                    </div>
                    <a href="javascript:void(0);" class="btn btn-danger hapus-pg">Hapus</a></div>`;
                $('#soal_pg').append(pg); no_soal++;
            });
            $("#soal_pg").on("click", ".isi_soal a", function(){ $(this).parents(".isi_soal").remove(); no_soal--; });
        });
    </script>
    <?= session('pesan') ?>
<?php $this->endSection(); ?>
