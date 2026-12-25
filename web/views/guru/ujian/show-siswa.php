<?php $this->extend('template.main'); ?>
<?php $this->section('content'); ?>
    <?php $this->includeView('template.navbar.guru'); ?>

    <!--  BEGIN CONTENT AREA  -->
    <div id="content" class="main-content">
        <div class="layout-px-spacing">
            <div class="row layout-top-spacing">
                <div class="col-lg-12 layout-spacing">
                    <div class="widget shadow p-3">
                        <div class="widget-heading">
                            <h6 class="text-center"><?= e($ujian->nama) ?></h6>
                            Nama Siswa : <?= e($siswa->nama_siswa) ?>
                        </div>
                        <div class="widget-content">
                            <div class="table-responsive mt-2">
                                <table class="table table-bordered text-nowrap">
                                    <thead>
                                        <tr class="text-center">
                                            <th>No Soal</th>
                                            <th>Kunci Jawaban</th>
                                            <th>Jawaban Siswa</th>
                                            <th>Status</th>
                                            <th>Ragu Ragu</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $__loopStack = $__loopStack ?? []; $__loopStack[] = (object)['iteration' => 0, 'index' => -1]; foreach ($ujian_siswa as $us): $loop = $__loopStack[count($__loopStack) - 1]; $loop->iteration++; $loop->index++; ?>
                                            <tr class="text-center">
                                                <td><?= e($loop->iteration) ?></td>
                                                <td><?= e($us->detailujian->jawaban) ?></td>
                                                <td>
                                                    <?= e(($us->jawaban === null) ? 'TIDAK DIJAWAB' : $us->jawaban) ?>
                                                </td>
                                                <td>
                                                    <?php if ($us->benar === null): ?> TIDAK DIJAWAB <?php endif; ?>
                                                    <?php if ($us->benar == '1'): ?> BENAR <?php endif; ?>
                                                    <?php if ($us->benar == '0'): ?> SALAH <?php endif; ?>
                                                </td>
                                                <td>
                                                    <?= e(($us->ragu == null) ? 'TIDAK' : 'YA') ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; array_pop($__loopStack); $loop = !empty($__loopStack) ? $__loopStack[count($__loopStack) - 1] : null; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <a href="<?= e(url('/guru/ujian/' . $ujian->kode)) ?>" class="btn btn-danger btn-sm"><span data-feather="arrow-left-circle"></span> kembali</a>

        </div>
        <?php $this->includeView('template.footer'); ?>
    </div>
    <!--  END CONTENT AREA  -->
    <?= session('pesan') ?>
    <?php $this->includeView('error.ew-t-p-s'); ?>
<?php $this->endSection(); ?>
