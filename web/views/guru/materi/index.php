<?php $this->extend('template.main'); ?>
<?php $this->section('content'); ?>
    <?php $this->includeView('template.navbar.guru'); ?>


    <!--  BEGIN CONTENT AREA  -->
    <div id="content" class="main-content">
        <div class="layout-px-spacing">
            <div class="row layout-top-spacing">
                <div class="col-lg-12 layout-spacing">
                    <div class="widget shadow p-3" style="min-height: 500px;">
                        <div class="row">
                            <div class="col-lg-7">
                                <div class="widget-heading">
                                    <h5 class="">Materi</h5>
                                    <a href="<?= e(url('/guru/materi/create')) ?>" class="btn btn-primary btn-sm mt-3"><span
                                            data-feather="book-open"></span> Tambah Materi</a>
                                </div>
                                <div class="table-responsive mt-3">
                                    <table id="datatable-table" class="table text-center text-nowrap">
                                        <thead>
                                            <tr>
                                                <th>Nama Materi</th>
                                                <th>Mapel</th>
                                                <th>Kelas</th>
                                                <th>Opsi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $__loopStack = $__loopStack ?? []; $__loopStack[] = (object)['iteration' => 0, 'index' => -1]; foreach ($materi as $m): $loop = $__loopStack[count($__loopStack) - 1]; $loop->iteration++; $loop->index++; ?>
                                                <tr>
                                                    <td><?= e($m->nama_materi) ?></td>
                                                    <td><?= e($m->mapel->nama_mapel) ?></td>
                                                    <td><?= e($m->kelas->nama_kelas) ?></td>
                                                    <td>
                                                        <a href="<?= e(url('/guru/materi/' . $m->kode)) ?>"
                                                            class="btn btn-primary btn-sm"><span
                                                                data-feather="eye"></span></a>
                                                        <a href="<?= e(url('/guru/materi/' . $m->kode . '/edit')) ?>"
                                                            class="btn btn-success btn-sm"><span
                                                                data-feather="edit"></span></a>
                                                        <form action="<?= e(url('/guru/materi/' . $m->kode)) ?>" method="post"
                                                            class="d-inline" id="formHapus">
                                                            <?= csrf_field() ?>
                                                            <?= method_field('DELETE') ?>
                                                            <a class="btn btn-danger btn-sm btn-hapus"
                                                                href="javascript:void(0);"><span
                                                                    data-feather="trash"></span></a>
                                                        </form>
                                                    </td>
                                                </tr>
                                            <?php endforeach; array_pop($__loopStack); $loop = !empty($__loopStack) ? $__loopStack[count($__loopStack) - 1] : null; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="col-lg-5 d-flex">
                                <img src="<?= e(url('assets/img')) ?>/materi.svg" class="align-middle" alt=""
                                    style="width: 100%;">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php $this->includeView('template.footer'); ?>
    </div>
    <!--  END CONTENT AREA  -->

    <script>
        $(document).ready(function(){$(".btn-hapus").on("click",function(e){var t=$(this);e.preventDefault(),swal({title:"yakin di hapus?",text:"data yang tidak bisa di kembalikan!",type:"warning",showCancelButton:!0,cancelButtonText:"tidak",confirmButtonText:"ya, hapus",padding:"2em"}).then(function(e){e.value&&t.parent("form").submit()})}),$("#datatable-table").DataTable({scrollY:"300px",scrollX:!0,scrollCollapse:!0,paging:!0,oLanguage:{oPaginate:{sPrevious:'<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-left"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>',sNext:'<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-right"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>'},sInfo:"tampilkan halaman _PAGE_ dari _PAGES_",sSearch:'<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>',sSearchPlaceholder:"Cari Data...",sLengthMenu:"Hasil :  _MENU_"},stripeClasses:[],lengthMenu:[[-1,5,10,25,50],["All",5,10,25,50]]})});
    </script>
    
    <?= session('pesan') ?>
<?php $this->endSection(); ?>
