@extends('template.main')
@section('content')
    @include('template.navbar.guru')

    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!--  BEGIN CONTENT AREA  -->
    <div id="content" class="main-content">
        <a href="javascript:void(0);" class="btn btn-primary tambah-pg" style="position: fixed; right: -10px; top: 50%; z-index: 9999;">Tambah Soal</a>
        <div class="layout-px-spacing">
            <form action="{{ url('/guru/bank_soal_benar_salah') }}/{{ $bank_soal->kode }}" method="POST" enctype="multipart/form-data">
                @method('PUT')
                @csrf
                <div class="row layout-top-spacing">
                    <div class="col-lg-12 layout-spacing">
                        <div class="widget shadow p-3">
                            <div class="widget-heading">
                                <h5 class="">Edit Bank Soal Ujian Benar Salah</h5>
                                <div class="row mt-2">
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="">Nama Ujian / Quiz</label>
                                            <input type="text" name="nama" class="form-control" value="{{ $bank_soal->nama }}" required>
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
                                @php
                                    $index_soal = 1;
                                @endphp
                                @foreach ($detail_bank_soal as $soal)
                                    <div class="isi_soal">
                                        @if ($index_soal != 1)
                                            <hr>
                                        @endif
                                        <div class="form-group">
                                            <label for="">Soal No. {{ $index_soal }}</label>
                                            <textarea name="soal[]" cols="30" rows="2" class="summernote" wrap="hard" required>{{ $soal->soal }}</textarea>
                                        </div>
                                        <div class="row mt-2">
                                            <div class="col-lg-4">
                                                <div class="form-group">
                                                    <label for="">Jawaban</label>
                                                    <div class="custom-control custom-radio d-inline-block mr-3 ml-3">
                                                        <input type="radio" 
                                                            id="jawaban_benar<?=$index_soal?>" 
                                                            name="soal<?=$index_soal?>" 
                                                            class="custom-control-input" 
                                                            value="B" 
                                                            required 
                                                            {{ $soal->jawaban == substr($soal->pg_1, 0, 1) ? 'checked' : '' }} 
                                                            onchange="document.getElementById('jawaban<?=$index_soal?>').value = this.value;">
                                                        <label class="custom-control-label text-black" for="jawaban_benar<?=$index_soal?>">Benar</label>
                                                    </div>
                                                    <div class="custom-control custom-radio d-inline-block">
                                                        <input type="radio" 
                                                            id="jawaban_salah<?=$index_soal?>" 
                                                            name="soal<?=$index_soal?>" 
                                                            class="custom-control-input" 
                                                            value="S" 
                                                            required 
                                                            {{ $soal->jawaban == substr($soal->pg_2, 0, 1) ? 'checked' : '' }} 
                                                            onchange="document.getElementById('jawaban<?=$index_soal?>').value = this.value;">
                                                        <label class="custom-control-label text-black" for="jawaban_salah<?=$index_soal?>">Salah</label>
                                                    </div>
                                                    <input type="hidden" id="jawaban<?=$index_soal?>" name="jawaban[]" value="{{$soal->jawaban}}" hidden>
                                                </div>
                                            </div>
                                        </div>
                                        @if ($index_soal != 1)
                                            <a href="javascript:void(0);" class="btn btn-danger hapus-pg">Hapus</a>
                                        @endif
                                    </div>
                                    @php
                                        $index_soal++;
                                        $no_soal = $index_soal;
                                    @endphp
                                @endforeach
                            </div>
                            <div class="mt-4">
                                <button class="btn btn-primary">Submit</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
            <a href="{{ url('/guru/bank_soal') }}" class="btn btn-danger btn-sm"><span data-feather="arrow-left-circle"></span> kembali</a>
        </div>
        @include('template.footer')
    </div>
    <!--  END CONTENT AREA  -->
    <script>
        $(document).ready(function() {
            function uploadImage(e,o){var a=new FormData;a.append("image",e),$.ajax({headers:{"X-CSRF-TOKEN":"{{ csrf_token() }}"},url:"{{ route('summernote_upload') }}",cache:!1,contentType:!1,processData:!1,data:a,type:"post",success:function(e){$(o).summernote("insertImage",e)},error:function(e){console.log(e)}})}function deleteImage(e){$.ajax({headers:{"X-CSRF-TOKEN":"{{ csrf_token() }}"},data:{src:e},type:"post",url:"{{ route('summernote_delete') }}",cache:!1,success:function(e){console.log(e)}})}setInterval(()=>{$(".summernote").summernote({placeholder:"Hello stand alone ui",tabsize:2,height:120,toolbar:[["style",["style"]],["font",["bold","underline","clear"]],["color",["color"]],["para",["ul","ol","paragraph"]],["table",["table"]],["insert",["link","picture","video"]],["view",["fullscreen","help"]]],callbacks:{onImageUpload:function(e,o=this){uploadImage(e[0],o)},onMediaDelete:function(e){deleteImage(e[0].src)}}})},1e3);
            var no_soal = "{{ $no_soal }}";
            $('.tambah-pg').click(function() {
                const pg = `
                    <div class="isi_soal">
                    <hr>
                        <div class="form-group">
                            <label for="">Soal No . ` + no_soal + `</label>
                            <textarea name="soal[]" cols="30" rows="2" class="summernote" wrap="hard" required></textarea>
                        </div>
                        <div class="row mt-2">
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="">Jawaban</label>
                                    <div class="custom-control custom-radio d-inline-block mr-3 ml-3">
                                        <input type="radio" id="jawaban_benar${no_soal}" name="soal${no_soal}" class="custom-control-input" value="B" required onchange="document.getElementById('jawaban${no_soal}').value = this.value;">
                                        <label class="custom-control-label text-black" for="jawaban_benar${no_soal}">Benar</label>
                                    </div>
                                    <div class="custom-control custom-radio d-inline-block">
                                        <input type="radio" id="jawaban_salah${no_soal}" name="soal${no_soal}" class="custom-control-input" value="S" required onchange="document.getElementById('jawaban${no_soal}').value = this.value;">
                                        <label class="custom-control-label text-black" for="jawaban_salah${no_soal}">Salah</label>
                                    </div>
                                    <input type="hidden" id="jawaban${no_soal}" name="jawaban[]" value="" hidden>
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
        })
    </script>

    {!! session('pesan') !!}
@endsection
