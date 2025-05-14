@extends('template.main')
@section('content')
    @include('template.navbar.siswa')
    <style>
        .btn-white{
            background: #cacaca;
            color: #fff;
        }
        
        .hidden{
            display: none;
        }
    </style>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!--  BEGIN CONTENT AREA  -->
    <div id="content" class="main-content">
        <div class="layout-px-spacing">
            <div class="row layout-top-spacing">
                <div class="col-lg-12 layout-spacing">
                    <div class="widget shadow p-3">
                        <div class="widget-heading">
                            <h5 class="">{{ $ujian->nama }}</h5>
                            <table class="mt-2">
                                <tr>
                                    <th>Kelas</th>
                                    <th>: {{ $ujian->kelas->nama_kelas }}</th>
                                </tr>
                                <tr>
                                    <th>Mapel</th>
                                    <th>: {{ $ujian->mapel->nama_mapel }}</th>
                                </tr>
                                <tr>
                                    <th>Jumlah Soal</th>
                                    <th>: {{ $ujian->detailujian->count() }} Soal</th>
                                </tr>
                                <tr>
                                    <th>Waktu Ujian</th>
                                    <th>: {{ $ujian->jam }} Jam {{ $ujian->menit }} Menit</th>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            @if ($waktu_ujian->selesai === null)    
                <div class="row">
                    <div class="col-lg-9">
                        <form id="examwizard-question" action="{{ url("/siswa/ujian_campuran") }}" method="POST">
                            @csrf
                            <input type="hidden" name="kode" id="kode" value="{{ $ujian->kode }}">
                            <div class="widget shadow p-2">
                                <div class="d-flex float-right">
                                    <div class="badge badge-primary" style="font-size: 18px; font-weight: bold;"><span data-feather="clock"></span> | <span class="jam_skrng">00 : 00 : 00</span></div>
                                </div>
                                <div>
                                    @php
                                        $no = 1;
                                        $soal_hidden = '';
                                    @endphp
                                    @foreach ($pg_siswa as $soal)

                                        @if($soal->detailujian->tipe_soal == '1')
                                            <div class="question {{ $soal_hidden }} question-{{ $no }}" data-question="{{ $no }}">
                                                <div class="widget-heading pl-2 pt-2" style="border-bottom: 1px solid #e0e6ed;">
                                                    <div class="">
                                                        <h6 class="" style="font-weight: bold">Soal No. <span
                                                                class="badge badge-primary no-soal" style="font-size: 1rem">{{ $no }}</span>
                                                            <span class="badge badge-primary ml-2">Soal Pilihan Ganda</span>
                                                        </h6>
                                                    </div>
                                                </div>
    
                                                <div class="widget p-3 mt-3">
                                                    <div class="widget-heading" style="border-bottom: 1px solid #e0e6ed;">
                                                        <h6 class="question-title color-green" style="word-wrap: break-word">
                                                            {!! $soal->detailujian->soal !!}
                                                        </h6>
                                                    </div>
                                                    <div class="widget-content mt-3" style="position: relative;">
                                                        <div class="alert alert-danger hidden"></div>
                                                        <div class="timer-check hidden" style="position: absolute; width: 100%; height: 100%; background-color: rgba(255, 255, 255, 0.5);">
                                                            <h5 style="display: flex; justify-content: center; align-items: center; margin-top: 60px;">
                                                                <span class="badge badge-danger">Waktu Habis!</span>
                                                            </h5>
                                                        </div>
                                                        <div class="green-radio color-green">
                                                            <ol type="A" style="color: #000; margin-left: -20px;">
                                                            <!-- <li class="answer-number">
                                                                    <input type="radio" class="soal-pg" data-alternatetype="radio" name="{{ $soal->detailujian->id }}" value="{{ substr($soal->detailujian->pg_1, 0, 1) }}" id="soal{{ $no }}-{{ substr($soal->detailujian->pg_1, 0 ,1) }}" data-pg_siswa="{{ $soal->id }}" data-noSoal="{{ $no }}" @if($soal->jawaban == substr($soal->detailujian->pg_1, 0 ,1)) checked @endif/>
                                                                    <label for="soal{{ $no }}-{{ substr($soal->detailujian->pg_1, 0, 1) }}" class="answer-text" style="color: #000;">
                                                                        <span>{{ substr($soal->detailujian->pg_1, 3, strlen($soal->detailujian->pg_1)) }}</span>
                                                                    </label>
                                                                </li>
                                                                <li class="answer-number">
                                                                    <input type="radio" class="soal-pg" data-alternatetype="radio" name="{{ $soal->detailujian->id }}" value="{{ substr($soal->detailujian->pg_2, 0, 1) }}" id="soal{{ $no }}-{{ substr($soal->detailujian->pg_2, 0 ,1) }}" data-pg_siswa="{{ $soal->id }}" data-noSoal="{{ $no }}" @if($soal->jawaban == substr($soal->detailujian->pg_2, 0 ,1)) checked @endif/>
                                                                    <label for="soal{{ $no }}-{{ substr($soal->detailujian->pg_2, 0, 1) }}" class="answer-text" style="color: #000;">
                                                                        <span>{{ substr($soal->detailujian->pg_2, 3, strlen($soal->detailujian->pg_2)) }}</span>
                                                                    </label>
                                                                </li>
                                                                <li class="answer-number">
                                                                    <input type="radio" class="soal-pg" data-alternatetype="radio" name="{{ $soal->detailujian->id }}" value="{{ substr($soal->detailujian->pg_3, 0, 1) }}" id="soal{{ $no }}-{{ substr($soal->detailujian->pg_3, 0 ,1) }}" data-pg_siswa="{{ $soal->id }}" data-noSoal="{{ $no }}" @if($soal->jawaban == substr($soal->detailujian->pg_3, 0 ,1)) checked @endif/>
                                                                    <label for="soal{{ $no }}-{{ substr($soal->detailujian->pg_3, 0, 1) }}" class="answer-text" style="color: #000;">
                                                                        <span>{{ substr($soal->detailujian->pg_3, 3, strlen($soal->detailujian->pg_3)) }}</span>
                                                                    </label>
                                                                </li>
                                                                <li class="answer-number">
                                                                    <input type="radio" class="soal-pg" data-alternatetype="radio" name="{{ $soal->detailujian->id }}" value="{{ substr($soal->detailujian->pg_4, 0, 1) }}" id="soal{{ $no }}-{{ substr($soal->detailujian->pg_4, 0 ,1) }}" data-pg_siswa="{{ $soal->id }}" data-noSoal="{{ $no }}" @if($soal->jawaban == substr($soal->detailujian->pg_4, 0 ,1)) checked @endif/>
                                                                    <label for="soal{{ $no }}-{{ substr($soal->detailujian->pg_4, 0, 1) }}" class="answer-text" style="color: #000;">
                                                                        <span>{{ substr($soal->detailujian->pg_4, 3, strlen($soal->detailujian->pg_4)) }}</span>
                                                                    </label>
                                                                </li>
                                                                <li class="answer-number">
                                                                    <input type="radio" class="soal-pg" data-alternatetype="radio" name="{{ $soal->detailujian->id }}" value="{{ substr($soal->detailujian->pg_5, 0, 1) }}" id="soal{{ $no }}-{{ substr($soal->detailujian->pg_5, 0 ,1) }}" data-pg_siswa="{{ $soal->id }}" data-noSoal="{{ $no }}" @if($soal->jawaban == substr($soal->detailujian->pg_5, 0 ,1)) checked @endif/>
                                                                    <label for="soal{{ $no }}-{{ substr($soal->detailujian->pg_5, 0, 1) }}" class="answer-text" style="color: #000;">
                                                                        <span>{{ substr($soal->detailujian->pg_5, 3, strlen($soal->detailujian->pg_5)) }}</span>
                                                                    </label>
                                                                </li>
                                                                 -->
                                                                @foreach(range(1, 4) as $i)
                                                                    @php
                                                                        $pg_value = "pg_{$i}";
                                                                        $pg_substr = substr($soal->detailujian->$pg_value, 3);
                                                                    @endphp
                                                                    <li class="answer-number">
                                                                        <input type="radio" class="soal-pg" data-alternatetype="radio" name="{{ $soal->detailujian->id }}" value="{{ substr($soal->detailujian->$pg_value, 0, 1) }}" id="soal{{ $no }}-{{ substr($soal->detailujian->$pg_value, 0 ,1) }}" data-pg_siswa="{{ $soal->id }}" data-noSoal="{{ $no }}" @if($soal->jawaban == substr($soal->detailujian->$pg_value, 0 ,1)) checked @endif/>
                                                                        <label for="soal{{ $no }}-{{ substr($soal->detailujian->$pg_value, 0, 1) }}" class="answer-text" style="color: #000;">
                                                                            <span>
                                                                                @if (str_contains($pg_substr, 'https') && (str_contains($pg_substr, '.jpg') || str_contains($pg_substr, '.png')))
                                                                                    <img src="{{ $pg_substr }}" alt="image" height="200px">
                                                                                @else
                                                                                    {{ $pg_substr }}
                                                                                @endif
                                                                            </span>
                                                                        </label>
                                                                    </li>
                                                                @endforeach
                                                            </ol>
                                                        </div>

                                                    </div>
                                                </div>
    
                                            </div>


                                        @elseif($soal->detailujian->tipe_soal == '11')
                                            <div class="question {{ $soal_hidden }} question-{{ $no }}" data-question="{{ $no }}">
                                                <div class="widget-heading pl-2 pt-2" style="border-bottom: 1px solid #e0e6ed;">
                                                    <div class="">
                                                        <h6 class="" style="font-weight: bold">Soal No. <span
                                                                class="badge badge-primary no-soal" style="font-size: 1rem">{{ $no }}</span>
                                                            <span class="badge badge-primary ml-2">Soal Pilihan Ganda Multiple Choice</span>
                                                        </h6>
                                                    </div>
                                                </div>
    
                                                <div class="widget p-3 mt-3">
                                                    <div class="widget-heading" style="border-bottom: 1px solid #e0e6ed;">
                                                        <h6 class="question-title color-green" style="word-wrap: break-word">
                                                            {!! $soal->detailujian->soal !!}
                                                        </h6>
                                                    </div>
                                                    <div class="widget-content mt-3" style="position: relative;">
                                                        <div class="alert alert-danger hidden"></div>
                                                        <div class="timer-check hidden" style="position: absolute; width: 100%; height: 100%; background-color: rgba(255, 255, 255, 0.5);">
                                                            <h5 style="display: flex; justify-content: center; align-items: center; margin-top: 60px;">
                                                                <span class="badge badge-danger">Waktu Habis!</span>
                                                            </h5>
                                                        </div>
                                                        <div class="green-radio color-green">
                                                            <ol type="A" style="color: #000; margin-left: -20px;">

                                                            <!-- <li class="answer-number">
                                                                    <input class="soal-checkbox soal-checkbox{{ $soal->detailujian->id }}" type="checkbox" data-alternatetype="checkbox" name="{{ $soal->detailujian->id }}" value="{{ substr($soal->detailujian->pg_1, 0, 1) }}" id="soal{{ $no }}-{{ substr($soal->detailujian->pg_1, 0 ,1) }}" data-pg_siswa="{{ $soal->id }}" data-noSoal="{{ $no }}" @if(str_contains($soal->jawaban, substr($soal->detailujian->pg_1, 0 ,1))) checked @endif/>
                                                                    <label for="soal{{ $no }}-{{ substr($soal->detailujian->pg_1, 0, 1) }}" class="answer-text" style="color: #000;">
                                                                        <span>{{ substr($soal->detailujian->pg_1, 3, strlen($soal->detailujian->pg_1)) }}</span>
                                                                    </label>
                                                                </li>
                                                                <li class="answer-number">
                                                                    <input class="soal-checkbox soal-checkbox{{ $soal->detailujian->id }}" type="checkbox" data-alternatetype="checkbox" name="{{ $soal->detailujian->id }}" value="{{ substr($soal->detailujian->pg_2, 0, 1) }}" id="soal{{ $no }}-{{ substr($soal->detailujian->pg_2, 0 ,1) }}" data-pg_siswa="{{ $soal->id }}" data-noSoal="{{ $no }}" @if(str_contains($soal->jawaban, substr($soal->detailujian->pg_2, 0 ,1))) checked @endif/>
                                                                    <label for="soal{{ $no }}-{{ substr($soal->detailujian->pg_2, 0, 1) }}" class="answer-text" style="color: #000;">
                                                                        <span>{{ substr($soal->detailujian->pg_2, 3, strlen($soal->detailujian->pg_2)) }}</span>
                                                                    </label>
                                                                </li>
                                                                <li class="answer-number">
                                                                    <input class="soal-checkbox soal-checkbox{{ $soal->detailujian->id }}" type="checkbox" data-alternatetype="checkbox" name="{{ $soal->detailujian->id }}" value="{{ substr($soal->detailujian->pg_3, 0, 1) }}" id="soal{{ $no }}-{{ substr($soal->detailujian->pg_3, 0 ,1) }}" data-pg_siswa="{{ $soal->id }}" data-noSoal="{{ $no }}" @if(str_contains($soal->jawaban, substr($soal->detailujian->pg_3, 0 ,1))) checked @endif/>
                                                                    <label for="soal{{ $no }}-{{ substr($soal->detailujian->pg_3, 0, 1) }}" class="answer-text" style="color: #000;">
                                                                        <span>{{ substr($soal->detailujian->pg_3, 3, strlen($soal->detailujian->pg_3)) }}</span>
                                                                    </label>
                                                                </li>
                                                                <li class="answer-number">
                                                                    <input class="soal-checkbox soal-checkbox{{ $soal->detailujian->id }}" type="checkbox" data-alternatetype="checkbox" name="{{ $soal->detailujian->id }}" value="{{ substr($soal->detailujian->pg_4, 0, 1) }}" id="soal{{ $no }}-{{ substr($soal->detailujian->pg_4, 0 ,1) }}" data-pg_siswa="{{ $soal->id }}" data-noSoal="{{ $no }}" @if(str_contains($soal->jawaban, substr($soal->detailujian->pg_4, 0 ,1))) checked @endif/>
                                                                    <label for="soal{{ $no }}-{{ substr($soal->detailujian->pg_4, 0, 1) }}" class="answer-text" style="color: #000;">
                                                                        <span>{{ substr($soal->detailujian->pg_4, 3, strlen($soal->detailujian->pg_4)) }}</span>
                                                                    </label>
                                                                </li>
                                                                <li class="answer-number">
                                                                    <input class="soal-checkbox soal-checkbox{{ $soal->detailujian->id }}" type="checkbox" data-alternatetype="checkbox" name="{{ $soal->detailujian->id }}" value="{{ substr($soal->detailujian->pg_5, 0, 1) }}" id="soal{{ $no }}-{{ substr($soal->detailujian->pg_5, 0 ,1) }}" data-pg_siswa="{{ $soal->id }}" data-noSoal="{{ $no }}" @if(str_contains($soal->jawaban, substr($soal->detailujian->pg_5, 0 ,1))) checked @endif/>
                                                                    <label for="soal{{ $no }}-{{ substr($soal->detailujian->pg_5, 0, 1) }}" class="answer-text" style="color: #000;">
                                                                        <span>{{ substr($soal->detailujian->pg_5, 3, strlen($soal->detailujian->pg_5)) }}</span>
                                                                    </label>
                                                                </li>
                                                                 -->
                                                                @foreach(range(1,4) as $i)
                                                                    @php
                                                                        $pg_value = "pg_{$i}";
                                                                        $pg_substr = substr($soal->detailujian->$pg_value, 3);
                                                                    @endphp
                                                                    <li class="answer-number">
                                                                        <input class="soal-checkbox soal-checkbox{{ $soal->detailujian->id }}" type="checkbox" data-alternatetype="checkbox" name="{{ $soal->detailujian->id }}" value="{{ substr($soal->detailujian->$pg_value, 0, 1) }}" id="soal{{ $no }}-{{ substr($soal->detailujian->$pg_value, 0 ,1) }}" data-pg_siswa="{{ $soal->id }}" data-noSoal="{{ $no }}" @if(str_contains($soal->jawaban, substr($soal->detailujian->$pg_value, 0 ,1))) checked @endif/>
                                                                        <label for="soal{{ $no }}-{{ substr($soal->detailujian->$pg_value, 0, 1) }}" class="answer-text" style="color: #000;">
                                                                            <span>
                                                                                @if (str_contains($pg_substr, 'https') && (str_contains($pg_substr, '.jpg') || str_contains($pg_substr, '.png')))
                                                                                    <img src="{{ $pg_substr }}" alt="image" height="200px">
                                                                                @else
                                                                                    {{ $pg_substr }}
                                                                                @endif
                                                                            </span>
                                                                        </label>
                                                                    </li>
                                                                @endforeach
                                                            </ol>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        @elseif($soal->detailujian->tipe_soal == '12')
                                            <div class="question {{ $soal_hidden }} question-{{ $no }}" data-question="{{ $no }}">
                                                <div class="widget-heading pl-2 pt-2" style="border-bottom: 1px solid #e0e6ed;">
                                                    <div class="">
                                                        <h6 class="" style="font-weight: bold">Soal No. <span
                                                                class="badge badge-primary no-soal" style="font-size: 1rem">{{ $no }}</span>
                                                            <span class="badge badge-primary ml-2">Soal Pilihan Benar Salah</span>
                                                        </h6>
                                                    </div>
                                                </div>
                                                <div class="widget p-3 mt-3">
                                                    <div class="widget-heading" style="border-bottom: 1px solid #e0e6ed;">
                                                        <h6 class="question-title color-green" style="word-wrap: break-word">
                                                            {!! $soal->detailujian->soal !!}
                                                        </h6>
                                                    </div>
                                                    <div class="widget-content mt-3" style="position: relative;">
                                                        <div class="alert alert-danger hidden"></div>
                                                        <div class="timer-check hidden" style="position: absolute; width: 100%; height: 100%; background-color: rgba(255, 255, 255, 0.5);">
                                                            <h5 style="display: flex; justify-content: center; align-items: center; margin-top: 60px;">
                                                                <span class="badge badge-danger">Waktu Habis!</span>
                                                            </h5>
                                                        </div>
                                                        <div class="green-radio color-green">
                                                            <ol type="A" style="color: #000; margin-left: -20px;">
                                                                <li class="answer-number" style="list-style-type: none;">
                                                                    <input type="radio" class='soal-benar_salah' data-alternatetype="radio" name="{{ $soal->detailujian->id }}" value="{{ substr($soal->detailujian->pg_1, 0, 1) }}" id="soal{{ $no }}-{{ substr($soal->detailujian->pg_1, 0 ,1) }}" data-pg_siswa="{{ $soal->id }}" data-noSoal="{{ $no }}" @if($soal->jawaban == substr($soal->detailujian->pg_1, 0 ,1)) checked @endif/>
                                                                    <label for="soal{{ $no }}-{{ substr($soal->detailujian->pg_1, 0, 1) }}" class="answer-text" style="color: #000;">
                                                                        <span>{{ substr($soal->detailujian->pg_1, 3, strlen($soal->detailujian->pg_1)) }}</span>
                                                                    </label>
                                                                </li>
                                                                <li class="answer-number" style="list-style-type: none;">
                                                                    <input type="radio" class='soal-benar_salah' data-alternatetype="radio" name="{{ $soal->detailujian->id }}" value="{{ substr($soal->detailujian->pg_2, 0, 1) }}" id="soal{{ $no }}-{{ substr($soal->detailujian->pg_2, 0 ,1) }}" data-pg_siswa="{{ $soal->id }}" data-noSoal="{{ $no }}" @if($soal->jawaban == substr($soal->detailujian->pg_2, 0 ,1)) checked @endif/>
                                                                    <label for="soal{{ $no }}-{{ substr($soal->detailujian->pg_2, 0, 1) }}" class="answer-text" style="color: #000;">
                                                                        <span>{{ substr($soal->detailujian->pg_2, 3, strlen($soal->detailujian->pg_2)) }}</span>
                                                                    </label>
                                                                </li>
                                                            </ol>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                        @elseif($soal->detailujian->tipe_soal == '13')
                                            <?php
                                                $pg_1_soal = [];
                                                $pg_1_answer = [];
                                                $pg_1_random = [];
                                                $jawaban_siswa = [];
                                                $jawaban_siswa2 = [];
                                                $pg_1_lines = explode("\n", trim($soal->detailujian->pg_1));

                                                foreach ($pg_1_lines as $line) {
                                                    if(trim($line) == '') continue;

                                                    $parts = explode("", $line);
                                                    $pg_1_soal[substr($parts[0], 0, 1)] = substr($parts[0], 3);
                                                    $pg_1_answer[substr($parts[1], 0, 1)] = substr($parts[1], 3);
                                                    $pg_1_random[] = substr($parts[1], 0, 1);
                                                }

                                                $pg_2_lines = explode("\n", trim($soal->detailujian->pg_2));
                                                $pg_pengecoh = [];

                                                foreach ($pg_2_lines as $line) {
                                                    if(trim($line) == '') continue;

                                                    $pg_1_answer[substr($line, 0, 1)] = substr($line, 3);
                                                    $pg_1_random[] = substr($line[0], 0, 1);
                                                }

                                                shuffle($pg_1_random);
                                                // print_r($pg_1_random);

                                                $jawabanInit = "";
                                                if(!empty($soal->jawaban)){
                                                    $j = 1;
                                                    for ($i = 0; $i < strlen($soal->jawaban)-1; $i+=2){
                                                        $jawaban_siswa[substr($soal->jawaban,$i,1)] = $j;
                                                        $jawaban_siswa2[substr($soal->jawaban,$i+1,1)] = $j;
                                                        $jawabanInit .= Str::random(5, 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789') . substr($soal->jawaban,$i,1) . Str::random(4, 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789');
                                                        $jawabanInit .= '|'.Str::random(5, 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789') . substr($soal->jawaban,$i+1,1) . Str::random(4, 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789').';';
                                                        $j++;
                                                    }
                                                }
                                            ?>
                                            <input type="hidden" id="jawaban_{{ $soal->detailujian->id }}" value="{{ $jawabanInit }}" hidden>
                                            <div class="question {{ $soal_hidden }} question-{{ $no }}" data-question="{{ $no }}">
                                                <div class="widget-heading pl-2 pt-2" style="border-bottom: 1px solid #e0e6ed;">
                                                    <div class="">
                                                        <h6 class="" style="font-weight: bold">Soal No. <span
                                                                class="badge badge-primary no-soal" style="font-size: 1rem">{{ $no }}</span>
                                                            <span class="badge badge-primary ml-2">Soal Mencocokan Pernyataan</span>
                                                            <span class="badge badge-primary ml-2">{{$soal->detailujian->bobot}} soal</span>
                                                        </h6>
                                                    </div>
                                                </div>

                                                <div class="widget p-3 mt-3">
                                                    <div class="widget-heading" style="border-bottom: 1px solid #e0e6ed;">
                                                        <h6 class="question-title color-green" style="word-wrap: break-word">
                                                            {!! $soal->detailujian->soal !!}
                                                        </h6>
                                                    </div>
                                                    <div class="widget-content mt-3" style="position: relative;">
                                                        <div class="alert alert-danger hidden"></div>
                                                        <div class="timer-check hidden" style="position: absolute; width: 100%; height: 100%; background-color: rgba(255, 255, 255, 0.5);">
                                                            <h5 style="display: flex; justify-content: center; align-items: center; margin-top: 60px;">
                                                                <span class="badge badge-danger">Waktu Habis!</span>
                                                            </h5>
                                                        </div>
                                                        <div class="green-radio color-green">

                                                            <div class="row">
                                                                <div class="col-lg-6 mb-1" style="align-content: center">
                                                                    <?php $i = 1; ?>
                                                                    @foreach ($pg_1_soal as $key => $pg_1)
                                                                        <div class="row">
                                                                            <div class="col-lg-12 mb-1">
                                                                                <div class="form-control soal-pernyataan {{ !empty($soal->jawaban) && isset($jawaban_siswa[$key]) ? "pernyataan".$jawaban_siswa[$key] . " pernyataan-dijawab" : "" }}" style="cursor: pointer; text-align: right" data-id="{{$soal->detailujian->id}}" data-pg_siswa="{{ $soal->id }}">
                                                                                    <label class="text-black" style="cursor: pointer;">{{ $pg_1_soal[$key] }}</label>
                                                                                    <input type="radio" class="soal-kiri soal-kiri-{{$soal->detailujian->id}}" name="kiri{{$soal->detailujian->id}}" required value="{{ Str::random(5, 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789') . $key . Str::random(4, 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789') }}" id="kiri{{$soal->detailujian->id}}{{ $key }}" {{ !empty($soal->jawaban) && isset($jawaban_siswa[$key]) ? "disabled" : "" }}>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    <?php $i ++; ?>
                                                                    @endforeach
                                                                </div>
                                                                <div class="col-lg-6 mb-1">
                                                                    <?php $i = 1; ?>
                                                                    @foreach ($pg_1_random as $key => $pg_1)
                                                                        <div class="row">
                                                                            <div class="col-lg-12 mb-1">
                                                                                <div class="form-control soal-pernyataan {{ !empty($soal->jawaban) && isset($jawaban_siswa2[$pg_1]) ? "pernyataan".$jawaban_siswa2[$pg_1] . " pernyataan-dijawab" : "" }}" style="cursor: pointer;" data-id="{{$soal->detailujian->id}}" data-pg_siswa="{{ $soal->id }}">
                                                                                    <input type="radio" class="soal-kanan soal-kanan-{{$soal->detailujian->id}}" name="kanan{{$soal->detailujian->id}}" required value="{{ Str::random(5, 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789') . $pg_1 . Str::random(4, 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789') }}" id="kanan{{$soal->detailujian->id}}{{ $pg_1 }}" {{ !empty($soal->jawaban) && isset($jawaban_siswa2[$pg_1]) ? "disabled" : "" }}>
                                                                                    <label class="text-black" style="cursor: pointer;">{{ $pg_1_answer[$pg_1] }}</label>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    <?php $i ++; ?>
                                                                    @endforeach
                                                                </div>
                                                            </div>

                                                            <div class="row">
                                                                <div class="col-lg-12 d-flex justify-content-center mt-2">
                                                                    <button type="button" class="btn btn-warning reset-soal" data-id="{{$soal->detailujian->id}}" data-pg_siswa="{{ $soal->id }}">Reset</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>


                                        @endif

                                        @php
                                            $soal_hidden = 'hidden';
                                            $no++;
                                        @endphp
                                    @endforeach
                                </div>
                                <!-- SOAL -->

                                <input type="hidden" value="1" id="currentQuestionNumber" name="currentQuestionNumber" />
                                <input type="hidden" value="{{ $ujian->detailujian->count() }}" id="totalOfQuestion"
                                    name="totalOfQuestion" />
                                <input type="hidden" value="[]" id="markedQuestion" name="markedQuestions" />
                                <!-- END SOAL -->
                            </div>
                        </form>

                        <!-- Exmas Footer - Multi Step Pages Footer -->
                        <div class="row">
                            <div class="col-lg-12 exams-footer">
                                <div class="row pb-3">
                                    <div class="col-sm-1 back-to-prev-question-wrapper text-center mt-3">
                                        <a href="javascript:void(0);" id="back-to-prev-question" class="btn btn-primary disabled">
                                            Back
                                        </a>
                                    </div>

                                    <div class="col-sm-2 footer-question-number-wrapper text-center mt-3">
                                        <div>
                                            <span id="current-question-number-label">1</span>
                                            <span>Dari <b>{{ $ujian->detailujian->count() }}</b></span>
                                        </div>
                                        <div>
                                            Nomor Soal
                                        </div>
                                    </div>
                                    <div class="col-sm-1 go-to-next-question-wrapper text-center mt-3">
                                        <a href="javascript:void(0);" id="go-to-next-question" class="btn btn-primary">
                                            Next
                                        </a>
                                    </div>

                                    <div class="col-sm-3 text-center mt-3 ragu-container">
                                        @php
                                            $no = 1;
                                            $hidden = '';
                                        @endphp
                                        @foreach ($pg_siswa as $soal)
                                            <div class="question {{ $hidden }} question-{{ $no }} ragus ragus-{{ $no }}" data-question="{{ $no }}">
                                                <a href="javascript:void(0);" class="btn btn-warning">
                                                    <input type="checkbox" class="ragu" id="ragu{{ $soal->detailujian->id }}" data-id_pg="{{ $soal->id }}" data-mark_name="{{ $soal->detailujian->id }}" data-question="{{ $no }}" @if($soal->ragu !== null ) checked @endif>
                                                    <label for="ragu{{ $soal->detailujian->id }}" class="mb-0 text-white">Ragu - Ragu</label>
                                                </a>
                                            </div>
                                            @php
                                                $no++;
                                                $hidden = 'hidden';
                                            @endphp
                                        @endforeach
                                    </div>

                                </div>
                            </div>

                        </div>

                    </div>

                    <div class="col-lg-3" id="quick-access-section" class="table-responsive">
                        <div class="widget shadow p-3">
                            <div class="widget-heading pl-2 pt-2" style="border-bottom: 1px solid #e0e6ed;">
                                <h6 style="font-weight: bold;">Nomor Soal</h6>
                            </div>
                            <div class="widget-content">
                                @php
                                    $no = 1;
                                @endphp
                                @foreach ($pg_siswa as $soal)
                                <div class="question-response-rows d-inline" data-question="{{ $no }}">
                                    <button class="btn @if($soal->ragu == null && $soal->jawaban == null) btn-white @endif shadow mt-2 question-response-rows-value @if($soal->jawaban !== null ) btn-info @endif @if($soal->ragu !== null ) btn-warning @endif" id="soalId{{ $soal->detailujian->id }}" style="width: 40px; height: 40px; font-weight: bold;">
                                        {{ $no }}
                                    </button>
                                </div>
                                @php
                                    $no++;
                                @endphp
                                @endforeach
                                <div class="mt-3">
                                    <span class="badge badge-info text-info" style="padding: 0px 6px;">-</span> = Sudah dikerjakan
                                    <br>
                                    <span class="badge badge-warning text-warning" style="padding: 0px 6px;">-</span> = Ragu - Ragu
                                    <br>
                                    <span class="badge btn-white" style="color: #cacaca; padding: 0px 6px;">-</span> = Belum dikerjakan
                                </div>
                            </div>
                        </div>
                        <div class="widget shadow p-3 mt-3">
                            <button class="btn btn-primary btn-block kirim-jawaban">Kirim Jawaban</button>
                        </div>
                    </div>

                </div>
            @else
                <div class="row">
                    <div class="col-lg-9">
                        <form id="examwizard-question" action="#" method="POST">
                            <div class="widget shadow p-2">
                                <div class="d-flex float-right">
                                    <div class="badge badge-success" style="font-size: 14px; font-weight: bold;">ujian selesai</div>
                                </div>
                                <div>
                                    @php
                                        $no = 1;
                                        $soal_hidden = '';
                                    @endphp
                                    @foreach ($pg_siswa as $soal)
                                    
                                        @if($soal->detailujian->tipe_soal == '1')
                                            <div class="question <?= $soal_hidden ?> question-{{ $no }}"
                                                data-question="{{ $no }}">
                                                <div class="widget-heading pl-2 pt-2" style="border-bottom: 1px solid #e0e6ed;">
                                                    <div class="">
                                                        <h6 class="" style="font-weight: bold">Soal No. <span
                                                                class="badge badge-primary no-soal">{{ $no }}</span>
                                                            <span class="badge badge-primary ml-2">Soal Pilihan Ganda</span>
                                                        </h6>
                                                    </div>
                                                </div>

                                                <div class="widget p-3 mt-3">
                                                    <div class="widget-heading" style="border-bottom: 1px solid #e0e6ed;">
                                                        <h6 class="question-title color-green" style="word-wrap: break-word">
                                                            {!! $soal->detailujian->soal !!}
                                                        </h6>
                                                    </div>
                                                    <div class="widget-content mt-3">
                                                        <div class="alert alert-danger hidden"></div>
                                                        <div class="green-radio color-green">
                                                            <ol type="A" style="color: #000; margin-left: -20px;">
                                                            <!-- <li class="answer-number">
                                                                    <label
                                                                        for="answer-{{ $soal->detailujian->id }}-{{ substr($soal->detailujian->pg_1, 0, 1) }}"
                                                                        class="answer-text" style="color: #000;">
                                                                        <span></span>{{ substr($soal->detailujian->pg_1, 3, strlen($soal->detailujian->pg_1)) }}
                                                                    </label>
                                                                </li>
                                                                <li class="answer-number">
                                                                    <label
                                                                        for="answer-{{ $soal->detailujian->id }}-{{ substr($soal->detailujian->pg_2, 0, 1) }}"
                                                                        class="answer-text" style="color: #000;">
                                                                        <span></span>{{ substr($soal->detailujian->pg_2, 3, strlen($soal->detailujian->pg_2)) }}
                                                                    </label>
                                                                </li>
                                                                <li class="answer-number">
                                                                    <label
                                                                        for="answer-{{ $soal->detailujian->id }}-{{ substr($soal->detailujian->pg_3, 0, 1) }}"
                                                                        class="answer-text" style="color: #000;">
                                                                        <span></span>{{ substr($soal->detailujian->pg_3, 3, strlen($soal->detailujian->pg_3)) }}
                                                                    </label>
                                                                </li>
                                                                <li class="answer-number">
                                                                    <label
                                                                        for="answer-{{ $soal->detailujian->id }}-{{ substr($soal->detailujian->pg_4, 0, 1) }}"
                                                                        class="answer-text" style="color: #000;">
                                                                        <span></span>{{ substr($soal->detailujian->pg_4, 3, strlen($soal->detailujian->pg_4)) }}
                                                                    </label>
                                                                </li>
                                                                <li class="answer-number">
                                                                    <label
                                                                        for="answer-{{ $soal->detailujian->id }}-{{ substr($soal->detailujian->pg_5, 0, 1) }}"
                                                                        class="answer-text" style="color: #000;">
                                                                        <span></span>{{ substr($soal->detailujian->pg_5, 3, strlen($soal->detailujian->pg_5)) }}
                                                                    </label>
                                                                </li> -->
                                                                @foreach (range(1, 4) as $i)
                                                                    @php
                                                                        $pg = 'pg_' . $i;
                                                                        $text = substr($soal->detailujian->$pg, 3, strlen($soal->detailujian->$pg));
                                                                    @endphp
                                                                    <li class="answer-number">
                                                                        <label
                                                                            for="answer-{{ $soal->detailujian->id }}-{{ substr($soal->detailujian->$pg, 0, 1) }}"
                                                                            class="answer-text" style="color: #000;">
                                                                            @if (str_contains($text, 'https') || str_contains($text, '.jpg') || str_contains($text, '.png'))
                                                                                <img src="{{ $text }}" height="200px" alt="Image">
                                                                            @else
                                                                                <span></span>{{ $text }}
                                                                            @endif
                                                                        </label>
                                                                    </li>
                                                                @endforeach
                                                            </ol>
                                                        </div>
                                                        <div class="mt-2" style="font-weight: bold;">
                                                            Jawaban Kamu : 
                                                            @if($soal->jawaban === null) tidak dijawab @endif 
                                                            @if($soal->jawaban !== null) {{ $soal->jawaban }} @endif 
                                                            @if($soal->benar == '1') <span class="badge badge-success ml-1">benar</span> @endif 
                                                            @if($soal->benar == '0') <span class="badge badge-danger ml-1">salah</span> @endif
                                                            @if($soal->ragu == '1') <span class="badge badge-warning">Ragu - Ragu</span> @endif
                                                        </div>

                                                    </div>
                                                </div>

                                            </div>

                                        @elseif($soal->detailujian->tipe_soal == '11')
                                            <div class="question <?= $soal_hidden ?> question-{{ $no }}"
                                                data-question="{{ $no }}">
                                                <div class="widget-heading pl-2 pt-2" style="border-bottom: 1px solid #e0e6ed;">
                                                    <div class="">
                                                        <h6 class="" style="font-weight: bold">Soal No. <span
                                                                class="badge badge-primary no-soal">{{ $no }}</span>
                                                            <span class="badge badge-primary ml-2">Soal Pilihan Ganda Multiple Choice</span>
                                                        </h6>
                                                    </div>
                                                </div>

                                                <div class="widget p-3 mt-3">
                                                    <div class="widget-heading" style="border-bottom: 1px solid #e0e6ed;">
                                                        <h6 class="question-title color-green" style="word-wrap: break-word">
                                                            {!! $soal->detailujian->soal !!}
                                                        </h6>
                                                    </div>
                                                    <div class="widget-content mt-3">
                                                        <div class="alert alert-danger hidden"></div>
                                                        <div class="green-radio color-green">
                                                            <ol type="A" style="color: #000; margin-left: -20px;">
                                                            <!-- <li class="answer-number">
                                                                    <label
                                                                        for="answer-{{ $soal->detailujian->id }}-{{ substr($soal->detailujian->pg_1, 0, 1) }}"
                                                                        class="answer-text" style="color: #000;">
                                                                        <span></span>{{ substr($soal->detailujian->pg_1, 3, strlen($soal->detailujian->pg_1)) }}
                                                                    </label>
                                                                </li>
                                                                <li class="answer-number">
                                                                    <label
                                                                        for="answer-{{ $soal->detailujian->id }}-{{ substr($soal->detailujian->pg_2, 0, 1) }}"
                                                                        class="answer-text" style="color: #000;">
                                                                        <span></span>{{ substr($soal->detailujian->pg_2, 3, strlen($soal->detailujian->pg_2)) }}
                                                                    </label>
                                                                </li>
                                                                <li class="answer-number">
                                                                    <label
                                                                        for="answer-{{ $soal->detailujian->id }}-{{ substr($soal->detailujian->pg_3, 0, 1) }}"
                                                                        class="answer-text" style="color: #000;">
                                                                        <span></span>{{ substr($soal->detailujian->pg_3, 3, strlen($soal->detailujian->pg_3)) }}
                                                                    </label>
                                                                </li>
                                                                <li class="answer-number">
                                                                    <label
                                                                        for="answer-{{ $soal->detailujian->id }}-{{ substr($soal->detailujian->pg_4, 0, 1) }}"
                                                                        class="answer-text" style="color: #000;">
                                                                        <span></span>{{ substr($soal->detailujian->pg_4, 3, strlen($soal->detailujian->pg_4)) }}
                                                                    </label>
                                                                </li>
                                                                <li class="answer-number">
                                                                    <label
                                                                        for="answer-{{ $soal->detailujian->id }}-{{ substr($soal->detailujian->pg_5, 0, 1) }}"
                                                                        class="answer-text" style="color: #000;">
                                                                        <span></span>{{ substr($soal->detailujian->pg_5, 3, strlen($soal->detailujian->pg_5)) }}
                                                                    </label>
                                                                </li> -->
                                                                @foreach (range(1, 4) as $i)
                                                                    @php
                                                                        $pg = 'pg_' . $i;
                                                                        $text = substr($soal->detailujian->$pg, 3, strlen($soal->detailujian->$pg));
                                                                    @endphp
                                                                    <li class="answer-number">
                                                                        <label
                                                                            for="answer-{{ $soal->detailujian->id }}-{{ substr($soal->detailujian->$pg, 0, 1) }}"
                                                                            class="answer-text" style="color: #000;">
                                                                            @if (str_contains($text, 'https') || str_contains($text, '.jpg') || str_contains($text, '.png'))
                                                                                <img src="{{ $text }}" height="200px" alt="Image">
                                                                            @else
                                                                                <span></span>{{ $text }}
                                                                            @endif
                                                                        </label>
                                                                    </li>
                                                                @endforeach
                                                            </ol>
                                                        </div>
                                                        <div class="mt-2" style="font-weight: bold;">
                                                            Jawaban Kamu : 
                                                            @if($soal->jawaban === null) tidak dijawab @endif 
                                                            @if($soal->jawaban !== null) {{ $soal->jawaban }} @endif 
                                                            @if($soal->benar == '1') <span class="badge badge-success ml-1">benar</span> @endif 
                                                            @if($soal->benar == '0') <span class="badge badge-danger ml-1">salah</span> @endif
                                                            @if($soal->ragu == '1') <span class="badge badge-warning">Ragu - Ragu</span> @endif
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>

                                        @elseif($soal->detailujian->tipe_soal == '12')
                                            <div class="question <?= $soal_hidden ?> question-{{ $no }}"
                                                data-question="{{ $no }}">
                                                <div class="widget-heading pl-2 pt-2" style="border-bottom: 1px solid #e0e6ed;">
                                                    <div class="">
                                                        <h6 class="" style="font-weight: bold">Soal No. <span
                                                                class="badge badge-primary no-soal">{{ $no }}</span>
                                                            <span class="badge badge-primary ml-2">Soal Benar Salah</span>
                                                        </h6>
                                                    </div>
                                                </div>

                                                <div class="widget p-3 mt-3">
                                                    <div class="widget-heading" style="border-bottom: 1px solid #e0e6ed;">
                                                        <h6 class="question-title color-green" style="word-wrap: break-word">
                                                            {!! $soal->detailujian->soal !!}
                                                        </h6>
                                                    </div>
                                                    <div class="widget-content mt-3">
                                                        <div class="alert alert-danger hidden"></div>
                                                        <div class="green-radio color-green">
                                                            <ol type="A" style="color: #000; margin-left: -20px;">
                                                                <li class="answer-number" style="list-style-type: none;">
                                                                    <input type="radio" id="answer-{{ $soal->detailujian->id }}-{{ substr($soal->detailujian->pg_1, 0, 1) }}" name="answer[{{ $soal->detailujian->id }}]" value="{{ substr($soal->detailujian->pg_1, 0, 1) }}" {{ $soal->detailujian->jawaban == substr($soal->detailujian->pg_1, 0, 1) ? 'checked' : '' }} disabled>
                                                                    <label
                                                                        for="answer-{{ $soal->detailujian->id }}-{{ substr($soal->detailujian->pg_1, 0, 1) }}"
                                                                        class="answer-text" style="color: #000;">
                                                                        <span></span>{{ substr($soal->detailujian->pg_1, 3, strlen($soal->detailujian->pg_1)) }}
                                                                    </label>
                                                                </li>
                                                                <li class="answer-number" style="list-style-type: none;">
                                                                    <input type="radio" id="answer-{{ $soal->detailujian->id }}-{{ substr($soal->detailujian->pg_1, 0, 1) }}" name="answer[{{ $soal->detailujian->id }}]" value="{{ substr($soal->detailujian->pg_1, 0, 1) }}" {{ $soal->detailujian->jawaban == substr($soal->detailujian->pg_2, 0, 1) ? 'checked' : '' }} disabled>
                                                                    <label
                                                                        for="answer-{{ $soal->detailujian->id }}-{{ substr($soal->detailujian->pg_2, 0, 1) }}"
                                                                        class="answer-text" style="color: #000;">
                                                                        <span></span>{{ substr($soal->detailujian->pg_2, 3, strlen($soal->detailujian->pg_2)) }}
                                                                    </label>
                                                                </li>
                                                            </ol>
                                                        </div>
                                                        <div class="mt-2" style="font-weight: bold;">
                                                            Jawaban Kamu : 
                                                            @if($soal->jawaban === null) tidak dijawab @endif 
                                                            @if($soal->jawaban !== null) {{ $soal->jawaban }} @endif 
                                                            @if($soal->benar == '1') <span class="badge badge-success ml-1">benar</span> @endif 
                                                            @if($soal->benar == '0') <span class="badge badge-danger ml-1">salah</span> @endif
                                                            @if($soal->ragu == '1') <span class="badge badge-warning">Ragu - Ragu</span> @endif
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>

                                        @elseif($soal->detailujian->tipe_soal == '13')
                                            <?php
                                                $pg_1_soal = [];
                                                $pg_1_answer = [];
                                                $pg_1_random = [];
                                                $jawaban_siswa = [];
                                                $jawaban_siswa2 = [];
                                                $jawaban_siswa3 = [];
                                                $pg_1_lines = explode("\n", trim($soal->detailujian->pg_1));

                                                foreach ($pg_1_lines as $line) {
                                                    if(trim($line) == '') continue;

                                                    $parts = explode("", $line);
                                                    $pg_1_soal[substr($parts[0], 0, 1)] = substr($parts[0], 3);
                                                    $pg_1_answer[substr($parts[1], 0, 1)] = substr($parts[1], 3);
                                                    $pg_1_random[] = substr($parts[1], 0, 1);
                                                }

                                                $pg_2_lines = explode("\n", trim($soal->detailujian->pg_2));
                                                $pg_pengecoh = [];

                                                foreach ($pg_2_lines as $line) {
                                                    if(trim($line) == '') continue;

                                                    $pg_1_answer[substr($line, 0, 1)] = substr($line, 3);
                                                    $pg_1_random[] = substr($line[0], 0, 1);
                                                }

                                                shuffle($pg_1_random);
                                                // print_r($pg_1_random);

                                                $jawabanInit = "";
                                                if(!empty($soal->jawaban)){
                                                    $j = 1;
                                                    for ($i = 0; $i < strlen($soal->jawaban)-1; $i+=2){
                                                        $jawaban_siswa[substr($soal->jawaban,$i,1)] = $j;
                                                        $jawaban_siswa2[substr($soal->jawaban,$i+1,1)] = $j;
                                                        $jawaban_siswa3[substr($soal->jawaban,$i,1)] = substr($soal->jawaban,$i+1,1);
                                                        $jawabanInit .= Str::random(5, 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789') . substr($soal->jawaban,$i,1) . Str::random(4, 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789');
                                                        $jawabanInit .= '|'.Str::random(5, 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789') . substr($soal->jawaban,$i+1,1) . Str::random(4, 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789').';';
                                                        $j++;
                                                    }
                                                }
                                            ?>
                                            <input type="hidden" id="jawaban_{{ $soal->detailujian->id }}" value="{{ $jawabanInit }}" hidden>
                                            <div class="question {{ $soal_hidden }} question-{{ $no }}" data-question="{{ $no }}">
                                                <div class="widget-heading pl-2 pt-2" style="border-bottom: 1px solid #e0e6ed;">
                                                    <div class="">
                                                        <h6 class="" style="font-weight: bold">Soal No. <span
                                                                class="badge badge-primary no-soal" style="font-size: 1rem">{{ $no }}</span>
                                                            <span class="badge badge-primary ml-2">Soal Mencocokan Pernyataan</span>
                                                            <span class="badge badge-primary ml-2">{{$soal->detailujian->bobot}} soal</span>
                                                        </h6>
                                                    </div>
                                                </div>

                                                <div class="widget p-3 mt-3">
                                                    <div class="widget-heading" style="border-bottom: 1px solid #e0e6ed;">
                                                        <h6 class="question-title color-green" style="word-wrap: break-word">
                                                            {!! $soal->detailujian->soal !!}
                                                        </h6>
                                                    </div>
                                                    <div class="widget-content mt-3" style="position: relative;">
                                                        <div class="alert alert-danger hidden"></div>
                                                        <div class="timer-check hidden" style="position: absolute; width: 100%; height: 100%; background-color: rgba(255, 255, 255, 0.5);">
                                                            <h5 style="display: flex; justify-content: center; align-items: center; margin-top: 60px;">
                                                                <span class="badge badge-danger">Waktu Habis!</span>
                                                            </h5>
                                                        </div>
                                                        <div class="green-radio color-green">

                                                            <div class="row">
                                                                <div class="col-lg-6 mb-1" style="align-content: center">
                                                                    <?php $i = 1; ?>
                                                                    @foreach ($pg_1_soal as $key => $pg_1)
                                                                        <div class="row">
                                                                            <div class="col-lg-12 mb-1">
                                                                                <div class="form-control soal-pernyataan {{ !empty($soal->jawaban) && isset($jawaban_siswa[$key]) ? "pernyataan".$jawaban_siswa[$key] . " pernyataan-dijawab" : "" }}" style="cursor: pointer; text-align: right" data-id="{{$soal->detailujian->id}}" data-pg_siswa="{{ $soal->id }}">
                                                                                    <label class="text-black" style="cursor: pointer;">{{ $pg_1_soal[$key] }}</label>
                                                                                    <input type="radio" class="soal-kiri soal-kiri-{{$soal->detailujian->id}}" name="kiri{{$soal->detailujian->id}}" required value="{{ Str::random(5, 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789') . $key . Str::random(4, 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789') }}" id="kiri{{$soal->detailujian->id}}{{ $key }}" disabled>
                                                                                    <i class="fa fa-check-circle text-success {{ !empty($soal->jawaban) && $key == ($jawaban_siswa3[$key] ?? '') ? '' : 'd-none' }}"></i>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    <?php $i ++; ?>
                                                                    @endforeach
                                                                </div>
                                                                <div class="col-lg-6 mb-1">
                                                                    <?php $i = 1; ?>
                                                                    @foreach ($pg_1_random as $key => $pg_1)
                                                                        <div class="row">
                                                                            <div class="col-lg-12 mb-1">
                                                                                <div class="form-control soal-pernyataan {{ !empty($soal->jawaban) && isset($jawaban_siswa2[$pg_1]) ? "pernyataan".$jawaban_siswa2[$pg_1] . " pernyataan-dijawab" : "" }}" style="cursor: pointer;" data-id="{{$soal->detailujian->id}}" data-pg_siswa="{{ $soal->id }}">
                                                                                    <input type="radio" class="soal-kanan soal-kanan-{{$soal->detailujian->id}}" name="kanan{{$soal->detailujian->id}}" required value="{{ Str::random(5, 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789') . $pg_1 . Str::random(4, 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789') }}" id="kanan{{$soal->detailujian->id}}{{ $pg_1 }}" disabled>
                                                                                    <label class="text-black" style="cursor: pointer;">{{ $pg_1_answer[$pg_1] }}</label>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    <?php $i ++; ?>
                                                                    @endforeach
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="mt-2" style="font-weight: bold;">
                                                            Jawaban Kamu : 
                                                            <?php 
                                                                $_cekDijawab = strlen($soal->jawaban) / 2; 
                                                                $_tidakDijawab =  $soal->detailujian->bobot - $_cekDijawab;
                                                                $_salah = $_cekDijawab - $soal->benar;
                                                            ?>
                                                            @if($soal->jawaban === null) tidak dijawab @endif 
                                                            @if($soal->benar >= 1) <span class="badge badge-success ml-1">{{$soal->benar}} benar</span> @endif 
                                                            @if($_salah >= 1) <span class="badge badge-danger ml-1">{{$_salah}} salah</span> @endif
                                                            @if($_tidakDijawab >= 1) <span class="badge btn-white ml-1">{{$_tidakDijawab}} tidak dijawab</span> @endif
                                                            @if($soal->ragu == '1') <span class="badge badge-warning">Ragu - Ragu</span> @endif
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>



                                        @endif

                                        @php
                                            $soal_hidden = 'hidden';
                                            $no++;
                                        @endphp
                                    @endforeach
                                </div>
                                <!-- SOAL -->

                                <input type="hidden" value="1" id="currentQuestionNumber" name="currentQuestionNumber" />
                                <input type="hidden" value="{{ $ujian->detailujian->count() }}" id="totalOfQuestion"
                                    name="totalOfQuestion" />
                                <input type="hidden" value="[]" id="markedQuestion" name="markedQuestions" />
                                <!-- END SOAL -->
                                @php
                                    $total_soal_pg = $ujian->detailujian->count();
                                    $salah = 0;
                                    $benar = 0;
                                    $tidakDijawab = 0;
                                    foreach ($pg_siswa as $soal){
                                        if ($soal->kode == $ujian->kode) {
                                            if($soal->detailujian->tipe_soal == 13){
                                                $bobot = $soal->detailujian->bobot;
                                                $total_soal_pg += $bobot - 1; 
                                                $cekDijawab = strlen($soal->jawaban) / 2;
                                                $benar += $soal->benar;
                                                $tidakDijawab +=  $bobot - $cekDijawab;
                                                $salah += $cekDijawab - $soal->benar;
                                            } else {
                                                if ($soal->benar == '0') {
                                                    $salah++;
                                                } elseif ($soal->benar == '1') {
                                                    $benar++;
                                                } elseif ($soal->benar === null) {
                                                    $tidakDijawab++;
                                                }
                                            }
                                        }
                                    }
                                @endphp
                                <div class="widget-footer pl-2 py-2 mt-3" style="border-top: 1px solid #e0e6ed; font-weight: bold;">
                                    Hasil Ujian
                                    <div class="table-responsive" style="overflow-x: scroll;">
                                        <table class="text-nowrap">
                                            @php
                                                $nilai = ($benar / $total_soal_pg) * 100;
                                            @endphp
                                            <tr>
                                                <th>Benar : <span class="badge badge-success mr-1 mt-1">{{ $benar }}</span> | Salah : <span class="badge badge-danger mr-1 mt-1">{{ $salah }}</span> | Tidak Dijawab : <span class="badge btn-white mt-1">{{ $tidakDijawab }}</span> | Nilai : <span class="badge badge-primary">{{ round($nilai) }} / 100</span></th>
                                            </tr>
                                        </table>
                                    </div>
                                    {{-- <table>
                                        <tr>
                                            <th>Benar</th>
                                            <th>: <span class="badge badge-success mr-1 mt-1">{{ $benar }}</span></th>
                                        </tr>
                                        <tr>
                                            <th>Salah</th>
                                            <th>: <span class="badge badge-danger mr-1 mt-1">{{ $salah }}</span></th>
                                        </tr>
                                        <tr>
                                            <th>Tidak Dijawab</th>
                                            <th>: <span class="badge btn-white mt-1">{{ $tidakDijawab }}</span></th>
                                        </tr>
                                        <tr>
                                            <th>Nilai Ujian</th>
                                            @php
                                                $total_soal_pg = $ujian->detailujian->count();
                                                $nilai = ($benar / $total_soal_pg) * 100;
                                            @endphp
                                            <th>: {{ round($nilai) }}</th>
                                        </tr>
                                    </table> --}}
                                    {{-- Benar : <span class="badge badge-success mr-1 mt-1">{{ $benar }}</span><br>  
                                    Salah : <span class="badge badge-danger mr-1 mt-1">{{ $salah }}</span><br> 
                                    Tidak dijawab : <span class="badge btn-white">{{ $tidakDijawab }}</span> --}}
                                </div>

                            </div>
                        </form>

                        <!-- Exmas Footer - Multi Step Pages Footer -->
                        <div class="row">
                            <div class="col-lg-12 exams-footer">
                                <div class="row pb-3">
                                    <div class="col-sm-1 back-to-prev-question-wrapper text-center mt-3">
                                        <a href="javascript:void(0);" id="back-to-prev-question" class="btn btn-primary disabled">
                                            Back
                                        </a>
                                    </div>

                                    <div class="col-sm-2 footer-question-number-wrapper text-center mt-3">
                                        <div>
                                            <span id="current-question-number-label">1</span>
                                            <span>Dari <b>{{ $ujian->detailujian->count() }}</b></span>
                                        </div>
                                        <div>
                                            Nomor Soal
                                        </div>
                                    </div>
                                    <div class="col-sm-1 go-to-next-question-wrapper text-center mt-3">
                                        <a href="javascript:void(0);" id="go-to-next-question" class="btn btn-primary">
                                            Next
                                        </a>
                                    </div>

                                </div>
                            </div>

                        </div>

                    </div>

                    <div class="col-lg-3" id="quick-access-section" class="table-responsive">
                        <div class="widget shadow p-3">
                            <div class="widget-heading pl-2 pt-2" style="border-bottom: 1px solid #e0e6ed;">
                                <h6 style="font-weight: bold;">Nomor Soal</h6>
                            </div>
                            <div class="widget-content">
                                @php
                                    $no = 1;
                                @endphp
                                @foreach ($pg_siswa as $soal)
                                <div class="question-response-rows d-inline" data-question="{{ $no }}">
                                    <button class="btn @if($soal->ragu == null && $soal->jawaban == null) btn-white @endif shadow mt-2 question-response-rows-value @if($soal->jawaban !== null ) btn-info @endif @if($soal->ragu !== null ) btn-warning @endif" id="soalId{{ $soal->detailujian->id }}" style="width: 40px; height: 40px; font-weight: bold;">
                                        {{ $no }}
                                    </button>
                                </div>
                                @php
                                    $no++;
                                @endphp
                                @endforeach
                                <div class="mt-3">
                                    <span class="badge badge-info text-info" style="padding: 0px 6px;">-</span> = Sudah dikerjakan
                                    <br>
                                    <span class="badge badge-warning text-warning" style="padding: 0px 6px;">-</span> = Ragu - Ragu
                                    <br>
                                    <span class="badge btn-white" style="color: #cacaca; padding: 0px 6px;">-</span> = Belum dikerjakan
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            @endif

        </div>
        @include('template.footer')
    </div>
    <!--  END CONTENT AREA  -->
    {!! session('pesan') !!}
    @include('error.ew-s-p-c')

    <script>
    let warningCount = 0;

    function sendDeactivationRequest(kode) {
        
        fetch("/waktu_ujian_berakhir", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({ reason: "fraud_detected", kode: kode })
        }).then(response => {
            if (response.ok) {
                alert("Waktu Ujian Selesai.");
                location.reload();
            }
        });
    }

    function handleCheatingAlert(message) {
        warningCount++;
        var kode = document.getElementById("kode").value;
        
        alert(message);

        if (warningCount > 4) {
            sendDeactivationRequest(kode);
        }
    }

    document.addEventListener("visibilitychange", function () {
        if (document.hidden) {
            handleCheatingAlert("Terindikasi kecurangan, Kamu berpindah dari tab ujian");
        } else {
            handleCheatingAlert("Terindikasi kecurangan, Kamu kembali ke tab ujian");
        }
    });

    localStorage.setItem("tabActive", Date.now());
    window.addEventListener("storage", function (e) {
        if (e.key === "tabActive") {
            handleCheatingAlert("Terindikasi kecurangan, Ada tab lain yang sedang dibuka");
        }
    });
</script>

<script>

   // var kode = document.getElementById("kode").value;

    function detectViewport() {
        const width = window.innerWidth;
        const height = window.innerHeight;

        console.log("Lebar layar: " + width + "px");
        console.log("Tinggi layar: " + height + "px");

        // Deteksi kemungkinan split screen (layar dibelah)
        if (width < 300 || height < 400) {
            console.log("⚠️ Kemungkinan mode split screen aktif.");
            alert("⚠️ Kemungkinan mode split screen aktif.Terindikasi kecurangan");
            document.body.classList.add('split-screen');
           // sendDeactivationRequest(kode);
        } else {
            document.body.classList.remove('split-screen');
        }
    }

    // Deteksi saat pertama dimuat
    document.addEventListener('DOMContentLoaded', detectViewport);

    // Deteksi saat layar diubah
    window.addEventListener('resize', detectViewport);
</script>

@endsection
