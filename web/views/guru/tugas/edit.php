<?php $this->extend('template.main'); ?>
<?php $this->section('content'); ?>
    <?php $this->includeView('template.navbar.guru'); ?>

    <style>
        .custom-file-label::after{
            background-color: rgba(27, 85, 226, 0.23921568627450981);
            color: #1e8feb;
        }
        .progress{
            display: none;
        }
    </style>
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
    <div id="content" class="main-content">
        <div class="layout-px-spacing">
            <div class="row layout-top-spacing">
                <div class="col-lg-8 layout-spacing">
                    <div class="widget shadow p-3">
                        <div class="widget-heading">
                            <h5 class="">Edit Tugas</h5>
                            <a href="<?= e(url("/guru/tugas")) ?>" class="btn btn-danger btn-sm mt-3"><span data-feather="arrow-left-circle"></span> Kembali</a>
                        </div>
                        <form action="<?= e(url('guru/tugas/' . $tugas->kode)) ?>" method="POST" enctype="multipart/form-data" class="mt-3">
                            <?= csrf_field() ?>
                            <?= method_field('PUT') ?>
                            <div class="row">
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label for="">Nama Tugas</label>
                                        <input type="text" name="nama_tugas" class="form-control" value="<?= e(old('nama_tugas', $tugas->nama_tugas)) ?>" required>
                                        <?php if (has_error('nama_tugas')): $message = validation_error('nama_tugas'); ?>
                                            <div class="text-danger"><?= e($message) ?></div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label for="">Mapel</label>
                                        <select class="form-control" name="mapel" id="mapel_tugas" required>
                                            <option value="">Pilih</option>
                                            <?php $__loopStack = $__loopStack ?? []; $__loopStack[] = (object)['iteration' => 0, 'index' => -1]; foreach ($guru_mapel as $gm): $loop = $__loopStack[count($__loopStack) - 1]; $loop->iteration++; $loop->index++; ?>
                                                <?php if (old('mapel', $tugas->mapel_id) == $gm->mapel->id): ?>
                                                    <option value="<?= e($gm->mapel->id) ?>" selected><?= e($gm->mapel->nama_mapel) ?></option>
                                                <?php else: ?>
                                                    <option value="<?= e($gm->mapel->id) ?>"><?= e($gm->mapel->nama_mapel) ?></option>
                                                <?php endif; ?>
                                            <?php endforeach; array_pop($__loopStack); $loop = !empty($__loopStack) ? $__loopStack[count($__loopStack) - 1] : null; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label for="">Kelas</label>
                                        <select class="form-control" name="kelas" id="kelas_tugas" required>
                                            <option value="">Pilih</option>
                                            <?php $__loopStack = $__loopStack ?? []; $__loopStack[] = (object)['iteration' => 0, 'index' => -1]; foreach ($guru_kelas as $gk): $loop = $__loopStack[count($__loopStack) - 1]; $loop->iteration++; $loop->index++; ?>
                                                <?php if (old('kelas', $tugas->kelas_id) == $gk->kelas->id): ?>
                                                    <option value="<?= e($gk->kelas->id) ?>" selected><?= e($gk->kelas->nama_kelas) ?></option>
                                                <?php else: ?>
                                                    <option value="<?= e($gk->kelas->id) ?>"><?= e($gk->kelas->nama_kelas) ?></option>
                                                <?php endif; ?>
                                            <?php endforeach; array_pop($__loopStack); $loop = !empty($__loopStack) ? $__loopStack[count($__loopStack) - 1] : null; ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="">Text</label>
                                <?php if (has_error('teks')): $message = validation_error('teks'); ?>
                                    <div class="text-danger"><?= e($message) ?></div>
                                <?php endif; ?>
                                <textarea class="form-control summernote" name="teks" id="teks" cols="30" rows="5" wrap="hard">
                                   <?= old('teks', $tugas->teks) ?>
                                </textarea>
                            </div>
                            <div class="form-group">
                                <label for="">Due Date</label>
                                <div class="row">
                                    <div class="col-lg-6"><input type="date" class="form-control" name="tgl" value="<?= e(old('tgl', Str::substr($tugas->due_date, 0, 10))) ?>" required></div>
                                    <div class="col-lg-6"><input type="time" class="form-control" name="jam" value="<?= e(old('jam', Str::substr($tugas->due_date, 11, 5))) ?>" required></div>
                                </div>
                            </div>
                            <?php if ($files): ?>
                            <p>File Sebelumnya</p>
                            <div class="row">
                                <?php $__loopStack = $__loopStack ?? []; $__loopStack[] = (object)['iteration' => 0, 'index' => -1]; foreach ($files as $file): $loop = $__loopStack[count($__loopStack) - 1]; $loop->iteration++; $loop->index++; ?>
                                
                                <?php
                                    $file_info = pathinfo(asset('assets/files/' . $file->nama));
                                    $ekstensi = $file_info['extension'];
                                ?>
                                    <div class="col-lg-6 mt-2 hapus-file" data-src="<?= e($file->nama) ?>" style="cursor: pointer;">
                                        <ul class="list-group list-group-media">
                                            <li class="list-group-item list-group-item-action" style="padding: 0px 10px;">
                                                <div class="media lihat-file position-relative" style="margin-top: 5px; margin-bottom: 5px;">
                                                    <div class="mr-3">
                                                        <?php if ($ekstensi == 'mp4' || $ekstensi == 'mkv' || $ekstensi == 'ogg'): ?>
                                                            <img alt="avatar" src="<?= e(url("/assets/img/docs/mp4.svg")) ?>" class="img-fluid">
                                                        
                                                            <?php elseif ($ekstensi == 'mp3' || $ekstensi == 'mpeg' || $ekstensi == 'm4a'): ?>
                                                                <img alt="avatar" src="<?= e(url("/assets/img/docs/mp3.svg")) ?>" class="img-fluid">
                                                            
                                                            <?php elseif ($ekstensi == 'jpg' || $ekstensi == 'png' || $ekstensi == 'jpeg' || $ekstensi == 'svg' || $ekstensi == 'gif'): ?>
                                                                <img alt="avatar" src="<?= e(asset('assets/files/' . $file->nama)) ?>" class="img-fluid">
                                                            
                                                            <?php elseif ($ekstensi == 'xls' || $ekstensi == 'xlsx' || $ekstensi == 'csv'): ?>
                                                                <img alt="avatar" src="<?= e(url("/assets/img/docs/xls.svg")) ?>" class="img-fluid">
                                                            
                                                            <?php elseif ($ekstensi == 'doc' || $ekstensi == 'docx'): ?>
                                                                <img alt="avatar" src="<?= e(url("/assets/img/docs/doc.svg")) ?>" class="img-fluid">
                                                            
                                                            <?php elseif ($ekstensi == 'pdf'): ?>
                                                                <img alt="avatar" src="<?= e(url("/assets/img/docs/pdf.svg")) ?>" class="img-fluid">
                                                            
                                                            <?php elseif ($ekstensi == 'ppt' || $ekstensi == 'pptx'): ?>
                                                                <img alt="avatar" src="<?= e(url("/assets/img/docs/ppt.svg")) ?>" class="img-fluid">
                                                            <?php else: ?>
                                                                <img alt="avatar" src="<?= e(url("/assets/img/docs/file.png")) ?>" class="img-fluid">
                                                        <?php endif; ?>
                                                    </div>
                                                    <div class="media-body">
                                                        <h6 class="tx-inverse">File <?= e($ekstensi) ?></h6>
                                                        <p class="mg-b-0">klik untuk menghapus file</p>
                                                    </div>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                <?php endforeach; array_pop($__loopStack); $loop = !empty($__loopStack) ? $__loopStack[count($__loopStack) - 1] : null; ?>
                            </div>
                            <hr>
                        <?php endif; ?>
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="custom-file-container" data-upload-id="fileTugas">
                                        <label>Upload File <a href="javascript:void(0)" class="custom-file-container__image-clear" title="Clear Image">x</a></label>
                                        <small>Upload file berukuran dibawah 10mb</small>
                                        <label class="custom-file-container__custom-file file_tugas">
                                            <input type="file" class="custom-file-container__custom-file__custom-file-input" name="file_tugas[]" multiple>
                                            <input type="hidden" name="MAX_FILE_SIZE" value="10485760" />
                                            <span class="custom-file-container__custom-file__custom-file-control"></span>
                                        </label>
                                        <div class="custom-file-container__image-preview"></div>
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary btn-sm"><span data-feather="save"></span> Simpan</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <?php $this->includeView('template.footer'); ?>
    </div>

    <script>
        $(document).ready(function(){$(".summernote").summernote({placeholder:"Hello stand alone ui",tabsize:2,height:120,toolbar:[["style",["style"]],["font",["bold","underline","clear"]],["color",["color"]],["para",["ul","ol","paragraph"]],["table",["table"]],["insert",["link","picture","video"]],["view",["fullscreen","help"]]],callbacks:{onImageUpload:function(e,t=this){var a;e=e[0],a=t,(t=new FormData).append("image",e),$.ajax({headers:{"X-CSRF-TOKEN":"<?= e(csrf_token()) ?>"},url:"<?= e(route('summernote_upload')) ?>",cache:!1,contentType:!1,processData:!1,data:t,type:"post",success:function(e){$(a).summernote("insertImage",e)},error:function(e){console.log(e)}})},onMediaDelete:function(e){e=e[0].src,$.ajax({headers:{"X-CSRF-TOKEN":"<?= e(csrf_token()) ?>"},data:{src:e},type:"post",url:"<?= e(route('summernote_delete')) ?>",cache:!1,success:function(e){console.log(e)}})}}});new FileUploadWithPreview("fileTugas");$(".hapus-file").on("click",function(){const t=$(this);var a=$(this).data("src");swal({title:"yakin di hapus?",text:"file tidak bisa dikembalikan!",type:"warning",showCancelButton:!0,cancelButtonText:"tidak",confirmButtonText:"ya, hapus",padding:"2em"}).then(function(e){e.value&&$.ajax({headers:{"X-CSRF-TOKEN":"<?= e(csrf_token()) ?>"},data:{src:a},type:"post",url:"<?= e(url('/summernote/delete_file')) ?>",cache:!1,success:function(e){t.remove(),swal({title:"Berhasil!",text:"file berhasil di hapus!",type:"success",padding:"2em"})}})})})});
    </script>

    <?= session('pesan') ?>
<?php $this->endSection(); ?>