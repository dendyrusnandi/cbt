@extends('template.main')
@section('content')
    @include('template.navbar.admin')

    <div id="content" class="main-content">
        <div class="layout-px-spacing">
            <div class="row layout-top-spacing">
                <div class="col-lg-12 layout-spacing">
                    <div class="widget shadow p-3" style="min-height: 500px;">
                        <div class="widget-heading">
                            <h5>Bank Soal</h5>
                            <button class="btn btn-primary mt-3" data-toggle="modal" data-target="#tambah_bank">Tambah</button>
                        </div>
                        <div class="table-responsive mt-3">
                            <table id="datatable-table" class="table text-center text-nowrap">
                                <thead>
                                    <tr>
                                        <th>Guru</th>
                                        <th>Nama</th>
                                        <th>Jenis</th>
                                        <th>Total Soal</th>
                                        <th>Opsi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($bank_soal as $bs)
                                        <tr>
                                            <td>{{ $bs->guru->nama_guru }}</td>
                                            <td>{{ $bs->nama }}</td>
                                            <td>
                                                @if($bs->jenis == 0) Pilihan Ganda
                                                @elseif($bs->jenis == 1) Soal Subjektif
                                                @elseif($bs->jenis == 11) PG Multiple Choice
                                                @elseif($bs->jenis == 12) Benar Salah
                                                @elseif($bs->jenis == 13) Mencocokan Pernyataan
                                                @elseif($bs->jenis == 14) Soal Objektif
                                                @else - @endif
                                            </td>
                                            <td>{{ $bs->total_soal }} soal</td>
                                            <td>
                                                @if ($bs->jenis == 1)
                                                    <a href="{{ url('/admin/bank_soal_essay/' . $bs->kode) }}" class="btn btn-primary btn-sm"><span data-feather="eye"></span></a>
                                                    <a href="{{ url('/admin/bank_soal_essay/' . $bs->kode) . '/edit' }}" class="btn btn-success btn-sm"><span data-feather="edit"></span></a>
                                                @else
                                                    {{-- jenis 0, 11, 12, 13, 14 semua pakai DetailbankpgModel --}}
                                                    <a href="{{ url('/admin/bank_soal/' . $bs->kode) }}" class="btn btn-primary btn-sm"><span data-feather="eye"></span></a>
                                                    <a href="{{ url('/admin/bank_soal/' . $bs->kode) . '/edit' }}" class="btn btn-success btn-sm"><span data-feather="edit"></span></a>
                                                @endif
                                                <form action="{{ url('/admin/bank_soal/' . $bs->kode) }}" method="post" class="d-inline">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm btn-hapus"><span data-feather="trash"></span></button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @include('template.footer')
    </div>

    <div class="modal fade" id="tambah_bank" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Bank Soal</h5>
                    <button type="button" class="close" data-dismiss="modal">x</button>
                </div>
                <div class="modal-body text-center">
                    <a href="{{ url('/admin/bank_soal/create') }}" class="btn btn-primary mb-2">Soal Objektif (PG)</a>
                    <a href="{{ url('/admin/bank_soal_essay') }}" class="btn btn-info mb-2 ml-2">Soal Subjektif (Essay)</a>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn" data-dismiss="modal">Cancel</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function(){
            $(".btn-hapus").on("click", function(e) {
                var t = $(this);
                e.preventDefault();
                swal({title:"Yakin dihapus?",text:"Data tidak bisa dikembalikan!",type:"warning",showCancelButton:true,cancelButtonText:"Tidak",confirmButtonText:"Ya, hapus",padding:"2em"})
                    .then(function(e){ e.value && t.parent("form").submit() });
            });
            $("#datatable-table").DataTable({scrollY:"400px",scrollX:true,scrollCollapse:true,paging:true,oLanguage:{oPaginate:{sPrevious:'<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-left"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>',sNext:'<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-right"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>'},sInfo:"halaman _PAGE_ dari _PAGES_",sSearch:'<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>',sSearchPlaceholder:"Cari Data...",sLengthMenu:"Hasil : _MENU_"},stripeClasses:[],lengthMenu:[[-1,5,10,25,50],["All",5,10,25,50]]});
        });
    </script>
    {!! session('pesan') !!}
@endsection
