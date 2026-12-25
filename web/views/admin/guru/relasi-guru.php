<?php $this->extend('template.main'); ?>
<?php $this->section('content'); ?>
    <?php $this->includeView('template.navbar.admin'); ?>
    

    <!--  BEGIN CONTENT AREA  -->
<div id="content" class="main-content">
    <div class="layout-px-spacing">
        <h4 class="mt-3">Relasi : <?= e($guru->nama_guru) ?></h4>
        <div class="row layout-top-spacing">
            <div class="col-lg-6 layout-spacing">
                <div class="widget shadow p-3">
                    <div class="widget-heading text-center">
                        <h5 class="text-center">Relasi Guru - Kelas</h5>
                        <form action="" method="POST">
                            <table class="table table-bordered mt-2">
                                <thead>
                                    <tr>
                                        <th>Kelas</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__loopStack = $__loopStack ?? []; $__loopStack[] = (object)['iteration' => 0, 'index' => -1]; foreach ($kelas as $kel): $loop = $__loopStack[count($__loopStack) - 1]; $loop->iteration++; $loop->index++; ?>
                                        <tr>
                                            <td><?= e($kel->nama_kelas) ?></td>
                                            <td>
                                                <label class="new-control new-checkbox checkbox-primary">
                                                    <input type="checkbox" class="new-control-input check-kelas" <?= e(check_kelas($guru->id, $kel->id)) ?>  data-id_guru="<?= e($guru->id) ?>" data-id_kelas="<?= e($kel->id) ?>">
                                                    <span class="new-control-indicator"></span> Mengajar
                                                </label>
                                            </td>
                                        </tr>
                                    <?php endforeach; array_pop($__loopStack); $loop = !empty($__loopStack) ? $__loopStack[count($__loopStack) - 1] : null; ?>
                                </tbody>
                            </table>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="widget shadow p-3">
                    <div class="widget-heading text-center">
                        <h5 class="text-center">Relasi Guru - Mapel</h5>
                        <form action="" method="POST">
                            <table class="table table-bordered mt-2">
                                <thead>
                                    <tr>
                                        <th>Mapel</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__loopStack = $__loopStack ?? []; $__loopStack[] = (object)['iteration' => 0, 'index' => -1]; foreach ($mapel as $m): $loop = $__loopStack[count($__loopStack) - 1]; $loop->iteration++; $loop->index++; ?>
                                        <tr>
                                            <td><?= e($m->nama_mapel) ?></td>
                                            <td>
                                                <label class="new-control new-checkbox checkbox-primary">
                                                    <input type="checkbox" class="new-control-input check-mapel" <?= e(check_mapel($guru->id, $m->id)) ?> data-id_guru="<?= e($guru->id) ?>" data-id_mapel="<?= e($m->id) ?>">
                                                    <span class="new-control-indicator"></span> Mengajar
                                                </label>
                                            </td>
                                        </tr>
                                    <?php endforeach; array_pop($__loopStack); $loop = !empty($__loopStack) ? $__loopStack[count($__loopStack) - 1] : null; ?>
                                </tbody>
                            </table>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <?php $this->includeView('template.footer'); ?>
</div>
<!--  END CONTENT AREA  -->
<script>
    $(document).ready(function(){$(".check-kelas").on("click",function(){var a=$(this).data("id_guru"),e=$(this).data("id_kelas");$.ajax({type:"get",data:{id_guru:a,id_kelas:e},async:!0,url:"<?= e(route('guru_kelas')) ?>",success:function(){swal({title:"Berhasil!",text:"relasi di ubah!",type:"success",padding:"2em"})}})}),$(".check-mapel").on("click",function(){var a=$(this).data("id_guru"),e=$(this).data("id_mapel");$.ajax({type:"get",data:{id_guru:a,id_mapel:e},async:!0,url:"<?= e(route('guru_mapel')) ?>",success:function(){swal({title:"Berhasil!",text:"relasi di ubah!",type:"success",padding:"2em"})}})})});
</script>


    <?= session('pesan') ?>
<?php $this->endSection(); ?>