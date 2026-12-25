<?php $this->extend('template.main'); ?>
<?php $this->section('content'); ?>
    <?php $this->includeView('template.navbar.admin'); ?>

    <!--  BEGIN CONTENT AREA  -->
    <div id="content" class="main-content">
        <div class="layout-px-spacing">
            <div class="row layout-top-spacing">
                <div class="col-lg-12 layout-spacing">
                    <div class="widget shadow p-3" style="min-height: 500px;">
                        <div class="widget-heading">
                            <h5 class="">Semua Ujian / Quiz</h5>
                            <div class="mt-2">
                                <a href="<?= e(url('/admin/ujian/create')) ?>" class="btn btn-primary btn-sm">+ Buat Ujian PG</a>
                                <a href="<?= e(url('/admin/ujian/create_essay')) ?>" class="btn btn-info btn-sm ml-1">+ Buat Ujian Essay</a>
                            </div>
                        </div>
                        <div class="table-responsive mt-3" style="overflow-x: scroll;">
                            <table id="datatable-table" class="table text-center text-nowrap">
                                <thead>
                                    <tr>
                                        <th>Nama Ujian</th>
                                        <th>Guru</th>
                                        <th>Mapel</th>
                                        <th>Kelas</th>
                                        <th>Jenis</th>
                                        <th>Opsi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__loopStack = $__loopStack ?? []; $__loopStack[] = (object)['iteration' => 0, 'index' => -1]; foreach ($ujian as $u): $loop = $__loopStack[count($__loopStack) - 1]; $loop->iteration++; $loop->index++; ?>
                                        <tr style="text-align: left;">
                                            <td><?= e($u->nama) ?></td>
                                            <td><?= e($u->guru->nama_guru) ?></td>
                                            <td><?= e($u->mapel->nama_mapel) ?></td>
                                            <td><?= e($u->kelas->nama_kelas) ?></td>
                                            <td>
                                                <?php if ($u->jenis == 0): ?>
                                                    <span class="badge badge-primary">Pilihan Ganda</span>
                                                <?php elseif ($u->jenis == 1): ?>
                                                    <span class="badge badge-info">Essay/Subjektif</span>
                                                <?php elseif ($u->jenis == 11): ?>
                                                    <span class="badge badge-primary">PG Multiple Choice</span>
                                                <?php elseif ($u->jenis == 12): ?>
                                                    <span class="badge badge-warning">Benar Salah</span>
                                                <?php elseif ($u->jenis == 13): ?>
                                                    <span class="badge badge-secondary">Mencocokan</span>
                                                <?php elseif ($u->jenis == 14): ?>
                                                    <span class="badge badge-success">Soal Objektif</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if ($u->jenis == 1): ?>
                                                    <a href="<?= e(url('/admin/ujian_essay/' . $u->kode)) ?>" class="btn btn-primary btn-sm">
                                                        <span data-feather="eye"></span>
                                                    </a>
                                                <?php else: ?>
                                                    <a href="<?= e(url('/admin/ujian/' . $u->kode)) ?>" class="btn btn-primary btn-sm">
                                                        <span data-feather="eye"></span>
                                                    </a>
                                                <?php endif; ?>

                                                <a href="<?= e(url('/admin/hapus_ujian/' . $u->kode)) ?>" class="btn btn-danger btn-sm btn-hapus">
                                                    <span data-feather="trash"></span>
                                                </a>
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
        <?php $this->includeView('template.footer'); ?>
    </div>
    <!--  END CONTENT AREA  -->

    <script>
        $(document).ready(function(){
            $(".btn-hapus").on("click", function(e) {
                var t = $(this);
                e.preventDefault();
                swal({
                    title: "yakin di hapus?",
                    text: "data ujian dan semua soal yang berkaitan akan dihapus dan tidak bisa di kembalikan!",
                    type: "warning",
                    showCancelButton: true,
                    cancelButtonText: "tidak",
                    confirmButtonText: "ya, hapus",
                    padding: "2em"
                }).then(function(e) {
                    e.value && (document.location.href = t.attr("href"));
                });
            });

            $("#datatable-table").DataTable({
                scrollY: "400px",
                scrollX: true,
                scrollCollapse: true,
                paging: true,
                oLanguage: {
                    oPaginate: {
                        sPrevious: '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-left"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>',
                        sNext: '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-right"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>'
                    },
                    sInfo: "tampilkan halaman _PAGE_ dari _PAGES_",
                    sSearch: '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>',
                    sSearchPlaceholder: "Cari Data...",
                    sLengthMenu: "Hasil :  _MENU_"
                },
                stripeClasses: [],
                lengthMenu: [[-1, 5, 10, 25, 50], ["All", 5, 10, 25, 50]]
            });
        });
    </script>

    <?= session('pesan') ?>
<?php $this->endSection(); ?>
