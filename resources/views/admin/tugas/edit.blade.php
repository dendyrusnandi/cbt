@extends('template.main')
@section('content')
    @include('template.navbar.admin')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <div id="content" class="main-content">
        <div class="layout-px-spacing">
            <div class="row layout-top-spacing">
                <div class="col-lg-8 layout-spacing">
                    <div class="widget shadow p-3">
                        <div class="widget-heading">
                            <h5>Edit Tugas</h5>
                            <a href="{{ url('/admin/tugas') }}" class="btn btn-danger btn-sm mt-3"><span data-feather="arrow-left-circle"></span> Kembali</a>
                        </div>
                        <form action="{{ url('/admin/tugas/' . $tugas->kode) }}" method="POST" enctype="multipart/form-data" class="mt-3">
                            @csrf @method('PUT')
                            <div class="row">
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label>Guru</label>
                                        <select name="guru_id" class="form-control" required>
                                            @foreach ($guru as $g)
                                                <option value="{{ $g->id }}" {{ $tugas->guru_id == $g->id ? 'selected' : '' }}>{{ $g->nama_guru }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label>Nama Tugas</label>
                                        <input type="text" name="nama_tugas" class="form-control" value="{{ $tugas->nama_tugas }}" required>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label>Mapel</label>
                                        <select name="mapel" class="form-control" required>
                                            <option value="">Pilih</option>
                                            @foreach ($mapel as $mp)
                                                <option value="{{ $mp->id }}" {{ $tugas->mapel_id == $mp->id ? 'selected' : '' }}>{{ $mp->nama_mapel }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label>Kelas</label>
                                        <select name="kelas" class="form-control" required>
                                            <option value="">Pilih</option>
                                            @foreach ($kelas as $kl)
                                                <option value="{{ $kl->id }}" {{ $tugas->kelas_id == $kl->id ? 'selected' : '' }}>{{ $kl->nama_kelas }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label>Tanggal Due</label>
                                        <input type="date" name="tgl" class="form-control" value="{{ date('Y-m-d', strtotime($tugas->due_date)) }}">
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label>Jam Due</label>
                                        <input type="time" name="jam_due" class="form-control" value="{{ date('H:i', strtotime($tugas->due_date)) }}">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Deskripsi Tugas</label>
                                <textarea class="form-control summernote" name="teks" rows="5">{!! $tugas->teks !!}</textarea>
                            </div>
                            @if ($files->count())
                                <div class="mb-3">
                                    <label>File yang sudah ada:</label>
                                    @foreach ($files as $file)
                                        <div><a href="{{ url('/summernote/unduh') }}/{{ $file->nama }}" class="btn btn-sm btn-outline-secondary mt-1">{{ $file->nama }}</a></div>
                                    @endforeach
                                </div>
                            @endif
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="custom-file-container" data-upload-id="fileTugas">
                                        <label>Tambah File <a href="javascript:void(0)" class="custom-file-container__image-clear" title="Clear">x</a></label>
                                        <label class="custom-file-container__custom-file">
                                            <input type="file" class="custom-file-container__custom-file__custom-file-input" name="file_tugas[]" multiple>
                                            <input type="hidden" name="MAX_FILE_SIZE" value="10485760" />
                                            <span class="custom-file-container__custom-file__custom-file-control"></span>
                                        </label>
                                        <div class="custom-file-container__image-preview"></div>
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary btn-sm mt-3"><span data-feather="save"></span> Simpan</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @include('template.footer')
    </div>
    <script>
        $(document).ready(function(){
            $(".summernote").summernote({tabsize:2,height:150,toolbar:[["style",["style"]],["font",["bold","underline","clear"]],["color",["color"]],["para",["ul","ol","paragraph"]],["table",["table"]],["insert",["link","picture","video"]],["view",["fullscreen","help"]]],callbacks:{onImageUpload:function(e,o=this){var t;e=e[0],t=o,(o=new FormData).append("image",e),$.ajax({headers:{"X-CSRF-TOKEN":"{{ csrf_token() }}"},url:"{{ route('summernote_upload') }}",cache:!1,contentType:!1,processData:!1,data:o,type:"post",success:function(e){$(t).summernote("insertImage",e)},error:function(e){console.log(e)}})},onMediaDelete:function(e){e=e[0].src,$.ajax({headers:{"X-CSRF-TOKEN":"{{ csrf_token() }}"},data:{src:e},type:"post",url:"{{ route('summernote_delete') }}",cache:!1,success:function(e){console.log(e)}})}}});
            new FileUploadWithPreview("fileTugas");
        });
    </script>
    {!! session('pesan') !!}
@endsection
