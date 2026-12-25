<?php $this->extend('template.main'); ?>
<?php $this->section('content'); ?>
    <?php $this->includeView('template.navbar.admin'); ?>
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
    <div id="content" class="main-content">
        <a href="javascript:void(0);" class="btn btn-primary tambah-essay" style="position: fixed; right: -10px; top: 50%; z-index: 9999;">Tambah Soal</a>
        <div class="layout-px-spacing">
            <form action="<?= e(url('/admin/ujian/create_essay')) ?>" method="POST" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <div class="row layout-top-spacing">
                    <div class="col-lg-12 layout-spacing">
                        <div class="widget shadow p-3">
                            <div class="widget-heading">
                                <h5>Buat Ujian Essay / Subjektif</h5>
                                <div class="row mt-2">
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label>Guru</label>
                                            <select name="guru_id" class="form-control" required>
                                                <option value="">Pilih Guru</option>
                                                <?php $__loopStack = $__loopStack ?? []; $__loopStack[] = (object)['iteration' => 0, 'index' => -1]; foreach ($guru as $g): $loop = $__loopStack[count($__loopStack) - 1]; $loop->iteration++; $loop->index++; ?>
                                                    <option value="<?= e($g->id) ?>"><?= e($g->nama_guru) ?></option>
                                                <?php endforeach; array_pop($__loopStack); $loop = !empty($__loopStack) ? $__loopStack[count($__loopStack) - 1] : null; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label>Nama Ujian / Quiz</label>
                                            <input type="text" name="nama" class="form-control" required>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label>Mapel</label>
                                            <select name="mapel" class="form-control" required>
                                                <option value="">Pilih</option>
                                                <?php $__loopStack = $__loopStack ?? []; $__loopStack[] = (object)['iteration' => 0, 'index' => -1]; foreach ($mapel as $mp): $loop = $__loopStack[count($__loopStack) - 1]; $loop->iteration++; $loop->index++; ?>
                                                    <option value="<?= e($mp->id) ?>"><?= e($mp->nama_mapel) ?></option>
                                                <?php endforeach; array_pop($__loopStack); $loop = !empty($__loopStack) ? $__loopStack[count($__loopStack) - 1] : null; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label>Kelas</label>
                                            <select name="kelas" class="form-control" required>
                                                <option value="">Pilih</option>
                                                <?php $__loopStack = $__loopStack ?? []; $__loopStack[] = (object)['iteration' => 0, 'index' => -1]; foreach ($kelas as $kl): $loop = $__loopStack[count($__loopStack) - 1]; $loop->iteration++; $loop->index++; ?>
                                                    <option value="<?= e($kl->id) ?>"><?= e($kl->nama_kelas) ?></option>
                                                <?php endforeach; array_pop($__loopStack); $loop = !empty($__loopStack) ? $__loopStack[count($__loopStack) - 1] : null; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label>Waktu Jam</label>
                                            <input type="number" name="jam" class="form-control" value="0" required>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label>Waktu Menit</label>
                                            <input type="number" name="menit" class="form-control" value="0" required>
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
                            <div class="widget-heading"><h5>Soal Essay</h5></div>
                            <div id="soal_essay">
                                <div class="isi_soal">
                                    <div class="form-group">
                                        <label>Soal No. 1</label>
                                        <textarea name="soal[]" class="summernote" rows="3"></textarea>
                                    </div>
                                    <div class="row mt-2">
                                        <div class="col-lg-8">
                                            <div class="form-group">
                                                <label>Kunci Jawaban <small class="text-muted">(opsional)</small></label>
                                                <textarea name="kunci_jawaban[]" class="form-control" rows="2" placeholder="Kunci jawaban..."></textarea>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label>Bobot Nilai</label>
                                                <input type="number" name="bobot[]" class="form-control" value="10" min="1" max="100">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-4">
                                <button class="btn btn-primary">Submit</button>
                                <a href="<?= e(url('/admin/ujian')) ?>" class="btn btn-danger ml-2">Kembali</a>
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
            var no_soal = 2;
            $('.tambah-essay').click(function() {
                const essay = `<div class="isi_soal"><hr>
                    <div class="form-group"><label>Soal No. ${no_soal}</label><textarea name="soal[]" class="summernote" rows="3"></textarea></div>
                    <div class="row mt-2">
                        <div class="col-lg-8"><div class="form-group"><label>Kunci Jawaban</label><textarea name="kunci_jawaban[]" class="form-control" rows="2"></textarea></div></div>
                        <div class="col-lg-4"><div class="form-group"><label>Bobot Nilai</label><input type="number" name="bobot[]" class="form-control" value="10" min="1" max="100"></div></div>
                    </div>
                    <a href="javascript:void(0);" class="btn btn-danger hapus-essay">Hapus</a></div>`;
                $('#soal_essay').append(essay); no_soal++;
            });
            $("#soal_essay").on("click", ".isi_soal a", function(){ $(this).parents(".isi_soal").remove(); no_soal--; });
        });
    </script>
    <?= session('pesan') ?>
<?php $this->endSection(); ?>
