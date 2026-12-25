<?php $this->extend('template.main'); ?>
<?php $this->section('content'); ?>
    <?php $this->includeView('template.navbar.admin'); ?>
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
    <div id="content" class="main-content">
        <div class="layout-px-spacing">
            <div class="row layout-top-spacing">
                <div class="col-lg-8 layout-spacing">
                    <div class="widget shadow p-3">
                        <div class="widget-heading">
                            <h5>Edit Tugas</h5>
                            <a href="<?= e(url('/admin/tugas')) ?>" class="btn btn-danger btn-sm mt-3"><span data-feather="arrow-left-circle"></span> Kembali</a>
                        </div>
                        <form action="<?= e(url('/admin/tugas/' . $tugas->kode)) ?>" method="POST" enctype="multipart/form-data" class="mt-3">
                            <?= csrf_field() ?> <?= method_field('PUT') ?>
                            <div class="row">
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label>Guru</label>
                                        <select name="guru_id" class="form-control" required>
                                            <?php $__loopStack = $__loopStack ?? []; $__loopStack[] = (object)['iteration' => 0, 'index' => -1]; foreach ($guru as $g): $loop = $__loopStack[count($__loopStack) - 1]; $loop->iteration++; $loop->index++; ?>
                                                <option value="<?= e($g->id) ?>" <?= e($tugas->guru_id == $g->id ? 'selected' : '') ?>><?= e($g->nama_guru) ?></option>
                                            <?php endforeach; array_pop($__loopStack); $loop = !empty($__loopStack) ? $__loopStack[count($__loopStack) - 1] : null; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label>Nama Tugas</label>
                                        <input type="text" name="nama_tugas" class="form-control" value="<?= e($tugas->nama_tugas) ?>" required>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label>Mapel</label>
                                        <select name="mapel" class="form-control" required>
                                            <option value="">Pilih</option>
                                            <?php $__loopStack = $__loopStack ?? []; $__loopStack[] = (object)['iteration' => 0, 'index' => -1]; foreach ($mapel as $mp): $loop = $__loopStack[count($__loopStack) - 1]; $loop->iteration++; $loop->index++; ?>
                                                <option value="<?= e($mp->id) ?>" <?= e($tugas->mapel_id == $mp->id ? 'selected' : '') ?>><?= e($mp->nama_mapel) ?></option>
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
                                                <option value="<?= e($kl->id) ?>" <?= e($tugas->kelas_id == $kl->id ? 'selected' : '') ?>><?= e($kl->nama_kelas) ?></option>
                                            <?php endforeach; array_pop($__loopStack); $loop = !empty($__loopStack) ? $__loopStack[count($__loopStack) - 1] : null; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label>Tanggal Due</label>
                                        <input type="date" name="tgl" class="form-control" value="<?= e(date('Y-m-d', strtotime($tugas->due_date))) ?>">
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label>Jam Due</label>
                                        <input type="time" name="jam_due" class="form-control" value="<?= e(date('H:i', strtotime($tugas->due_date))) ?>">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Deskripsi Tugas</label>
                                <textarea class="form-control summernote" name="teks" rows="5"><?= $tugas->teks ?></textarea>
                            </div>
                            <?php if ($files->count()): ?>
                                <div class="mb-3">
                                    <label>File yang sudah ada:</label>
                                    <?php $__loopStack = $__loopStack ?? []; $__loopStack[] = (object)['iteration' => 0, 'index' => -1]; foreach ($files as $file): $loop = $__loopStack[count($__loopStack) - 1]; $loop->iteration++; $loop->index++; ?>
                                        <div><a href="<?= e(url('/summernote/unduh')) ?>/<?= e($file->nama) ?>" class="btn btn-sm btn-outline-secondary mt-1"><?= e($file->nama) ?></a></div>
                                    <?php endforeach; array_pop($__loopStack); $loop = !empty($__loopStack) ? $__loopStack[count($__loopStack) - 1] : null; ?>
                                </div>
                            <?php endif; ?>
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="custom-file-container" data-upload-id="fileTugas">
                                        <label>Tambah File <a href="javascript:void(0)" class="custom-file-container__image-clear" title="Clear">x</a></label>
                                        <label class="custom-file-container__custom-file">
                                            <input type="file" class="custom-file-container__custom-file__custom-file-input" name="file_tugas[]" multiple>
                                            <input type="hidden" name="MAX_FILE_SIZE" value="10485760" />
                                            <span class="custom-file-container__custom-file__custom-file-control"></span>
                                        </label>
                                        <div class="custom-file-container__image-preview"></div>
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary btn-sm mt-3"><span data-feather="save"></span> Simpan</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <?php $this->includeView('template.footer'); ?>
    </div>
    <script>
        $(document).ready(function(){
            $(".summernote").summernote({tabsize:2,height:150,toolbar:[["style",["style"]],["font",["bold","underline","clear"]],["color",["color"]],["para",["ul","ol","paragraph"]],["table",["table"]],["insert",["link","picture","video"]],["view",["fullscreen","help"]]],callbacks:{onImageUpload:function(e,o=this){var t;e=e[0],t=o,(o=new FormData).append("image",e),$.ajax({headers:{"X-CSRF-TOKEN":"<?= e(csrf_token()) ?>"},url:"<?= e(route('summernote_upload')) ?>",cache:!1,contentType:!1,processData:!1,data:o,type:"post",success:function(e){$(t).summernote("insertImage",e)},error:function(e){console.log(e)}})},onMediaDelete:function(e){e=e[0].src,$.ajax({headers:{"X-CSRF-TOKEN":"<?= e(csrf_token()) ?>"},data:{src:e},type:"post",url:"<?= e(route('summernote_delete')) ?>",cache:!1,success:function(e){console.log(e)}})}}});
            new FileUploadWithPreview("fileTugas");
        });
    </script>
    <?= session('pesan') ?>
<?php $this->endSection(); ?>
