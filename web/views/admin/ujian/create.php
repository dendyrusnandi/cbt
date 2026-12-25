<?php $this->extend('template.main'); ?>
<?php $this->section('content'); ?>
    <?php $this->includeView('template.navbar.admin'); ?>
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
    <div id="content" class="main-content">
        <a href="javascript:void(0);" class="btn btn-primary tambah-pg" style="position: fixed; right: -10px; top: 50%; z-index: 9999;">Tambah Soal</a>
        <div class="layout-px-spacing">
            <form action="<?= e(url('/admin/ujian/create')) ?>" method="POST" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <div class="row layout-top-spacing">
                    <div class="col-lg-12 layout-spacing">
                        <div class="widget shadow p-3">
                            <div class="widget-heading">
                                <h5>Buat Ujian Pilihan Ganda</h5>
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
                            <div class="widget-heading"><h5>Soal Ujian</h5></div>
                            <div id="soal_pg">
                                <div class="isi_soal">
                                    <div class="form-group">
                                        <label>Soal No. 1</label>
                                        <textarea name="soal[]" class="summernote" rows="2"></textarea>
                                    </div>
                                    <div class="row mt-2">
                                        <div class="col-lg-4"><div class="form-group"><label>Pilihan A</label><div class="input-group"><div class="input-group-prepend"><span class="input-group-text">A</span></div><input type="text" name="pg_1[]" class="form-control" placeholder="Opsi A" required></div></div></div>
                                        <div class="col-lg-4"><div class="form-group"><label>Pilihan B</label><div class="input-group"><div class="input-group-prepend"><span class="input-group-text">B</span></div><input type="text" name="pg_2[]" class="form-control" placeholder="Opsi B" required></div></div></div>
                                        <div class="col-lg-4"><div class="form-group"><label>Pilihan C</label><div class="input-group"><div class="input-group-prepend"><span class="input-group-text">C</span></div><input type="text" name="pg_3[]" class="form-control" placeholder="Opsi C" required></div></div></div>
                                        <div class="col-lg-4"><div class="form-group"><label>Pilihan D</label><div class="input-group"><div class="input-group-prepend"><span class="input-group-text">D</span></div><input type="text" name="pg_4[]" class="form-control" placeholder="Opsi D" required></div></div></div>
                                        <div class="col-lg-4"><div class="form-group"><label>Pilihan E</label><div class="input-group"><div class="input-group-prepend"><span class="input-group-text">E</span></div><input type="text" name="pg_5[]" class="form-control" placeholder="Opsi E" required></div></div></div>
                                        <div class="col-lg-4"><div class="form-group"><label>Jawaban</label><input type="text" name="jawaban[]" class="form-control" placeholder="Contoh: A" required></div></div>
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
            $('.tambah-pg').click(function() {
                const pg = `<div class="isi_soal"><hr>
                    <div class="form-group"><label>Soal No. ${no_soal}</label><textarea name="soal[]" class="summernote" rows="2"></textarea></div>
                    <div class="row mt-2">
                        <div class="col-lg-4"><div class="form-group"><label>Pilihan A</label><div class="input-group"><div class="input-group-prepend"><span class="input-group-text">A</span></div><input type="text" name="pg_1[]" class="form-control" placeholder="Opsi A" required></div></div></div>
                        <div class="col-lg-4"><div class="form-group"><label>Pilihan B</label><div class="input-group"><div class="input-group-prepend"><span class="input-group-text">B</span></div><input type="text" name="pg_2[]" class="form-control" placeholder="Opsi B" required></div></div></div>
                        <div class="col-lg-4"><div class="form-group"><label>Pilihan C</label><div class="input-group"><div class="input-group-prepend"><span class="input-group-text">C</span></div><input type="text" name="pg_3[]" class="form-control" placeholder="Opsi C" required></div></div></div>
                        <div class="col-lg-4"><div class="form-group"><label>Pilihan D</label><div class="input-group"><div class="input-group-prepend"><span class="input-group-text">D</span></div><input type="text" name="pg_4[]" class="form-control" placeholder="Opsi D" required></div></div></div>
                        <div class="col-lg-4"><div class="form-group"><label>Pilihan E</label><div class="input-group"><div class="input-group-prepend"><span class="input-group-text">E</span></div><input type="text" name="pg_5[]" class="form-control" placeholder="Opsi E" required></div></div></div>
                        <div class="col-lg-4"><div class="form-group"><label>Jawaban</label><input type="text" name="jawaban[]" class="form-control" placeholder="Contoh: A" required></div></div>
                    </div>
                    <a href="javascript:void(0);" class="btn btn-danger hapus-pg">Hapus</a></div>`;
                $('#soal_pg').append(pg); no_soal++;
            });
            $("#soal_pg").on("click", ".isi_soal a", function(){ $(this).parents(".isi_soal").remove(); no_soal--; });
        });
    </script>
    <?= session('pesan') ?>
<?php $this->endSection(); ?>
