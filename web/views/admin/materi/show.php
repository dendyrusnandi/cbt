<?php $this->extend('template.main'); ?>
<?php $this->section('content'); ?>
    <?php $this->includeView('template.navbar.admin'); ?>
    <div id="content" class="main-content">
        <div class="layout-px-spacing">
            <div class="row layout-top-spacing">
                <div class="col-lg-12 layout-spacing">
                    <div class="widget shadow">
                        <div class="widget-content-area p-3">
                            <h5><?= e($materi->nama_materi) ?></h5>
                            <table class="mt-3">
                                <tr><th>Guru</th><th> : <?= e($materi->guru->nama_guru) ?></th></tr>
                                <tr><th>Kelas</th><th> : <?= e($materi->kelas->nama_kelas) ?></th></tr>
                                <tr><th>Mapel</th><th> : <?= e($materi->mapel->nama_mapel) ?></th></tr>
                                <tr><th>Waktu</th><th> : <?= e($materi->created_at->diffForHumans()) ?></th></tr>
                            </table>
                            <hr>
                            <div style="overflow-wrap: break-word;">
                                <?= $materi->teks ?>
                            </div>
                            <hr>
                            <?php if ($files->count()): ?>
                                <div class="row">
                                    <?php $__loopStack = $__loopStack ?? []; $__loopStack[] = (object)['iteration' => 0, 'index' => -1]; foreach ($files as $file): $loop = $__loopStack[count($__loopStack) - 1]; $loop->iteration++; $loop->index++; ?>
                                        <?php $ekstensi = pathinfo(asset('assets/files/' . $file->nama), PATHINFO_EXTENSION); ?>
                                        <div class="col-lg-4 mt-2">
                                            <ul class="list-group">
                                                <li class="list-group-item list-group-item-action" style="padding: 0px 10px;">
                                                    <div class="media" style="margin:5px 0;">
                                                        <div class="media-body">
                                                            <h6 class="tx-inverse">File <?= e(strtoupper($ekstensi)) ?></h6>
                                                            <a href="<?= e(url('/summernote/unduh')) ?>/<?= e($file->nama) ?>" class="btn btn-success btn-sm">Download</a>
                                                        </div>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                    <?php endforeach; array_pop($__loopStack); $loop = !empty($__loopStack) ? $__loopStack[count($__loopStack) - 1] : null; ?>
                                </div>
                                <hr>
                            <?php endif; ?>
                            <a href="<?= e(url('/admin/materi')) ?>" class="btn btn-primary mt-3">Kembali</a>
                            <a href="<?= e(url('/admin/materi/' . $materi->kode . '/edit')) ?>" class="btn btn-success mt-3">Edit</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php $this->includeView('template.footer'); ?>
    </div>
    <?= session('pesan') ?>
<?php $this->endSection(); ?>
