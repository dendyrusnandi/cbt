@extends('template.main')
@section('content')
    @include('template.navbar.admin')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <div id="content" class="main-content">
        <a href="javascript:void(0);" class="btn btn-primary tambah-essay" style="position: fixed; right: -10px; top: 50%; z-index: 9999;">Tambah Soal</a>
        <div class="layout-px-spacing">
            <form action="{{ url('/admin/ujian/create_essay') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row layout-top-spacing">
                    <div class="col-lg-12 layout-spacing">
                        <div class="widget shadow p-3">
                            <div class="widget-heading">
                                <h5>Buat Ujian Essay / Subjektif</h5>
                                <div class="row mt-2">
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label>Guru</label>
                                            <select name="guru_id" class="form-control" required>
                                                <option value="">Pilih Guru</option>
                                                @foreach ($guru as $g)
                                                    <option value="{{ $g->id }}">{{ $g->nama_guru }}</option>
                                                @endforeach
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
                                                @foreach ($mapel as $mp)
                                                    <option value="{{ $mp->id }}">{{ $mp->nama_mapel }}</option>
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
                                                    <option value="{{ $kl->id }}">{{ $kl->nama_kelas }}</option>
                                                @endforeach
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
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row layout-top-spacing">
                    <div class="col-lg-12 layout-spacing">
                        <div class="widget shadow p-3">
                            <div class="widget-heading"><h5>Soal Essay</h5></div>
                            <div id="soal_essay">
                                <div class="isi_soal">
                                    <div class="form-group">
                                        <label>Soal No. 1</label>
                                        <textarea name="soal[]" class="summernote" rows="3"></textarea>
                                    </div>
                                    <div class="row mt-2">
                                        <div class="col-lg-8">
                                            <div class="form-group">
                                                <label>Kunci Jawaban <small class="text-muted">(opsional)</small></label>
                                                <textarea name="kunci_jawaban[]" class="form-control" rows="2" placeholder="Kunci jawaban..."></textarea>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label>Bobot Nilai</label>
                                                <input type="number" name="bobot[]" class="form-control" value="10" min="1" max="100">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-4">
                                <button class="btn btn-primary">Submit</button>
                                <a href="{{ url('/admin/ujian') }}" class="btn btn-danger ml-2">Kembali</a>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        @include('template.footer')
    </div>
    <script>
        $(document).ready(function() {
            function uploadImage(e,o){var a=new FormData;a.append("image",e),$.ajax({headers:{"X-CSRF-TOKEN":"{{ csrf_token() }}"},url:"{{ route('summernote_upload') }}",cache:!1,contentType:!1,processData:!1,data:a,type:"post",success:function(e){$(o).summernote("insertImage",e)},error:function(e){console.log(e)}})}
            function deleteImage(e){$.ajax({headers:{"X-CSRF-TOKEN":"{{ csrf_token() }}"},data:{src:e},type:"post",url:"{{ route('summernote_delete') }}",cache:!1,success:function(e){console.log(e)}})}
            setInterval(()=>{$(".summernote").summernote({tabsize:2,height:120,toolbar:[["style",["style"]],["font",["bold","underline","clear"]],["color",["color"]],["para",["ul","ol","paragraph"]],["table",["table"]],["insert",["link","picture","video"]],["view",["fullscreen","help"]]],callbacks:{onImageUpload:function(e,o=this){uploadImage(e[0],o)},onMediaDelete:function(e){deleteImage(e[0].src)}}})},1e3);
            var no_soal = 2;
            $('.tambah-essay').click(function() {
                const essay = `<div class="isi_soal"><hr>
                    <div class="form-group"><label>Soal No. ${no_soal}</label><textarea name="soal[]" class="summernote" rows="3"></textarea></div>
                    <div class="row mt-2">
                        <div class="col-lg-8"><div class="form-group"><label>Kunci Jawaban</label><textarea name="kunci_jawaban[]" class="form-control" rows="2"></textarea></div></div>
                        <div class="col-lg-4"><div class="form-group"><label>Bobot Nilai</label><input type="number" name="bobot[]" class="form-control" value="10" min="1" max="100"></div></div>
                    </div>
                    <a href="javascript:void(0);" class="btn btn-danger hapus-essay">Hapus</a></div>`;
                $('#soal_essay').append(essay); no_soal++;
            });
            $("#soal_essay").on("click", ".isi_soal a", function(){ $(this).parents(".isi_soal").remove(); no_soal--; });
        });
    </script>
    {!! session('pesan') !!}
@endsection
