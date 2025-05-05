@extends('template.main')
@section('content')
    @include('template.navbar.guru')

    <style>
        .pernyataan1 { background-color: #ffe0b2 !important; }
        .pernyataan2 { background-color: #ffb347 !important; }
        .pernyataan3 { background-color: #ffd700 !important; }
        .pernyataan4 { background-color: #ccff00 !important; }
        .pernyataan5 { background-color: #00ffff !important; }
        .pernyataan6 { background-color: #ffffcc !important; }
        .pernyataan7 { background-color: #90ee90 !important; }
        .pernyataan8 { background-color: #add8e6 !important; }
        .pernyataan9 { background-color: #ffc0cb !important; }
        .pernyataan10 { background-color: #e6e6fa !important; }
        .pernyataan11 { background-color: #ffb347 !important; }
        .pernyataan12 { background-color: #ff69b4 !important; }
        .pernyataan13 { background-color: #00ced1 !important; }
        .pernyataan14 { background-color: #d3d3d3 !important; }
        .pernyataan15 { background-color: #f5f5dc !important; }
        .pernyataan16 { background-color: #e6e6fa !important; }
        .pernyataan17 { background-color: #98ff98 !important; }
        .pernyataan18 { background-color: #ffdab9 !important; }
        .pernyataan19 { background-color: #fff8dc !important; }
        .pernyataan20 { background-color: #ffe4e1 !important; }
    </style>

    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!--  BEGIN CONTENT AREA  -->
    <div id="content" class="main-content">
        <a href="javascript:void(0);" class="btn btn-primary tambah-soal" style="position: fixed; right: -10px; top: 50%; z-index: 9999;">Tambah Soal</a>
        <div class="dropdown-menu tambah-soal-menu" style="position: fixed; right: 10px; left: auto; top: calc(50% + 30px); z-index: 9999;">
            <a href="#" class="dropdown-item tambah-pg">Pilihan Ganda</a>
            <a href="#" class="dropdown-item tambah-pg_multiple_choice">Pilihan Ganda Multiple Choice</a>
            <a href="#" class="dropdown-item tambah-benar_salah">Benar Salah</a>
            <a href="#" class="dropdown-item tambah-mencocokan_pernyataan">Mencocokan Pernyataan</a>
        </div>
        <div class="layout-px-spacing">
            <form action="{{ url('/guru/bank_soal_campuran') }}/{{ $bank_soal->kode }}" method="POST" enctype="multipart/form-data">
                @method('PUT')
                @csrf
                <div class="row layout-top-spacing">
                    <div class="col-lg-12 layout-spacing">
                        <div class="widget shadow p-3">
                            <div class="widget-heading">
                                <h5 class="">Edit Bank Soal Ujian Objektif</h5>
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
                                    @if($soal->tipe_soal == 1)
                                        <div class="isi_soal">
                                            <input type="hidden" name="tipe_soal[]" value="1" hidden>
                                            <input type="hidden" name="pg_1_answer[]" value="" hidden>
                                            <input type="hidden" name="pg_2_answer[]" value="" hidden>
                                            <input type="hidden" name="pg_3_answer[]" value="" hidden>
                                            <input type="hidden" name="pg_4_answer[]" value="" hidden>
                                            <input type="hidden" name="pg_5_answer[]" value="" hidden>
                                            <hr>
                                            <div class="form-group">
                                                <label for="">Soal No . {{ $index_soal }}</label>
                                                <textarea name="soal[]" cols="30" rows="2" class="summernote" wrap="hard" required>{{ $soal->soal }}</textarea>
                                            </div>
                                            <div class="row mt-2">
                                                <div class="col-lg-4">
                                                    <div class="form-group">
                                                        <label for="">Pilihan A</label>
                                                        <div class="input-group">
                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text" id="basic-addon5">A</span>
                                                            </div>
                                                            <input type="text" name="pg_1[]" class="form-control" placeholder="Opsi A" autocomplete="off" required value="{{ str_replace('A. ', '', $soal->pg_1) }}">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4">
                                                    <div class="form-group">
                                                        <label for="">Pilihan B</label>
                                                        <div class="input-group">
                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text" id="basic-addon5">B</span>
                                                            </div>
                                                            <input type="text" name="pg_2[]" class="form-control" placeholder="Opsi B" autocomplete="off" required value="{{ str_replace('B. ', '', $soal->pg_2) }}">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4">
                                                    <div class="form-group">
                                                        <label for="">Pilihan C</label>
                                                        <div class="input-group">
                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text" id="basic-addon5">C</span>
                                                            </div>
                                                            <input type="text" name="pg_3[]" class="form-control" placeholder="Opsi C" autocomplete="off" required value="{{ str_replace('C. ', '', $soal->pg_3) }}">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4">
                                                    <div class="form-group">
                                                        <label for="">Pilihan D</label>
                                                        <div class="input-group">
                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text" id="basic-addon5">D</span>
                                                            </div>
                                                            <input type="text" name="pg_4[]" class="form-control" placeholder="Opsi D" autocomplete="off" required value="{{ str_replace('D. ', '', $soal->pg_4) }}">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4 d-none">
                                                    <div class="form-group">
                                                        <label for="">Pilihan E</label>
                                                        <div class="input-group">
                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text" id="basic-addon5">E</span>
                                                            </div>
                                                            <input value="null" type="text" name="pg_5[]" class="form-control" placeholder="Opsi E" autocomplete="off" required>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4">
                                                    <div class="form-group">
                                                        <label for="">Jawaban</label>
                                                        <div class="input-group">
                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text" id="basic-addon5">
                                                                    <svg viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1">
                                                                        <polyline points="20 6 9 17 4 12"></polyline>
                                                                    </svg>
                                                                </span>
                                                            </div>
                                                            <input type="text" name="jawaban[]" class="form-control" placeholder="Contoh : A" autocomplete="off" required pattern="^([A-Ea-e])+$" maxlength="1" value="{{ $soal->jawaban }}">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <a href="javascript:void(0);" class="btn btn-danger hapus-pg">Hapus</a>
                                        </div>


                                    @elseif($soal->tipe_soal == 11)
                                        <div class="isi_soal">
                                            <input type="hidden" name="tipe_soal[]" value="11" hidden>
                                            <input type="hidden" name="pg_1_answer[]" value="" hidden>
                                            <input type="hidden" name="pg_2_answer[]" value="" hidden>
                                            <input type="hidden" name="pg_3_answer[]" value="" hidden>
                                            <input type="hidden" name="pg_4_answer[]" value="" hidden>
                                            <input type="hidden" name="pg_5_answer[]" value="" hidden>
                                            <hr>
                                            <div class="form-group">
                                                <label for="">Soal No . {{ $index_soal }}</label>
                                                <textarea name="soal[]" cols="30" rows="2" class="summernote" wrap="hard" required>{{ $soal->soal }}</textarea>
                                            </div>
                                            <div class="row mt-2">
                                                <div class="col-lg-4">
                                                    <div class="form-group">
                                                        <label for="">Pilihan A</label>
                                                        <div class="input-group">
                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text" id="basic-addon5">A</span>
                                                            </div>
                                                            <input type="text" name="pg_1[]" class="form-control" placeholder="Opsi A" autocomplete="off" required value="{{ str_replace('A. ', '', $soal->pg_1) }}">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4">
                                                    <div class="form-group">
                                                        <label for="">Pilihan B</label>
                                                        <div class="input-group">
                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text" id="basic-addon5">B</span>
                                                            </div>
                                                            <input type="text" name="pg_2[]" class="form-control" placeholder="Opsi B" autocomplete="off" required value="{{ str_replace('B. ', '', $soal->pg_2) }}">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4">
                                                    <div class="form-group">
                                                        <label for="">Pilihan C</label>
                                                        <div class="input-group">
                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text" id="basic-addon5">C</span>
                                                            </div>
                                                            <input type="text" name="pg_3[]" class="form-control" placeholder="Opsi C" autocomplete="off" required value="{{ str_replace('C. ', '', $soal->pg_3) }}">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4">
                                                    <div class="form-group">
                                                        <label for="">Pilihan D</label>
                                                        <div class="input-group">
                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text" id="basic-addon5">D</span>
                                                            </div>
                                                            <input type="text" name="pg_4[]" class="form-control" placeholder="Opsi D" autocomplete="off" required value="{{ str_replace('D. ', '', $soal->pg_4) }}">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4">
                                                    <div class="form-group">
                                                        <label for="">Pilihan E</label>
                                                        <div class="input-group">
                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text" id="basic-addon5">E</span>
                                                            </div>
                                                            <input type="text" name="pg_5[]" class="form-control" placeholder="Opsi E" autocomplete="off" required value="{{ str_replace('E. ', '', $soal->pg_5) }}">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4">
                                                    <div class="form-group">
                                                        <label for="">Jawaban</label>
                                                        <div class="input-group">
                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text" id="basic-addon5">
                                                                    <svg viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1">
                                                                        <polyline points="20 6 9 17 4 12"></polyline>
                                                                    </svg>
                                                                </span>
                                                            </div>
                                                            <input type="text" name="jawaban[]" class="form-control" placeholder="Contoh : ABC" autocomplete="off" required pattern="^[A-Ea-e]+$" maxlength="5" value="{{ $soal->jawaban }}">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <a href="javascript:void(0);" class="btn btn-danger hapus-pg">Hapus</a>
                                        </div>


                                    @elseif($soal->tipe_soal == 12)
                                        <div class="isi_soal">
                                            <input type="hidden" name="tipe_soal[]" value="12" hidden>
                                            <input type="hidden" name="pg_1_answer[]" value="" hidden>
                                            <input type="hidden" name="pg_2_answer[]" value="" hidden>
                                            <input type="hidden" name="pg_3_answer[]" value="" hidden>
                                            <input type="hidden" name="pg_4_answer[]" value="" hidden>
                                            <input type="hidden" name="pg_5_answer[]" value="" hidden>
                                            <hr>
                                            <div class="form-group">
                                                <label for="">Soal No . {{ $index_soal }}</label>
                                                <textarea name="soal[]" cols="30" rows="2" class="summernote" wrap="hard" required>{{ $soal->soal }}</textarea>
                                            </div>
                                            <div class="row mt-2">
                                                <div class="col-lg-4">
                                                    <div class="form-group">
                                                        <label for="">Jawaban</label>
                                                        <div class="custom-control custom-radio d-inline-block mr-3 ml-3">
                                                            <input type="radio" id="jawaban_benar{{ $index_soal }}" name="soal{{ $index_soal }}" class="custom-control-input" value="B" required onchange="document.getElementById('jawaban{{ $index_soal }}').value = this.value;" {{ $soal->jawaban == 'B' ? 'checked' : '' }}>
                                                            <label class="custom-control-label text-black" for="jawaban_benar{{ $index_soal }}">Benar</label>
                                                        </div>
                                                        <div class="custom-control custom-radio d-inline-block">
                                                            <input type="radio" id="jawaban_salah{{ $index_soal }}" name="soal{{ $index_soal }}" class="custom-control-input" value="S" required onchange="document.getElementById('jawaban{{ $index_soal }}').value = this.value;" {{ $soal->jawaban == 'S' ? 'checked' : '' }}>
                                                            <label class="custom-control-label text-black" for="jawaban_salah{{ $index_soal }}">Salah</label>
                                                        </div>
                                                        <input type="hidden" name="pg_1[]" value="" hidden autocomplete="off">
                                                        <input type="hidden" name="pg_2[]" value="" hidden autocomplete="off">
                                                        <input type="hidden" name="pg_3[]" value="" hidden autocomplete="off">
                                                        <input type="hidden" name="pg_4[]" value="" hidden autocomplete="off">
                                                        <input type="hidden" name="pg_5[]" value="" hidden autocomplete="off">
                                                        <input type="hidden" id="jawaban{{$no_soal}}" name="jawaban[]" value="{{ $soal->jawaban }}" hidden>
                                                    </div>
                                                </div>
                                            </div>
                                            <a href="javascript:void(0);" class="btn btn-danger hapus-pg">Hapus</a>
                                        </div>

                                    @elseif($soal->tipe_soal == 13)
                                        <?php
                                            $pg_1_soal = [];
                                            $pg_1_answer = [];
                                            $pg_1_lines = explode("\n", trim($soal->pg_1));

                                            foreach ($pg_1_lines as $line) {
                                                if(trim($line) == '') continue;

                                                $parts = explode("", $line);
                                                $pg_1_soal[substr($parts[0], 0, 1)] = substr($parts[0], 3);
                                                $pg_1_answer[substr($parts[1], 0, 1)] = substr($parts[1], 3);
                                            }

                                            $pg_2_lines =null;
                                            $pg_2_lines = explode("\n", trim($soal->pg_2));
                                            $pg_pengecoh = [];

                                            foreach ($pg_2_lines as $line) {
                                                if(trim($line) == '') continue;

                                                $pg_pengecoh[] = substr($line, 3);
                                            }
                                            $pg_pengecoh = implode("\n", $pg_pengecoh);
                                        ?>
                                        <div class="isi_soal">
                                            <input type="hidden" name="tipe_soal[]" value="13" hidden>
                                            <input type="hidden" name="no_soal_13[]" value="{{ $index_soal }}" hidden>
                                            <input type="hidden" name="pg_1[]" value="" hidden>
                                            <input type="hidden" name="pg_2[]" value="" hidden>
                                            <input type="hidden" name="pg_3[]" value="" hidden>
                                            <input type="hidden" name="pg_4[]" value="" hidden>
                                            <input type="hidden" name="pg_5[]" value="" hidden>
                                            <hr>
                                            <div class="form-group">
                                                <label for="">Soal No . {{ $index_soal }}</label>
                                                <textarea name="soal[]" cols="30" rows="2" class="summernote" wrap="hard" required>{{ $soal->soal }}</textarea>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <div class="form-group">
                                                        Pernyataan Kiri
                                                    </div>
                                                </div>
                                                <div class="col-lg-6">
                                                    <div class="form-group">
                                                        Pernyataan Kanan
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="isi_jawaban">
                                                <?php $i = 1; ?>
                                                @foreach ($pg_1_soal as $key => $pg_1)
                                                    <div class="row row-pernyataan">
                                                        <div class="col-lg-6">
                                                            <div class="form-group">
                                                                <div class="input-group">
                                                                    @if($i <= 2)
                                                                        <div class="input-group-prepend"><span class="input-group-text pernyataan{{ $i }}"></span></div>
                                                                    @else
                                                                        <div class="input-group-prepend"><span class="input-group-text pernyataan{{ $i }}" onclick="hapusPilihan(this)" style="border-radius: 0px 5px 5px 0px; padding: 0px 8px;"><span style="font-size: 14px; font-weight: bold; cursor: pointer">X</span></span></div>
                                                                    @endif
                                                                    <input type="text" name="pg_1_{{ $index_soal }}[]" class="form-control" required value="{{ $pg_1_soal[$key] }}">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <div class="form-group">
                                                                <div class="input-group">
                                                                    <div class="input-group-prepend">
                                                                        <span class="input-group-text pernyataan{{ $i }}"></span>
                                                                    </div>
                                                                    <input type="text" name="pg_1_{{ $index_soal }}_answer[]" class="form-control" required value="{{ $pg_1_answer[$key] }}">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
    
                                                <?php $i ++; ?>
                                                @endforeach

                                            </div>
                                                    
                                            <a href="javascript:void(0);" class="btn btn-secondary tambah-choice" data-index_warna={{ $i-1 }} onclick="addChoice(this, 'pg_1_{{ $index_soal }}[]', 'pg_1_{{ $index_soal }}_answer[]')">Tambah Pilihan</a>

                                            <hr>
                                            <div class="isi_pengecoh">
                                                <div class="row">
                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <label for="">Pertanyaan Jebakan</label>
                                                            <textarea name="pg_1_{{ $index_soal }}_pengecoh" class="form-control" placeholder="Jebakan1&#10;Jebakan2&#10;Dst... (gunakan enter untuk membuat pilihan jebakan)" rows="3">{{ $pg_pengecoh }}</textarea>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>

                                            <input type="hidden" name="jawaban[]" value="" hidden autocomplete="off">

                                            <a href="javascript:void(0);" class="btn btn-danger hapus-pg">Hapus</a>
                                        </div>


                                    @endif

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
            function uploadImage(e,o){var a=new FormData;a.append("image",e),$.ajax({headers:{"X-CSRF-TOKEN":"{{ csrf_token() }}"},url:"{{ route('summernote_upload') }}",cache:!1,contentType:!1,processData:!1,data:a,type:"post",success:function(e){$(o).summernote("insertImage",e)},error:function(e){console.log(e)}})}function deleteImage(e){$.ajax({headers:{"X-CSRF-TOKEN":"{{ csrf_token() }}"},data:{src:e},type:"post",url:"{{ route('summernote_delete') }}",cache:!1,success:function(e){console.log(e)}})}
            //setInterval(()=>{$(".summernote").summernote({placeholder:"Hello stand alone ui",tabsize:2,height:120,toolbar:[["style",["style"]],["font",["bold","underline","clear"]],["color",["color"]],["para",["ul","ol","paragraph"]],["table",["table"]],["insert",["link","picture","video"]],["view",["fullscreen","help"]]],callbacks:{onImageUpload:function(e,o=this){uploadImage(e[0],o)},onMediaDelete:function(e){deleteImage(e[0].src)}}})},1e3);
            setInterval(() => {
    $(".summernote").summernote({
    placeholder: "Hello stand alone ui",
    tabsize: 2,
    height: 120,
    toolbar: [
        ["style", ["style"]],
        ["font", ["bold", "underline", "clear"]],
        ["color", ["color"]],
        ["para", ["ul", "ol", "paragraph"]],
        ["table", ["table"]],
        ["insert", ["link", "picture", "video", "mathjax", "insertlatex", "uploadAudio", "insertAudio","imageForChoiceAnswer"]],
        ["view", ["codeview", "fullscreen", "help"]]
    ],
    buttons: {
        mathjax: function(context) {
            var ui = $.summernote.ui;
            return ui.button({
                contents: '<i class="fa fa-external-link-alt"/> Math Editor',
                tooltip: 'Open LaGrida LaTeX Editor',
                click: function () {
                    alert("Copy the LaTeX code (e.g. \\frac{a}{b}) and paste it in your note using \\( ... \\)");
                    window.open("https://latexeditor.lagrida.com/", "_blank", "width=1000,height=700");
                }
            }).render();
        },
        insertlatex: function(context) {
            var ui = $.summernote.ui;
            return ui.button({
                contents: '<i class="fa fa-superscript"/> Insert Math',
                tooltip: 'Insert LaTeX Formula',
                click: function () {
                    var latex = prompt("Enter LaTeX code (e.g. \\frac{a}{b}):", "\\frac{a}{b}");
                    if (latex) {
                        const formula = `\\(${latex}\\)`;
                        context.invoke('editor.pasteHTML', formula);
                        if (window.MathJax) {
                            MathJax.typesetPromise();
                        }
                    }
                }
            }).render();
        },
        uploadAudio: function(context) {
            var ui = $.summernote.ui;
            return ui.button({
                contents: '<i class="fa fa-external-link-alt"/> Upload Audio',
                tooltip: 'Open Upload Audio',
                click: function () {
                    alert("Upload audio and paste link to insert audio menu");
                    window.open("https://ujian.smpitinsansejahtera.sch.id/uploads/audio.php", "_blank", "width=1000,height=700");
                }
            }).render();
        },

        imageForChoiceAnswer: function(context) {
            var ui = $.summernote.ui;
            return ui.button({
                contents: '<i class="fa fa-external-link-alt"/>Gambar Untuk Pilihan Jawaban',
                tooltip: 'Open Upload Image link',
                click: function () {
                    alert("Upload Image and paste link to Choice Answer A,B,C,D or E");
                    window.open("https://ujian.smpitinsansejahtera.sch.id/uploads/image.php", "_blank", "width=1000,height=700");
                }
            }).render();
        },

        insertAudio: function(context) {
            var ui = $.summernote.ui;
            return ui.button({
                contents: '<i class="fa fa-music"/> Insert Audio',
                tooltip: 'Insert Audio File or URL',
                click: function () {
                    var url = prompt("Enter audio URL (MP3):");
                    if (url) {
                        const audioTag = `<audio controls style="margin-top:10px;"><source src="${url}" type="audio/mpeg">Your browser does not support the audio element.</audio><br/>`;
                        context.invoke('editor.pasteHTML', audioTag);
                    }
                }
            }).render();
        }
    },
    callbacks: {
        onImageUpload: function(files, editor) {
            uploadImage(files[0], this);
        },
        onMediaDelete: function(target) {
            deleteImage(target[0].src);
        },
        onChange: function(contents, $editable) {
            if (window.MathJax) {
                MathJax.typesetPromise();
            }
        }
    }
});

}, 1000);
            var no_soal = "{{ $no_soal }}";
            
            $('.tambah-soal').click(function() {
                $('.tambah-soal-menu').toggle();
            });

            $('.tambah-pg').click(function(e) {
                e.preventDefault(); $('.tambah-soal-menu').toggle(); $('html, body').animate({ scrollTop: $('.isi_soal:last').offset().top }, 1000);
                const pg = `
                    <div class="isi_soal">
                    <input type="hidden" name="tipe_soal[]" value="1" hidden>
                    <input type="hidden" name="pg_1_answer[]" value="" hidden>
                    <input type="hidden" name="pg_2_answer[]" value="" hidden>
                    <input type="hidden" name="pg_3_answer[]" value="" hidden>
                    <input type="hidden" name="pg_4_answer[]" value="" hidden>
                    <input type="hidden" name="pg_5_answer[]" value="" hidden>
                    <hr>
                        <div class="form-group">
                            <label for="">Soal No . ` + no_soal + `</label>
                            <textarea name="soal[]" cols="30" rows="2" class="summernote" wrap="hard" required></textarea>
                        </div>
                        <div class="row mt-2">
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="">Pilihan A</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon5">A</span>
                                        </div>
                                        <input type="text" name="pg_1[]" class="form-control" placeholder="Opsi A" autocomplete="off" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="">Pilihan B</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon5">B</span>
                                        </div>
                                        <input type="text" name="pg_2[]" class="form-control" placeholder="Opsi B" autocomplete="off" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="">Pilihan C</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon5">C</span>
                                        </div>
                                        <input type="text" name="pg_3[]" class="form-control" placeholder="Opsi C" autocomplete="off" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="">Pilihan D</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon5">D</span>
                                        </div>
                                        <input type="text" name="pg_4[]" class="form-control" placeholder="Opsi D" autocomplete="off" required>
                                    </div>
                                </div>
                            </div>
                           <div class="col-lg-4 d-none">
                                <div class="form-group">
                                    <label for="">Pilihan E</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon5">E</span>
                                        </div>
                                        <input value="null" type="text" name="pg_5[]" class="form-control" placeholder="Opsi E" autocomplete="off" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="">Jawaban</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon5">
                                                <svg viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1">
                                                    <polyline points="20 6 9 17 4 12"></polyline>
                                                </svg>
                                            </span>
                                        </div>
                                        <input type="text" name="jawaban[]" class="form-control" placeholder="Contoh : A" autocomplete="off" required pattern="^([A-Ea-e])+$" maxlength="1">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <a href="javascript:void(0);" class="btn btn-danger hapus-pg">Hapus</a>
                    </div>
                `;

                $('#soal_pg').append(pg);
                no_soal++;
            });

            $('.tambah-pg_multiple_choice').click(function(e) {
                e.preventDefault(); $('.tambah-soal-menu').toggle(); $('html, body').animate({ scrollTop: $('.isi_soal:last').offset().top }, 1000);
                const pg = `
                    <div class="isi_soal">
                    <input type="hidden" name="tipe_soal[]" value="11" hidden>
                    <input type="hidden" name="pg_1_answer[]" value="" hidden>
                    <input type="hidden" name="pg_2_answer[]" value="" hidden>
                    <input type="hidden" name="pg_3_answer[]" value="" hidden>
                    <input type="hidden" name="pg_4_answer[]" value="" hidden>
                    <input type="hidden" name="pg_5_answer[]" value="" hidden>
                    <hr>
                        <div class="form-group">
                            <label for="">Soal No . ` + no_soal + `</label>
                            <textarea name="soal[]" cols="30" rows="2" class="summernote" wrap="hard" required></textarea>
                        </div>
                        <div class="row mt-2">
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="">Pilihan A</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon5">A</span>
                                        </div>
                                        <input type="text" name="pg_1[]" class="form-control" placeholder="Opsi A" autocomplete="off" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="">Pilihan B</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon5">B</span>
                                        </div>
                                        <input type="text" name="pg_2[]" class="form-control" placeholder="Opsi B" autocomplete="off" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="">Pilihan C</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon5">C</span>
                                        </div>
                                        <input type="text" name="pg_3[]" class="form-control" placeholder="Opsi C" autocomplete="off" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="">Pilihan D</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon5">D</span>
                                        </div>
                                        <input type="text" name="pg_4[]" class="form-control" placeholder="Opsi D" autocomplete="off" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 d-none">
                                <div class="form-group">
                                    <label for="">Pilihan E</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon5">E</span>
                                        </div>
                                        <input value="null" type="text" name="pg_5[]" class="form-control" placeholder="Opsi E" autocomplete="off" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="">Jawaban</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon5">
                                                <svg viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1">
                                                    <polyline points="20 6 9 17 4 12"></polyline>
                                                </svg>
                                            </span>
                                        </div>
                                        <input type="text" name="jawaban[]" class="form-control" placeholder="Contoh : ABC" autocomplete="off" required pattern="^[A-Ea-e]+$" maxlength="5">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <a href="javascript:void(0);" class="btn btn-danger hapus-pg">Hapus</a>
                    </div>
                `;

                $('#soal_pg').append(pg);
                no_soal++;
            });

            $('.tambah-benar_salah').click(function(e) {
                e.preventDefault(); $('.tambah-soal-menu').toggle(); $('html, body').animate({ scrollTop: $('.isi_soal:last').offset().top }, 1000);
                const pg = `
                    <div class="isi_soal">
                    <input type="hidden" name="tipe_soal[]" value="12" hidden>
                    <input type="hidden" name="pg_1_answer[]" value="" hidden>
                    <input type="hidden" name="pg_2_answer[]" value="" hidden>
                    <input type="hidden" name="pg_3_answer[]" value="" hidden>
                    <input type="hidden" name="pg_4_answer[]" value="" hidden>
                    <input type="hidden" name="pg_5_answer[]" value="" hidden>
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
                                    <input type="hidden" name="pg_1[]" value="" hidden autocomplete="off">
                                    <input type="hidden" name="pg_2[]" value="" hidden autocomplete="off">
                                    <input type="hidden" name="pg_3[]" value="" hidden autocomplete="off">
                                    <input type="hidden" name="pg_4[]" value="" hidden autocomplete="off">
                                    <input type="hidden" name="pg_5[]" value="" hidden autocomplete="off">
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

            $('.tambah-mencocokan_pernyataan').click(function(e) {
                e.preventDefault(); $('.tambah-soal-menu').toggle(); $('html, body').animate({ scrollTop: $('.isi_soal:last').offset().top }, 1000);
                const pg = `
                    <div class="isi_soal">
                        <input type="hidden" name="tipe_soal[]" value="13" hidden>
                        <input type="hidden" name="no_soal_13[]" value="${no_soal}" hidden>
                        <input type="hidden" name="pg_1[]" value="" hidden>
                        <input type="hidden" name="pg_2[]" value="" hidden>
                        <input type="hidden" name="pg_3[]" value="" hidden>
                        <input type="hidden" name="pg_4[]" value="" hidden>
                        <input type="hidden" name="pg_5[]" value="" hidden>
                        <hr>
                        <div class="form-group">
                            <label for="">Soal No . ${no_soal}</label>
                            <textarea name="soal[]" cols="30" rows="2" class="summernote" wrap="hard" required></textarea>
                        </div>
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    Pernyataan Kiri
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    Pernyataan Kanan
                                </div>
                            </div>
                        </div>
                        <div class="isi_jawaban">
                            <div class="row row-pernyataan">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text pernyataan1"></span></div>
                                            <input type="text" name="pg_1_${no_soal}[]" class="form-control" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text pernyataan2"></span>
                                            </div>
                                            <input type="text" name="pg_1_${no_soal}_answer[]" class="form-control" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row row-pernyataan">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text pernyataan2"></span></div>
                                            <input type="text" name="pg_1_${no_soal}[]" class="form-control" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text pernyataan1"></span>
                                            </div>
                                            <input type="text" name="pg_1_${no_soal}_answer[]" class="form-control" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <a href="javascript:void(0);" class="btn btn-secondary tambah-choice" data-index_warna=2 onclick="addChoice(this, 'pg_1_${no_soal}[]', 'pg_1_${no_soal}_answer[]')">Tambah Pilihan</a>

                        <hr>
                        <div class="isi_pengecoh">
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label for="">Pertanyaan Jebakan</label>
                                        <textarea name="pg_1_${no_soal}_pengecoh" class="form-control" placeholder="Jebakan1&#10;Jebakan2&#10;Dst... (gunakan enter untuk membuat pilihan jebakan)" rows="3"></textarea>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <input type="hidden" name="jawaban[]" value="" hidden autocomplete="off">

                        <a href="javascript:void(0);" class="btn btn-danger hapus-pg">Hapus</a>
                    </div>
                `;



                $('#soal_pg').append(pg);
                no_soal++;
            });

            $("#soal_pg").on("click",".isi_soal .hapus-pg",function(){$(this).parents(".isi_soal").remove(),--no_soal});
        });

        function addChoice(element, leftName, rightName) {
            const parent = $(element).closest('.isi_soal');
            const rowCount = parent.find('.row-pernyataan').length;
            $(element).data('index_warna', $(element).data('index_warna') + 1);
            if (rowCount < 10) {
                const rowHtml = `
                    <div class="row row-pernyataan">
                        <div class="col-lg-6">
                            <div class="form-group">
                                <div class="input-group">
                                    <div class="input-group-prepend"><span class="input-group-text pernyataan${$(element).data('index_warna')}" onclick="hapusPilihan(this)" style="border-radius: 0px 5px 5px 0px; padding: 0px 8px;"><span style="font-size: 14px; font-weight: bold; cursor: pointer">X</span></span></div>
                                    <input type="text" name="${leftName}" class="form-control" required>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group">
                                <div class="input-group">
                                    <div class="input-group-prepend"><span class="input-group-text pernyataan${$(element).data('index_warna')}"></span></div>
                                    <input type="text" name="${rightName}" class="form-control" required>
                                </div>
                            </div>
                        </div>
                    </div>`;
                parent.find('.isi_jawaban').append(rowHtml);
            } else {
                Swal.fire({
                    title: 'Maksimal 10 pilihan',
                    text: "Anda sudah mencapai batas maksimal pilihan",
                    icon: 'warning',
                    confirmButtonText: 'Ok'
                });
            }
        }

        function hapusPilihan(element) {
            $(element).closest('.row').remove();
        }
    </script>

    {!! session('pesan') !!}
@endsection
