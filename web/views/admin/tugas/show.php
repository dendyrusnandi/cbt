<?php $this->extend('template.main'); ?>
<?php $this->section('content'); ?>
    <?php $this->includeView('template.navbar.admin'); ?>
    <div id="content" class="main-content">
        <div class="layout-px-spacing">
            <div class="row layout-top-spacing">
                <div class="col-lg-12 layout-spacing">
                    <div class="widget shadow p-3">
                        <div class="widget-heading">
                            <h5><?= e($tugas->nama_tugas) ?></h5>
                        </div>
                        <table class="mt-3">
                            <tr><th>Guru</th><th> : <?= e($tugas->guru->nama_guru) ?></th></tr>
                            <tr><th>Kelas</th><th> : <?= e($tugas->kelas->nama_kelas) ?></th></tr>
                            <tr><th>Mapel</th><th> : <?= e($tugas->mapel->nama_mapel) ?></th></tr>
                            <tr><th>Due Date</th><th> : <?= e($tugas->due_date) ?></th></tr>
                        </table>
                        <hr>
                        <div style="overflow-wrap:break-word;"><?= $tugas->teks ?></div>
                        <hr>
                        <?php if ($files->count()): ?>
                            <div class="row">
                                <?php $__loopStack = $__loopStack ?? []; $__loopStack[] = (object)['iteration' => 0, 'index' => -1]; foreach ($files as $file): $loop = $__loopStack[count($__loopStack) - 1]; $loop->iteration++; $loop->index++; ?>
                                    <?php $ekstensi = pathinfo($file->nama, PATHINFO_EXTENSION); ?>
                                    <div class="col-lg-4 mt-2">
                                        <a href="<?= e(url('/summernote/unduh')) ?>/<?= e($file->nama) ?>" class="btn btn-outline-secondary btn-sm">Download <?= e(strtoupper($ekstensi)) ?></a>
                                    </div>
                                <?php endforeach; array_pop($__loopStack); $loop = !empty($__loopStack) ? $__loopStack[count($__loopStack) - 1] : null; ?>
                            </div>
                            <hr>
                        <?php endif; ?>

                        <h6 class="mt-3">Jawaban Siswa</h6>
                        <div class="table-responsive mt-2">
                            <table class="table table-bordered text-center">
                                <thead>
                                    <tr>
                                        <th>Nama Siswa</th>
                                        <th>Status</th>
                                        <th>Nilai</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__loopStack = $__loopStack ?? []; $__loopStack[] = (object)['iteration' => 0, 'index' => -1]; foreach ($tugas_siswa as $ts): $loop = $__loopStack[count($__loopStack) - 1]; $loop->iteration++; $loop->index++; ?>
                                        <tr>
                                            <td><?= e($ts->siswa->nama_siswa) ?></td>
                                            <td>
                                                <?php if ($ts->jawaban): ?>
                                                    <span class="badge badge-success">Sudah Mengerjakan</span>
                                                <?php else: ?>
                                                    <span class="badge badge-secondary">Belum</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?= e($ts->nilai ?? '-') ?></td>
                                        </tr>
                                    <?php endforeach; array_pop($__loopStack); $loop = !empty($__loopStack) ? $__loopStack[count($__loopStack) - 1] : null; ?>
                                </tbody>
                            </table>
                        </div>

                        <a href="<?= e(url('/admin/tugas')) ?>" class="btn btn-primary mt-3">Kembali</a>
                        <a href="<?= e(url('/admin/tugas/' . $tugas->kode . '/edit')) ?>" class="btn btn-success mt-3">Edit</a>
                    </div>
                </div>
            </div>
        </div>
        <?php $this->includeView('template.footer'); ?>
    </div>
    <?= session('pesan') ?>
<?php $this->endSection(); ?>
