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
        <a href="javascript:void(0);" class="btn btn-primary tambah-pg"
            style="position: fixed; right: -10px; top: 50%; z-index: 9999;">Tambah Soal</a>
        <div class="layout-px-spacing">
            <form action="<?= e(url('/guru/ujian_mencocokan_pernyataan')) ?>" method="POST" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <div class="row layout-top-spacing">
                    <div class="col-lg-12 layout-spacing">
                        <div class="widget shadow p-3">
                            <div class="widget-heading">
                                <h5 class="">Ujian Mencocokan Pernyataan</h5>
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
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label for="">Waktu Jam</label>
                                            <input type="number" name="jam" class="form-control" value="0"
                                                required>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label for="">Waktu Menit</label>
                                            <input type="number" name="menit" class="form-control" value="0"
                                                required>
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
                                    <div class="form-group">
                                        <label for="">Soal No. 1</label>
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
                                                    </div>
                                                </div>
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

    <div class="modal fade" id="bank_soal" tabindex="-1" role="dialog" aria-labelledby="bank_soalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <form action="<?= e(url('/guru/mencocokan_pernyataan_bank_soal')) ?>" method="POST" enctype="multipart/form-data">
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
                                                <?php if ($bs->jenis == 13): ?>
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
            function uploadImage(e,o){var a=new FormData;a.append("image",e),$.ajax({headers:{"X-CSRF-TOKEN":"<?= e(csrf_token()) ?>"},url:"<?= e(route('summernote_upload')) ?>",cache:!1,contentType:!1,processData:!1,data:a,type:"post",success:function(e){$(o).summernote("insertImage",e)},error:function(e){console.log(e)}})}function deleteImage(e){$.ajax({headers:{"X-CSRF-TOKEN":"<?= e(csrf_token()) ?>"},data:{src:e},type:"post",url:"<?= e(route('summernote_delete')) ?>",cache:!1,success:function(e){console.log(e)}})}setInterval(()=>{$(".summernote").summernote({placeholder:"Hello stand alone ui",tabsize:2,height:120,toolbar:[["style",["style"]],["font",["bold","underline","clear"]],["color",["color"]],["para",["ul","ol","paragraph"]],["table",["table"]],["insert",["link","picture","video"]],["view",["fullscreen","help"]]],callbacks:{onImageUpload:function(e,o=this){uploadImage(e[0],o)},onMediaDelete:function(e){deleteImage(e[0].src)}}})},1e3);
            var no_soal = 2;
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
        });
        // $(document).ready(function(){$(".data-tabel-bank-soal").on("click",function(e){var t=$(this);e.preventDefault(),swal({title:"yakin di hapus?",text:"data yang berkaitan akan dihapus dan tidak bisa di kembalikan!",type:"warning",showCancelButton:!0,cancelButtonText:"tidak",confirmButtonText:"ya, hapus",padding:"2em"}).then(function(e){e.value&&t.parent("form").submit()})}),$("#datatable-table").DataTable({scrollY:"300px",scrollX:!0,scrollCollapse:!0,paging:!0,oLanguage:{oPaginate:{sPrevious:'<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-left"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>',sNext:'<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-right"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>'},sInfo:"tampilkan halaman _PAGE_ dari _PAGES_",sSearch:'<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>',sSearchPlaceholder:"Cari Data...",sLengthMenu:"Hasil :  _MENU_"},stripeClasses:[],lengthMenu:[[-1,5,10,25,50],["All",5,10,25,50]]})});
    </script>

    <?= session('pesan') ?>
<?php $this->endSection(); ?>
